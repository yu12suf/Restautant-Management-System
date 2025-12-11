<?php
class TaxiBooking {
    private $conn;
    private $table_name = "taxi_bookings";

    public $booking_id;
    public $user_id;
    public $pickup_location;
    public $destination;
    public $pickup_time;
    public $passengers;
    public $status;
    public $estimated_cost;
    public $assigned_driver_id;
    public $assigned_vehicle_id;
    public $created_at;
    public $updated_at;

    public function __construct($db) { $this->conn = $db; }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " (user_id, pickup_location, destination, pickup_time, passengers, status, estimated_cost, assigned_driver_id, assigned_vehicle_id) VALUES (:user_id, :pickup_location, :destination, :pickup_time, :passengers, :status, :estimated_cost, :assigned_driver_id, :assigned_vehicle_id)";
        $stmt = $this->conn->prepare($query);
        $this->user_id = htmlspecialchars(strip_tags($this->user_id));
        $this->pickup_location = htmlspecialchars(strip_tags($this->pickup_location));
        $this->destination = htmlspecialchars(strip_tags($this->destination));
        $this->pickup_time = htmlspecialchars(strip_tags($this->pickup_time));
        $this->passengers = htmlspecialchars(strip_tags($this->passengers));
        $this->status = $this->status ? htmlspecialchars(strip_tags($this->status)) : 'pending';
        $this->estimated_cost = $this->estimated_cost ? htmlspecialchars(strip_tags($this->estimated_cost)) : 0.00;
        $stmt->bindParam(":user_id", $this->user_id);
        $stmt->bindParam(":pickup_location", $this->pickup_location);
        $stmt->bindParam(":destination", $this->destination);
        $stmt->bindParam(":pickup_time", $this->pickup_time);
        $stmt->bindParam(":passengers", $this->passengers);
        $stmt->bindParam(":status", $this->status);
        $stmt->bindParam(":estimated_cost", $this->estimated_cost);
        $stmt->bindValue(":assigned_driver_id", null, PDO::PARAM_NULL);
        $stmt->bindValue(":assigned_vehicle_id", null, PDO::PARAM_NULL);
        if ($stmt->execute()) { $this->booking_id = $this->conn->lastInsertId(); return true; }
        return false;
    }

    public function readByUser($user_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = ? ORDER BY pickup_time DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $user_id);
        $stmt->execute();
        return $stmt;
    }

    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function cancel() {
        $query = "UPDATE " . $this->table_name . " SET status='cancelled' WHERE booking_id = :booking_id";
        $stmt = $this->conn->prepare($query);
        $this->booking_id = htmlspecialchars(strip_tags($this->booking_id));
        $stmt->bindParam(":booking_id", $this->booking_id);
        return $stmt->execute();
    }
}
?>