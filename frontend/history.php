<?php
session_start();
$activePage = 'history';
include '../backend/db.php';

$user_id = $_SESSION['user_id'] ?? null;

// Redirect if user is not logged in
if (!$user_id) {
    header("Location: login.php");
    exit;
}

// Fetch user's history
$historyQuery = mysqli_query(
    $conn,
    "SELECT h.id, h.viewed_at, d.name, d.type, d.id as dish_id     
    FROM history h 
     JOIN dishes d ON h.dish_id = d.id 
     WHERE h.user_id = '$user_id' 
     ORDER BY h.id DESC"
);

$historyRecords = [];
if ($historyQuery) {
    while ($row = mysqli_fetch_assoc($historyQuery)) {
        $historyRecords[] = $row;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Recipe History</title>
  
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

    .history-container { max-width: 920px; margin: auto; position: relative; z-index:1; }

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

    .history-card {
      background: linear-gradient(180deg, rgba(255,255,255,0.94) 0%, rgba(250,250,253,0.96) 100%);
      padding: 20px;
      margin: 14px 0;
      border-radius: 14px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
      box-shadow: var(--card-shadow);
      transition: transform .32s cubic-bezier(.16,.84,.44,1), box-shadow .32s;
      border: 1px solid rgba(255,255,255,0.6);
      position: relative;
      overflow: hidden;
    }

    .history-card::after{
      content: '🕐';
      position: absolute;
      top: 12px;
      right: 12px;
      font-size: 20px;
      opacity: 0.95;
    }

    .history-card:hover { 
      transform: translateY(-6px); 
      box-shadow: 0 20px 50px rgba(225,112,85,0.14); 
    }

    .history-info {
      flex: 1;
    }

    .history-card h3 { 
      margin: 0 0 8px 0; 
      font-size: 20px; 
      color: #222; 
      font-weight: 600; 
    }

    .history-meta {
      display: flex;
      gap: 15px;
      font-size: 14px;
      color: #666;
      margin-bottom: 10px;
    }

    .history-date {
      background: rgba(225,112,85,0.1);
      padding: 4px 10px;
      border-radius: 6px;
      color: var(--accent-1);
      font-weight: 500;
    }

    .history-type {
      background: rgba(253,203,110,0.15);
      padding: 4px 10px;
      border-radius: 6px;
      color: #d97706;
      font-weight: 500;
    }

    .history-actions {
      display: flex;
      gap: 10px;
    }

    .history-actions a, .history-actions button {
      display: inline-block;
      padding: 8px 16px;
      background: linear-gradient(90deg, var(--accent-1), var(--accent-2));
      color: white;
      text-decoration: none;
      border: none;
      border-radius: 8px;
      font-weight: 600;
      cursor: pointer;
      transition: transform .2s, box-shadow .2s;
      font-size: 14px;
    }

    .history-actions a:hover, .history-actions button:hover {
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(225,112,85,0.2);
    }

    .delete-btn {
      background: linear-gradient(90deg, #ff6b6b 0%, #ee5a6f 100%) !important;
    }

    .empty-message {
      text-align: center;
      padding: 60px 20px;
      color: var(--muted);
      font-size: 18px;
    }

    @media (max-width: 768px) {
      body { padding: 16px; }
      .header { padding: 18px; }
      .site-title { font-size: 32px; }
      .history-card { flex-direction: column; text-align: center; padding: 16px; }
      h2 { font-size: 24px; }
      .history-card h3 { font-size: 18px; }
      .history-meta { flex-direction: column; gap: 8px; justify-content: center; }
      .history-actions { justify-content: center; flex-wrap: wrap; }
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
    <a href="history.php">History</a>
    <a href="favourite.php">Favourite</a>
    <a href="contact.php">Contact Us</a>
    <a href="comment.php">Comments</a>
       <a href="review.php">review&rating</a>
  </div>
</div>

<div class="history-container">
  <h2>🕐 Viewed Recipes History</h2>

  <?php
  if (!empty($historyRecords)) {
      foreach ($historyRecords as $record) {
          $dishName = htmlspecialchars($record['name']);
          $dishType = htmlspecialchars($record['type']);
          $viewedDate = date('M d, Y h:i A', strtotime($record['viewed_at']));
          
          echo "<div class='history-card'>";
          echo "  <div class='history-info'>";
          echo "    <h3>$dishName</h3>";
          echo "    <div class='history-meta'>";
          echo "      <span class='history-type'>$dishType</span>";
          echo "      <span class='history-date'>$viewedDate</span>";
          echo "    </div>";
          echo "  </div>";
          echo "  <div class='history-actions'>";
          echo "    <a href='cooking.php?dish_id=" . $record['dish_id'] . "'>View Recipe</a>";
          echo "    <button class='delete-btn' onclick='deleteHistory(" . $record['id'] . ")'>Delete</button>";
          echo "  </div>";
          echo "</div>";
      }
  } else {
      echo "<div class='empty-message'>🍽️ No history yet. Start exploring recipes!</div>";
  }
  ?>
</div>

<script>
function deleteHistory(historyId) {
    if (confirm('Are you sure you want to delete this history record?')) {
        fetch('delete_history.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'history_id=' + historyId
        })
        .then(res => res.text())
        .then(data => {
            data = data.trim();
            if (data === 'deleted') {
                location.reload();
            } else {
                alert('Error deleting history');
            }
        })
        .catch(error => {
            alert('Error: ' + error);
        });
    }
}
</script>

</body>
</html>
