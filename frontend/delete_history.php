<?php
session_start();
include '../backend/db.php';

// Get user_id from session
if (!isset($_SESSION['user_id'])) {
    echo "login";
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// Check if history_id is provided
if (!isset($_POST['history_id'])) {
    echo "error";
    exit;
}

$history_id = (int)$_POST['history_id'];

// Debug logging
error_log("Delete request: user_id=$user_id, history_id=$history_id");

// Delete the history record (make sure it belongs to the logged-in user)
$stmt = mysqli_prepare($conn, 'DELETE FROM history WHERE id = ? AND user_id = ? LIMIT 1');
if (!$stmt) {
    error_log('Prepare failed: ' . mysqli_error($conn));
    echo 'error';
    exit;
}

mysqli_stmt_bind_param($stmt, 'ii', $history_id, $user_id);
mysqli_stmt_execute($stmt);
$affected = mysqli_stmt_affected_rows($stmt);
error_log("Rows affected: $affected");

mysqli_stmt_close($stmt);

if ($affected > 0) {
    echo "deleted";
} else {
    // Try to verify the record exists
    $checkQuery = mysqli_query($conn, "SELECT id FROM history WHERE id = $history_id AND user_id = $user_id");
    if (mysqli_num_rows($checkQuery) === 0) {
        error_log("Record not found for deletion");
    }
    echo "error";
}
?>
