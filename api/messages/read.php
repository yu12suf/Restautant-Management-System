<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/../../config/database.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized."]);
    exit;
}

$database = new Database();
$db = $database->getConnection();
if (!$db) {
    http_response_code(500);
    echo json_encode(["message" => "Database connection failed."]);
    exit;
}

$userId = (int)$_SESSION['user_id'];

// Fetch messages sent TO this user (and include sender info)
$sql = "
    SELECT m.message_id,
           m.sender_user_id,
           m.subject,
           m.body,
           m.created_at,
           u.username AS sender_name,
           u.email AS sender_email
    FROM messages m
    JOIN users u ON u.user_id = m.sender_user_id
    WHERE m.recipient_user_id = :userId
    ORDER BY m.created_at DESC
";
$stmt = $db->prepare($sql);
$stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
$stmt->execute();

$messages = [];
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $messages[] = $row;
}

http_response_code(200);
echo json_encode(["messages" => $messages]);