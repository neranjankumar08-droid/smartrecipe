<?php


session_start();
include "../backend/db.php";

$user_id = $_SESSION['user_id'] ?? null;
$favourites = [];

/* =========================
   FETCH FAVOURITES
========================= */

if ($user_id) {

    // LOGIN USER → DATABASE
    $favQuery = mysqli_query(
        $conn,
        "SELECT d.* 
         FROM favourites f
         JOIN dishes d ON d.id = f.dish_id
         WHERE f.user_id='$user_id'"
    );

    while ($row = mysqli_fetch_assoc($favQuery)) {
        $favourites[] = $row;
    }

} else {

    // GUEST USER → SESSION
    if (isset($_SESSION['guest_favourites']) && count($_SESSION['guest_favourites']) > 0) {

        $ids = implode(",", array_map('intval', $_SESSION['guest_favourites']));

        $favQuery = mysqli_query(
            $conn,
            "SELECT * FROM dishes WHERE id IN ($ids)"
        );

        while ($row = mysqli_fetch_assoc($favQuery)) {
            $favourites[] = $row;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Favourites</title>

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

        .site-title { margin: 0; font-size: 40px; font-weight: 800; }

        .fav-container { max-width: 920px; margin: auto; position: relative; z-index:1; }

        h2 {
            color: var(--accent-1);
            font-size: 28px;
            font-weight: 700;
            margin: 10px 0 22px;
            text-align: center;
            display: block;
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
        .fav-card {
            background: linear-gradient(180deg, rgba(255,255,255,0.94) 0%, rgba(250,250,253,0.96) 100%);
            padding: 20px;
            margin: 14px 0;
            border-radius: 14px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: var(--card-shadow);
            transition: transform .32s cubic-bezier(.16,.84,.44,1), box-shadow .32s;
            border: 1px solid rgba(255,255,255,0.6);
            position: relative;
            overflow: hidden;
        }

        .fav-card::after{
            content: '💖';
            position: absolute;
            top: 12px;
            right: 12px;
            font-size: 20px;
            opacity: 0.95;
        }

        .fav-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(225,112,85,0.14); }

        .fav-card img { width: 140px; height: 140px; object-fit: cover; border-radius: 12px; box-shadow: 0 8px 20px rgba(0,0,0,0.06); }

        .fav-card h3 { margin: 0 0 10px 0; font-size: 20px; color: #222; display:flex; align-items:center; gap:10px; }

        .star { font-size: 24px; cursor: pointer; color: #ffd700; transition: transform .18s; }
        .star:hover { transform: scale(1.18); }

        .fav-card a { display:inline-block; padding: 8px 16px; background: linear-gradient(90deg,var(--accent-1),var(--accent-2)); color:#fff; text-decoration:none; border-radius:8px; font-weight:600; }

        p { text-align: center; font-size: 18px; color: var(--muted); margin-top: 50px; }

        @media (max-width: 768px) {
            .header { padding: 18px; }
            .site-title { font-size: 32px; }
            .fav-card { flex-direction: column; text-align:center; padding:16px; }
            .fav-card img { width: 120px; height: 120px; }
            h2 { font-size: 24px; }
            .fav-card h3 { font-size: 18px; justify-content:center; }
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
      
       <a href="comment.php">Comments</a>
       <a href="review.php">review&rating</a>
    </div>
</div>
<div class="fav-container">

    <h2>⭐ My Favourite Dishes</h2>

    <?php if (empty($favourites)) { ?>
        <p>No favourites added yet.</p>
    <?php } ?>

    <?php foreach ($favourites as $dish) { ?>
        <div class="fav-card">

            <img src="../images/<?php echo $dish['image']; ?>">

            <div>
                <h3>
                    <?php echo $dish['name']; ?>
                    <span class="star"
                          onclick="toggleFavourite(<?php echo $dish['id']; ?>, this)">
                        ★
                    </span>
                </h3>

                <a href="cooking.php?dish_id=<?php echo $dish['id']; ?>">
                    View Recipe
                </a>
            </div>

        </div>
    <?php } ?>

</div>

<script>
function toggleFavourite(dishId, el) {

    fetch("toggle_favourite.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "dish_id=" + dishId
    })
    .then(res => res.text())
    .then(data => {

        if (data.trim() === "removed") {
            el.closest(".fav-card").remove();
        }

    });
}
</script>

</body>
</html>
