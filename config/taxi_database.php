<?php
class TaxiDatabase {
    private $host = "localhost";
    private $port = "3307";
    private $db_name = "taxi_management";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            http_response_code(500);
            echo json_encode(["message" => "Taxi DB connection error: " . $exception->getMessage()]);
            exit;
        }
        return $this->conn;
    }
}
?>