<?php
class User {
    // Database connection and table name
    private $conn;
    private $table_name = "users";

    // Object properties
    public $user_id;
    public $username;
    public $email;
    public $password;
    public $role;
    public $created_at;
    public $updated_at;

    // Constructor with database connection
    public function __construct($db) {
        $this->conn = $db;
    }

    // Register new user
    public function register() {
        // Query to insert record
        $query = "INSERT INTO " . $this->table_name . "
                SET
                    username=:username,
                    email=:email,
                    password=:password,
                    role=:role";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->password = htmlspecialchars(strip_tags($this->password));
        $this->role = htmlspecialchars(strip_tags($this->role));

        // Hash the password
        $password_hash = password_hash($this->password, PASSWORD_BCRYPT);

        // Bind values
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $password_hash);
        $stmt->bindParam(":role", $this->role);

        // Execute query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Login user
    public function login() {
        // Query to check if email exists
        $query = "SELECT user_id, username, email, password, role
                FROM " . $this->table_name . "
                WHERE email = ?
                LIMIT 0,1";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->email = htmlspecialchars(strip_tags($this->email));

        // Bind email value
        $stmt->bindParam(1, $this->email);

        // Execute query
        $stmt->execute();

        // Get number of rows
        $num = $stmt->rowCount();

        // If email exists, check password
        if($num > 0) {
            // Get record details
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // Verify password
            if(password_verify($this->password, $row['password'])) {
                // Set values to object properties
                $this->user_id = $row['user_id'];
                $this->username = $row['username'];
                $this->role = $row['role'];
                return true;
            }
        }

        return false;
    }

    // Check if email exists
    public function emailExists() {
        // Query to check if email exists
        $query = "SELECT user_id, username, password, role
                FROM " . $this->table_name . "
                WHERE email = ?
                LIMIT 0,1";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize
        $this->email = htmlspecialchars(strip_tags($this->email));

        // Bind email value
        $stmt->bindParam(1, $this->email);

        // Execute query
        $stmt->execute();

        // Get number of rows
        $num = $stmt->rowCount();

        // If email exists
        if($num > 0) {
            // Get record details
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // Set values to object properties
            $this->user_id = $row['user_id'];
            $this->username = $row['username'];
            $this->password = $row['password'];
            $this->role = $row['role'];

            return true;
        }

        return false;
    }

    // Get user by ID
    public function getUserById($id) {
        // Query to read single record
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = ? LIMIT 0,1";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Bind ID
        $stmt->bindParam(1, $id);

        // Execute query
        $stmt->execute();

        // Get retrieved row
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if($row) {
            // Set values to object properties
            $this->user_id = $row['user_id'];
            $this->username = $row['username'];
            $this->email = $row['email'];
            $this->role = $row['role'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }

        return false;
    }

    // Update user profile
    public function update() {
        // Query to update record
        $query = "UPDATE " . $this->table_name . "
                SET
                    username = :username,
                    email = :email
                WHERE
                    user_id = :user_id";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->username = htmlspecialchars(strip_tags($this->username));
        $this->email = htmlspecialchars(strip_tags($this->email));
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));

        // Bind values
        $stmt->bindParam(":username", $this->username);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":user_id", $this->user_id);

        // Execute query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Change password
    public function changePassword() {
        // Query to update password
        $query = "UPDATE " . $this->table_name . "
                SET
                    password = :password
                WHERE
                    user_id = :user_id";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->password = htmlspecialchars(strip_tags($this->password));
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));

        // Hash the password
        $password_hash = password_hash($this->password, PASSWORD_BCRYPT);

        // Bind values
        $stmt->bindParam(":password", $password_hash);
        $stmt->bindParam(":user_id", $this->user_id);

        // Execute query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }

    // Update password by email
    public function updatePassword() {
        // Query to update password
        $query = "UPDATE " . $this->table_name . "
                SET
                    password = :password
                WHERE
                    email = :email";

        // Prepare query
        $stmt = $this->conn->prepare($query);

        // Sanitize input
        $this->password = htmlspecialchars(strip_tags($this->password));
        $this->email = htmlspecialchars(strip_tags($this->email));

        // Hash the password
        $password_hash = password_hash($this->password, PASSWORD_BCRYPT);

        // Bind values
        $stmt->bindParam(":password", $password_hash);
        $stmt->bindParam(":email", $this->email);

        // Execute query
        if($stmt->execute()) {
            return true;
        }

        return false;
    }
}
?>