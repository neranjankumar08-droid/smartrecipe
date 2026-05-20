<?php
header('Content-Type: application/json');
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status'=>'error','message'=>'Only POST allowed']);
    exit;
}

if (empty($conn)) { echo json_encode(['status'=>'error','message'=>'DB connection missing']); exit; }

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
    echo json_encode(['status'=>'error','message'=>'Failed to create table','error'=>mysqli_error($conn)]);
    exit;
}

// Add image column if it doesn't exist
$checkCol = mysqli_query($conn, "SHOW COLUMNS FROM dish_requests LIKE 'image'");
if (mysqli_num_rows($checkCol) == 0) {
    mysqli_query($conn, "ALTER TABLE dish_requests ADD COLUMN image VARCHAR(255) DEFAULT NULL");
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) { echo json_encode(['status'=>'error','message'=>'Invalid id']); exit; }

$sel = mysqli_query($conn, "SELECT * FROM dish_requests WHERE id='$id' LIMIT 1");
if ($sel === false) { echo json_encode(['status'=>'error','message'=>'DB query failed','error'=>mysqli_error($conn)]); exit; }
if (mysqli_num_rows($sel) == 0) { echo json_encode(['status'=>'error','message'=>'Request not found']); exit; }

$row = mysqli_fetch_assoc($sel);

// If an image filename is present, try to read the file and include a base64 data URI
if (!empty($row['image'])) {
    $imgFile = __DIR__ . '/../images/' . $row['image'];
    if (is_file($imgFile) && is_readable($imgFile)) {
        $data = file_get_contents($imgFile);
        if ($data !== false) {
            $finfo = false;
            if (function_exists('finfo_open')) {
                $f = finfo_open(FILEINFO_MIME_TYPE);
                if ($f) { $finfo = finfo_file($f, $imgFile); finfo_close($f); }
            }
            $mime = $finfo ?: (function_exists('mime_content_type') ? mime_content_type($imgFile) : 'image/png');
            $b64 = base64_encode($data);
            $row['image_base64'] = 'data:' . ($mime ?: 'image/png') . ';base64,' . $b64;
        }
    }
}
// If decline requested, update and return
if (!empty($_POST['decline'])) {
    mysqli_query($conn, "UPDATE dish_requests SET status='declined' WHERE id='$id'");
    echo json_encode(['status'=>'success','message'=>'Request declined']);
    exit;
}

// Do NOT change request status when simply fetching the request for viewing.
// Status should only be changed when the admin explicitly declines/clears the request
// (handled above) or when the request is processed via adding the dish.

$row['ingredients'] = json_decode($row['ingredients'], true) ?: [];
$row['steps'] = json_decode($row['steps'], true) ?: [];

// Debug info to help troubleshoot image display
$debug = [
    'db_image_value' => $row['image'],
    'image_exists' => !empty($row['image']),
    'row_keys' => array_keys($row)
];

echo json_encode(['status'=>'success','request'=>$row,'debug'=>$debug]);
