<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // TEMP login (later DB check panna)
    if ($email != '' && $password != '') {

        $_SESSION['user'] = $email;

        // 🔥 THIS IS THE MAIN LINE
        header("Location: home.php");
        exit();
    }
}
?>


