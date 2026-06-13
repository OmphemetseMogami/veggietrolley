<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VeggieTrolley - Fresh Vegetables Delivered</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="index.php">🥦 VeggieTrolley</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="hero-section text-center text-white py-5">
    <div class="container">
        <h1 class="display-4">Fresh Vegetables at Your Door</h1>
        <p class="lead">Connecting township vegetable sellers with buyers in your community</p>
        <a href="shop.php" class="btn btn-light btn-lg me-2">Shop Now</a>
        <a href="register.php" class="btn btn-outline-light btn-lg">Sell With Us</a>
    </div>
</div>

<!-- Features Section -->
<div class="container my-5">
    <div class="row text-center">
        <div class="col-md-4 mb-4">
            <div class="card p-4 h-100">
                <h3> Fresh Produce</h3>
                <p>Buy fresh vegetables directly from local township sellers in your area</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card p-4 h-100">
                <h3>💳 Safe Payments</h3>
                <p>Secure digital payments so sellers and buyers are always protected</p>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card p-4 h-100">
                <h3> Pre-Order</h3>
                <p>Pre-order your vegetables and get notified when your seller is nearby</p>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>