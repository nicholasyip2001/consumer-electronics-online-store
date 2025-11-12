<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>TechHouse</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- Header -->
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

  <!-- Hero -->
  <section class="hero">
    <br>
    <h2>Welcome to TechHouse</h2>
    <p>Your one-stop shop for laptops and mouse.</p>
    <p>10% SALES. 10.10 </p>
    <a href="products.html" class="btn">Products</a>
    <br><br>
  </section>
  <!-- Featured Products -->
  <section class="featured">
    <h3>Featured Products</h3>
    <div class="grid">
      <div class="card">
        <img src="laptop.png" alt="Laptop">
        <h4>Macbook Air M4</h4>
        <p>$1,299</p>
       <a href="laptop_details.php?id=1" class="btn">View</a>
      </div>
      <div class="card">
        <img src="mouse.png" alt="Mouse">
        <h4>Logitech MX Master 3S</h4>
        <p>$100</p>
        <a href="mouse_details.php?id=1" class="btn">View</a>
      </div>
      <div class="card">
        <img src="Combo.png" alt="Combo">
        <h4>Combo Deal</h4>
        <p>$1,380</p>
       <a href="combo_details.php?id=1" class="btn">View</a>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
                <small><i>Copyright &copy; 2025 TechHouse</i></small>
                <br>
                <small><i>Email: <a href="mailto:TechHouse@gmail.com">TechHouse@gmail.com</a></i></small>
  </footer>
</body>
</html>
