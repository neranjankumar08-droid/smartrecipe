<?php
include 'db.php';

mysqli_query($conn,"INSERT INTO users(name,email,password)
VALUES('$_POST[name]','$_POST[email]','$_POST[password]')");

header("Location: ../frontend/index.php");
?>