<?php
class MenuCategory {
    // Database connection and table name
    private $conn;
    private $table_name = "menu_categories";

    // Object properties
    public $category_id;
    public $restaurant_id;
    public $name;
    public $description;

    // Constructor with database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Create menu category
    public function create() {
        // Query to insert record
        $query = "INSERT INTO " . $this->table_name . "
                SET
                    restaurant_id=:restaurant_id,
                    name=:name,
                    description=:description";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->restaurant_id = htmlspecialchars(strip_tags($this->restaurant_id));
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));

        // Bind values
        $stmt->bindParam(":restaurant_id", $this->restaurant_id);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);

        // Execute query
        if($stmt->execute()) {
            $this->category_id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    // Read all categories by restaurant
    public function readByRestaurant($restaurant_id) {
        // Query to select all records
        $query = "SELECT * FROM " . $this->table_name . " 
                WHERE restaurant_id = ? 
                ORDER BY name";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);
        
        // Bind restaurant id
        $stmt->bindParam(1, $restaurant_id);

        // Execute query
        $stmt->execute();

        return $stmt;
    }

    // Read single category
    public function readOne() {
        // Query to read single record
        $query = "SELECT * FROM " . $this->table_name . " 
                WHERE category_id = ? 
                LIMIT 0,1";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Bind id of category to be read
        $stmt->bindParam(1, $this->category_id);

        // Execute query
        $stmt->execute();

        // Get retrieved row
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Set values to object properties
        if($row) {
            $this->category_id = $row['category_id'];
            $this->restaurant_id = $row['restaurant_id'];
            $this->name = $row['name'];
            $this->description = $row['description'];
            return true;
        }
        
        return false;
    }

    // Update category
    public function update() {
        // Query to update record
        $query = "UPDATE " . $this->table_name . "
                SET
                    name=:name,
                    description=:description
                WHERE
                    category_id=:category_id";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));

        // Bind values
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":category_id", $this->category_id);

        // Execute query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete category
    public function delete() {
        // Query to delete record
        $query = "DELETE FROM " . $this->table_name . " WHERE category_id = ?";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));

        // Bind id of record to delete
        $stmt->bindParam(1, $this->category_id);

        // Execute query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }
}
?>