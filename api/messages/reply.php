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

// Parse JSON body
$body = json_decode(file_get_contents("php://input"), true);
if (!$body || empty($body['message_id']) || empty($body['body'])) {
    http_response_code(400);
    echo json_encode(["message" => "Missing message_id or body."]);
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
$parentId = (int)$body['message_id'];
$replyBody = trim($body['body']);

// Fetch parent message to get sender (recipient of reply)
$sql = "SELECT m.sender_user_id, m.subject, u.email AS sender_email
        FROM messages m JOIN users u ON u.user_id = m.sender_user_id
        WHERE m.message_id = :parentId AND m.recipient_user_id = :userId";
$stmt = $db->prepare($sql);
$stmt->bindParam(':parentId', $parentId, PDO::PARAM_INT);
$stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
$stmt->execute();
$parent = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$parent) {
    http_response_code(404);
    echo json_encode(["message" => "Parent message not found or not addressed to you."]);
    exit;
}

// Insert reply (sender becomes recipient and vice-versa)
// Align with schema: set recipient_type='user' and recipient_email to recipient's email
$insert = "
    INSERT INTO messages (sender_user_id, recipient_type, recipient_email, recipient_user_id, subject, body, created_at)
    VALUES (:sender, 'user', :recipient_email, :recipient, :subject, :body, NOW())
";
$stmt2 = $db->prepare($insert);
$stmt2->bindParam(':sender', $userId, PDO::PARAM_INT);
$stmt2->bindParam(':recipient', $parent['sender_user_id'], PDO::PARAM_INT);
$stmt2->bindParam(':recipient_email', $parent['sender_email'], PDO::PARAM_STR);
$stmt2->bindValue(':subject', "Re: " . $parent['subject']);
$stmt2->bindParam(':body', $replyBody);
$success = $stmt2->execute();

if ($success) {
    http_response_code(201);
    echo json_encode(["message" => "Reply sent."]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed to send reply."]);
}