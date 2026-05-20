<?php
// save_reply.php
// Accepts JSON { comment_id, reply_text } and inserts into replies table.
header('Content-Type: application/json; charset=utf-8');
session_start();

// include DB
include __DIR__ . '/../backend/db.php';

// create replies table if not exists
$create_replies_sql = "CREATE TABLE IF NOT EXISTS replies (
    id INT AUTO_INCREMENT PRIMARY KEY,
    comment_id INT NOT NULL,
    reply_text TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX (comment_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($create_replies_sql);

$data = json_decode(file_get_contents('php://input'), true);
if (!is_array($data)) {
    echo json_encode(['success' => false, 'error' => 'Invalid payload']);
    exit;
}

$comment_id = isset($data['comment_id']) ? (int)$data['comment_id'] : 0;
$reply_text = isset($data['reply_text']) ? trim($data['reply_text']) : '';

if ($comment_id <= 0 || $reply_text === '') {
    echo json_encode(['success' => false, 'error' => 'Missing fields']);
    exit;
}

$stmt = $conn->prepare('INSERT INTO replies (comment_id, reply_text) VALUES (?, ?)');
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'Prepare failed']);
    exit;
}
$stmt->bind_param('is', $comment_id, $reply_text);
if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'error' => 'Execute failed']);
    exit;
}
$reply_id = $stmt->insert_id;
$stmt->close();

$row = $conn->query("SELECT id, reply_text, created_at FROM replies WHERE id = " . (int)$reply_id)->fetch_assoc();

echo json_encode(['success' => true, 'reply' => $row]);
exit;
?>
