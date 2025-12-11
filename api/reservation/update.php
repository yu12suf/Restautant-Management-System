<?php
session_start();

// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['message' => 'Method not allowed. Use PUT.']);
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
$reservation->table_id = isset($input['table_id']) ? intval($input['table_id']) : null;
$reservation->reservation_date = isset($input['reservation_date']) ? $input['reservation_date'] : null;
$reservation->reservation_time = isset($input['reservation_time']) ? $input['reservation_time'] : null;
$reservation->party_size = isset($input['party_size']) ? intval($input['party_size']) : null;
$reservation->status = isset($input['status']) ? $input['status'] : null;
$reservation->special_request = isset($input['special_request']) ? $input['special_request'] : null;

// Authorization: customers can only update their own reservations; staff/manager/admin can update any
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
        echo json_encode(['message' => 'Forbidden: cannot modify others\' reservations']);
        exit;
    }
} else {
    // Require elevated roles
    if (!in_array($_SESSION['role'] ?? '', ['admin','manager','staff'])) {
        http_response_code(403);
        echo json_encode(['message' => 'Forbidden: insufficient role']);
        exit;
    }
}

if ($reservation->update()) {
    http_response_code(200);
    echo json_encode(['message' => 'Reservation updated successfully']);
} else {
    http_response_code(500);
    echo json_encode(['message' => 'Unable to update reservation']);
}