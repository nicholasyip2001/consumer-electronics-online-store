<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'techhouse');
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $address = trim($_POST['address'] ?? '');

    // ===== SERVER-SIDE VALIDATION =====
    if ($name === '' || $email === '' || $contact === '' || $address === '') {
        $error = "Please fill all required fields.";
    } elseif (!preg_match('/^[A-Za-z ]+$/', $name)) {
        $error = "Name should contain only letters and spaces.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!preg_match('/^[0-9]{8,15}$/', $contact)) {
        $error = "Contact number must be 8–15 digits only.";
    } elseif (empty($_SESSION['cart'])) {
        $error = "Your cart is empty.";
    } else {
        // All validation passed, proceed to process order and send email

        // ===== BUILD EMAIL CONTENT =====
        $total_amount = 0;
        $email_body = "<h1>Thank you for your order, " . htmlspecialchars($name) . "!</h1>";
        $email_body .= "<p>Here is a summary of your order. It will be shipped to the address provided below:</p>";
        $email_body .= "<p><b>Address:</b><br>" . nl2br(htmlspecialchars($address)) . "</p><hr>";
        $email_body .= "<table border='1' cellpadding='5' cellspacing='0' style='border-collapse: collapse; width: 100%;'>";
        $email_body .= "<tr style='background-color: #f2f2f2;'><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr>";

        foreach ($_SESSION['cart'] as $key => $item) {
            list($product_type, $product_id_str) = explode('_', $key);
            $product_id = intval($product_id_str);

            // Whitelist table names for security
            $table = '';
            if ($product_type == 'laptop') {
                $table = 'laptops';
            } elseif ($product_type == 'mouse') {
                $table = 'mouse';
            } elseif ($product_type == 'combo') {
                $table = 'combo';
            } else {
                continue; // Skip if product type is unknown
            }

            // === SECURITY FIX: Use Prepared Statements to prevent SQL Injection ===
            $stmt = $conn->prepare("SELECT name, price FROM `$table` WHERE id = ?");
            $stmt->bind_param("i", $product_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($result && $row = $result->fetch_assoc()) {
                $price = $row['price'];
                $quantity = $item['quantity'];
                $product_total = $price * $quantity;
                $total_amount += $product_total;

                // Add row to email body
                $email_body .= "<tr>";
                $email_body .= "<td>" . htmlspecialchars($row['name']) . "</td>";
                $email_body .= "<td style='text-align:center;'>" . $quantity . "</td>";
                $email_body .= "<td style='text-align:right;'>$" . number_format($price, 2) . "</td>";
                $email_body .= "<td style='text-align:right;'>$" . number_format($product_total, 2) . "</td>";
                $email_body .= "</tr>";
            }
            $stmt->close();
        }

        $email_body .= "<tr><td colspan='3' align='right'><b>Total:</b></td><td style='text-align:right;'><b>$" . number_format($total_amount, 2) . "</b></td></tr>";
        $email_body .= "</table>";
        $email_body .= "<br><p>Thank you for shopping at TechHouse!</p>";

        // ===== SEND EMAIL =====
        $to      = $email; // Send to the customer's email address
        $subject = 'Your TechHouse Order Confirmation';
        
        // Headers to send HTML email
        $headers = "MIME-Version: 1.0" . "\r\n";
        $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
        $headers .= 'From: TechHouse <f32ee@localhost>' . "\r\n"; // Your "from" address

        // Use the mail function
        mail($to, $subject, $email_body, $headers, '-ff32ee@localhost');

        // Clear cart after processing
        unset($_SESSION['cart']);

        // Display thank you message on the screen
        echo "<div class='checkout-container'>";
        echo "<h2>Thank you for your order, " . htmlspecialchars($name) . "!</h2>";
        echo "<p>Your order has been received and is being processed.</p>";
        echo "<p>A confirmation email has been sent to <strong>" . htmlspecialchars($email) . "</strong>.</p>";
        echo "</div>";
        exit; // Stop the script to prevent the form from re-rendering
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Checkout - TechHouse</title>
    <link rel="stylesheet" href="style.css" />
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

<div class="checkout-container">
    <h2>Checkout</h2>

    <?php if (isset($error)) echo "<p class='error-message' style='color:red;'>$error</p>"; ?>

    <form method="post" action="checkout.php" onsubmit="return validateForm()">
        <label for="name">*Name:</label>
        <input type="text" name="name" id="name" required placeholder="Enter your name here"><br>

        <label for="email">*E-mail:</label>
        <input type="email" name="email" id="email" required placeholder="Enter your Email ID here"><br>

        <label for="contact">*Contact Number:</label>
        <input type="text" name="contact" id="contact" required placeholder="Enter your Contact Number"><br>

        <label for="address">*Address:</label>
        <textarea name="address" id="address" rows="4" cols="40" required placeholder="Enter your Address here"></textarea><br>

        <h3>Order Summary</h3>
        <?php
        if (!empty($_SESSION['cart'])) {
            $total_amount = 0;
            echo "<table border='1' cellpadding='5'>";
            echo "<tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th></tr>";
            foreach ($_SESSION['cart'] as $key => $item) {
                list($product_type, $product_id_str) = explode('_', $key);
                $product_id = intval($product_id_str);

                $table = '';
                if ($product_type == 'laptop') {
                    $table = 'laptops';
                } elseif ($product_type == 'mouse') {
                    $table = 'mouse';
                } elseif ($product_type == 'combo') {
                    $table = 'combo';
                } else {
                    continue;
                }

                // SECURE VERSION: Use Prepared Statements
                $stmt = $conn->prepare("SELECT name, price FROM `$table` WHERE id = ?");
                $stmt->bind_param("i", $product_id);
                $stmt->execute();
                $result = $stmt->get_result();
                
                if ($result && $row = $result->fetch_assoc()) {
                    $price = $row['price'];
                    $quantity = $item['quantity'];
                    $product_total = $price * $quantity;
                    $total_amount += $product_total;

                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                    echo "<td>" . $quantity . "</td>";
                    echo "<td>$" . number_format($price, 2) . "</td>";
                    echo "<td>$" . number_format($product_total, 2) . "</td>";
                    echo "</tr>";
                }
                $stmt->close();
            }
            echo "<tr><td colspan='3' align='right'><b>Total:</b></td><td><b>$" . number_format($total_amount, 2) . "</b></td></tr>";
            echo "</table>";
        } else {
            echo "<p>Your cart is empty.</p>";
        }
        ?>
        <br>
        <button type="submit">Place Order</button>
    </form>
</div>

<script>
function validateForm() {
    var name = document.getElementById('name').value.trim();
    var email = document.getElementById('email').value.trim();
    var contact = document.getElementById('contact').value.trim();
    var address = document.getElementById('address').value.trim();

    var nameRegex = /^[A-Za-z ]+$/;
    var emailRegex = /^[\w.-]+@([\w-]+\.)+[\w-]{2,4}$/; // Improved Regex
    var contactRegex = /^[0-9]{8,15}$/;

    // === NAME ===
    if (!nameRegex.test(name)) {
        alert("Name should contain only letters and spaces.");
        document.getElementById('name').focus();
        return false;
    }

    // === EMAIL ===
    if (!emailRegex.test(email)) {
        alert("Please enter a valid email address.");
        document.getElementById('email').focus();
        return false;
    }

    // === CONTACT ===
    if (!contactRegex.test(contact)) {
        alert("Contact number must be 8–15 digits.");
        document.getElementById('contact').focus();
        return false;
    }

    // === ADDRESS ===
    if (address === '') {
        alert("Address field cannot be empty.");
        document.getElementById('address').focus();
        return false;
    }

    return true;
}
</script>
<br><br>
<footer>
    <small><i>Copyright &copy; 2025 TechHouse</i></small><br>
    <small><i>Email: <a href='mailto:TechHouse@gmail.com'>TechHouse@gmail.com</a></i></small>
</footer>
</body>
</html>