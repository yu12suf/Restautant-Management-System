<?php
session_start();

// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Include database and object files
include_once '../../config/database.php';
include_once '../../models/Reservation.php';

// Get database connection
$database = new Database();
$db = $database->getConnection();

// Prepare reservation object
$reservation = new Reservation($db);

// Get posted data
$data = json_decode(file_get_contents("php://input"));

// Authentication: require a logged-in user
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["message" => "Authentication required."]);
    exit;
}

// Make sure data is not empty
if(
    !empty($data->restaurant_id) &&
    !empty($data->reservation_date) &&
    !empty($data->reservation_time) &&
    !empty($data->party_size)
){
    // Set reservation property values
    // Customers can only create reservations for themselves
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer') {
        $reservation->user_id = $_SESSION['user_id'];
    } else {
        $reservation->user_id = isset($data->user_id) ? $data->user_id : $_SESSION['user_id'];
    }
    $reservation->restaurant_id = $data->restaurant_id;
    $reservation->table_id = isset($data->table_id) ? $data->table_id : null;
    $reservation->reservation_date = $data->reservation_date;
    $reservation->reservation_time = $data->reservation_time;
    $reservation->party_size = $data->party_size;
    $reservation->status = isset($data->status) ? $data->status : "pending";
    $reservation->special_request = isset($data->special_request) ? $data->special_request : "";

    // Create the reservation
    if($reservation->create()){
        // Set response code - 201 created
        http_response_code(201);
        
        // Tell the user
        echo json_encode(array(
            "message" => "Reservation was created.",
            "reservation_id" => $reservation->reservation_id
        ));
    }
    // If unable to create the reservation
    else{
        // Set response code - 503 service unavailable
        http_response_code(503);
        
        // Tell the user
        echo json_encode(array("message" => "Unable to create reservation."));
    }
}
// Tell the user data is incomplete
else{
    // Set response code - 400 bad request
    http_response_code(400);
    
    // Tell the user
    echo json_encode(array("message" => "Unable to create reservation. Data is incomplete."));
}
?>