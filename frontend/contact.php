<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
$activePage = 'contact';
include '../backend/db.php';

if (isset($_SESSION['error'])) {
    $error_msg = $_SESSION['error'];
    unset($_SESSION['error']);
} else {
    $error_msg = '';
}

if (isset($_SESSION['success'])) {
    $success_msg = $_SESSION['success'];
    unset($_SESSION['success']);
} else {
    $success_msg = '';
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    $query = "INSERT INTO messages (name, email, message) VALUES ('$name', '$email', '$message')";
    if (mysqli_query($conn, $query)) {
        $_SESSION['success'] = "Message sent successfully!";
        header("Location: contact.php");
        exit();
    } else {
        $_SESSION['error'] = "Sorry, there was an error sending your message. Please try again. Error: " . mysqli_error($conn);
        header("Location: contact.php");
        exit();
    }
}
?>
<html>
<head>
  <title>Contact Us</title>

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

    .header::before{
        content:'📞';
        position:absolute;
        top:10px;left:20px;
        font-size:30px;
        opacity:0.8;
    }

    .site-title {
      margin: 0;
      font-size: 40px;
      font-weight: 800;
    }
    .right-actions {
      margin-top: 10px;
    }
    .right-actions a {
      color: white;
      text-decoration: none;
      margin: 0 15px;
      font-weight: 500;
      transition: color 0.3s ease;
    }
    .right-actions a:hover {
      color: #e1e5e9;
    }
    .container {
      width: 90%;
      max-width: 600px;
      margin: auto;
      padding: 40px 0;
    }
    .contact-section {
      background: linear-gradient(180deg, rgba(255,255,255,0.92) 0%, rgba(250,250,253,0.94) 100%);
      padding: 40px;
      border-radius: 15px;
      box-shadow: var(--card-shadow);
      text-align: center;
      border: 1px solid rgba(255,255,255,0.6);
      position: relative;
      z-index:1;
    }
    .contact-section h2 {
      color: var(--accent-1);
      font-size: 32px;
      font-weight: 700;
      margin-bottom: 20px;
      position: relative;
    }
    .contact-section h2::after {
      content: '';
      display: block;
      width: 60px;
      height: 4px;
      background: linear-gradient(90deg,var(--accent-1),var(--accent-2));
      margin: 10px auto 0;
      border-radius: 2px;
    }
    form {
      text-align: left;
    }
    input, textarea {
      width: 100%;
      padding: 15px;
      margin: 10px 0;
      border: 2px solid rgba(226,230,233,0.9);
      border-radius: 10px;
      box-sizing: border-box;
      font-size: 15px;
      transition: border-color .22s ease, box-shadow .22s ease, transform .18s ease;
    }
    input:focus, textarea:focus {
      outline: none;
      border-color: var(--accent-1);
      box-shadow: 0 10px 28px rgba(225,112,85,0.10);
      transform: translateY(-1px);
    }
    button {
      width: 100%;
      padding: 15px;
      background: linear-gradient(90deg,var(--accent-1),var(--accent-2));
      color: white;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      font-size: 16px;
      font-weight: 700;
      transition: transform .18s ease, box-shadow .18s ease;
      box-shadow: 0 10px 30px rgba(225,112,85,0.12);
    }
    button:hover {
      transform: translateY(-3px);
      box-shadow: 0 14px 36px rgba(225,112,85,0.16);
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
      .contact-section {
        padding: 20px;
      }
      .contact-section h2 {
        font-size: 24px;
      }
    }
    @media (max-width: 480px) {
      .site-title {
        font-size: 28px;
      }
      .contact-section h2 {
        font-size: 20px;
      }
    }
  </style>
</head>
<body>

<div class="header">
  <h1 class="site-title">Smart Recipe</h1>
  <div class="right-actions">
    <a href="home.php">Home</a>
    <a href="veg.php">Veg</a>
    <a href="nonveg.php">Non-Veg</a>
    <a href="favourite.php">Favourite</a>
    <a href="contact.php">Contact</a>
    <a href="logout.php">Logout</a>
  </div>
</div>

<div class="container">
  <div class="contact-section">
    <h2>Contact Us</h2>
    <?php if ($error_msg): ?>
    <p style='color: red; margin-top: 20px;'><?php echo $error_msg; ?></p>
    <?php endif; ?>
    <?php if ($success_msg): ?>
    <p style='color: green; margin-top: 20px;'><?php echo $success_msg; ?></p>
    <?php endif; ?>
    <form method="post" action="">
      <input type="text" name="name" placeholder="Your Name" required>
      <input type="email" name="email" placeholder="Your Email" required>
      <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
      <button type="submit">Send Message</button>
    </form>
  </div>
</div>



</body>
</html>