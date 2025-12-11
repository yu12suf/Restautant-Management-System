<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
require_once __DIR__ . '/../../../config/taxi_database.php';
require_once __DIR__ . '/../../../models/TaxiServiceOffering.php';
$db = (new TaxiDatabase())->getConnection();
$offering = new TaxiServiceOffering($db);
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) { $data = $_POST; }
$required = ['name','vehicle_type','capacity','rate_per_km'];
foreach ($required as $key) {
    if (!isset($data[$key]) || $data[$key] === '') {
        http_response_code(400);
        echo json_encode(['message' => 'Missing required parameter: ' . $key]);
        exit;
    }
}
$offering->name = $data['name'];
$offering->description = isset($data['description']) ? $data['description'] : null;
$offering->vehicle_type = $data['vehicle_type'];
$offering->capacity = (int)$data['capacity'];
$offering->rate_per_km = (float)$data['rate_per_km'];
$offering->is_active = isset($data['is_active']) ? (int)$data['is_active'] : 1;
if ($offering->create()) {
    http_response_code(201);
    echo json_encode(['message' => 'Service offering created', 'offering_id' => (int)$offering->offering_id]);
} else {
    http_response_code(500);
    echo json_encode(['message' => 'Failed to create offering']);
}