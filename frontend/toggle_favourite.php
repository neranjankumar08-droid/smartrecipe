<?php
session_start();
include "../backend/db.php";

$dish_id = (int)$_POST['dish_id'];

/* =========================
   CASE 1: LOGGED IN USER
========================= */
if (isset($_SESSION['user_id'])) {

    $user_id = $_SESSION['user_id'];

    $check = mysqli_query(
        $conn,
        "SELECT id FROM favourites 
         WHERE user_id='$user_id' AND dish_id='$dish_id'"
    );

    if (mysqli_num_rows($check) > 0) {

        mysqli_query(
            $conn,
            "DELETE FROM favourites 
             WHERE user_id='$user_id' AND dish_id='$dish_id'"
        );
        echo "removed";

    } else {

        mysqli_query(
            $conn,
            "INSERT INTO favourites (user_id, dish_id)
             VALUES ('$user_id', '$dish_id')"
        );
        echo "added";
    }

    exit;
}

/* =========================
   CASE 2: GUEST USER
========================= */

if (!isset($_SESSION['guest_favourites'])) {
    $_SESSION['guest_favourites'] = [];
}

if (in_array($dish_id, $_SESSION['guest_favourites'])) {

    // remove
    $_SESSION['guest_favourites'] =
        array_diff($_SESSION['guest_favourites'], [$dish_id]);

    echo "removed";

} else {

    // add
    $_SESSION['guest_favourites'][] = $dish_id;
    echo "added";
}
