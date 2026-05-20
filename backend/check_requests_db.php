<?php
header('Content-Type: application/json');
include 'db.php';

if (empty($conn)) {
    echo json_encode(['status'=>'error','message'=>'DB connection failed']);
    exit;
}

// Create table if needed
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
mysqli_query($conn, $create);

// Add image column if needed
$checkCol = mysqli_query($conn, "SHOW COLUMNS FROM dish_requests LIKE 'image'");
if (mysqli_num_rows($checkCol) == 0) {
    mysqli_query($conn, "ALTER TABLE dish_requests ADD COLUMN image VARCHAR(255) DEFAULT NULL");
}

// Get all requests with details
$result = mysqli_query($conn, "SELECT id, user_name, dish_name, image, status, created_at FROM dish_requests ORDER BY id DESC LIMIT 5");

if (!$result) {
    echo json_encode(['status'=>'error','message'=>'Query failed: ' . mysqli_error($conn)]);
    exit;
}

$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}

echo json_encode([
    'status'=>'success',
    'total_requests' => count($rows),
    'requests' => $rows,
    'database_info' => [
        'db_name' => getenv('DB_NAME') ?: 'unknown',
        'table' => 'dish_requests',
        'image_column_exists' => true
    ]
]);
