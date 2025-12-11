<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
require_once __DIR__ . '/../../../config/taxi_database.php';
require_once __DIR__ . '/../../../models/TaxiServiceOffering.php';
$db = (new TaxiDatabase())->getConnection();
$offering = new TaxiServiceOffering($db);
$data = json_decode(file_get_contents('php://input'), true);
if (!$data) { parse_str(file_get_contents('php://input'), $data); }
if (!isset($data['offering_id'])) { http_response_code(400); echo json_encode(['message' => 'Missing offering_id']); exit; }
$offering->offering_id = (int)$data['offering_id'];
$offering->name = isset($data['name']) ? $data['name'] : null;
$offering->description = isset($data['description']) ? $data['description'] : null;
$offering->vehicle_type = isset($data['vehicle_type']) ? $data['vehicle_type'] : null;
$offering->capacity = isset($data['capacity']) ? (int)$data['capacity'] : null;
$offering->rate_per_km = isset($data['rate_per_km']) ? (float)$data['rate_per_km'] : null;
$offering->is_active = isset($data['is_active']) ? (int)$data['is_active'] : 1;
if ($offering->update()) { http_response_code(200); echo json_encode(['message' => 'Service offering updated']); }
else { http_response_code(500); echo json_encode(['message' => 'Failed to update offering']); }