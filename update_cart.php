<?php
session_start();

// AJAX live update / remove
if (isset($_POST['ajax'])) {
    if (isset($_POST['remove'])) {
        $key = $_POST['remove'];
        unset($_SESSION['cart'][$key]);
        exit;
    }

    if (isset($_POST['key']) && isset($_POST['qty'])) {
        $key = $_POST['key'];
        $qty = intval($_POST['qty']);
        if ($qty > 0 && isset($_SESSION['cart'][$key])) {
            $_SESSION['cart'][$key]['quantity'] = $qty;
        } elseif ($qty <= 0) {
            unset($_SESSION['cart'][$key]);
        }
    }
    exit;
}

// Fallback for non-AJAX remove
if (isset($_POST['remove'])) {
    $remove_key = $_POST['remove'];
    unset($_SESSION['cart'][$remove_key]);
    header('Location: cart.php');
    exit;
}
?>
