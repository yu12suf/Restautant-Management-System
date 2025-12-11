<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config/database.php';

$database = new Database();
$db = $database->getConnection();

session_start();
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin','manager','staff'])) {
    http_response_code(403);
    echo json_encode(["message" => "Insufficient permissions."]);
    exit;
}

$data = json_decode(file_get_contents("php://input"), true) ?: [];
$restaurant_id = isset($data['restaurant_id']) ? intval($data['restaurant_id']) : null;
$name = isset($data['name']) ? trim($data['name']) : null;
$description = isset($data['description']) ? trim($data['description']) : '';

if (!$restaurant_id || !$name) {
    http_response_code(400);
    echo json_encode(["message" => "Missing required parameters: restaurant_id, name"]);
    exit;
}

$stmt = $db->prepare("INSERT INTO menu_categories (restaurant_id, name, description) VALUES (:restaurant_id, :name, :description)");
$stmt->bindParam(":restaurant_id", $restaurant_id);
$stmt->bindParam(":name", $name);
$stmt->bindParam(":description", $description);

if ($stmt->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Category created.", "category_id" => $db->lastInsertId()]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Unable to create category."]);
}
?>