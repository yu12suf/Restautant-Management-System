<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: access");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Credentials: true");
header("Content-Type: application/json");

// Include database and object files
include_once '../../config/database.php';
include_once '../../models/Restaurant.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Prepare restaurant object
$restaurant = new Restaurant($db);

// Set ID property of restaurant to read
$restaurant->restaurant_id = isset($_GET['id']) ? $_GET['id'] : die();

// Read the details of restaurant
$restaurant->readOne();

if($restaurant->name != null){
    // Create array
    $restaurant_arr = array(
        "restaurant_id" => $restaurant->restaurant_id,
        "name" => $restaurant->name,
        "description" => $restaurant->description,
        "address" => $restaurant->address,
        "phone" => $restaurant->phone,
        "email" => $restaurant->email,
        "opening_hours" => $restaurant->opening_hours,
        "cuisine_type" => $restaurant->cuisine_type,
        "image_url" => $restaurant->image_url,
        "created_at" => $restaurant->created_at,
        "updated_at" => $restaurant->updated_at
    );

    // Set response code - 200 OK
    http_response_code(200);

    // Make it json format
    echo json_encode($restaurant_arr);
}
else{
    // Set response code - 404 Not found
    http_response_code(404);

    // Tell the user restaurant does not exist
    echo json_encode(array("message" => "Restaurant does not exist."));
}
?>