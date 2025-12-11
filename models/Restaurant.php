<?php
class Restaurant {
    // Database connection and table name
    private $conn;
    private $table_name = "restaurants";

    // Object properties
    public $restaurant_id;
    public $name;
    public $description;
    public $address;
    public $phone;
    public $email;
    public $opening_hours;
    public $cuisine_type;
    public $image_url;
    public $average_rating;
    public $created_at;
    public $updated_at;

    // Constructor with database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Create restaurant
    public function create() {
        // Query to insert record
        $query = "INSERT INTO " . $this->table_name . "
                SET
                    name=:name,
                    description=:description,
                    address=:address,
                    phone=:phone,
                    email=:email,
                    opening_hours=:opening_hours,
                    cuisine_type=:cuisine_type,
                    image_url=:image_url";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->address = htmlspecialchars(strip_tags($this->address));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->opening_hours = htmlspecialchars(strip_tags($this->opening_hours));
        $this->cuisine_type = htmlspecialchars(strip_tags($this->cuisine_type));
        $this->image_url = htmlspecialchars(strip_tags($this->image_url));

        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":opening_hours", $this->opening_hours);
        $stmt->bindParam(":cuisine_type", $this->cuisine_type);
        $stmt->bindParam(":image_url", $this->image_url);

        // Execute query
        if($stmt->execute()) {
            $this->restaurant_id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    // Read all restaurants
    public function read() {
        // Query to select all records with average rating
        $query = "SELECT r.*, COALESCE(AVG(rev.rating), 0) as average_rating 
                 FROM " . $this->table_name . " r
                 LEFT JOIN reviews rev ON r.restaurant_id = rev.restaurant_id
                 GROUP BY r.restaurant_id
                 ORDER BY r.name";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Execute query
        $stmt->execute();

        return $stmt;
    }

    // Read single restaurant
    public function readOne() {
        // Query to read single record
        $query = "SELECT * FROM " . $this->table_name . " WHERE restaurant_id = ? LIMIT 0,1";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Bind id of product to be updated
        $stmt->bindParam(1, $this->restaurant_id);

        // Execute query
        $stmt->execute();

        // Get retrieved row
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Set values to object properties
        if($row) {
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->address = $row['address'];
            $this->phone = $row['phone'];
            $this->email = $row['email'];
            $this->opening_hours = $row['opening_hours'];
            $this->cuisine_type = $row['cuisine_type'];
            $this->image_url = $row['image_url'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }
        
        return false;
    }

    // Update restaurant
    public function update() {
        // Query to update record
        $query = "UPDATE " . $this->table_name . "
                SET
                    name=:name,
                    description=:description,
                    address=:address,
                    phone=:phone,
                    email=:email,
                    opening_hours=:opening_hours,
                    cuisine_type=:cuisine_type,
                    image_url=:image_url
                WHERE
                    restaurant_id=:restaurant_id";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->address = htmlspecialchars(strip_tags($this->address));
        $this->phone = htmlspecialchars(strip_tags($this->phone));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->opening_hours = htmlspecialchars(strip_tags($this->opening_hours));
        $this->cuisine_type = htmlspecialchars(strip_tags($this->cuisine_type));
        $this->image_url = htmlspecialchars(strip_tags($this->image_url));
        $this->restaurant_id = htmlspecialchars(strip_tags($this->restaurant_id));

        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":address", $this->address);
        $stmt->bindParam(":phone", $this->phone);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":opening_hours", $this->opening_hours);
        $stmt->bindParam(":cuisine_type", $this->cuisine_type);
        $stmt->bindParam(":image_url", $this->image_url);
        $stmt->bindParam(":restaurant_id", $this->restaurant_id);

        // Execute query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete restaurant
    public function delete() {
        // Query to delete record
        $query = "DELETE FROM " . $this->table_name . " WHERE restaurant_id = ?";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->restaurant_id = htmlspecialchars(strip_tags($this->restaurant_id));

        // Bind id of record to delete
        $stmt->bindParam(1, $this->restaurant_id);

        // Execute query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Search restaurants
    public function search($keywords) {
        // Query to search records
        $query = "SELECT * FROM " . $this->table_name . "
                WHERE
                    name LIKE ? OR
                    description LIKE ? OR
                    cuisine_type LIKE ?
                ORDER BY
                    name";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $keywords = htmlspecialchars(strip_tags($keywords));
        $keywords = "%{$keywords}%";

        // Bind
        $stmt->bindParam(1, $keywords);
        $stmt->bindParam(2, $keywords);
        $stmt->bindParam(3, $keywords);

        // Execute query
        $stmt->execute();

        return $stmt;
    }

    // Count total restaurants
    function count() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>