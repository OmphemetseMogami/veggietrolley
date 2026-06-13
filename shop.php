<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop - VeggieTrolley</title>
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
                    <li class="nav-item"><a class="nav-link" href="cart.php">Cart</a></li>
                    <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Shop Header -->
<div class="bg-light py-4 text-center">
    <h2>🛒 Fresh Vegetable Shop</h2>
    <p class="text-muted">Browse fresh vegetables from local township sellers</p>
</div>

<!-- Search Bar -->
<div class="container mt-4">
    <form method="GET" action="shop.php">
        <div class="input-group mb-4">
            <input type="text" name="search" class="form-control" 
                placeholder="Search for vegetables..." 
                value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
            <button class="btn btn-success" type="submit">Search</button>
        </div>
    </form>
</div>

<!-- Products Grid -->
<div class="container mb-5">
    <div class="row">
        <?php
        // Search functionality
        $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
        
        if ($search) {
            $sql = "SELECT products.*, users.full_name, users.phone 
                    FROM products 
                    JOIN users ON products.seller_id = users.id 
                    WHERE products.status='active' 
                    AND (products.name LIKE '%$search%' OR products.description LIKE '%$search%')
                    ORDER BY products.created_at DESC";
        } else {
            $sql = "SELECT products.*, users.full_name, users.phone 
                    FROM products 
                    JOIN users ON products.seller_id = users.id 
                    WHERE products.status='active' 
                    ORDER BY products.created_at DESC";
        }
        
        $result = mysqli_query($conn, $sql);
        
        if (mysqli_num_rows($result) == 0): ?>
            <div class="col-12 text-center">
                <p class="text-muted">No products found. Check back later!</p>
            </div>
        <?php else:
            while($product = mysqli_fetch_assoc($result)): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if($product['image']): ?>
                        <img src="uploads/<?php echo $product['image']; ?>" class="card-img-top product-img" alt="<?php echo $product['name']; ?>">
                    <?php else: ?>
                        <img src="https://via.placeholder.com/300x200?text=No+Image" class="card-img-top product-img" alt="No image">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $product['name']; ?></h5>
                        <p class="card-text"><?php echo $product['description']; ?></p>
                        <p class="card-text text-muted">Seller: <?php echo $product['full_name']; ?></p>
                        <p class="card-text text-muted">Contact: <?php echo $product['phone']; ?></p>
                        <p class="card-text"><strong class="text-success">R<?php echo $product['price']; ?></strong></p>
                        <p class="card-text">Available: <?php echo $product['quantity']; ?> parcels</p>
                        <?php if(isset($_SESSION['user_id']) && $_SESSION['user_role'] == 'buyer'): ?>
                            <a href="add_to_cart.php?id=<?php echo $product['id']; ?>" class="btn btn-success w-100">Add to Cart</a>
                        <?php else: ?>
                            <a href="login.php" class="btn btn-outline-success w-100">Login to Buy</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endwhile;
        endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>