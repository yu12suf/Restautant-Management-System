<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }
require_once __DIR__ . '/../../../config/taxi_database.php';
require_once __DIR__ . '/../../../models/TaxiServiceOffering.php';
$db = (new TaxiDatabase())->getConnection();
$offering = new TaxiServiceOffering($db);
parse_str(file_get_contents('php://input'), $data);
if (!isset($data['offering_id'])) { http_response_code(400); echo json_encode(['message' => 'Missing offering_id']); exit; }
$offering->offering_id = (int)$data['offering_id'];
if ($offering->delete()) { http_response_code(200); echo json_encode(['message' => 'Service offering deleted']); }
else { http_response_code(500); echo json_encode(['message' => 'Failed to delete offering']); }