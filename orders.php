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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - VeggieTrolley</title>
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
                <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container my-5">
    <h2>My Orders</h2>

    <?php if($user_role == 'buyer'): ?>
        <!-- Buyer Orders -->
        <?php
        $result = mysqli_query($conn, "SELECT * FROM orders WHERE buyer_id='$user_id' ORDER BY created_at DESC");
        ?>
        <?php if(mysqli_num_rows($result) == 0): ?>
            <div class="alert alert-info mt-4">
                You have no orders yet. <a href="shop.php">Start Shopping</a>
            </div>
        <?php else: ?>
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-hover">
                <thead class="table-success">
                    <tr>
                        <th>Order ID</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td>R<?php echo $order['total_amount']; ?></td>
                        <td>
                            <?php
                            $status = $order['status'];
                            $badge = 'secondary';
                            if($status == 'confirmed') $badge = 'success';
                            if($status == 'pending') $badge = 'warning';
                            if($status == 'delivered') $badge = 'primary';
                            if($status == 'cancelled') $badge = 'danger';
                            ?>
                            <span class="badge bg-<?php echo $badge; ?>">
                                <?php echo ucfirst($status); ?>
                            </span>
                        </td>
                        <td><?php echo $order['created_at']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

    <?php else: ?>
        <!-- Seller Orders -->
        <?php
        $result = mysqli_query($conn, "SELECT orders.*, users.full_name, users.phone 
                                      FROM orders 
                                      JOIN order_items ON orders.id = order_items.order_id
                                      JOIN products ON order_items.product_id = products.id
                                      JOIN users ON orders.buyer_id = users.id
                                      WHERE products.seller_id='$user_id'
                                      GROUP BY orders.id
                                      ORDER BY orders.created_at DESC");
        ?>
        <?php if(mysqli_num_rows($result) == 0): ?>
            <div class="alert alert-info mt-4">
                No orders for your products yet.
            </div>
        <?php else: ?>
        <div class="table-responsive mt-4">
            <table class="table table-bordered table-hover">
                <thead class="table-success">
                    <tr>
                        <th>Order ID</th>
                        <th>Buyer Name</th>
                        <th>Buyer Phone</th>
                        <th>Total Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($order = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td>#<?php echo $order['id']; ?></td>
                        <td><?php echo $order['full_name']; ?></td>
                        <td><?php echo $order['phone']; ?></td>
                        <td>R<?php echo $order['total_amount']; ?></td>
                        <td>
                            <?php
                            $status = $order['status'];
                            $badge = 'secondary';
                            if($status == 'confirmed') $badge = 'success';
                            if($status == 'pending') $badge = 'warning';
                            if($status == 'delivered') $badge = 'primary';
                            if($status == 'cancelled') $badge = 'danger';
                            ?>
                            <span class="badge bg-<?php echo $badge; ?>">
                                <?php echo ucfirst($status); ?>
                            </span>
                        </td>
                        <td><?php echo $order['created_at']; ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/main.js"></script>
</body>
</html>