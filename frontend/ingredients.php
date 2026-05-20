<?php
include "../backend/db.php";   // path correct ah paaru

$id = $_GET['id'] ?? 0;

// dish ingredients fetch
$sql = "
SELECT DISTINCT i.name
FROM ingredients i
JOIN dish_ingredients di ON i.id = di.ingredient_id
WHERE di.dish_id = $id
ORDER BY i.name
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ingredients</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f4;
        }
        .container {
            width: 500px;
            margin: 30px auto;
            background: #fff;
            padding: 20px;
            border-radius: 6px;
        }
        input {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
        }
        ul {
            list-style: none;
            padding: 0;
        }
        li {
            padding: 8px;
            border-bottom: 1px solid #ddd;
        }
    </style>

    <script>
        function searchIngredient() {
            let value = document.getElementById("search").value.toLowerCase();
            let items = document.querySelectorAll("li");

            items.forEach(item => {
                item.style.display =
                    item.innerText.toLowerCase().includes(value)
                    ? ""
                    : "none";
            });
        }
    </script>
</head>
<body>

<div class="container">
    <h2>Ingredients</h2>

    <input type="text" id="search" placeholder="Search ingredient..."
           onkeyup="searchIngredient()">

    <ul>
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
            <li><?php echo $row['name']; ?></li>
        <?php } ?>
    </ul>
</div>

</body>
</html>
