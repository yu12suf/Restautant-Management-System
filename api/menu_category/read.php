<?php
// Turn off all error reporting to prevent errors from breaking JSON output
error_reporting(0);
ini_set('display_errors', 0);

// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Include database and object files
include_once '../../config/database.php';
include_once '../../models/MenuCategory.php';

// Instantiate database and menu_category object
$database = new Database();
$db = $database->getConnection();

// Check if database connection was successful
if(!$db) {
    http_response_code(500);
    echo json_encode(array("message" => "Database connection failed."));
    exit;
}

// Initialize menu_category object
$menu_category = new MenuCategory($db);

$restaurant_id = isset($_GET['restaurant_id']) ? intval($_GET['restaurant_id']) : null;

if ($restaurant_id) {
    $stmt = $db->prepare("SELECT category_id, restaurant_id, name, description FROM menu_categories WHERE restaurant_id = ?");
    $stmt->bindParam(1, $restaurant_id);
} else {
    $stmt = $db->prepare("SELECT category_id, restaurant_id, name, description FROM menu_categories");
}

$stmt->execute();

$result = ["records" => []];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $result["records"][] = $row;
}

http_response_code(200);
echo json_encode($result);
?>