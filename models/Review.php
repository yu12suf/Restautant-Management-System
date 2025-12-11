<?php
class Review
{
    private $conn;
    private $table_name = "reviews";

    private $stmt;
    public $review_id;
    public $restaurant_id;
    public $user_id;
    public $rating;
    public $comment;
    public $created_at;
    public $updated_at;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    public function create()
    {
        $query = "INSERT INTO " . $this->table_name . "
                SET restaurant_id=:restaurant_id, user_id=:user_id, rating=:rating, comment=:comment, created_at=CURRENT_TIMESTAMP";
        $this->stmt = $this->conn->prepare($query);

        $this->restaurant_id = (int)$this->restaurant_id;
        $this->user_id = (int)$this->user_id;
        $this->rating = (int)$this->rating;
        $this->comment = htmlspecialchars(strip_tags($this->comment));

        $this->stmt->bindParam(":restaurant_id", $this->restaurant_id, PDO::PARAM_INT);
        $this->stmt->bindParam(":user_id", $this->user_id, PDO::PARAM_INT);
        $this->stmt->bindParam(":rating", $this->rating, PDO::PARAM_INT);
        $this->stmt->bindParam(":comment", $this->comment);

        return $this->stmt->execute();
    }

    public function read()
    {
        $query = "SELECT r.review_id, r.restaurant_id, r.user_id, r.rating, r.comment, r.created_at, u.username, rest.name as restaurant_name
                  FROM " . $this->table_name . " r
                  LEFT JOIN users u ON r.user_id = u.user_id
                  LEFT JOIN restaurants rest ON r.restaurant_id = rest.restaurant_id
                  ORDER BY r.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readByRestaurant($restaurant_id)
    {
        $query = "SELECT r.review_id, r.restaurant_id, r.user_id, r.rating, r.comment, r.created_at, u.username, rest.name as restaurant_name
                  FROM " . $this->table_name . " r
                  LEFT JOIN users u ON r.user_id = u.user_id
                  LEFT JOIN restaurants rest ON r.restaurant_id = rest.restaurant_id
                  WHERE r.restaurant_id = ?
                  ORDER BY r.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $restaurant_id);
        $stmt->execute();
        return $stmt;
    }

    public function update()
    {
        try {
            // First verify the review exists and belongs to the user
            $verifyQuery = "SELECT user_id FROM " . $this->table_name . " WHERE review_id = ?";
            $verifyStmt = $this->conn->prepare($verifyQuery);
            $verifyStmt->bindParam(1, $this->review_id, PDO::PARAM_INT);
            $verifyStmt->execute();
            $existingReview = $verifyStmt->fetch(PDO::FETCH_ASSOC);

            if (!$existingReview) {
                error_log("Update Review: Review not found with ID: " . $this->review_id);
                return false;
            }

            // Ensure user IDs match exactly
            if ((int)$existingReview['user_id'] !== (int)$this->user_id) {
                error_log("Update Review: User ID mismatch. Review user: " . $existingReview['user_id'] . ", Session user: " . $this->user_id);
                return false;
            }

            // Perform the update
            $query = "UPDATE " . $this->table_name . " SET rating = ?, comment = ? WHERE review_id = ? AND user_id = ?";
            $this->stmt = $this->conn->prepare($query);

            $this->rating = (int)$this->rating;
            $this->comment = htmlspecialchars(strip_tags($this->comment));

            $this->stmt->bindParam(1, $this->rating, PDO::PARAM_INT);
            $this->stmt->bindParam(2, $this->comment);
            $this->stmt->bindParam(3, $this->review_id, PDO::PARAM_INT);
            $this->stmt->bindParam(4, $this->user_id, PDO::PARAM_INT);

            $result = $this->stmt->execute();
            $rowsAffected = $this->stmt->rowCount();

            error_log("Update Review: Operation result - Success: " . ($result ? 'true' : 'false') . ", Rows affected: " . $rowsAffected);

            return $result;
        } catch (PDOException $e) {
            error_log("Update Review: Database error: " . $e->getMessage());
            return false;
        }
    }

    public function delete($is_admin = 0)
    {
        try {
            // First verify the review exists and belongs to the user (if not admin)
            if (!$is_admin) {
                $verifyQuery = "SELECT user_id FROM " . $this->table_name . " WHERE review_id = ?";
                $verifyStmt = $this->conn->prepare($verifyQuery);
                $verifyStmt->bindParam(1, $this->review_id, PDO::PARAM_INT);
                $verifyStmt->execute();
                $existingReview = $verifyStmt->fetch(PDO::FETCH_ASSOC);

                if (!$existingReview) {
                    error_log("Delete Review: Review not found with ID: " . $this->review_id);
                    return false;
                }

                // Ensure user IDs match exactly
                if ((int)$existingReview['user_id'] !== (int)$this->user_id) {
                    error_log("Delete Review: User ID mismatch. Review user: " . $existingReview['user_id'] . ", Session user: " . $this->user_id);
                    return false;
                }
            }

            // Perform the deletion
            if ($is_admin) {
                $query = "DELETE FROM " . $this->table_name . " WHERE review_id = ?";
            } else {
                $query = "DELETE FROM " . $this->table_name . " WHERE review_id = ? AND user_id = ?";
            }

            $this->stmt = $this->conn->prepare($query);
            $this->stmt->bindParam(1, $this->review_id, PDO::PARAM_INT);
            if (!$is_admin) {
                $this->stmt->bindParam(2, $this->user_id, PDO::PARAM_INT);
            }

            $result = $this->stmt->execute();
            $rowsAffected = $this->stmt->rowCount();

            error_log("Delete Review: Operation result - Success: " . ($result ? 'true' : 'false') . ", Rows affected: " . $rowsAffected);

            return $result;
        } catch (PDOException $e) {
            error_log("Delete Review: Database error: " . $e->getMessage());
            return false;
        }
    }

    // Count total reviews
    function count()
    {
        try {
            $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return isset($row['total']) ? (int)$row['total'] : 0;
        } catch (PDOException $e) {
            // Gracefully handle missing table to avoid admin dashboard fatal error
            if ($e->getCode() === '42S02') {
                return 0;
            }
            throw $e;
        }
    }

    // Get the number of affected rows from the last query
    public function rowCount()
    {
        return $this->stmt ? $this->stmt->rowCount() : 0;
    }
}
