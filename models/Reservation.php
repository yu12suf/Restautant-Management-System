<?php
class Reservation
{
    // Database connection and table name
    private $conn;
    private $table_name = "reservations";

    // Object properties
    public $reservation_id;
    public $user_id;
    public $restaurant_id;
    public $table_id;
    public $reservation_date;
    public $reservation_time;
    public $party_size;
    public $status;
    public $special_request;
    public $created_at;
    public $updated_at;

    // Constructor with database connection
    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Create reservation
    public function create()
    {
        // Query to insert record
        $query = "INSERT INTO " . $this->table_name . "
                SET
                    user_id=:user_id,
                    restaurant_id=:restaurant_id,
                    table_id=:table_id,
                    reservation_date=:reservation_date,
                    reservation_time=:reservation_time,
                    party_size=:party_size,
                    status=:status,
                    special_request=:special_request";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->restaurant_id = htmlspecialchars(strip_tags($this->restaurant_id));
        $this->table_id = $this->table_id === null ? null : htmlspecialchars(strip_tags($this->table_id));
        $this->reservation_date = htmlspecialchars(strip_tags($this->reservation_date));
        $this->reservation_time = htmlspecialchars(strip_tags($this->reservation_time));
        $this->party_size = htmlspecialchars(strip_tags($this->party_size));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->special_request = htmlspecialchars(strip_tags($this->special_request));

        // Bind values
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":restaurant_id", $this->restaurant_id);
        if ($this->table_id === null) {
            $stmt->bindValue(":table_id", null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(":table_id", $this->table_id, PDO::PARAM_INT);
        }
        $stmt->bindParam(":reservation_date", $this->reservation_date);
        $stmt->bindParam(":reservation_time", $this->reservation_time);
        $stmt->bindParam(":party_size", $this->party_size);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":special_request", $this->special_request);

        // Execute query
        if ($stmt->execute()) {
            $this->reservation_id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    // Read all reservations by user
    public function readByUser($user_id)
    {
        // Query to select all records
        $query = "SELECT r.*, res.name as restaurant_name, rt.table_number 
                FROM " . $this->table_name . " r
                LEFT JOIN restaurants res ON r.restaurant_id = res.restaurant_id
                LEFT JOIN restaurant_tables rt ON r.table_id = rt.table_id
                WHERE r.user_id = ? 
                ORDER BY r.reservation_date DESC, r.reservation_time DESC";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Bind user id
        $stmt->bindParam(1, $user_id);

        // Execute query
        $stmt->execute();

        return $stmt;
    }

    // Read all reservations by restaurant
    public function readByRestaurant($restaurant_id)
    {
        // Query to select all records
        $query = "SELECT r.*, u.username, rt.table_number 
                FROM " . $this->table_name . " r
                LEFT JOIN users u ON r.user_id = u.user_id
                LEFT JOIN restaurant_tables rt ON r.table_id = rt.table_id
                WHERE r.restaurant_id = ? 
                ORDER BY r.reservation_date, r.reservation_time";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Bind restaurant id
        $stmt->bindParam(1, $restaurant_id);

        // Execute query
        $stmt->execute();

        return $stmt;
    }

    // Read all reservations (admin/manager/staff)
    public function readAll()
    {
        $query = "SELECT r.*, res.name as restaurant_name, rt.table_number, u.username
                FROM " . $this->table_name . " r
                LEFT JOIN restaurants res ON r.restaurant_id = res.restaurant_id
                LEFT JOIN restaurant_tables rt ON r.table_id = rt.table_id
                LEFT JOIN users u ON r.user_id = u.user_id
                ORDER BY r.reservation_date DESC, r.reservation_time DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Read single reservation
    public function readOne()
    {
        // Query to read single record
        $query = "SELECT r.*, res.name as restaurant_name, rt.table_number, u.username
                FROM " . $this->table_name . " r
                LEFT JOIN restaurants res ON r.restaurant_id = res.restaurant_id
                LEFT JOIN restaurant_tables rt ON r.table_id = rt.table_id
                LEFT JOIN users u ON r.user_id = u.user_id
                WHERE r.reservation_id = ? 
                LIMIT 0,1";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Bind id of reservation to be read
        $stmt->bindParam(1, $this->reservation_id);

        // Execute query
        $stmt->execute();

        // Get retrieved row
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Set values to object properties
        if ($row) {
            $this->reservation_id = $row['reservation_id'];
            $this->user_id = $row['user_id'];
            $this->restaurant_id = $row['restaurant_id'];
            $this->table_id = $row['table_id'];
            $this->reservation_date = $row['reservation_date'];
            $this->reservation_time = $row['reservation_time'];
            $this->party_size = $row['party_size'];
            $this->status = $row['status'];
            $this->special_request = $row['special_request'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }

        return false;
    }

    // Update reservation
    public function update()
    {
        // Query to update record
        $query = "UPDATE " . $this->table_name . "
                SET
                    table_id=:table_id,
                    reservation_date=:reservation_date,
                    reservation_time=:reservation_time,
                    party_size=:party_size,
                    status=:status,
                    special_request=:special_request
                WHERE
                    reservation_id=:reservation_id";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->table_id = $this->table_id === null ? null : htmlspecialchars(strip_tags($this->table_id));
        $this->reservation_date = htmlspecialchars(strip_tags($this->reservation_date));
        $this->reservation_time = htmlspecialchars(strip_tags($this->reservation_time));
        $this->party_size = htmlspecialchars(strip_tags($this->party_size));
        $this->status = htmlspecialchars(strip_tags($this->status));
        $this->special_request = $this->special_request === null ? null : htmlspecialchars(strip_tags($this->special_request));
        $this->reservation_id = htmlspecialchars(strip_tags($this->reservation_id));

        // Bind values
        if ($this->table_id === null) {
            $stmt->bindValue(":table_id", null, PDO::PARAM_NULL);
        } else {
            $stmt->bindValue(":table_id", $this->table_id, PDO::PARAM_INT);
        }
        $stmt->bindParam(":reservation_date", $this->reservation_date);
        $stmt->bindParam(":reservation_time", $this->reservation_time);
        $stmt->bindParam(":party_size", $this->party_size);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":special_request", $this->special_request);
        $stmt->bindParam(":reservation_id", $this->reservation_id);

        // Execute query
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Cancel reservation
    public function cancel()
    {
        // Query to update status
        $query = "UPDATE " . $this->table_name . "
                SET
                    status='cancelled'
                WHERE
                    reservation_id=:reservation_id";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->reservation_id = htmlspecialchars(strip_tags($this->reservation_id));

        // Bind values
        $stmt->bindParam(":reservation_id", $this->reservation_id);

        // Execute query
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete reservation
    public function delete()
    {
        // Query to delete record
        $query = "DELETE FROM " . $this->table_name . " WHERE reservation_id = ?";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->reservation_id = htmlspecialchars(strip_tags($this->reservation_id));

        // Bind id of record to delete
        $stmt->bindParam(1, $this->reservation_id);

        // Execute query
        if ($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function checkAvailability($restaurant_id, $date, $time = null, $party_size = null)
    {
        // Professional availability check: total capacity minus capacity used by overlapping reservations.
        $availability = [
            'total_capacity' => 0,
            'reserved_capacity' => 0,
            'available_capacity' => 0,
        ];

        // 1. Get total capacity of the restaurant from its tables.
        $tablesQuery = "SELECT table_id, capacity FROM restaurant_tables WHERE restaurant_id = ?";
        $tablesStmt = $this->conn->prepare($tablesQuery);
        $tablesStmt->bindParam(1, $restaurant_id);
        $tablesStmt->execute();
        while ($t = $tablesStmt->fetch(PDO::FETCH_ASSOC)) {
            $availability['total_capacity'] += (int)$t['capacity'];
        }

        // 2. Calculate reserved capacity based on overlapping reservations.
        // A reservation is considered overlapping if it's within a typical dining window (e.g., 2 hours).
        $reservedCapacity = 0;
        if ($time !== null) {
            // Define a 2-hour window for reservations.
            $startTime = date('H:i:s', strtotime($time . ' -1 hour 59 minutes'));
            $endTime = date('H:i:s', strtotime($time . ' +1 hour 59 minutes'));

            $resQuery = "SELECT COALESCE(SUM(party_size), 0) as reserved 
                         FROM reservations 
                         WHERE restaurant_id = ? 
                           AND reservation_date = ? 
                           AND status IN ('pending','confirmed')
                           AND reservation_time BETWEEN ? AND ?";

            $resStmt = $this->conn->prepare($resQuery);
            $resStmt->bindParam(1, $restaurant_id);
            $resStmt->bindParam(2, $date);
            $resStmt->bindParam(3, $startTime);
            $resStmt->bindParam(4, $endTime);
            $resStmt->execute();
            $resRow = $resStmt->fetch(PDO::FETCH_ASSOC);
            $reservedCapacity = (int)($resRow ? $resRow['reserved'] : 0);
        }

        $availability['reserved_capacity'] = $reservedCapacity;
        $availability['available_capacity'] = max(0, $availability['total_capacity'] - $availability['reserved_capacity']);

        // If party_size given, include fits boolean
        if ($party_size !== null) {
            $availability['fits'] = $availability['available_capacity'] >= (int)$party_size;
        }
        return $availability;
    }

    // Count total reservations
    function count()
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    // Count reservations by status
    function countByStatus($status)
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name . " WHERE status = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $status);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
