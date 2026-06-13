<?php
session_start();
include 'db.php';

// Only sellers can access this page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'seller') {
    header('Location: login.php');
    exit();
}

$seller_id = $_SESSION['user_id'];
$success = "";
$error = "";

// Get product details
$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id' AND seller_id='$seller_id'");
$product = mysqli_fetch_assoc($result);

// If product not found redirect back
if (!$product) {
    header('Location: my_products.php');
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $price = mysqli_real_escape_string($conn, $_POST['price']);
    $quantity = mysqli_real_escape_string($conn, $_POST['quantity']);
    $category = mysqli_real_escape_string($conn, $_POST['category']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    $image = $product['image'];

    // Handle new image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $image_name = time() . '_' . $_FILES['image']['name'];
        $upload_path = 'uploads/' . $image_name;
        if (move_uploaded_file($_FILES['image']['tmp_name'], $upload_path)) {
            $image = $image_name;
        }
    }

    // Update product in database
    $sql = "UPDATE products SET 
            name='$name', 
            description='$description', 
            price='$price', 
            quantity='$quantity', 
            category='$category',
            status='$status',
            image='$image'
            WHERE id='$id' AND seller_id='$seller_id'";

    if (mysqli_query($conn, $sql)) {
        $success = "Product updated successfully!";
        // Refresh product data
        $result = mysqli_query($conn, "SELECT * FROM products WHERE id='$id'");
        $product = mysqli_fetch_assoc($result);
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
    <title>Edit Product - VeggieTrolley</title>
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
                <li class="nav-item"><a class="nav-link" href="my_products.php">My Products</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- Edit Product Form -->
<div class="container">
    <div class="form-container">
        <h2 class="text-center mb-4">Edit Product</h2>

        <?php if($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" action="edit_product.php?id=<?php echo $id; ?>" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Product Name</label>
                <input type="text" name="name" class="form-control" 
                       value="<?php echo $product['name']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="3"><?php echo $product['description']; ?></textarea>
            </div>
            <div class="mb-3">
                <label>Price (R)</label>
                <input type="number" name="price" class="form-control" 
                       value="<?php echo $product['price']; ?>" step="0.01" required>
            </div>
            <div class="mb-3">
                <label>Quantity Available</label>
                <input type="number" name="quantity" class="form-control" 
                       value="<?php echo $product['quantity']; ?>" required>
            </div>
            <div class="mb-3">
                <label>Category</label>
                <select name="category" class="form-control">
                    <option value="leafy" <?php echo $product['category']=='leafy'?'selected':''; ?>>Leafy Vegetables</option>
                    <option value="root" <?php echo $product['category']=='root'?'selected':''; ?>>Root Vegetables</option>
                    <option value="fruit" <?php echo $product['category']=='fruit'?'selected':''; ?>>Fruit Vegetables</option>
                    <option value="other" <?php echo $product['category']=='other'?'selected':''; ?>>Other</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Status</label>
                <select name="status" class="form-control">
                    <option value="active" <?php echo $product['status']=='active'?'selected':''; ?>>Active</option>
                    <option value="inactive" <?php echo $product['status']=='inactive'?'selected':''; ?>>Inactive</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Product Image</label>
                <?php if($product['image']): ?>
                    <div class="mb-2">
                        <img src="uploads/<?php echo $product['image']; ?>" 
                             class="img-fluid" style="max-height:150px;">
                    </div>
                <?php endif; ?>
                <input type="file" name="image" class="form-control" 
                       accept="image/*" onchange="previewImage(this)">
                <img id="image-preview" src="" class="mt-2 img-fluid" 
                     style="display:none; max-height:200px;">
            </div>
            <button type="submit" class="btn btn-success w-100">Update Product</button>
            <p class="text-center mt-3">
                <a href="my_products.php">Back to My Products</a>
            </p>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>