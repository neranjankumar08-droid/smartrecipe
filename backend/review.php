<?php
session_start();
include "db.php"; // database connection

$user_id = $_SESSION['user_id'];

// Review submit
if (isset($_POST['submit_review'])) {
    $rating = $_POST['rating'];
    $review = trim($_POST['review']);

    if ($rating != "" && $review != "") {
        $stmt = $conn->prepare("INSERT INTO reviews (user_id, rating, review) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $user_id, $rating, $review);
        $stmt->execute();
        $stmt->close();
        $success = "Review submitted successfully!";
    } else {
        $error = "Please give rating and review";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Review & Rating</title>
    <style>
        body { font-family: Arial; background:#f5f5f5; }
        .container { width: 60%; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        h2 { text-align: center; }

        .msg { color: green; }
        .err { color: red; }

        textarea { width: 100%; height: 80px; }
        select, textarea, button {
            margin-top: 10px;
            padding: 8px;
            width: 100%;
        }
        button {
            background: blue;
            color: white;
            border: none;
            cursor: pointer;
        }
        .review-box {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }
        .stars {
            color: orange;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>⭐ Review & Rating</h2>

    <?php if (isset($success)) echo "<p class='msg'>$success</p>"; ?>
    <?php if (isset($error)) echo "<p class='err'>$error</p>"; ?>

    <!-- Review Form -->
    <form method="POST">
        <label>Rating</label>
        <select name="rating" required>
            <option value="">Select Rating</option>
            <option value="5">★★★★★ Excellent</option>
            <option value="4">★★★★ Very Good</option>
            <option value="3">★★★ Good</option>
            <option value="2">★★ Average</option>
            <option value="1">★ Poor</option>
        </select>

        <label>Review</label>
        <textarea name="review" placeholder="Write your review..." required></textarea>

        <button type="submit" name="submit_review">Submit Review</button>
    </form>

    <hr>

    <h3>All Reviews</h3>

    <?php
    $result = $conn->query("SELECT rating, review, created_at FROM reviews ORDER BY id DESC");

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='review-box'>";
            echo "<div class='stars'>" . str_repeat("★", $row['rating']) . "</div>";
            echo "<p>{$row['review']}</p>";
            echo "<small>{$row['created_at']}</small>";
            echo "</div>";
        }
    } else {
        echo "<p>No reviews yet.</p>";
    }
    ?>
</div>

</body>
</html>
