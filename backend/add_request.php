<?php
header('Content-Type: application/json');
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status'=>'error','message'=>'Only POST allowed']);
    exit;
}

$user_name = isset($_POST['user_name']) ? trim($_POST['user_name']) : '';
$user_email = isset($_POST['user_email']) ? trim($_POST['user_email']) : '';
$dish_name = isset($_POST['dish_name']) ? trim($_POST['dish_name']) : '';
$dish_type = isset($_POST['dish_type']) ? trim($_POST['dish_type']) : 'veg';
$origin = isset($_POST['origin']) ? trim($_POST['origin']) : '';
$about = isset($_POST['about']) ? trim($_POST['about']) : '';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$servings = isset($_POST['servings']) ? (int)$_POST['servings'] : 1;

$ingredient_names = isset($_POST['ingredient_name']) ? (array)$_POST['ingredient_name'] : [];
$ingredient_qty = isset($_POST['ingredient_quantity']) ? (array)$_POST['ingredient_quantity'] : [];
$steps = isset($_POST['step_description']) ? (array)$_POST['step_description'] : [];

if (empty($dish_name) || empty($about)) {
    echo json_encode(['status'=>'error','message'=>'Please provide dish name and about']);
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
mysqli_query($conn, $create);

// Add image column if it doesn't exist
$checkCol = mysqli_query($conn, "SHOW COLUMNS FROM dish_requests LIKE 'image'");
if (mysqli_num_rows($checkCol) == 0) {
    mysqli_query($conn, "ALTER TABLE dish_requests ADD COLUMN image VARCHAR(255) DEFAULT NULL");
}

$ing = [];
foreach ($ingredient_names as $i => $n) {
    $n = trim($n);
    $q = isset($ingredient_qty[$i]) ? trim($ingredient_qty[$i]) : '';
    if ($n === '') continue;
    $ing[] = ['ingredient'=>$n,'quantity'=>$q];
}

$ing_json = mysqli_real_escape_string($conn, json_encode($ing));
$steps_clean = [];
foreach ($steps as $s) { $s = trim($s); if ($s!=='') $steps_clean[] = $s; }
$steps_json = mysqli_real_escape_string($conn, json_encode($steps_clean));

// Handle image upload
$image_name = '';
if (isset($_FILES['dish_image']) && $_FILES['dish_image']['error'] === UPLOAD_ERR_OK) {
    $image_tmp = $_FILES['dish_image']['tmp_name'];
    $image_type = strtolower(pathinfo($_FILES['dish_image']['name'], PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($image_type, $allowed_types)) {
        echo json_encode(['status'=>'error','message'=>'Invalid image format. Allowed: jpg, jpeg, png, gif, webp']);
        exit;
    }
    
    $image_name = 'request_' . time() . '_' . uniqid() . '.' . $image_type;
    $upload_dir = __DIR__ . '/../images/';
    
    if (!is_dir($upload_dir)) {
        if (!mkdir($upload_dir, 0755, true)) {
            echo json_encode(['status'=>'error','message'=>'Failed to create images directory']);
            exit;
        }
    }
    
    if (!move_uploaded_file($image_tmp, $upload_dir . $image_name)) {
        echo json_encode(['status'=>'error','message'=>'Failed to upload image. Check directory permissions.','debug'=>['tmp'=>$image_tmp,'dest'=>$upload_dir . $image_name,'dir_exists'=>is_dir($upload_dir)]]);
        exit;
    }
} else if (isset($_FILES['dish_image'])) {
    // File was uploaded but there was an error
    $error_code = $_FILES['dish_image']['error'];
    $error_msgs = [
        1 => 'File exceeds upload_max_filesize',
        2 => 'File exceeds MAX_FILE_SIZE',
        3 => 'File only partially uploaded',
        4 => 'No file uploaded',
        6 => 'Missing temp directory',
        7 => 'Failed to write file',
        8 => 'Upload stopped by extension'
    ];
    echo json_encode(['status'=>'error','message'=>'Upload error: ' . ($error_msgs[$error_code] ?? 'Unknown error')]);
    exit;
}

$user_name = mysqli_real_escape_string($conn, $user_name);
$user_email = mysqli_real_escape_string($conn, $user_email);
$dish_name = mysqli_real_escape_string($conn, $dish_name);
$dish_type = mysqli_real_escape_string($conn, $dish_type);
$origin = mysqli_real_escape_string($conn, $origin);
$about = mysqli_real_escape_string($conn, $about);
$image_name = mysqli_real_escape_string($conn, $image_name);

$ins = "INSERT INTO dish_requests (user_name, user_email, dish_name, dish_type, origin, about, description, servings, ingredients, steps, image) VALUES ";
$ins .= "('$user_name','$user_email','$dish_name','$dish_type','$origin','$about','$description','$servings','$ing_json','$steps_json','$image_name')";

if (!mysqli_query($conn, $ins)) {
    echo json_encode(['status'=>'error','message'=>'DB insert failed']);
    exit;
}

echo json_encode(['status'=>'success','request_id'=>mysqli_insert_id($conn),'image_saved'=>!empty($image_name),'image_name'=>$image_name]);
