<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: comment.php');
    exit;
}

include "../backend/db.php";

$dish = isset($_POST['dish_name']) ? trim($_POST['dish_name']) : '';
$comment = isset($_POST['comment_text']) ? trim($_POST['comment_text']) : '';

if ($dish === '' || $comment === '') {
    $_SESSION['comment_success'] = 'Please provide dish name and comment.';
    header('Location: comment.php');
    exit;
}

// ensure table exists
$create = "CREATE TABLE IF NOT EXISTS comments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    dish_name VARCHAR(255) NOT NULL,
    comment_text TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($create);

$stmt = $conn->prepare("INSERT INTO comments (dish_name, comment_text, created_at) VALUES (?, ?, NOW())");
if ($stmt) {
    $stmt->bind_param('ss', $dish, $comment);
    $stmt->execute();
    $stmt->close();
    $_SESSION['comment_success'] = 'Comment submitted.';
} else {
    $_SESSION['comment_success'] = 'Unable to save comment.';
}

header('Location: comment.php');
exit;
