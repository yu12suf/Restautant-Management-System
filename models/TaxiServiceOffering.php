<?php
class TaxiServiceOffering {
    private $conn;
    private $table_name = "taxi_service_offerings";

    public $offering_id;
    public $name;
    public $description;
    public $vehicle_type;
    public $capacity;
    public $rate_per_km;
    public $is_active;
    public $created_at;
    public $updated_at;

    public function __construct($db) { $this->conn = $db; }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (name, description, vehicle_type, capacity, rate_per_km, is_active) VALUES (:name, :description, :vehicle_type, :capacity, :rate_per_km, :is_active)";
        $stmt = $this->conn->prepare($query);
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = $this->description ? htmlspecialchars(strip_tags($this->description)) : null;
        $this->vehicle_type = htmlspecialchars(strip_tags($this->vehicle_type));
        $this->capacity = htmlspecialchars(strip_tags($this->capacity));
        $this->rate_per_km = htmlspecialchars(strip_tags($this->rate_per_km));
        $this->is_active = $this->is_active ? 1 : 0;
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":vehicle_type", $this->vehicle_type);
        $stmt->bindParam(":capacity", $this->capacity);
        $stmt->bindParam(":rate_per_km", $this->rate_per_km);
        $stmt->bindParam(":is_active", $this->is_active, PDO::PARAM_INT);
        if ($stmt->execute()) { $this->offering_id = $this->conn->lastInsertId(); return true; }
        return false;
    }

    public function read() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE is_active = 1 ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE offering_id = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->offering_id);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->name = $row['name'];
            $this->description = $row['description'];
            $this->vehicle_type = $row['vehicle_type'];
            $this->capacity = $row['capacity'];
            $this->rate_per_km = $row['rate_per_km'];
            $this->is_active = $row['is_active'];
            $this->created_at = $row['created_at'];
            $this->updated_at = $row['updated_at'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET name=:name, description=:description, vehicle_type=:vehicle_type, capacity=:capacity, rate_per_km=:rate_per_km, is_active=:is_active WHERE offering_id=:offering_id";
        $stmt = $this->conn->prepare($query);
        $this->name = htmlspecialchars(strip_tags($this->name));
        $this->description = $this->description ? htmlspecialchars(strip_tags($this->description)) : null;
        $this->vehicle_type = htmlspecialchars(strip_tags($this->vehicle_type));
        $this->capacity = htmlspecialchars(strip_tags($this->capacity));
        $this->rate_per_km = htmlspecialchars(strip_tags($this->rate_per_km));
        $this->is_active = $this->is_active ? 1 : 0;
        $stmt->bindParam(":name", $this->name);
        $stmt->bindParam(":description", $this->description);
        $stmt->bindParam(":vehicle_type", $this->vehicle_type);
        $stmt->bindParam(":capacity", $this->capacity);
        $stmt->bindParam(":rate_per_km", $this->rate_per_km);
        $stmt->bindParam(":is_active", $this->is_active, PDO::PARAM_INT);
        $stmt->bindParam(":offering_id", $this->offering_id);
        return $stmt->execute();
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE offering_id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->offering_id);
        return $stmt->execute();
    }
}
?>