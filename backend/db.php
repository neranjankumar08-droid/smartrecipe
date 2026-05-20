<?php
$conn = mysqli_connect("localhost", "root", "", "smart_recipe");

if (!$conn) {
    die("DB connection failed");
}

