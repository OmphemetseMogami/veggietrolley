<?php
session_start();
include 'db.php';

// Only logged in users can access this page
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['user_role'];
$user_name = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - VeggieTrolley</title>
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
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h2>Welcome, <?php echo $user_name; ?>! 👋</h2>
    <p class="text-muted">You are logged in as a <strong><?php echo ucfirst($user_role); ?></strong></p>

    <?php if($user_role == 'seller'): ?>
    <!-- Seller Dashboard -->
    <div class="row mt-4">
        <div class="col-md-4 mb-4">
            <div class="dashboard-card text-center">
                <h4>My Products</h4>
                <?php
                $result = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE seller_id='$user_id'");
                $row = mysqli_fetch_assoc($result);
                ?>
                <h2 class="text-success"><?php echo $row['total']; ?></h2>
                <a href="my_products.php" class="btn btn-success mt-2">View Products</a>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="dashboard-card text-center">
                <h4>Add New Product</h4>
                <p>List a new vegetable for sale</p>
                <a href="add_product.php" class="btn btn-success mt-2">Add Product</a>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="dashboard-card text-center">
                <h4>My Orders</h4>
                <p>View orders from buyers</p>
                <a href="orders.php" class="btn btn-success mt-2">View Orders</a>
            </div>
        </div>
    </div>

    <?php else: ?>
    <!-- Buyer Dashboard -->
    <div class="row mt-4">
        <div class="col-md-4 mb-4">
            <div class="dashboard-card text-center">
                <h4>Browse Shop</h4>
                <p>Find fresh vegetables near you</p>
                <a href="shop.php" class="btn btn-success mt-2">Go to Shop</a>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="dashboard-card text-center">
                <h4>My Orders</h4>
                <p>View your order history</p>
                <a href="orders.php" class="btn btn-success mt-2">View Orders</a>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="dashboard-card text-center">
                <h4>My Cart</h4>
                <p>View items in your cart</p>
                <a href="cart.php" class="btn btn-success mt-2">View Cart</a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>