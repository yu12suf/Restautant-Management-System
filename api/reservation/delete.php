<?php
session_start();

// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include_once '../../config/database.php';
include_once '../../models/Reservation.php';

$database = new Database();
$db = $database->getConnection();
$reservation = new Reservation($db);

// Authorization: only admin or manager can hard-delete reservations
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['admin','manager'])) {
    http_response_code(401);
    echo json_encode(['message' => 'Access denied. Admin or manager role required.']);
    exit;
}

// Accept reservation_id via query or JSON body
$reservation_id = null;
if (isset($_GET['reservation_id'])) {
    $reservation_id = intval($_GET['reservation_id']);
} else {
    $input = json_decode(file_get_contents('php://input'), true);
    if ($input && isset($input['reservation_id'])) {
        $reservation_id = intval($input['reservation_id']);
    }
}

if (!$reservation_id) {
    http_response_code(400);
    echo json_encode(['message' => 'Missing required field: reservation_id']);
    exit;
}

$reservation->reservation_id = $reservation_id;

if ($reservation->delete()) {
    http_response_code(200);
    echo json_encode(['message' => 'Reservation deleted successfully']);
} else {
    http_response_code(500);
    echo json_encode(['message' => 'Unable to delete reservation']);
}