<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

require_once __DIR__ . '/../../../config/taxi_database.php';
require_once __DIR__ . '/../../../models/TaxiBooking.php';

$db = (new TaxiDatabase())->getConnection();
$booking = new TaxiBooking($db);

// Support JSON and form-data
$input = file_get_contents('php://input');
$data = json_decode($input, true);
if (!$data || !is_array($data)) {
    // Fallback to form-data
    $data = $_POST;
}

$required = ['user_id','pickup_location','destination','pickup_time'];
foreach ($required as $key) {
    if (!isset($data[$key]) || $data[$key] === '') {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Missing required parameter: ' . $key]);
        exit;
    }
}

$booking->user_id = (int)$data['user_id'];
$booking->pickup_location = $data['pickup_location'];
$booking->destination = $data['destination'];
$booking->pickup_time = $data['pickup_time'];
$booking->passengers = isset($data['passengers']) ? (int)$data['passengers'] : 1;
$booking->status = 'pending';
// Simple estimate: base 5 + rate 2.0/km (placeholder). In reality, compute with distance.
$km_estimate = 5; // placeholder
$rate = 2.0;
$booking->estimated_cost = $km_estimate * $rate;

if ($booking->create()) {
    http_response_code(201);
    echo json_encode([
        'success' => true,
        'message' => 'Taxi booking created.',
        'booking' => [
            'booking_id' => (int)$booking->booking_id,
            'status' => $booking->status,
            'estimated_cost' => (float)$booking->estimated_cost,
        ]
    ]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Failed to create booking']);
}