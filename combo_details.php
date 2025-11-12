<?php
// combo_details.php

$conn = new mysqli('localhost', 'root', '', 'techhouse');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Adjust the table name and field names to match your actual schema
$sql = "SELECT * FROM combo WHERE id = $id";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Combo Details - TechHouse</title>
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
    echo "<span class='combo-label'>Combo Set</span>";
    echo "<div class='combo-images'>";
    echo "<img src='" . htmlspecialchars($row['laptop_image_url']) . "' alt='Macbook Air M4'>";
    echo "<img src='" . htmlspecialchars($row['mouse_image_url']) . "' alt='Logitech MX Master 3S'>";
    echo "</div>";
    echo "<h2>" . htmlspecialchars($row['name']) . "</h2>";
    echo "<h4>Combo Price: $" . number_format($row['price'], 2) . "</h4>";

    // Combo description line if available
    if (!empty($row['combo_specs'])) {
        echo "<div class='combo-specs-list'><strong>Combo Deal:</strong> " . nl2br(htmlspecialchars($row['combo_specs'])) . "</div>";
    }

    // Separate each product's specs
    echo "<div class='combo-specs-list'>";
    echo "<h3>Laptop Specs</h3>";
    echo "<pre style='font-family:inherit;'>" . htmlspecialchars($row['laptop_specs']) . "</pre>";
    echo "</div>";
    echo "<div class='combo-specs-list'>";
    echo "<h3>Mouse Specs</h3>";
    echo "<pre style='font-family:inherit;'>" . htmlspecialchars($row['mouse_specs']) . "</pre>";
    echo "</div>";

    // Add to Cart button
    echo "<form method='post' action='add_to_cart.php'>
        <input type='hidden' name='product_id' value='" . $row['id'] . "'>
        <input type='hidden' name='product_type' value='combo'>
        <button type='submit'>Add to Cart</button>
      </form>";

} else {
    echo "<p>Combo not found.</p>";
}
$conn->close();
?>
</section>

<footer>
    <small><i>Copyright &copy; 2025 TechHouse</i></small><br>
    <small><i>Email: <a href='mailto:TechHouse@gmail.com'>TechHouse@gmail.com</a></i></small>
</footer>
</body>
</html>
