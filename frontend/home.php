<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}

?>
<html>
<head>
  <title>Home</title>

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

    html {
      scroll-behavior: smooth;
    }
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
        animation: floatBG 12s ease-in-out infinite, parallax 20s linear infinite;
    }

    @keyframes parallax {
        0% { transform: translateY(0) scale(1); }
        25% { transform: translateY(-5px) scale(1.01); }
        50% { transform: translateY(0) scale(1); }
        75% { transform: translateY(5px) scale(0.99); }
        100% { transform: translateY(0) scale(1); }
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
      transition: box-shadow 0.3s ease;
      overflow: hidden;
    }

    .header:hover {
      box-shadow: 0 20px 50px rgba(225,112,85,0.2);
    }

    .header::before{
        content:'🏠';
        position:absolute;
        top:10px;left:20px;
        font-size:30px;
        opacity:0.8;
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
    .container {
      width: 90%;
      margin: auto;
    }
    section {
      background: linear-gradient(180deg, rgba(255,255,255,0.92) 0%, rgba(250,250,253,0.94) 100%);
      padding: 40px;
      margin: 40px 0;
      border-radius: 15px;
      box-shadow: var(--card-shadow);
      text-align: center;
      border: 1px solid rgba(255,255,255,0.6);
      position: relative;
      z-index:1;
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    section:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 40px rgba(225,112,85,0.15);
    }
    section h2 {
      color: var(--accent-1);
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 20px;
      position: relative;
      letter-spacing: 0.5px;
      text-transform: uppercase;
    }
    section h2::after {
      content: '';
      display: block;
      width: 60px;
      height: 4px;
      background: linear-gradient(90deg,var(--accent-1),var(--accent-2));
      margin: 10px auto 0;
      border-radius: 2px;
    }
    section p h3 {
      font-size: 18px;
      line-height: 1.6;
      color: var(--muted);
      font-weight: 400;
    }
    center {
      margin: 40px 0;
    }
    .food-type-btn, .food-type-bten {
      padding: 15px 30px;
      margin: 10px;
      font-size: 18px;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      font-weight: 600;
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      position: relative;
      overflow: hidden;
    }
    .food-type-btn {
      background: linear-gradient(90deg,var(--accent-1),var(--accent-2));
      color: #fff;
    }
    .food-type-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(225,112,85,0.2);
      animation: pulse 1.5s infinite;
    }
    .food-type-bten {
      background: linear-gradient(90deg,var(--accent-1),var(--accent-2));
      color: #fff;
    }
    .food-type-bten:hover {
      transform: translateY(-3px);
      box-shadow: 0 10px 30px rgba(225,112,85,0.2);
      animation: pulse 1.5s infinite;
    }

    /* User menu / logout (top-right avatar) */
    .user-menu {
      position: absolute;
      top: 35px;
      right: 40px;
      display: flex;
      align-items: center;
      gap: 8px;
      z-index: 10;
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      overflow: hidden;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      border: 2px solid rgba(255,255,255,0.15);
      background: rgba(255,255,255,0.06);
    }

    .user-avatar svg { display:block; width:100%; height:100%; }

    .user-menu .dropdown {
      display: none;
      position: absolute;
      right: 0;
      top: 48px;
      background: #fff;
      color: #333;
      border-radius: 10px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.12);
      min-width: 140px;
      overflow: hidden;
    }

    .user-menu.open .dropdown { display: block; }

    .logout-link {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 10px 12px;
      color: var(--accent-1);
      text-decoration: none;
      font-weight: 600;
    }

    .logout-link svg { opacity: 0.9; }

    @keyframes pulse {
      0% { box-shadow: 0 10px 30px rgba(225,112,85,0.2); }
      50% { box-shadow: 0 10px 30px rgba(225,112,85,0.4); }
      100% { box-shadow: 0 10px 30px rgba(225,112,85,0.2); }
    }
    @media (max-width: 768px) {
      .header {
        padding: 18px;
      }
      .site-title {
        font-size: 32px;
      }
      .right-actions a {
        margin: 0 10px;
        font-size: 14px;
      }
      section {
        padding: 20px;
        margin: 20px 0;
      }
      section h2 {
        font-size: 24px;
      }
      section p h3 {
        font-size: 16px;
      }
      .food-type-btn, .food-type-bten {
        padding: 12px 20px;
        font-size: 16px;
    
        margin: 5px;
      }
    }
    @media (max-width: 480px) {
      .site-title {
        font-size: 28px;
      }
      section h2 {
        font-size: 20px;
      }
      section p h3 {
        font-size: 14px;
      }
      .food-type-btn, .food-type-bten {
        width: 100%;
      
        max-width: 200px;
      }
    }
    /* Animations */
    @keyframes fadeInUp {
      from {
        opacity: 0;
        transform: translateY(30px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }
    .header, section, center {
      animation: fadeInUp 0.8s ease-out;
    }
    .header {
      animation-delay: 0.2s;
    }
    section {
      animation-delay: 0.4s;
    }
    center {
      animation-delay: 0.6s;
    }
    .image-section {
      display: flex;
      justify-content: center;
      gap: 60px;
      margin: 40px 0;
      flex-wrap: wrap;
    }
    .veg-container, .nonveg-container {
      display: flex;
      flex-direction: column;
      align-items: center;
     
      gap: 20px;
      animation: fadeInUp 0.8s ease-out;
    }
    .veg-container {
      animation-delay: 0.8s;
    }
    .nonveg-container {
      animation-delay: 1.0s;
    }
    .veg-image, .nonveg-image {
      position: relative;
      border-radius: 15px;
      overflow: hidden;
      top: -60;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      transition: transform 0.3s ease;
    }
    .veg-image:hover, .nonveg-image:hover {
      transform: scale(1.05) rotate(1deg);
    }
    .veg-image img, .nonveg-image img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      display: block;
    }
    .image-bg {
      width: 100%;
      height: 250px;
      display: block;
    }
    /* Additional styles for attractiveness */
    section::before {
      content: '';
      position: absolute;
      top: -10px;
      left: -10px;
      right: -10px;
      bottom: -10px;
      background: linear-gradient(45deg, var(--accent-1), var(--accent-2));
      border-radius: 20px;
      z-index: -1;
      opacity: 0.1;
    }
    section {
      position: relative;
      overflow: hidden;
    }
    .food-type-btn, .food-type-bten {
      position: relative;
      top: -60;
      overflow: hidden;
    }
    .food-type-btn::before, .food-type-bten::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
      transition: left 0.5s;
    }
    .food-type-btn:hover::before, .food-type-bten:hover::before {
      left: 100%;
    }
  </style>
</head>
<body>
<div class="header">
    <h1 class="site-title">Smart Recipe Explore</h1>

    <div class="right-actions">
      <a href="home.php">Home</a>
    <a href="history.php">Historys</a>
    <a href="favourite.php">Favourite</a>
        
       <a href="request_dish.php" class="login-btn">user request</a> 
       <a href="contact.php" class="contact-link">Contact Us</a>
       
       <a href="comment.php">Comments</a>
       <a href="review.php">review&rating</a>
    </div>
</div>



<section>
<h2>WELCOME TO OUR WEBSITE</h2>
<p><h3>Welcome to Smart Recipe Explore, your ultimate culinary companion! Discover a world of delicious recipes with our intuitive web platform designed for food lovers. Whether you're a vegetarian enthusiast or a meat lover, explore a vast collection of dishes with detailed ingredients and easy-to-follow cooking instructions. Our smart scaling feature adjusts quantities based on the number of servings, making meal planning effortless. Enjoy personalized features like saving favorites, tracking your cooking history, and sharing reviews and ratings. Start your cooking adventure today and turn every meal into a masterpiece!</h3></p>
</section>
<br>
<br>
<div class="image-section">
  <div class="veg-container">
    <button class="food-type-btn" onclick="location.href='veg.php'">🌱 VEG</button>
    <div class="veg-image">
      <img src="../images/veg.jpg" alt="Vegetarian Dishes" onerror="this.src='../images/vegggg.jpg'">
    </div>
  </div>
  <div class="nonveg-container">
    <button class="food-type-bten" onclick="location.href='nonveg.php'">🍖 NON-VEG</button>
    <div class="nonveg-image">
      <img src="../images/nonveg.jpg" alt="Non-Vegetarian Dishes" onerror="this.src='../images/non.jpg'">
    </div>
  </div>

    <!-- User menu (avatar + logout) -->
    <div class="user-menu" id="userMenu">
        <div class="user-avatar" id="userAvatar" title="Account">
            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <defs>
                    <linearGradient id="g1" x1="0" x2="1" y1="0" y2="1">
                        <stop offset="0" stop-color="#fdcb6e"/>
                        <stop offset="1" stop-color="#e17055"/>
                    </linearGradient>
                </defs>
                <rect width="24" height="24" rx="12" fill="url(#g1)"/>
                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zM4 20c0-2.67 4.03-4 8-4s8 1.33 8 4v0H4z" fill="#fff" opacity="0.95"/>
            </svg>
        </div>

        <div class="dropdown" id="userDropdown" aria-hidden="true">
            <a class="logout-link" href="logout.php">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M16 17l5-5-5-5v3H9v4h7v3z" fill="currentColor"/></svg>
                <span>Logout</span>
            </a>
        </div>
    </div>
</div>

    <script>
        // Toggle user dropdown
        (function(){
            const avatar = document.getElementById('userAvatar');
            const menu = document.getElementById('userMenu');
            const dropdown = document.getElementById('userDropdown');

            if (avatar && menu) {
                avatar.addEventListener('click', function(e){
                    e.stopPropagation();
                    menu.classList.toggle('open');
                    const isOpen = menu.classList.contains('open');
                    dropdown.setAttribute('aria-hidden', !isOpen);
                });

                // Close when clicking outside
                document.addEventListener('click', function(){
                    if (menu.classList.contains('open')) {
                        menu.classList.remove('open');
                        dropdown.setAttribute('aria-hidden', 'true');
                    }
                });
            }
        })();
    </script>

</body>
</html>