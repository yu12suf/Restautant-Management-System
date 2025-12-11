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
$subject = isset($data['subject']) ? trim($data['subject']) : null;
$body = isset($data['body']) ? trim($data['body']) : null;

if ($messageId <= 0 || ($subject === null && $body === null)) {
    http_response_code(400);
    echo json_encode(["message" => "Provide message_id and at least one of subject or body."]); exit;
}

$userId = (int)$_SESSION['user_id'];

// Ensure the current user is the sender of the message
$check = $db->prepare("SELECT message_id FROM messages WHERE message_id = :id AND sender_user_id = :uid");
$check->bindParam(':id', $messageId, PDO::PARAM_INT);
$check->bindParam(':uid', $userId, PDO::PARAM_INT);
$check->execute();
if (!$check->fetch(PDO::FETCH_ASSOC)) {
    http_response_code(403);
    echo json_encode(["message" => "You can only edit messages you sent."]); exit;
}

// Build update query dynamically
$fields = [];
if ($subject !== null) { $fields['subject'] = $subject; }
if ($body !== null) { $fields['body'] = $body; }

$setClauses = [];
foreach ($fields as $k => $v) { $setClauses[] = "$k = :$k"; }
$sql = "UPDATE messages SET " . implode(', ', $setClauses) . " WHERE message_id = :id";
$stmt = $db->prepare($sql);
foreach ($fields as $k => $v) { $stmt->bindValue(":$k", $v); }
$stmt->bindValue(':id', $messageId, PDO::PARAM_INT);

if ($stmt->execute()) {
    http_response_code(200);
    echo json_encode(["message" => "Message updated."]); 
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed to update message."]); 
}
?>