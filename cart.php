<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>TechHouse - Cart</title>
  <link rel="stylesheet" href="style.css" />
  <style>
    .cart-table {
      border-collapse: collapse;
      width: 90%;
      margin: 20px auto;
      background: #fff;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .cart-table th, .cart-table td {
      border: 1px solid #ccc;
      padding: 10px;
      text-align: center;
    }
    .cart-table img {
      width: 60px;
      height: auto;
      border-radius: 5px;
      margin: 5px;
    }
    .btn {
      margin-left: 15px;
      background: #3a7bd5;
      color: white;
      padding: 11px 30px;
      border: none;
      border-radius: 8px;
      font-size: 1.05em;
      cursor: pointer;
      text-decoration: none; /* ✅ no underline */
      transition: 0.3s;
    }
    .btn:hover {
      background: #2f68b0;
    }
    .remove-btn {
      background: #d9534f;
      color: white;
      border: none;
      padding: 7px 14px;
      border-radius: 5px;
      cursor: pointer;
      transition: 0.3s;
    }
    .remove-btn:hover {
      background: #c9302c;
    }
  </style>
</head>
<body>
<header>
  <h1><a href="index.php" class="logo-link">TechHouse</a></h1>
  <nav>
    <ul>
      <li><a href="index.php">Home</a></li>
      <li><a href="products.html">Products</a></li>
      <li><a href="cart.php" class="active">Cart</a></li>
    </ul>
  </nav>
</header>

<section class="cart-section">
<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'techhouse');
if ($conn->connect_error) { die('Connection failed: ' . $conn->connect_error); }

echo "<h2 style='text-align:center;'>Your Cart</h2>";

if (!empty($_SESSION['cart'])) {
    echo "<table class='cart-table'>";
    echo "<tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr>";

    foreach ($_SESSION['cart'] as $key => $item) {
        list($product_type, $product_id_str) = explode('_', $key);
        $product_id = intval($product_id_str);
        $quantity = intval($item['quantity']);

        if ($product_type === 'laptop') {
            $table = 'laptops';
            $sql = "SELECT name, price, image_url FROM $table WHERE id = $product_id";
        } elseif ($product_type === 'mouse') {
            $table = 'mouse';
            $sql = "SELECT name, price, image_url FROM $table WHERE id = $product_id";
        } elseif ($product_type === 'combo') {
            $table = 'combo';
            // ✅ combo has two image columns
            $sql = "SELECT name, price, laptop_image_url, mouse_image_url FROM $table WHERE id = $product_id";
        } else {
            continue;
        }

        $result = $conn->query($sql);
        if ($result && $row = $result->fetch_assoc()) {
            $price = floatval($row['price']);
            $subtotal = $price * $quantity;

            echo "<tr class='cart-item' data-key='$key' data-price='$price'><td>";

            // ✅ Display correct image(s)
            if ($product_type === 'combo') {
                echo "<img src='" . htmlspecialchars($row['laptop_image_url']) . "' alt='Laptop'>";
                echo "<img src='" . htmlspecialchars($row['mouse_image_url']) . "' alt='Mouse'><br>";
            } else {
                echo "<img src='" . htmlspecialchars($row['image_url']) . "' alt='" . htmlspecialchars($row['name']) . "'><br>";
            }

            echo htmlspecialchars($row['name']);
            echo "</td><td>$" . number_format($price, 2) . "</td>";
            echo "<td><input type='number' class='qty-input' value='$quantity' min='1' style='width:60px;'></td>";
            echo "<td class='subtotal-cell'>$" . number_format($subtotal, 2) . "</td>";
            echo "<td><button type='button' class='remove-btn' data-key='$key'>Remove</button></td></tr>";
        }
    }

    echo "<tr><td colspan='3' align='right'><strong>Total:</strong></td><td id='cart-total'>$0.00</td><td></td></tr>";
    echo "</table>";
    echo "<div style='text-align:center; margin-top:25px;'>
            <a href='checkout.php' class='btn'>Proceed to Checkout</a>
          </div>";
} else {
    echo "<p style='text-align:center;'>Your cart is empty.</p>";
}
$conn->close();
?>
</section>

<script>
// === Live subtotal + total calculation + AJAX update ===
document.addEventListener("DOMContentLoaded", function() {
  const totalCell = document.getElementById('cart-total');

  function updateTotals() {
    let total = 0;
    document.querySelectorAll('.cart-item').forEach(item => {
      const price = parseFloat(item.dataset.price);
      const qty = parseInt(item.querySelector('.qty-input').value) || 0;
      const subtotal = price * qty;
      item.querySelector('.subtotal-cell').textContent = "$" + subtotal.toFixed(2);
      total += subtotal;
    });
    totalCell.textContent = "$" + total.toFixed(2);
  }

  async function updateServer(key, qty) {
    await fetch('update_cart.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `ajax=1&key=${encodeURIComponent(key)}&qty=${encodeURIComponent(qty)}`
    });
  }

  async function removeItem(key, row) {
    await fetch('update_cart.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `ajax=1&remove=${encodeURIComponent(key)}`
    });
    row.remove();
    updateTotals();
    if (document.querySelectorAll('.cart-item').length === 0) {
      document.querySelector('.cart-section').innerHTML = "<p style='text-align:center;'>Your cart is empty.</p>";
    }
  }

  document.querySelectorAll('.qty-input').forEach(input => {
    input.addEventListener('change', (e) => {
      const item = e.target.closest('.cart-item');
      const key = item.dataset.key;
      let qty = parseInt(e.target.value) || 1;
      if (qty < 1) qty = 1;
      e.target.value = qty;
      updateTotals();
      updateServer(key, qty);
    });
  });

  document.querySelectorAll('.remove-btn').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const key = e.target.dataset.key;
      const row = e.target.closest('.cart-item');
      removeItem(key, row);
    });
  });

  updateTotals();
});
</script>

<footer>
  <small><i>Copyright &copy; 2025 TechHouse</i></small><br>
  <small><i>Email: <a href="mailto:TechHouse@gmail.com">TechHouse@gmail.com</a></i></small>
</footer>
</body>
</html>
