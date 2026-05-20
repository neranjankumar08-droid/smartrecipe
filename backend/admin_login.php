<?php
session_start();
include "db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_email = trim($_POST['admin_email']);
    $admin_password = trim($_POST['admin_password']);

    // Check whether users table has `is_admin` column to avoid SQL errors
    $hasAdminCol = false;
    $colChk = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'is_admin'");
    if ($colChk && mysqli_num_rows($colChk) > 0) {
        $hasAdminCol = true;
    }

    // Build query depending on whether is_admin exists
    if ($hasAdminCol) {
        $query = "SELECT id, email, password, is_admin FROM users WHERE email = ? LIMIT 1";
    } else {
        $query = "SELECT id, email, password FROM users WHERE email = ? LIMIT 1";
    }

    $stmt = $conn->prepare($query);
    if (!$stmt) {
        // Fallback: avoid fatal error, redirect with message
        $_SESSION['admin_error'] = 'Server error';
        header("Location: ../frontend/index.php?tab=admin&error=server_error");
        exit();
    }

    $stmt->bind_param("s", $admin_email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        // If the column exists, ensure the user is an admin
        if ($hasAdminCol && empty($user['is_admin'])) {
            // User exists but is not an admin
            $_SESSION['admin_error'] = 'Not authorized as admin';
            header("Location: ../frontend/index.php?tab=admin&error=not_authorized");
            exit();
        }

        // Verify password (plain text comparison since DB stores plain text)
        if ($admin_password === $user['password']) {
            // Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user'] = $user['email'];
            $_SESSION['is_admin'] = true;

            // Redirect to admin page
            header("Location: ../frontend/admin.php");
            exit();
        } else {
            // Invalid password
            $_SESSION['admin_error'] = 'Invalid password';
            header("Location: ../frontend/index.php?tab=admin&error=invalid_credentials");
            exit();
        }
    } else {
        // User not found
        $_SESSION['admin_error'] = 'Admin email not found';
        header("Location: ../frontend/index.php?tab=admin&error=admin_not_found");
        exit();
    }

    $stmt->close();
} else {
    // Not a POST request
    header("Location: ../frontend/index.php");
    exit();
}

$conn->close();
?>
