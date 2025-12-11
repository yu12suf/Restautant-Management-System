<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/../../../config/taxi_database.php';
require_once __DIR__ . '/../../../models/TaxiBooking.php';
$db = (new TaxiDatabase())->getConnection();
$booking = new TaxiBooking($db);

$user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;
$records = [];
if ($user_id > 0) {
    $stmt = $booking->readByUser($user_id);
} else {
    $stmt = $booking->readAll();
}
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { $records[] = $row; }
http_response_code(200);
echo json_encode(['records' => $records]);