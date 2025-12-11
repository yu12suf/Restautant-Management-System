<?php
session_start();

// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Check if user is logged in and has appropriate role
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'manager'])) {
    http_response_code(401);
    echo json_encode(array("message" => "Access denied. Admin or manager role required."));
    exit();
}

// Include database and object files
include_once '../../config/database.php';
include_once '../../models/Restaurant.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Prepare restaurant object
$restaurant = new Restaurant($db);

// Get restaurant id
$data = json_decode(file_get_contents("php://input"));

// Set restaurant id to be deleted
$restaurant->restaurant_id = $data->restaurant_id;

// Delete the restaurant
if($restaurant->delete()){
    // Set response code - 200 ok
    http_response_code(200);
    
    // Tell the user
    echo json_encode(array("message" => "Restaurant was deleted."));
}
// If unable to delete the restaurant
else{
    // Set response code - 503 service unavailable
    http_response_code(503);
    
    // Tell the user
    echo json_encode(array("message" => "Unable to delete restaurant."));
}
?>