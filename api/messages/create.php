<?php
// Headers
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if (session_status() === PHP_SESSION_NONE) { session_start(); }
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(["message" => "Not authenticated."]); exit;
}

require_once __DIR__ . '/../../config/database.php';
$db = (new Database())->getConnection();
if (!$db) { http_response_code(500); echo json_encode(["message" => "Database connection failed."]); exit; }

// Ensure messages table exists
$db->exec("CREATE TABLE IF NOT EXISTS messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    sender_user_id INT NOT NULL,
    recipient_type ENUM('restaurant','user') NOT NULL,
    recipient_email VARCHAR(100) NOT NULL,
    recipient_user_id INT NULL,
    recipient_restaurant_id INT NULL,
    subject VARCHAR(255) NOT NULL,
    body TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (recipient_email),
    FOREIGN KEY (sender_user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (recipient_user_id) REFERENCES users(user_id) ON DELETE SET NULL,
    FOREIGN KEY (recipient_restaurant_id) REFERENCES restaurants(restaurant_id) ON DELETE SET NULL
) ENGINE=InnoDB");

// Parse JSON body
$data = json_decode(file_get_contents('php://input'), true) ?: [];
$recipient = isset($data['recipient']) ? trim($data['recipient']) : '';
$subject   = isset($data['subject']) ? trim($data['subject']) : '';
$body      = isset($data['message']) ? trim($data['message']) : '';

if ($recipient === '' || $subject === '') {
    http_response_code(400);
    echo json_encode(["message" => "Missing required fields: recipient, subject"]); exit;
}

// Determine recipient type and id
$recipientType = null; $recipientUserId = null; $recipientRestaurantId = null;

// Try user
$stmtU = $db->prepare("SELECT user_id FROM users WHERE LOWER(email) = LOWER(:email) LIMIT 1");
$stmtU->bindParam(':email', $recipient);
$stmtU->execute();
$u = $stmtU->fetch(PDO::FETCH_ASSOC);
if ($u) { $recipientType = 'user'; $recipientUserId = (int)$u['user_id']; }

// Try restaurant if not user
if ($recipientType === null) {
    $stmtR = $db->prepare("SELECT restaurant_id FROM restaurants WHERE LOWER(email) = LOWER(:email) LIMIT 1");
    $stmtR->bindParam(':email', $recipient);
    $stmtR->execute();
    $r = $stmtR->fetch(PDO::FETCH_ASSOC);
    if ($r) { $recipientType = 'restaurant'; $recipientRestaurantId = (int)$r['restaurant_id']; }
}

if ($recipientType === null) {
    http_response_code(400);
    echo json_encode(["message" => "Recipient email not found in users or restaurants."]); exit;
}

// Insert message
$insert = $db->prepare("INSERT INTO messages (sender_user_id, recipient_type, recipient_email, recipient_user_id, recipient_restaurant_id, subject, body)
                        VALUES (:sender, :rtype, :email, :ruid, :rrid, :subject, :body)");
$insert->bindValue(':sender', (int)$_SESSION['user_id'], PDO::PARAM_INT);
$insert->bindValue(':rtype', $recipientType, PDO::PARAM_STR);
$insert->bindValue(':email', $recipient, PDO::PARAM_STR);
$insert->bindValue(':ruid', $recipientUserId, $recipientUserId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
$insert->bindValue(':rrid', $recipientRestaurantId, $recipientRestaurantId === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
$insert->bindValue(':subject', $subject, PDO::PARAM_STR);
$insert->bindValue(':body', $body, PDO::PARAM_STR);

if ($insert->execute()) {
    http_response_code(201);
    echo json_encode(["message" => "Message sent.", "message_id" => $db->lastInsertId()]);
} else {
    http_response_code(500);
    echo json_encode(["message" => "Failed to send message."]);
}
?>