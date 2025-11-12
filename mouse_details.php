<?php
// mouse_details.php

// Database connection (update credentials as needed)
$conn = new mysqli('localhost', 'root', "", 'techhouse');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Query mouse info
$sql = "SELECT * FROM mouse WHERE id = $id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Mouse Details - TechHouse</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1><a href="index.php" class="logo-link">TechHouse</a></h1>

    <nav>
        <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="products.html">Products</a></li>
            <li><a href="cart.php">Cart</a></li>
        </ul>
    </nav>
</header>

<section class="product-details">
<?php
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "<img src='" . htmlspecialchars($row['image_url']) . "' alt='Mouse' width='300'>";
    echo "<h2>" . htmlspecialchars($row['name']) . "</h2>";
    echo "<h4>$" . number_format($row['price'], 2) . "</h4>";
    echo "<p>" . nl2br(htmlspecialchars($row['specifications'])) . "</p>";
    // Add to Cart button
echo "<form method='post' action='add_to_cart.php'>
        <input type='hidden' name='product_id' value='" . $row['id'] . "'>
        <input type='hidden' name='product_type' value='mouse'>
        <button type='submit'>Add to Cart</button>
      </form>";

} else {
    echo "<p>Mouse not found.</p>";
}
$conn->close();
?>
</section>

<footer>
    <small><i>Copyright &copy; 2025 TechHouse</i></small>
    <br>
    <small><i>Email: <a href='mailto:TechHouse@gmail.com'>TechHouse@gmail.com</a></i></small>
</footer>
</body>
</html>
