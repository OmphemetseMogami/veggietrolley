<?php
session_start();
include 'db.php';

// Only sellers can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'seller') {
    header('Location: login.php');
    exit();
}

$success = "";
$error = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $seller_id = $_SESSION['user_id'];
    $image = "";

    // Handle image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . '_' . $_FILES['image']['name'];
        $upload_path = 'uploads/' . $image_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            $image = $image_name;
        }
    }

    // Insert product into database
    $sql = "INSERT INTO products (seller_id, name, description, price, quantity, category, image) 
            VALUES ('$seller_id', '$name', '$description', '$price', '$quantity', '$category', '$image')";
    
    if (mysqli_query($conn, $sql)) {
        $success = "Product added successfully!";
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
    <title>Add Product - VeggieTrolley</title>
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
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Add Product Form -->
<div class="container">
    <div class="form-container">
        <h2 class="text-center mb-4">Add New Product</h2>

        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="add_product.php" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Product Name</label>
                <input type="text" name="name" class="form-control" 
                       placeholder="e.g. Fresh Spinach" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3" 
                          placeholder="Describe your product..."></textarea>
            </div>
            <div class="mb-3">
                <label>Price (R)</label>
                <input type="number" name="price" class="form-control" 
                       placeholder="e.g. 5" step="0.01" required>
            </div>
            <div class="mb-3">
                <label>Quantity Available</label>
                <input type="number" name="quantity" class="form-control" 
                       placeholder="e.g. 50" required>
            </div>
            <div class="mb-3">
                <label>Product Image</label>
                <input type="file" name="image" class="form-control" 
                       accept="image/*" onchange="previewImage(this)">
                <img id="image-preview" src="" class="mt-2 img-fluid" 
                     style="display:none; max-height:200px;">
            </div>
            <button type="submit" class="btn btn-success w-100">Add Product</button>
            <p class="text-center mt-3">
                <a href="dashboard.php">Back to Dashboard</a>
            </p>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>