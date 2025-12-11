<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/../../../config/taxi_database.php';
$db = (new TaxiDatabase())->getConnection();

// Simple stats based on bookings table
$sql = "SELECT status, COUNT(*) as count FROM taxi_bookings GROUP BY status";
$stmt = $db->prepare($sql);
$stmt->execute();
$stats = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $stats[$row['status']] = (int)$row['count'];
}
// total visitors approximated by unique user_id count who booked taxis
$sql2 = "SELECT COUNT(DISTINCT user_id) AS unique_users FROM taxi_bookings";
$stmt2 = $db->prepare($sql2);
$stmt2->execute();
$row2 = $stmt2->fetch(PDO::FETCH_ASSOC);
$stats['unique_users'] = (int)$row2['unique_users'];

http_response_code(200);
echo json_encode(['stats' => $stats]);