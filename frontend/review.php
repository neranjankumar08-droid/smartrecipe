<?php
session_start();


// NO LOGIN CHECK
include "../backend/db.php";   // db.php correct path

// Form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $rating = (int)$_POST['rating'];
    $review = trim($_POST['review']);

    if ($rating > 0 && $review != "") {

        $stmt = $conn->prepare(
            "INSERT INTO reviews (rating, review, created_at)
             VALUES (?, ?, NOW())"
        );
        $stmt->bind_param("is", $rating, $review);
        $stmt->execute();
        $stmt->close();

        $_SESSION['success'] = "Review submitted successfully!";
        header("Location: review.php");
        exit();
    } else {
        $_SESSION['error'] = "Please select rating and write review";
        header("Location: review.php");
        exit();
    }
}

// Fetch all reviews
$reviews = $conn->query(
    "SELECT rating, review, created_at 
     FROM reviews 
     ORDER BY created_at DESC"
);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Review & Rating</title>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700;800&display=swap');

        :root{
            --bg-1: #ffeaa7;
            --bg-2: #fab1a0;
            --accent-1: #e17055;
            --accent-2: #fdcb6e;
            --muted: #4b3b36;
            --card-shadow: 0 10px 30px rgba(225,112,85,0.08);
        }

        html,body{height:100%;}
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, var(--bg-1) 0%, var(--bg-2) 100%);
            margin: 0;
            padding: 28px;
            color: #333;
            -webkit-font-smoothing:antialiased;
        }

        body::before{
            content:'';
            position:fixed;
            inset:0;
            background: radial-gradient(600px 300px at 10% 10%, rgba(253,203,110,0.08), transparent 12%),
                        radial-gradient(500px 250px at 90% 90%, rgba(253,121,167,0.06), transparent 10%);
            pointer-events:none;
            z-index:0;
            animation: floatBG 12s ease-in-out infinite;
        }

        @keyframes floatBG{
            0%{transform:translateY(0) scale(1)}
            50%{transform:translateY(10px) scale(1.02)}
            100%{transform:translateY(0) scale(1)}
        }

        .header {
            background: linear-gradient(135deg, var(--accent-1) 0%, var(--accent-2) 100%);
            color: white;
            padding: 30px 22px;
            text-align: center;
            border-radius: 16px;
            margin-bottom: 28px;
            box-shadow: 0 18px 40px rgba(225,112,85,0.12);
            position: relative;
            z-index:1;
        }

        .site-title {
            margin: 0;
            font-size: 40px;
            font-weight: 800;
            letter-spacing: 0.4px;
        }

        .container {
            max-width: 760px;
            margin: 34px auto;
            background: linear-gradient(180deg, rgba(255,255,255,0.92) 0%, rgba(250,250,253,0.94) 100%);
            padding: 28px;
            border-radius: 14px;
            box-shadow: var(--card-shadow);
            border: 1px solid rgba(255,255,255,0.6);
            position: relative;
            z-index:1;
        }

        h2 {
            text-align: center;
            color: var(--accent-1);
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 18px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            position: relative;
        }

        h2::after{
            content:'';
            display:block;
            width:80px;height:4px;
            background: linear-gradient(90deg,var(--accent-1),var(--accent-2));
            margin: 10px auto 0;
            border-radius:3px;
        }
.right-actions {
      margin-top: 10px;
    }
    .right-actions a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: 500;
      transition: color 0.3s ease, transform 0.2s ease;
      position: relative;
    }
    .right-actions a::after {
      content: '';
      position: absolute;
      bottom: -2px;
      left: 0;
      width: 0;
      height: 2px;
      background: rgba(255,255,255,0.8);
      transition: width 0.3s ease;
    }
    .right-actions a:hover::after {
      width: 100%;
    }
    .right-actions a:hover {
      color: #e1e5e9;
    }
        label {
            display: block;
            margin-top: 16px;
            margin-bottom: 6px;
            font-weight: 600;
            color: var(--muted);
        }

        select, textarea, button {
            width: 100%;
            padding: 12px 14px;
            margin-top: 6px;
            border: 2px solid rgba(226,230,233,0.9);
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            transition: border-color .22s ease, box-shadow .22s ease, transform .18s ease;
        }

        select:focus, textarea:focus {
            outline: none;
            border-color: var(--accent-1);
            box-shadow: 0 10px 28px rgba(225,112,85,0.10);
            transform: translateY(-1px);
        }

        button {
            background: linear-gradient(90deg,var(--accent-1),var(--accent-2));
            color: white;
            border: none;
            cursor: pointer;
            font-weight: 700;
            margin-top: 18px;
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(225,112,85,0.12);
        }

        button:hover { transform: translateY(-3px); box-shadow: 0 14px 36px rgba(225,112,85,0.16); }

        .success { color: #2e7d32; margin-top: 12px; text-align: center; font-weight: 600; }
        .error { color: #c62828; margin-top: 12px; text-align: center; font-weight: 600; }

        hr { margin: 28px 0; border: none; border-top: 1px solid rgba(226,230,233,0.9); }

        .review-box { border-bottom: 1px solid rgba(226,230,233,0.9); padding: 14px 0; }

        .stars { color: #ffd700; font-size: 18px; }

        /* unique review accent */
        .container::before{
            content: '💬';
            position: absolute;
            left: 18px;
            top: -26px;
            font-size: 34px;
            opacity: 0.12;
            transform: rotate(-8deg);
            pointer-events: none;
        }

        @media (max-width: 768px) {
            .header { padding: 18px; }
            .site-title { font-size: 30px; }
            .container { padding: 20px; margin: 18px auto; }
            h2 { font-size: 22px; }
            select, textarea, button { font-size: 14px; }
        }
    </style>
</head>

<body>

<div class="header">
    <center>
    <h1 class="site-title">Smart Recipe Explore</h1>
    </center>
    <div class="right-actions">
      <a href="home.php">Home</a>
    <a href="history.php">Historys</a>
    <a href="favourite.php">Favourite</a>
                
       <a href="contact.php" class="contact-link">Contact Us</a>
       
             <a href="review.php">review&rating</a>
             <a href="comment.php">Comments</a>
    </div>
</div>

<div class="container">

    <h2>⭐ Review & Rating</h2>

    <?php 
    if (isset($_SESSION['success'])) {
        echo "<p class='success'>" . $_SESSION['success'] . "</p>";
        unset($_SESSION['success']);
    }
    if (isset($_SESSION['error'])) {
        echo "<p class='error'>" . $_SESSION['error'] . "</p>";
        unset($_SESSION['error']);
    }
    ?>

    <form method="post">
        <label>Rating</label>
        <select name="rating">
            <option value="">Select Rating</option>
            <option value="5">★★★★★ (5)</option>
            <option value="4">★★★★ (4)</option>
            <option value="3">★★★ (3)</option>
            <option value="2">★★ (2)</option>
            <option value="1">★ (1)</option>
        </select>

        <label>Review</label>
        <textarea name="review" rows="4" placeholder="Write your review..."></textarea>

        <button type="submit">Submit Review</button>
    </form>

    <hr>

    
     

</div>

</body>
</html>