<?php
session_start();
include 'db.php';

$user_id = $_SESSION['user_id'] ?? null;
$dish_id = isset($_GET['dish_id']) ? (int)$_GET['dish_id'] : (isset($_POST['dish_id']) ? (int)$_POST['dish_id'] : null);

// Only add history for logged-in users
if ($user_id && $dish_id) {
    mysqli_query($conn, "INSERT INTO history(user_id, recipe_id) VALUES('$user_id', '$dish_id')");
}
?>