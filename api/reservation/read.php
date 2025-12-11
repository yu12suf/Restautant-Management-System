<?php
session_start();

// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, OPTIONS");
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

$records = [];

if (isset($_GET['reservation_id'])) {
    // Require authentication for reading a specific reservation
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['message' => 'Authentication required.']);
        exit;
    }
    $reservation->reservation_id = intval($_GET['reservation_id']);
    if ($reservation->readOne()) {
        $records[] = [
            'reservation_id' => $reservation->reservation_id,
            'user_id' => $reservation->user_id,
            'restaurant_id' => $reservation->restaurant_id,
            'table_id' => $reservation->table_id,
            'reservation_date' => $reservation->reservation_date,
            'reservation_time' => $reservation->reservation_time,
            'party_size' => $reservation->party_size,
            'status' => $reservation->status,
            'special_request' => $reservation->special_request,
            'created_at' => $reservation->created_at,
            'updated_at' => $reservation->updated_at
        ];
    }
} elseif (isset($_GET['user_id'])) {
    // Customers can only view their own booking history
    if (!isset($_SESSION['user_id'])) {
        http_response_code(401);
        echo json_encode(['message' => 'Authentication required.']);
        exit;
    }
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer' && intval($_GET['user_id']) !== intval($_SESSION['user_id'])) {
        http_response_code(403);
        echo json_encode(['message' => 'Forbidden: cannot view other users\' reservations']);
        exit;
    }
    $stmt = $reservation->readByUser(intval($_GET['user_id']));
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $records[] = $row;
    }
} elseif (isset($_GET['restaurant_id'])) {
    // Restaurant owners/managers/staff can view by restaurant; allow public if needed
    // If authenticated and role is customer, block viewing entire restaurant history
    if (isset($_SESSION['role']) && $_SESSION['role'] === 'customer') {
        http_response_code(403);
        echo json_encode(['message' => 'Forbidden: insufficient role']);
        exit;
    }
    $stmt = $reservation->readByRestaurant(intval($_GET['restaurant_id']));
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $records[] = $row;
    }
} else {
    // If authenticated admin/manager/staff, allow listing all
    if (isset($_SESSION['user_id']) && isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin','manager','staff'])) {
        $stmt = $reservation->readAll();
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $records[] = $row;
        }
    } else {
        http_response_code(400);
        echo json_encode(['message' => 'Provide reservation_id, user_id, or restaurant_id']);
        exit;
    }
}

if (count($records) > 0) {
    http_response_code(200);
    echo json_encode(['records' => $records]);
} else {
    http_response_code(404);
    echo json_encode(['message' => 'No reservations found']);
}