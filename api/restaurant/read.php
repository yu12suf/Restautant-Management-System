<?php
// Turn off all error reporting to prevent errors from breaking JSON output
error_reporting(0);
ini_set('display_errors', 0);

// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// Include database and object files
include_once '../../config/database.php';
include_once '../../models/Restaurant.php';

// Instantiate database and restaurant object
$database = new Database();
$db = $database->getConnection();

// Check if database connection was successful
if (!$db) {
    http_response_code(500);
    echo json_encode(array("message" => "Database connection failed."));
    exit;
}

// Initialize restaurant object
$restaurant = new Restaurant($db);

// Initialize restaurant object
try {
    // Query restaurants
    $stmt = $restaurant->read();
    $num = $stmt->rowCount();

    // Check if more than 0 record found
    if ($num > 0) {
        // Restaurants array
        $restaurants_arr = array();
        $restaurants_arr["records"] = array();

        // Retrieve table contents
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Extract row
            extract($row);

            $restaurant_item = array(
                "restaurant_id" => $restaurant_id,
                "name" => $name,
                "description" => $description,
                "address" => $address,
                "phone" => $phone,
                "email" => $email,
                "opening_hours" => $opening_hours,
                "cuisine_type" => $cuisine_type,
                "image_url" => $image_url,
                "average_rating" => $average_rating
            );

            array_push($restaurants_arr["records"], $restaurant_item);
        }

        // Set response code - 200 OK
        http_response_code(200);

        // Show restaurants data in json format
        echo json_encode($restaurants_arr);
        exit;
    } else {
        // Set response code - 404 Not found
        http_response_code(404);

        // Tell the user no restaurants found
        echo json_encode(array("message" => "No restaurants found."));
        exit;
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(array("message" => "Error retrieving restaurants."));
    exit;
}
