<?php
session_start();
include '../backend/db.php';

// Check if user is authenticated
if (!isset($_SESSION['user_id'])) {
    echo "Not authorized";
    exit;
}

echo "Starting database fix...<br>";

// Step 1: Drop the faulty history table
$dropTable = "DROP TABLE IF EXISTS history";
if (mysqli_query($conn, $dropTable)) {
    echo "✓ Old history table dropped<br>";
} else {
    echo "✗ Error dropping table: " . mysqli_error($conn) . "<br>";
    exit;
}

// Step 2: Create a new history table with proper structure
$createTable = "CREATE TABLE history (
    id INT AUTO_INCREMENT PRIMARY KEY NOT NULL,
    user_id INT NOT NULL,
    dish_id INT NOT NULL,
    viewed_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    viewed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (dish_id) REFERENCES dishes(id) ON DELETE CASCADE
)";

if (mysqli_query($conn, $createTable)) {
    echo "✓ New history table created successfully<br>";
    echo "<strong>Database fixed! The delete function will now work properly.</strong>";
} else {
    echo "✗ Error creating table: " . mysqli_error($conn) . "<br>";
    exit;
}

mysqli_close($conn);
