<?php
session_start();
include 'db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Only POST requests allowed']);
    exit;
}

// Prevent duplicate submissions using one-time token
if (empty($_POST['form_token']) || empty($_SESSION['add_dish_token']) || $_POST['form_token'] !== $_SESSION['add_dish_token']) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid or duplicate submission. Please reload the page.']);
    exit;
}
unset($_SESSION['add_dish_token']);

// Get input data
$dish_name = isset($_POST['dish_name']) ? trim($_POST['dish_name']) : '';
$dish_type = isset($_POST['dish_type']) ? trim($_POST['dish_type']) : 'veg';
$description = isset($_POST['description']) ? trim($_POST['description']) : '';
$origin = isset($_POST['origin']) ? trim($_POST['origin']) : '';
$about = isset($_POST['about']) ? trim($_POST['about']) : '';
$servings = isset($_POST['servings']) ? (int)$_POST['servings'] : 1;

$ingredient_names = isset($_POST['ingredient_name']) ? (array)$_POST['ingredient_name'] : [];
$ingredient_quantities = isset($_POST['ingredient_quantity']) ? (array)$_POST['ingredient_quantity'] : [];
$step_descriptions = isset($_POST['step_description']) ? (array)$_POST['step_description'] : [];

// Validate required fields
if (empty($dish_name) || empty($origin) || empty($about) || $servings <= 0) {
    echo json_encode(['status' => 'error', 'message' => 'Please fill all required fields']);
    exit;
}

if (empty($ingredient_names) || empty($step_descriptions)) {
    echo json_encode(['status' => 'error', 'message' => 'Please add at least one ingredient and one cooking step']);
    exit;
}

// Handle image upload
$image_name = '';
$request_image = isset($_POST['request_image']) ? trim($_POST['request_image']) : '';

if (isset($_FILES['dish_image']) && $_FILES['dish_image']['error'] === UPLOAD_ERR_OK) {
    $image_tmp = $_FILES['dish_image']['tmp_name'];
    $image_type = strtolower(pathinfo($_FILES['dish_image']['name'], PATHINFO_EXTENSION));
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    
    if (!in_array($image_type, $allowed_types)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid image format']);
        exit;
    }
    
    $image_name = 'dish_' . time() . '_' . uniqid() . '.' . $image_type;
    $upload_dir = __DIR__ . '/../images/';
    
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }
    
    if (!move_uploaded_file($image_tmp, $upload_dir . $image_name)) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to upload image']);
        exit;
    }
} else if (!empty($request_image)) {
    // Use image from user request. Copy to a new unique dish file to avoid conflicts
    $upload_dir = __DIR__ . '/../images/';
    if (!is_dir($upload_dir)) {
        @mkdir($upload_dir, 0755, true);
    }
    $src = __DIR__ . '/../images/' . $request_image;
    if (is_file($src) && is_readable($src)) {
        $ext = strtolower(pathinfo($request_image, PATHINFO_EXTENSION));
        $newName = 'dish_' . time() . '_' . uniqid() . '.' . ($ext ?: 'png');
        $dest = $upload_dir . $newName;
        if (@copy($src, $dest)) {
            $image_name = $newName;
        } else {
            // If copy fails, fall back to referencing original filename
            $image_name = $request_image;
        }
    } else {
        // If source not available, keep original value (DB will reference it)
        $image_name = $request_image;
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Please upload an image or select an existing one from a request']);
    exit;
}

// Escape strings
$dish_name = mysqli_real_escape_string($conn, $dish_name);
$dish_type = mysqli_real_escape_string($conn, $dish_type);
$description = mysqli_real_escape_string($conn, $description);
$origin = mysqli_real_escape_string($conn, $origin);
$about = mysqli_real_escape_string($conn, $about);

// Insert dish
$insert_query = "INSERT INTO dishes (name, type, description, origin, about, servings, image) 
                 VALUES ('$dish_name', '$dish_type', '$description', '$origin', '$about', '$servings', '$image_name')";

if (!mysqli_query($conn, $insert_query)) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to add dish']);
    exit;
}

$dish_id = mysqli_insert_id($conn);

// Insert ingredients
$ingredients_for_dish = [];
foreach ($ingredient_names as $index => $name) {
    $name = trim($name);
    if (empty($name)) continue;
    
    $name = mysqli_real_escape_string($conn, $name);
    $qty = mysqli_real_escape_string($conn, trim($ingredient_quantities[$index] ?? ''));
    
    $ingredient_query = "INSERT INTO ingredients (dish_id, ingredient, quantity) 
                        VALUES ('$dish_id', '$name', '$qty')";
    
    if (!mysqli_query($conn, $ingredient_query)) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add ingredients']);
        exit;
    }
    
    $ingredients_for_dish[] = ['ingredient' => $name, 'quantity' => $qty];
}

// Insert cooking steps
$step_number = 1;
foreach ($step_descriptions as $description) {
    $description = trim($description);
    if (empty($description)) continue;
    
    $description = mysqli_real_escape_string($conn, $description);
    $step_query = "INSERT INTO cooking_steps (dish_id, step_number, step_text) 
                  VALUES ('$dish_id', '$step_number', '$description')";
    
    if (!mysqli_query($conn, $step_query)) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add steps']);
        exit;
    }
    
    $step_number++;
}

// Save ingredients JSON to dishes table
if (!empty($ingredients_for_dish)) {
    $ingredients_json = mysqli_real_escape_string($conn, json_encode($ingredients_for_dish));
    
    // Check if the ingredients column exists, if not add it
    $checkCol = mysqli_query($conn, "SHOW COLUMNS FROM dishes LIKE 'ingredients'");
    if (mysqli_num_rows($checkCol) == 0) {
        $alter_q = "ALTER TABLE dishes ADD COLUMN ingredients LONGTEXT DEFAULT NULL";
        mysqli_query($conn, $alter_q);
    }
    
    // Now update the dishes table with ingredients JSON
    $update_q = "UPDATE dishes SET ingredients = '$ingredients_json' WHERE id = '$dish_id'";
    $result = mysqli_query($conn, $update_q);
    
    // Log if update failed
    if (!$result) {
        error_log("Failed to update ingredients for dish $dish_id: " . mysqli_error($conn));
    } else {
        error_log("Successfully updated ingredients for dish $dish_id: " . $ingredients_json);
    }
}

// Return success and include debug info about the image used and any uploaded file
$debug_resp = [
    'status' => 'success',
    'dish_id' => $dish_id,
    'image_name' => $image_name,
    'received_request_image' => isset($_POST['request_image']) ? $_POST['request_image'] : null,
    'files' => []
];
foreach ($_FILES as $k => $f) {
    $debug_resp['files'][$k] = [
        'name' => $f['name'] ?? null,
        'type' => $f['type'] ?? null,
        'size' => $f['size'] ?? null,
        'error' => $f['error'] ?? null
    ];
}

echo json_encode($debug_resp);