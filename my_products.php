<?php
session_start();
include 'db.php';

// Only sellers can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'seller') {
    header('Location: login.php');
    exit();
}

$seller_id = $_SESSION['user_id'];

// Handle delete product
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM products WHERE id='$delete_id' AND seller_id='$seller_id'");
    header('Location: my_products.php');
    exit();
}

// Get all seller products
$result = mysqli_query($conn, "SELECT * FROM products WHERE seller_id='$seller_id' ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Products - VeggieTrolley</title>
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
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="add_product.php">Add Product</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h2>My Products</h2>
    <a href="add_product.php" class="btn btn-success mb-4">+ Add New Product</a>

    <?php if(mysqli_num_rows($result) == 0): ?>
        <div class="alert alert-info">You have no products yet. Add your first product!</div>
    <?php else: ?>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-success">
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while($product = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td>
                        <?php if($product['image']): ?>
                            <img src="uploads/<?php echo $product['image']; ?>" 
                                 width="60" height="60" style="object-fit:cover;">
                        <?php else: ?>
                            No image
                        <?php endif; ?>
                    </td>
                    <td><?php echo $product['name']; ?></td>
                    <td>R<?php echo $product['price']; ?></td>
                    <td><?php echo $product['quantity']; ?></td>
                    <td><?php echo $product['category']; ?></td>
                    <td><?php echo ucfirst($product['status']); ?></td>
                    <td>
                        <a href="edit_product.php?id=<?php echo $product['id']; ?>" 
                           class="btn btn-sm btn-warning">Edit</a>
                        <a href="my_products.php?delete=<?php echo $product['id']; ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirmDelete()">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>