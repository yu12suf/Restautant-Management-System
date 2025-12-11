<?php
session_start();
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["message" => "Unauthorized."]); exit;
}

$db = (new Database())->getConnection();
if (!$db) { http_response_code(500); echo json_encode(["message" => "Database connection failed."]); exit; }

$data = json_decode(file_get_contents('php://input'), true) ?: [];
$messageId = isset($data['message_id']) ? (int)$data['message_id'] : 0;
if ($messageId <= 0) { http_response_code(400); echo json_encode(["message" => "Provide message_id."]); exit; }

$userId = (int)$_SESSION['user_id'];

// Verify sender ownership
$check = $db->prepare("SELECT message_id FROM messages WHERE message_id = :id AND sender_user_id = :uid");
$check->bindParam(':id', $messageId, PDO::PARAM_INT);
$check->bindParam(':uid', $userId, PDO::PARAM_INT);
$check->execute();
if (!$check->fetch(PDO::FETCH_ASSOC)) { http_response_code(403); echo json_encode(["message" => "You can only delete messages you sent."]); exit; }

// Delete message
$stmt = $db->prepare("DELETE FROM messages WHERE message_id = :id");
$stmt->bindParam(':id', $messageId, PDO::PARAM_INT);
if ($stmt->execute()) {
    http_response_code(200);
    echo json_encode(["message" => "Message deleted."]); 
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed to delete message."]); 
}
?>