<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/../../../config/taxi_database.php';
require_once __DIR__ . '/../../../models/TaxiServiceOffering.php';
$db = (new TaxiDatabase())->getConnection();
$offering = new TaxiServiceOffering($db);
$stmt = $offering->readAll();
$records = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) { $records[] = $row; }
http_response_code(200);
echo json_encode(['records' => $records]);