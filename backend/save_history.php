<?php
include 'db.php';

if (isset($_GET['dish'])) {

    $dish = $_GET['dish'];

    $stmt = $conn->prepare(
        "INSERT INTO history (dish_name, visited_at)
         VALUES (?, NOW())"
    );
    $stmt->bind_param("s", $dish);
    $stmt->execute();
}

// cooking page ku pogum
header("Location: cooking.php");
exit();
