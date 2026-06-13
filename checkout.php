<?php
session_start();
include 'db.php';

// Only buyers can checkout
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'buyer') {
    header('Location: login.php');
    exit();
}

// If cart is empty go back to shop
if (!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    header('Location: shop.php');
    exit();
}

$success = "";
$error = "";
$buyer_id = $_SESSION['user_id'];

// Handle order submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $total = 0;

    // Calculate total
    foreach ($_SESSION['cart'] as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Create order
    $sql = "INSERT INTO orders (buyer_id, total_amount, status) 
            VALUES ('$buyer_id', '$total', 'pending')";

    if (mysqli_query($conn, $sql)) {
        $order_id = mysqli_insert_id($conn);

        // Add order items
        foreach ($_SESSION['cart'] as $product_id => $item) {
            $price = $item['price'];
            $quantity = $item['quantity'];
            mysqli_query($conn, "INSERT INTO order_items (order_id, product_id, quantity, price) 
                                VALUES ('$order_id', '$product_id', '$quantity', '$price')");

            // Update product quantity
            mysqli_query($conn, "UPDATE products SET quantity = quantity - '$quantity' 
                                WHERE id='$product_id'");
        }

        // Clear cart
        $_SESSION['cart'] = array();
        $success = "Order placed successfully! Your seller will contact you soon.";
    } else {
        $error = "Something went wrong. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - VeggieTrolley</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="index.php">🥦 VeggieTrolley</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h2>Checkout</h2>

    <?php if($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
        <a href="shop.php" class="btn btn-success">Continue Shopping</a>
    <?php else: ?>

        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Order Summary -->
        <div class="dashboard-card mt-4">
            <h4>Order Summary</h4>
            <table class="table">
                <thead class="table-success">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    foreach($_SESSION['cart'] as $item):
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    ?>
                    <tr>
                        <td><?php echo $item['name']; ?></td>
                        <td>R<?php echo $item['price']; ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>R<?php echo $subtotal; ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total:</th>
                        <th>R<?php echo $total; ?></th>
                    </tr>
                </tfoot>
            </table>
        </div>

        <!-- Confirm Order -->
        <div class="dashboard-card mt-4">
            <h4>Confirm Your Order</h4>
            <p>By clicking confirm you agree to pay <strong>R<?php echo $total; ?></strong> for your order.</p>
            <form method="POST" action="checkout.php">
                <button type="submit" class="btn btn-success">Confirm Order</button>
                <a href="cart.php" class="btn btn-outline-danger ms-2">Cancel</a>
            </form>
        </div>

    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>