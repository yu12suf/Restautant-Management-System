<?php
class MenuItem {
    // Database connection and table name
    private $conn;
    private $table_name = "menu_items";

    // Object properties
    public $item_id;
    public $category_id;
    public $name;
    public $description;
    public $price;
    public $image_url;
    public $is_available;
    public $created_at;
    public $updated_at;

    // Constructor with database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Read all menu items (with category name)
    public function read() {
        $query = "SELECT mi.*, mc.name AS category_name FROM " . $this->table_name . " mi 
                  LEFT JOIN menu_categories mc ON mi.category_id = mc.category_id 
                  ORDER BY mi.name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Create menu item
    public function create() {
        // Query to insert record
        $query = "INSERT INTO " . $this->table_name . "
                SET
                    category_id=:category_id,
                    name=:name,
                    description=:description,
                    price=:price,
                    image_url=:image_url,
                    is_available=:is_available";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->image_url = htmlspecialchars(strip_tags($this->image_url));
        $this->is_available = htmlspecialchars(strip_tags($this->is_available));

        // Bind values
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":image_url", $this->image_url);
        $stmt->bindParam(":is_available", $this->is_available);

        // Execute query
        if($stmt->execute()) {
            $this->item_id = $this->conn->lastInsertId();
            return true;
        }

        return false;
    }

    // Read all menu items by category
    public function readByCategory($category_id) {
        // Query to select all records with category name for consistent API shape
        $query = "SELECT mi.*, mc.name AS category_name FROM " . $this->table_name . " mi 
                LEFT JOIN menu_categories mc ON mi.category_id = mc.category_id 
                WHERE mi.category_id = ? 
                ORDER BY mi.name";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);
        
        // Bind category id
        $stmt->bindParam(1, $category_id);

        // Execute query
        $stmt->execute();

        return $stmt;
    }

    // Read single menu item
    public function readOne() {
        // Query to read single record
        $query = "SELECT * FROM " . $this->table_name . " 
                WHERE item_id = ? 
                LIMIT 0,1";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Bind id of menu item to be read
        $stmt->bindParam(1, $this->item_id);

        // Execute query
        $stmt->execute();

        // Get retrieved row
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // Set values to object properties
        if($row) {
            $this->item_id = $row['item_id'];
            $this->category_id = $row['category_id'];
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->price = $row['price'];
            $this->image_url = $row['image_url'];
            $this->is_available = $row['is_available'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }
        
        return false;
    }

    // Update menu item
    public function update() {
        // Query to update record
        $query = "UPDATE " . $this->table_name . "
                SET
                    category_id=:category_id,
                    name=:name,
                    description=:description,
                    price=:price,
                    image_url=:image_url,
                    is_available=:is_available
                WHERE
                    item_id=:item_id";

        // Prepare query statement
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->category_id = htmlspecialchars(strip_tags($this->category_id));
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = htmlspecialchars(strip_tags($this->description));
        $this->price = htmlspecialchars(strip_tags($this->price));
        $this->image_url = htmlspecialchars(strip_tags($this->image_url));
        $this->is_available = htmlspecialchars(strip_tags($this->is_available));
        $this->item_id = htmlspecialchars(strip_tags($this->item_id));

        // Bind values
        $stmt->bindParam(":category_id", $this->category_id);
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":price", $this->price);
        $stmt->bindParam(":image_url", $this->image_url);
        $stmt->bindParam(":is_available", $this->is_available);
        $stmt->bindParam(":item_id", $this->item_id);

        // Execute query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Delete menu item
    public function delete() {
        // Query to delete record
        $query = "DELETE FROM " . $this->table_name . " WHERE item_id = ?";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->item_id = htmlspecialchars(strip_tags($this->item_id));

        // Bind id of record to delete
        $stmt->bindParam(1, $this->item_id);

        // Execute query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    public function readByRestaurant($restaurant_id) {
        $query = "SELECT mi.*, mc.name AS category_name FROM " . $this->table_name . " mi 
                  JOIN menu_categories mc ON mi.category_id = mc.category_id 
                  WHERE mc.restaurant_id = ? ORDER BY mi.name";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $restaurant_id);
        $stmt->execute();
        return $stmt;
    }
}
?>