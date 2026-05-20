<?php
include 'db.php';
mysqli_query($conn,"INSERT INTO reviews(user_id,recipe_id,rating,review)
VALUES(1,$_POST[id],$_POST[rating],'$_POST[review]')");
?>