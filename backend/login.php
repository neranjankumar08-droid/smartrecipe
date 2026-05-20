<?php
session_start();
include 'db.php';

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$pass  = isset($_POST['password']) ? trim($_POST['password']) : '';

$stmt = $conn->prepare("SELECT id, email, password FROM users WHERE email = ? AND password = ? LIMIT 1");
if ($stmt) {
	$stmt->bind_param('ss', $email, $pass);
	$stmt->execute();
	$res = $stmt->get_result();
	if ($res && $res->num_rows > 0) {
		$u = $res->fetch_assoc();
		// Set session variables for the logged-in user
		$_SESSION['user'] = $u['email'];
		$_SESSION['user_id'] = $u['id'];
		// Ensure is_admin is not carried over from previous sessions
		$_SESSION['is_admin'] = false;
		header("Location: ../frontend/home.php");
		exit;
	}
}

// fallback error
echo "Invalid Login";
?>