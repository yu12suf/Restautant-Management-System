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

$currentUserId = (int)$_SESSION['user_id'];

// Accept peer via user_id or email
$peerId = null; $peerEmail = null;
if (isset($_GET['peer_id'])) { $peerId = (int)$_GET['peer_id']; }
if (isset($_GET['peer_email'])) { $peerEmail = trim($_GET['peer_email']); }

if ($peerId === null && $peerEmail === null) {
    http_response_code(400);
    echo json_encode(["message" => "Provide peer_id or peer_email."]); exit;
}

if ($peerId === null && $peerEmail !== null) {
    $stmt = $db->prepare("SELECT user_id FROM users WHERE LOWER(email)=LOWER(:email) LIMIT 1");
    $stmt->bindParam(':email', $peerEmail);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$row) { http_response_code(404); echo json_encode(["message" => "Peer user not found."]); exit; }
    $peerId = (int)$row['user_id'];
}

// Fetch conversation messages between current user and peer user
$sql = "
    SELECT m.message_id,
           m.sender_user_id,
           m.recipient_user_id,
           m.subject,
           m.body,
           m.created_at,
           su.username AS sender_name,
           ru.username AS recipient_name
    FROM messages m
      JOIN users su ON su.user_id = m.sender_user_id
      LEFT JOIN users ru ON ru.user_id = m.recipient_user_id
    WHERE (m.sender_user_id = :me AND m.recipient_user_id = :peer)
       OR (m.sender_user_id = :peer AND m.recipient_user_id = :me)
    ORDER BY m.created_at ASC, m.message_id ASC
";
$stmt = $db->prepare($sql);
$stmt->bindParam(':me', $currentUserId, PDO::PARAM_INT);
$stmt->bindParam(':peer', $peerId, PDO::PARAM_INT);
$stmt->execute();

$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
http_response_code(200);
echo json_encode(["messages" => $messages, "peer_id" => $peerId]);
?>