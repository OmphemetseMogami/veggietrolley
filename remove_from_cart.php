<?php
session_start();

// Remove item from cart
if (isset($_GET['id']) && isset($_SESSION['cart'][$_GET['id']])) {
    unset($_SESSION['cart'][$_GET['id']]);
}

// Go back to cart
header('Location: cart.php');
exit();
?>