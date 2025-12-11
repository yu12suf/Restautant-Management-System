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
include_once '../../models/Restaurant.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Prepare restaurant object
$restaurant = new Restaurant($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Make sure data is not empty
if(
    !empty($data->name) &&
    !empty($data->address)
){
    // Set restaurant property values
    $restaurant->name = $data->name;
    $restaurant->description = $data->description;
    $restaurant->address = $data->address;
    $restaurant->phone = $data->phone;
    $restaurant->email = $data->email;
    $restaurant->opening_hours = $data->opening_hours;
    $restaurant->cuisine_type = $data->cuisine_type;
    $restaurant->image_url = $data->image_url;

    // Create the restaurant
    if($restaurant->create()){
        // Set response code - 201 created
        http_response_code(201);
        
        // Tell the user
        echo json_encode(array(
            "message" => "Restaurant was created.",
            "restaurant_id" => $restaurant->restaurant_id
        ));
    }
    // If unable to create the restaurant
    else{
        // Set response code - 503 service unavailable
        http_response_code(503);
        
        // Tell the user
        echo json_encode(array("message" => "Unable to create restaurant."));
    }
}
// Tell the user data is incomplete
else{
    // Set response code - 400 bad request
    http_response_code(400);
    
    // Tell the user
    echo json_encode(array("message" => "Unable to create restaurant. Data is incomplete."));
}
?>