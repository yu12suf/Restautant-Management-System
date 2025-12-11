<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../../config/database.php';
include_once '../../models/Review.php';

$database = new Database();
$db = $database->getConnection();
$review = new Review($db);

session_start();

$data = json_decode(file_get_contents("php://input"), true) ?: [];
$review_id = isset($data['review_id']) ? intval($data['review_id']) : null;

if (!$review_id) {
    http_response_code(400);
    echo json_encode(["message" => "Missing required parameter: review_id"]);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["message" => "Authentication required."]);
    exit;
}

$review->review_id = $review_id;
$review->user_id = (int)$_SESSION['user_id']; // For ownership check

// Determine if admin/manager for override
$is_admin = (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'manager'])) ? 1 : 0;

// Debug: Log the data being processed
error_log("Delete Review - Review ID: $review_id, User ID: {$_SESSION['user_id']}, Is Admin: $is_admin");

// The delete method in the model will handle the logic
if ($review->delete($is_admin)) {
    $rowsAffected = $review->rowCount();
    error_log("Delete Review - Rows affected: $rowsAffected");

    if ($rowsAffected > 0) {
        http_response_code(200);
        echo json_encode(["message" => "Review deleted."]);
    } else {
        http_response_code(403); // Forbidden, as the user might not own the review
        echo json_encode(["message" => "Unable to delete review. You may not be the owner or it may not exist."]);
    }
} else {
    http_response_code(403); // Changed from 500 to 403 for ownership issues
    echo json_encode(["message" => "Unable to delete review. You may not be the owner or it may not exist."]);
}
