<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $product_type = isset($_POST['product_type']) ? $_POST['product_type'] : '';

    if ($product_id > 0 && in_array($product_type, ['laptop', 'mouse', 'combo'])) {
        if (!isset($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $key = $product_type . '_' . $product_id; // Compound key to avoid clashes

        if (isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity']++;
        } else {
            $_SESSION['cart'][$key] = ['type' => $product_type, 'id' => $product_id, 'quantity' => 1];
        }
    }
}

$redirect_url = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header("Location: $redirect_url");
exit;
?>
