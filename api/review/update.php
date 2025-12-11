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

$data = json_decode(file_get_contents("php://input"), true) ?: [];

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["message" => "Authentication required."]);
    exit;
}

$review_id = isset($data['review_id']) ? intval($data['review_id']) : null;
$rating = isset($data['rating']) ? intval($data['rating']) : null;
$comment = isset($data['comment']) ? trim($data['comment']) : '';

if (!$review_id || !$rating || $rating < 1 || $rating > 5) {
    http_response_code(400);
    echo json_encode(["message" => "Missing or invalid parameters: review_id and rating (1-5) are required."]);
    exit;
}

$review->review_id = $review_id;
$review->user_id = (int)$_SESSION['user_id']; // This is crucial for the ownership check in the model's update method
$review->rating = $rating;
$review->comment = $comment;

// Debug: Log the data being processed
error_log("Update Review - Review ID: $review_id, User ID: {$_SESSION['user_id']}, Rating: $rating");

// The update method in the model should check for both review_id and user_id
if ($review->update()) {
    $rowsAffected = $review->rowCount();
    error_log("Update Review - Rows affected: $rowsAffected");

    // Check if any row was actually updated.
    if ($rowsAffected > 0) {
        http_response_code(200);
        echo json_encode(["message" => "Review updated."]);
    } else {
        http_response_code(403); // Forbidden, as the user might not own the review
        echo json_encode(["message" => "Unable to update review. You may not be the owner."]);
    }
} else {
    http_response_code(403); // Changed from 500 to 403 for ownership issues
    echo json_encode(["message" => "Unable to update review. You may not be the owner."]);
}
