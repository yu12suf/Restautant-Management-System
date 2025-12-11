<?php
session_start();

// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Check if user is logged in and has appropriate role
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['admin', 'manager', 'staff'])) {
    http_response_code(401);
    echo json_encode(array("message" => "Access denied. Admin, manager, or staff role required."));
    exit();
}

// Include database and object files
include_once '../../config/database.php';
include_once '../../models/MenuItem.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Prepare menu item object
$menu_item = new MenuItem($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Make sure data is not empty
if(
    !empty($data->category_id) &&
    !empty($data->name) &&
    !empty($data->price)
){
    // Set menu item property values
    $menu_item->category_id = $data->category_id;
    $menu_item->name = $data->name;
    $menu_item->description = $data->description;
    $menu_item->price = $data->price;
    $menu_item->image_url = $data->image_url;
    $menu_item->is_available = isset($data->is_available) ? $data->is_available : 1;

    // Create the menu item
    if($menu_item->create()){
        // Set response code - 201 created
        http_response_code(201);
        
        // Tell the user
        echo json_encode(array(
            "message" => "Menu item was created.",
            "item_id" => $menu_item->item_id
        ));
    }
    // If unable to create the menu item
    else{
        // Set response code - 503 service unavailable
        http_response_code(503);
        
        // Tell the user
        echo json_encode(array("message" => "Unable to create menu item."));
    }
}
// Tell the user data is incomplete
else{
    // Set response code - 400 bad request
    http_response_code(400);
    
    // Tell the user
    echo json_encode(array("message" => "Unable to create menu item. Data is incomplete."));
}
?>