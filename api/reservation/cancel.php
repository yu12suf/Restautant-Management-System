<?php
session_start();

// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Method not allowed. Use POST.']);
    exit;
}

// Authentication: require a logged-in user
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['message' => 'Authentication required.']);
    exit;
}

include_once '../../config/database.php';
include_once '../../models/Reservation.php';

$database = new Database();
$db = $database->getConnection();
$reservation = new Reservation($db);

$input = json_decode(file_get_contents('php://input'), true);
if (!$input || !isset($input['reservation_id'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Missing required field: reservation_id']);
    exit;
}

$reservation->reservation_id = intval($input['reservation_id']);

// Authorization: customers can only cancel their own; staff/manager/admin can cancel any
$current = new Reservation($db);
$current->reservation_id = $reservation->reservation_id;
if ($current->readOne() === false) {
    http_response_code(404);
    echo json_encode(['message' => 'Reservation not found']);
    exit;
}
if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer') {
    if ($current->user_id != $_SESSION['user_id']) {
        http_response_code(403);
        echo json_encode(['message' => 'Forbidden: cannot cancel others\' reservations']);
        exit;
    }
}

if ($reservation->cancel()) {
    http_response_code(200);
    echo json_encode(['message' => 'Reservation cancelled successfully']);
} else {
    http_response_code(500);
    echo json_encode(['message' => 'Unable to cancel reservation']);
}