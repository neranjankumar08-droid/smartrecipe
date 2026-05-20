<?php
include 'db.php';
mysqli_query($conn,"INSERT INTO favourites(user_id,recipe_id)
VALUES(1,$_GET[id])");
?>