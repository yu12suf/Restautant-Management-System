<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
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
$category_id = isset($data['category_id']) ? intval($data['category_id']) : null;
$name = isset($data['name']) ? trim($data['name']) : null;
$description = isset($data['description']) ? trim($data['description']) : '';

if (!$category_id || !$name) {
    http_response_code(400);
    echo json_encode(["message" => "Missing required parameters: category_id, name"]);
    exit;
}

$stmt = $db->prepare("UPDATE menu_categories SET name = :name, description = :description WHERE category_id = :category_id");
$stmt->bindParam(":name", $name);
$stmt->bindParam(":description", $description);
$stmt->bindParam(":category_id", $category_id);

if ($stmt->execute()) {
    http_response_code(200);
    echo json_encode(["message" => "Category updated."]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Unable to update category."]);
}
?>