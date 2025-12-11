<?php
// Debug endpoint to check session and review data
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once '../../config/database.php';
include_once '../../models/Review.php';

session_start();

$response = [
    'session' => [
        'user_id' => isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null,
        'role' => isset($_SESSION['role']) ? $_SESSION['role'] : null,
        'session_id' => session_id()
    ],
    'timestamp' => date('Y-m-d H:i:s')
];

// If we have a user_id, also check some review data
if (isset($_SESSION['user_id'])) {
    $database = new Database();
    $db = $database->getConnection();
    $review = new Review($db);

    // Get all reviews for this user
    $query = "SELECT review_id, restaurant_id, user_id, rating, comment, created_at
              FROM reviews
              WHERE user_id = ?
              ORDER BY created_at DESC
              LIMIT 5";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->execute();
    $response['user_reviews'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Get total count
    $countQuery = "SELECT COUNT(*) as total FROM reviews WHERE user_id = ?";
    $countStmt = $db->prepare($countQuery);
    $countStmt->bindParam(1, $_SESSION['user_id'], PDO::PARAM_INT);
    $countStmt->execute();
    $response['total_reviews'] = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];

    // Test a simple update to see if it works
    if (!empty($response['user_reviews'])) {
        $testReview = $response['user_reviews'][0];
        $test_review_id = $testReview['review_id'];
        $test_user_id = $testReview['user_id'];

        $response['test_data'] = [
            'review_id' => $test_review_id,
            'review_user_id' => $test_user_id,
            'session_user_id' => $_SESSION['user_id'],
            'ids_match' => ($test_user_id == $_SESSION['user_id']),
            'types' => [
                'review_user_id_type' => gettype($test_user_id),
                'session_user_id_type' => gettype($_SESSION['user_id']),
                'review_user_id_value' => $test_user_id,
                'session_user_id_value' => $_SESSION['user_id']
            ]
        ];

        // Try a test update to see what happens
        $test_comment = "Test update at " . date('Y-m-d H:i:s');
        $review->review_id = $test_review_id;
        $review->user_id = $_SESSION['user_id'];
        $review->rating = 3; // Default rating
        $review->comment = $test_comment;

        $testResult = $review->update();
        $testRows = $review->rowCount();

        $response['test_update'] = [
            'success' => $testResult,
            'rows_affected' => $testRows,
            'query_executed' => true
        ];
    }
}
