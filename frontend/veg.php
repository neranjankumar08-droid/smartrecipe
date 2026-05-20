<?php
// DB connection
include "../backend/db.php";
// Search value
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}

// Veg dishes query
$sql = "SELECT * FROM dishes 
        WHERE type='veg' 
        AND name LIKE '%$search%'";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Veg Dishes</title>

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

        html { scroll-behavior: smooth; }
        body{
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin:0;
            padding:28px;
            color: #333;
            line-height: 1.6;
            background: linear-gradient(135deg, var(--bg-1) 0%, var(--bg-2) 100%);
            background-attachment: fixed;
            -webkit-font-smoothing:antialiased;
            -moz-osx-font-smoothing:grayscale;
        }

        /* animated soft gradient overlay */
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
            padding: 34px 26px;
            text-align: center;
            border-radius: 18px;
            margin-bottom: 28px;
            box-shadow: 0 18px 40px rgba(225,112,85,0.12);
            position: relative;
            overflow: hidden;
            z-index:1;
            animation: headerSlideIn 0.8s ease-out;
        }

        @keyframes headerSlideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header::before{
            content:'';
            position:absolute;
            width:220px;height:220px;
            right:-60px;top:-60px;
            background:radial-gradient(circle at 30% 30%, rgba(255,255,255,0.18), transparent 40%);
            transform: rotate(20deg);
            opacity:0.6;
        }

        .site-title {
            margin: 0;
            font-size: 44px;
            font-weight: 800;
            color: #fff;
            text-shadow: 0 6px 18px rgba(0,0,0,0.28);
            letter-spacing: 0.6px;
            z-index:2;
        }

        h1{
            text-align: center;
            color: var(--accent-1);
            font-size: 30px;
            font-weight: 700;
            margin: 18px 0 26px;
            position: relative;
            letter-spacing: 0.5px;
           
        }

        h1::after {
            content: '';
            display: block;
            width: 90px;
            height: 5px;
            background: linear-gradient(90deg,var(--accent-1),var(--accent-2));
            margin: 10px auto 0;
            border-radius: 4px;
            box-shadow: 0 4px 12px rgba(225,112,85,0.12);
        }

        .search-box{
            text-align: center;
            margin-bottom: 36px;
            background: rgba(255,255,255,0.85);
            padding: 18px;
            border-radius: 14px;
            box-shadow: 0 8px 30px rgba(31, 41, 55, 0.06);
            backdrop-filter: blur(6px);
            z-index:1;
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
    
        .search-box input{
            padding: 14px 18px;
            width: 320px;
            border: 2px solid rgba(226,230,233,0.9);
            border-radius: 28px;
            font-size: 15px;
            transition: all 0.25s ease;
            outline: none;
            box-shadow: inset 0 1px 0 rgba(255,255,255,0.6);
        }

        .search-box input:focus {
            border-color: var(--accent-1);
            box-shadow: 0 8px 28px rgba(225,112,85,0.12), 0 0 0 3px rgba(225,112,85,0.1);
            transform: translateY(-1px);
        }

        .search-box button{
            padding: 13px 28px;
            background: linear-gradient(90deg,var(--accent-1),var(--accent-2));
            color: white;
            border: none;
            border-radius: 24px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 700;
            margin-left: 12px;
            transition: transform .18s ease, box-shadow .18s ease;
            box-shadow: 0 10px 24px rgba(225,112,85,0.14);
        }

        .search-box button:hover { transform: translateY(-3px); }

        .grid{
            display:grid;
            grid-template-columns: repeat(auto-fill, minmax(280px,1fr));
            gap: 28px;
            z-index:1;
            animation: slideUp 0.7s ease-out;
        }

        .card{
            background: linear-gradient(180deg, rgba(255,255,255,0.9) 0%, rgba(250,250,253,0.9) 100%);
            border-radius: 14px;
            padding: 18px;
            transition: transform 0.36s cubic-bezier(.16,.84,.44,1), box-shadow 0.36s, filter 0.3s ease;
            box-shadow: var(--card-shadow);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            border: 1px solid rgba(120,120,140,0.05);
            animation: fadeInUp 0.6s ease-out forwards;
            opacity: 0;
        }

        .card:nth-child(1) { animation-delay: 0.1s; }
        .card:nth-child(2) { animation-delay: 0.2s; }
        .card:nth-child(3) { animation-delay: 0.3s; }
        .card:nth-child(4) { animation-delay: 0.4s; }
        .card:nth-child(5) { animation-delay: 0.5s; }
        .card:nth-child(6) { animation-delay: 0.6s; }
        .card:nth-child(7) { animation-delay: 0.7s; }
        .card:nth-child(8) { animation-delay: 0.8s; }
        /* Add more if needed */

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .card::after{
            content: "🍲";
            position: absolute;
            top: 12px;
            right: 12px;
            font-size: 20px;
            opacity: 0.95;
            transform-origin: center;
        }

        .card:hover{
            transform: translateY(-10px) scale(1.02) rotate(1deg);
            box-shadow: 0 20px 50px rgba(46, 241, 39, 0.66);
            filter: brightness(1.05);
        }

        .card::before {
            content: '';
            position: absolute;
            top: -40%;
            left: -30%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 20% 30%, rgba(253,121,167,0.06), transparent 20%);
            transform: rotate(22deg);
            transition: transform .8s;
        }

        .card img{
            width:100%;
            height:200px;
            object-fit:cover;
            border-radius: 10px;
            display:block;
            transition: transform .4s ease, filter .3s ease;
            border: 2px solid rgba(255,255,255,0.4);
            box-shadow: 0 8px 28px rgba(28, 30, 45, 0.04) inset;
        }

        .card:hover img { transform: scale(1.07) translateY(-3px); filter: saturate(1.05); }

        .card h3{
            margin: 16px 0 10px;
            font-size: 18px;
            color: #222;
            font-weight: 700;
            text-align: center;
        }

        .card p{
            margin: 0;
            font-size: 14px;
            color: var(--muted);
            line-height: 1.5;
            text-align: center;
        }

        a{ text-decoration:none; color:inherit; }

        p.no-dishes {
            text-align: center;
            font-size: 20px;
            color: #9aa0b4;
            margin-top: 60px;
            font-style: italic;
            animation: fadeIn 1.2s ease-in;
        }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(18px); } to { opacity: 1; transform: translateY(0); } }

        .grid { animation: slideUp 0.7s ease-out; }
        @keyframes slideUp { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: translateY(0); } }

        /* responsive tweaks */
        @media (max-width: 900px) {
            .search-box input{ width: 240px; }
        }

        @media (max-width: 768px) {
            .grid { grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 20px; }
            .card img { height: 180px; }
            .site-title { font-size: 36px; }
            h1 { font-size: 26px; }
        }

        @media (max-width: 480px) {
            body { padding: 12px; }
            .grid { grid-template-columns: 1fr; gap: 14px; }
            .card img { height: 160px; }
            .site-title { font-size: 28px; }
            h1 { font-size: 22px; }
            .search-box input { width: 180px; padding: 10px; }
            .search-box button { padding: 10px 16px; font-size: 13px; }
            .header { padding: 18px 12px; }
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
    </div>
</div>
<h1>Veg Dishes</h1>

<!-- Search -->
<form method="GET" class="search-box">
    <input type="text" name="search" placeholder="Search Veg Dish"
           value="<?= htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<!-- Dish Grid -->
<div class="grid">
<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
?>
    <a href="dish.php?id=<?= $row['id']; ?>">
        <div class="card">
            <img src="../images/<?= $row['image']; ?>"
                 onerror="this.src='../images/noimage.png'">

            <h3><?= $row['name']; ?></h3>
            <p><?= $row['description']; ?></p>
        </div>
    </a>

<?php
    }
} else {
    echo "<p>No dishes found</p>";
}
?>
</div>

<style>
.dish-container {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
    margin-top: 20px;
}

.dish-card {
    border: 1px solid #ddd;
    border-radius: 10px;
    padding: 10px;
    background: #fff;
    text-align: center;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.dish-card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
}

.dish-card h4 {
    margin: 10px 0 5px;
}

.dish-card p {
    font-size: 14px;
    color: #555;
}

.dish-card a {
    display: inline-block;
    margin: 5px;
    padding: 5px 10px;
    background: #28a745;
    color: #fff;
    text-decoration: none;
    border-radius: 5px;
    font-size: 13px;
}

.dish-card a.view {
    background: #007bff;
}

</style>

</body>
</html>
