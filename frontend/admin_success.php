<?php
session_start();
include "../backend/db.php";

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$dish_id = $_GET['dish_id'] ?? null;

if (!$dish_id) {
    header("Location: index.php");
    exit;
}

// Get dish details
$query = mysqli_query($conn, "SELECT * FROM dishes WHERE id='$dish_id'");
$dish = mysqli_fetch_assoc($query);

if (!$dish) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dish Added Successfully</title>
    <style>
        :root {
            --bg-1: #ffeaa7;
            --bg-2: #fab1a0;
            --bg-3: #fd79a8;
            --bg-4: #e17055;
            --text-1: #2d3436;
            --text-2: #636e72;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--bg-1) 0%, var(--bg-2) 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            color: var(--text-1);
        }

        .container {
            background: white;
            padding: 50px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            text-align: center;
            max-width: 600px;
        }

        .success-icon {
            font-size: 60px;
            margin-bottom: 20px;
            animation: bounce 0.6s ease-in-out;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        h1 {
            color: #28a745;
            margin-bottom: 15px;
            font-size: 28px;
        }

        p {
            color: var(--text-2);
            margin-bottom: 20px;
            font-size: 16px;
        }

        .dish-info {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 10px;
            margin: 25px 0;
            text-align: left;
        }

        .dish-info h3 {
            color: var(--bg-4);
            margin-bottom: 10px;
        }

        .info-item {
            margin: 8px 0;
            color: var(--text-2);
        }

        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
            justify-content: center;
            flex-wrap: wrap;
        }

        a, button {
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--bg-4) 0%, var(--bg-2) 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(225, 112, 85, 0.4);
        }

        .btn-secondary {
            background: #e0e0e0;
            color: var(--text-1);
        }

        .btn-secondary:hover {
            background: #d0d0d0;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="success-icon">✨</div>
        <h1>Dish Added Successfully!</h1>
        <p>Your new dish has been added to the recipe collection.</p>

        <div class="dish-info">
            <h3><?php echo htmlspecialchars($dish['name']); ?></h3>
            <div class="info-item">
                <strong>Type:</strong> <?php echo ucfirst($dish['type']); ?>
            </div>
            <div class="info-item">
                <strong>Cooking Time:</strong> <?php echo $dish['cooking_time']; ?> minutes
            </div>
            <div class="info-item">
                <strong>Servings:</strong> <?php echo $dish['servings']; ?> persons
            </div>
            <?php if (!empty($dish['description'])): ?>
                <div class="info-item">
                    <strong>Description:</strong> <?php echo htmlspecialchars($dish['description']); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="button-group">
            <a href="cooking.php?dish_id=<?php echo $dish_id; ?>" class="btn-primary">👀 View Dish</a>
            <a href="admin.php" class="btn-secondary">➕ Add Another Dish</a>
            <a href="index.php" class="btn-success">🏠 Go Home</a>
        </div>
    </div>
</body>
</html>
