<?php
include "../backend/db.php";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM dishes WHERE id='$id'");
$dish = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title><?php echo $dish['name']; ?></title>
    <style>
        html { scroll-behavior: smooth; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #ffeaa7 0%, #fab1a0 100%);
            margin: 0;
            padding: 20px;
            color: #2d3436;
            line-height: 1.6;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="20" cy="20" r="2" fill="%23fdcb6e" opacity="0.1"/><circle cx="80" cy="80" r="3" fill="%23e17055" opacity="0.1"/><circle cx="50" cy="50" r="1.5" fill="%23fd79a8" opacity="0.1"/></svg>');
            z-index: -1;
            pointer-events: none;
        }

        .header {
            background: linear-gradient(135deg, #e17055 0%, #fdcb6e 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            border-radius: 20px;
            margin-bottom: 40px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            position: relative;
            overflow: hidden;
            animation: headerFadeIn 0.8s ease-out;
        }

        @keyframes headerFadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header::before {
            content: '🍳';
            position: absolute;
            top: 10px;
            left: 20px;
            font-size: 40px;
            opacity: 0.3;
        }

        .header::after {
            content: '🥘';
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 40px;
            opacity: 0.3;
        }

        .site-title {
            margin: 0;
            font-size: 42px;
            color: #fcfcfd;
            font-weight: 700;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            background: linear-gradient(135deg, #fd79a7c2 0%, #fdcb6e 100%);
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.2);
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }


        h1 {
            text-align: center;
            color: #2d3436;
            font-size: 36px;
            font-weight: 700;
            margin-bottom: 40px;
            text-transform: capitalize;
            position: relative;
        }

        h1::before {
          
            position: absolute;
            left: 350px;
            top: 0;
            font-size: 30px;
        }

        img {
            display: block;
            margin: 0 auto 40px;
            max-width: 100%;
            height: auto;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        img:hover {
            transform: scale(1.05) rotate(1deg);
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
        }

        h2 {
            color: #e17055;
            font-size: 28px;
            font-weight: 600;
            margin-top: 50px;
            margin-bottom: 20px;
            border-bottom: 4px solid #fdcb6e;
            padding-bottom: 10px;
            position: relative;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideInLeft 0.6s ease-out forwards;
            opacity: 0;
        }

        h2:nth-of-type(1) { animation-delay: 0.2s; }
        h2:nth-of-type(2) { animation-delay: 0.4s; }
        h2:nth-of-type(3) { animation-delay: 0.6s; }

        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }

        h2::before {
            content: '📍';
            font-size: 30px;
        }

        h2:nth-of-type(2)::before {
            content: 'ℹ️';
        }

        h2:nth-of-type(3)::before {
            content: '🥕';
        }

        h2::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, #e17055, #fdcb6e);
        }

        p {
            font-size: 18px;
            color: #2d3436;
            margin-bottom: 25px;
            text-align: justify;
            background: rgba(255, 255, 255, 0.8);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .ingredients {
            background: linear-gradient(135deg, #fdcb6e 0%, #fab1a0 100%);
            padding: 30px;
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            margin-bottom: 30px;
            border-left: 6px solid #e17055;
            position: relative;
        }
.site-title {
      margin: 0;
      font-size: 40px;
      font-weight: 800;
      letter-spacing: 1px;
      
      text-shadow: 0 2px 4px rgba(0,0,0,0.1);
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
        .ingredients::before {
            content: '👨‍🍳';
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 30px;
            opacity: 0.5;
        }

        .ingredients-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .cooking-link {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            color: white;
            padding: 12px 24px;
            text-decoration: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 6px 18px rgba(76, 175, 80, 0.3);
            transition: transform 0.3s ease, box-shadow 0.3s ease, filter 0.3s ease;
            display: inline-block;
            position: relative;
            overflow: hidden;
        }

        .cooking-link:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 25px rgba(76, 175, 80, 0.4);
            filter: brightness(1.1);
        }

        .cooking-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            transition: left 0.5s;
        }

        .cooking-link:hover::before {
            left: 100%;
        }

        .cooking-btn {
            position: fixed;
            bottom: 80px;
            right: 20px;
            background: linear-gradient(135deg, #FF5722 0%, #E64A19 100%);
            color: white;
            padding: 15px 25px;
            text-decoration: none;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 6px 15px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            z-index: 2000;
        }

        .cooking-btn:hover {
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 10px 25px rgba(0,0,0,0.4);
        }

        @media (max-width: 768px) {
            body {
                padding: 10px;
                background: linear-gradient(135deg, #ffeaa7 0%, #fab1a0 100%);
            }
            .header {
                padding: 20px 15px;
                margin-bottom: 20px;
            }
            .header::before, .header::after {
                display: none;
            }
            .site-title {
                font-size: 32px;
            }
            .container {
                padding: 20px;
                margin: 10px;
            }
            h1 {
                font-size: 28px;
                margin-bottom: 20px;
            }
            h1::before {
                left: -40px;
                font-size: 25px;
            }
            h2 {
                font-size: 24px;
                margin-top: 30px;
                flex-direction: column;
                gap: 5px;
            }
            h2::before {
                font-size: 25px;
            }
            img {
                width: 100%;
                max-width: 400px;
                margin-bottom: 20px;
            }
            p {
                font-size: 16px;
                padding: 15px;
            }
            .ingredients {
                padding: 20px;
            }
            .cooking-btn {
                padding: 12px 20px;
                font-size: 14px;
                bottom: 60px;
                right: 10px;
            }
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

<div class="container">
<h1><?php echo $dish['name']; ?></h1>

<!-- IMAGE -->
<img src="../images/<?php echo $dish['image']; ?>" width="500"
     onerror="this.style.display='none'">

<!-- ORIGIN -->
<h2>Origin</h2>
<p><?php echo nl2br($dish['origin']); ?></p>

<!-- ABOUT -->
<h2>About <?php echo $dish['name']; ?></h2>
<p><?php echo nl2br($dish['about']); ?></p>

<!-- INGREDIENTS -->
<div class="ingredients-header">
<h2>Ingredients</h2>
<a href="cooking.php?dish_id=<?php echo $dish['id']; ?>" class="cooking-link">Go to Cooking</a>
</div>
<div class="ingredients">
<?php
if (!empty($dish['ingredients'])) {
    // Parse JSON if it's stored as JSON
    $ingredients_data = json_decode($dish['ingredients'], true);
    if (is_array($ingredients_data)) {
        echo "<ul style='list-style: none; padding: 0;'>";
        foreach ($ingredients_data as $ingredient) {
            // Show only the ingredient name on the dish page; quantities are kept in the ingredients table
            echo "<li style='padding: 8px 0;'>" . htmlspecialchars($ingredient['ingredient']) . "</li>";
        }
        echo "</ul>";
    } else {
        // Fallback to raw display if not JSON
        echo nl2br(htmlspecialchars($dish['ingredients']));
    }
} else {
    echo "Ingredients not added yet.";
}
?>
</div>

</div>



</body>
</html>
