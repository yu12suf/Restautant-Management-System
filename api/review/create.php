<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config/database.php';
include_once '../../models/Review.php';

$database = new Database();
$db = $database->getConnection();
$review = new Review($db);

session_start();

// Allow form-data or JSON
$data = $_POST;
if (empty($data)) {
    $data = json_decode(file_get_contents("php://input"), true) ?: [];
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["message" => "Authentication required."]);
    exit;
}

$rating = isset($data['rating']) ? intval($data['rating']) : null;
$restaurant_id = isset($data['restaurant_id']) ? intval($data['restaurant_id']) : null;
$comment = isset($data['comment']) ? trim($data['comment']) : '';

if (!$restaurant_id || !$rating || $rating < 1 || $rating > 5) {
    http_response_code(400);
    echo json_encode(["message" => "Missing or invalid parameters: restaurant_id and rating 1-5 are required."]);
    exit;
}

$review->restaurant_id = $restaurant_id;
$review->user_id = $_SESSION['user_id'];
$review->rating = $rating;
$review->comment = $comment;

try {
    // Create review record
    if ($review->create()) {
        // Do not persist average_rating here to avoid schema dependency.
        // Restaurants API computes average ratings on the fly.
        http_response_code(201);
        echo json_encode(["message" => "Review created."]);
    } else {
        http_response_code(500);
        echo json_encode(["message" => "Unable to create review."]);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Error creating review: " . $e->getMessage()]);
}
?>