<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET");

require_once __DIR__ . '/../../../config/taxi_database.php';
require_once __DIR__ . '/../../../models/TaxiServiceOffering.php';

$db = (new TaxiDatabase())->getConnection();
$offering = new TaxiServiceOffering($db);

$stmt = $offering->read();
$records = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $records[] = [
        'offering_id' => (int)$row['offering_id'],
        'name' => $row['name'],
        'description' => $row['description'],
        'type' => $row['vehicle_type'],
        'capacity' => (int)$row['capacity'],
        'rate_per_km' => (float)$row['rate_per_km']
    ];
}

if (count($records) > 0) {
    http_response_code(200);
    echo json_encode(['records' => $records]);
} else {
    http_response_code(200);
    echo json_encode(['records' => []]);
}