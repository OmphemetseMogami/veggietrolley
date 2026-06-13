<?php
session_start();
include 'db.php';

// Only buyers can add to cart
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'buyer') {
    header('Location: login.php');
    exit();
}

// Get product id from URL
$product_id = $_GET['id'];

// Get product details from database
$result = mysqli_query($conn, "SELECT * FROM products WHERE id='$product_id' AND status='active'");
$product = mysqli_fetch_assoc($result);

if ($product) {
    // Add to cart session
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array();
    }

    if (isset($_SESSION['cart'][$product_id])) {
        // If already in cart increase quantity
        $_SESSION['cart'][$product_id]['quantity']++;
    } else {
        // Add new item to cart
        $_SESSION['cart'][$product_id] = array(
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => 1,
            'image' => $product['image']
        );
    }
}

// Go back to shop
header('Location: shop.php');
exit();
?>