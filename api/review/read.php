<?php
// Turn off all error reporting to prevent errors from breaking JSON output
error_reporting(0);
ini_set('display_errors', 0);

// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../config/database.php';
include_once '../../models/Review.php';

try {
    $database = new Database();
    $db = $database->getConnection();

    // Check if database connection was successful
    if(!$db) {
        http_response_code(500);
        echo json_encode(array("message" => "Database connection failed."));
        exit;
    }

    $review = new Review($db);

    // Check if restaurant_id is provided
    if (isset($_GET['restaurant_id'])) {
        // Get reviews for specific restaurant
        $restaurant_id = intval($_GET['restaurant_id']);
        $stmt = $review->readByRestaurant($restaurant_id);
    } else {
        // Get all recent reviews (for home page)
        $stmt = $review->read();
    }

    $reviews_arr = ["records" => []];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $reviews_arr["records"][] = [
            "review_id" => $row['review_id'],
            "restaurant_id" => $row['restaurant_id'],
            "user_id" => $row['user_id'],
            "username" => $row['username'],
            "rating" => $row['rating'],
            "comment" => $row['comment'],
            "created_at" => $row['created_at'],
            "restaurant_name" => $row['restaurant_name']
        ];
    }

    http_response_code(200);
    echo json_encode($reviews_arr);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Error retrieving reviews: " . $e->getMessage()]);
}
?>