<?php
header('Content-Type: application/json');
include 'db.php';

if (empty($conn) || !($conn instanceof mysqli) && !is_resource($conn)) {
    echo json_encode(['status'=>'error','message'=>'DB connection missing']);
    exit;
}

// Ensure table exists
$create = "CREATE TABLE IF NOT EXISTS dish_requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_name VARCHAR(255) DEFAULT NULL,
    user_email VARCHAR(255) DEFAULT NULL,
    dish_name VARCHAR(255) NOT NULL,
    dish_type VARCHAR(50) DEFAULT 'veg',
    description TEXT DEFAULT NULL,
    origin VARCHAR(255) DEFAULT NULL,
    about LONGTEXT DEFAULT NULL,
    servings INT DEFAULT 1,
    ingredients LONGTEXT DEFAULT NULL,
    steps LONGTEXT DEFAULT NULL,
    image VARCHAR(255) DEFAULT NULL,
    status VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!mysqli_query($conn, $create)) {
    echo json_encode(['status'=>'error','message'=>'Failed to create table', 'error'=>mysqli_error($conn)]);
    exit;
}

// Add image column if it doesn't exist
$checkCol = mysqli_query($conn, "SHOW COLUMNS FROM dish_requests LIKE 'image'");
if (mysqli_num_rows($checkCol) == 0) {
    mysqli_query($conn, "ALTER TABLE dish_requests ADD COLUMN image VARCHAR(255) DEFAULT NULL");
}

 $q = "SELECT id, user_name, user_email, dish_name, dish_type, origin, about, description, servings, ingredients, steps, image, status, created_at FROM dish_requests WHERE status='pending' ORDER BY created_at DESC";
$res = mysqli_query($conn, $q);
if ($res === false) {
    echo json_encode(['status'=>'error','message'=>'DB query failed','error' => mysqli_error($conn)]);
    exit;
}

$out = [];
while ($row = mysqli_fetch_assoc($res)) {
    $row['ingredients'] = json_decode($row['ingredients'], true) ?: [];
    $row['steps'] = json_decode($row['steps'], true) ?: [];
    $out[] = $row;
}

echo json_encode(['status'=>'success','requests'=>$out]);
