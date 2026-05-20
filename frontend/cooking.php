<?php
session_start();
include "../backend/db.php";

$user_id = $_SESSION['user_id'] ?? null;

if (!isset($_GET['dish_id'])) {
    echo "Dish not found";
    exit;
}

$dish_id = (int)$_GET['dish_id'];

/* Check favourite for THIS USER */
$isFavourite = false;

/* Logged in */
if ($user_id) {
    $check = mysqli_query(
        $conn,
        "SELECT id FROM favourites 
         WHERE user_id='$user_id' AND dish_id='$dish_id'"
    );
    if (mysqli_num_rows($check) > 0) {
        $isFavourite = true;
    }
}
/* Guest */
else {
    if (isset($_SESSION['guest_favourites']) &&
        in_array($dish_id, $_SESSION['guest_favourites'])) {
        $isFavourite = true;
    }
}


/* Dish details */
$dishQuery = mysqli_query($conn, "SELECT * FROM dishes WHERE id='$dish_id'");
$dish = mysqli_fetch_assoc($dishQuery);

/* Persons */
$persons = isset($_GET['persons']) ? (int)$_GET['persons'] : 1;

/* Ingredients */
$ingredients = mysqli_query(
    $conn,
    "SELECT * FROM ingredients WHERE dish_id='$dish_id'"
);

/* Cooking steps */
$steps = mysqli_query(
    $conn,
    "SELECT * FROM cooking_steps 
     WHERE dish_id='$dish_id' 
     ORDER BY step_number"
);

/* Add to history - automatically record when logged-in user views a recipe */
if ($user_id) {
    /* Check if this dish already exists in user's history */
    $checkHistory = mysqli_query($conn, "SELECT id FROM history WHERE user_id=$user_id AND dish_id=$dish_id");
    /* Only add if it doesn't exist */
    if (mysqli_num_rows($checkHistory) === 0) {
        mysqli_query($conn, "INSERT INTO history(user_id, dish_id) VALUES($user_id, $dish_id)");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title><?php echo $dish['name']; ?> - Cooking</title>
<link rel="stylesheet" href="cook.css">

<style>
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
    font-weight: 700;
    letter-spacing: 2px;
    text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
}

.container {
    max-width: 1000px;
    margin: 0 auto;
    background: rgba(255, 255, 255, 0.95);
    padding: 40px;
    border-radius: 25px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    backdrop-filter: blur(10px);
    border: 2px solid rgba(255, 255, 255, 0.2);
}


.recipe-card {
    background: linear-gradient(135deg, #fd79a8 0%, #fdcb6e 100%);
    padding: 40px;
    border-radius: 25px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
    text-align: center;
    margin-bottom: 40px;
    position: relative;
    overflow: hidden;
}
.recipe-card::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    animation: rotate 20s linear infinite;
}

@keyframes rotate {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

.recipe-card h2 {
    color: #2d3436;
    font-size: 32px;
    font-weight: 700;
    margin-bottom: 25px;
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    text-transform: capitalize;
    position: relative;
    z-index: 2;
}

.recipe-card img {
    max-width: 100%;
    height: auto;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    margin-top: 25px;
    transition: transform 0.4s ease, box-shadow 0.4s ease;
    position: relative;
    z-index: 2;
}

.recipe-card img:hover {
    transform: scale(1.05) rotate(1deg);
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
}

.star {
    font-size: 40px;
    cursor: pointer;
    color: #ddd;
    transition: all 0.4s ease;
    padding: 8px;
    border-radius: 50%;
    background: rgba(255,255,255,0.8);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    position: relative;
    z-index: 2;
}

.star.active {
    color: #ffd700;
    text-shadow: 0 0 15px rgba(255, 215, 0, 0.8);
    animation: pulse 1s ease-in-out;
}

.star:hover {
    transform: scale(1.3) rotate(10deg);
    color: #ffd700;
}

@keyframes pulse {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.1); }
}

.persons-center {
    text-align: center;
    margin: 40px 0;
    background: linear-gradient(135deg, #a29bfe 0%, #fd79a8 100%);
    padding: 30px;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    position: relative;
}

.persons-center::before {
    content: '👥';
    position: absolute;
    top: 10px;
    left: 20px;
    font-size: 30px;
}

.persons-center h2 {
    color: #2d3436;
    font-size: 28px;
    font-weight: 600;
    margin-bottom: 20px;
}

select {
    padding: 12px 20px;
    font-size: 18px;
    border: 3px solid #a29bfe;
    border-radius: 15px;
    background: white;
    cursor: pointer;
    transition: all 0.3s ease;
    min-width: 150px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

select:focus {
    outline: none;
     border-color: #fd79a8;
    box-shadow: 0 0 12px rgba(253, 121, 168, 0.5);
    transform: translateY(-3px);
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
}

h2::before {
    content: '📝';
    font-size: 30px;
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

table {
    width: 100%;
    border-collapse: collapse;
    background: rgba(255, 255, 255, 0.9);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    margin-bottom: 40px;
    border: 2px solid rgba(255, 255, 255, 0.5);
}

th, td {
    padding: 18px 20px;
    text-align: left;
    border-bottom: 2px solid rgba(255, 255, 255, 0.5);
}

th {
    background: linear-gradient(135deg, #e17055 0%, #fdcb6e 100%);
    color: white;
    font-weight: 600;
    font-size: 18px;
    text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

tr:nth-child(even) {
    background: rgba(162, 155, 254, 0.1);
}

tr:hover {
    background: rgba(253, 121, 168, 0.2);
    transition: background 0.3s ease;
    transform: scale(1.01);
}

ol {
    background: linear-gradient(135deg, #fdcb6e 0%, #fab1a0 100%);
    padding: 30px 40px;
    border-radius: 20px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    border-left: 6px solid #e17055;
    counter-reset: step-counter;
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
li {
    margin-bottom: 20px;
    font-size: 18px;
    color: #2d3436;
    line-height: 1.7;
    padding-left: 40px;
    position: relative;
    list-style: none;
}

li::before {
    content: counter(step-counter);
    counter-increment: step-counter;
    position: absolute;
    left: 0;
    top: 0;
    background: #e17055;
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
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
    .recipe-card {
        padding: 25px;
        margin-bottom: 20px;
    }
    .recipe-card h2 {
        font-size: 26px;
        flex-direction: column;
        gap: 10px;
    }
    .recipe-card img {
        margin-top: 15px;
    }
    .star {
        font-size: 35px;
    }
    .persons-center {
        padding: 20px;
        margin: 20px 0;
    }
    .persons-center::before {
        display: none;
    }
    .persons-center h2 {
        font-size: 24px;
    }
    select {
        font-size: 16px;
        padding: 10px 15px;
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
    table {
        font-size: 14px;
    }
    th, td {
        padding: 12px 15px;
    }
    ol {
        padding: 20px 25px;
    }
    li {
        font-size: 16px;
        margin-bottom: 15px;
        padding-left: 35px;
    }
    li::before {
        width: 25px;
        height: 25px;
        font-size: 12px;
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
<div class="recipe-card">

    <h2>
        <?php echo $dish['name']; ?>
        <span
            id="favStar"
            class="star <?php echo $isFavourite ? 'active' : ''; ?>"
            onclick="toggleFavourite(<?php echo $dish_id; ?>)"
        >★</span>
    </h2>

    <img src="../images/<?php echo $dish['image']; ?>" width="500">
</div>

<br>

<!-- Persons -->
<form method="get">
    <input type="hidden" name="dish_id" value="<?php echo $dish_id; ?>">
    <div class="persons-center">
    <h2>Select Persons</h2><br>
    <select name="persons" onchange="this.form.submit()">
        <?php
        for ($i = 1; $i <= 1000; $i++) {
            $selected = ($persons == $i) ? "selected" : "";
            echo "<option value='$i' $selected>$i Persons</option>";
        }
        ?>
    </select>
</div>


</form>

<br>

<h2>Ingredients</h2>
<table border="1" cellpadding="8">
<tr>
    <th>Ingredient</th>
    <th>Quantity</th>
</tr>

<?php while ($row = mysqli_fetch_assoc($ingredients)) { ?>
<tr>
    <td><?php echo $row['ingredient']; ?></td>
        <td><?php
                $qty = $row['quantity'] * $persons;
                $unit = isset($row['unit']) && trim($row['unit']) !== '' ? $row['unit'] : 'g';
                echo $qty . ' ' . $unit;
            ?></td>
</tr>
<?php } ?>
</table>

<h2>Cooking Steps</h2>
<ol>
<?php while ($step = mysqli_fetch_assoc($steps)) { ?>
<li><?php echo $step['step_text']; ?></li>
<?php } ?>
</ol>

<script>
function toggleFavourite(dishId) {

    fetch("toggle_favourite.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body: "dish_id=" + dishId
    })
    .then(res => res.text())
    .then(data => {

        const star = document.getElementById("favStar");
        data = data.trim();

        if (data === "added") {
            star.classList.add("active");
        }
        else if (data === "removed") {
            star.classList.remove("active");
        }
        else if (data === "login") {
            alert("Please login first");
        }
    });
}
</script>
</div>



</body>
</html>
