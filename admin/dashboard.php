<?php

require_once '../includes/auth_admin.php';
include '../includes/header.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style_admin.css">
</head>
<body>
    <div class="dashboard-container">
        <nav>
            <a href="dashboard.php">Dashboard</a> |
            <a href="products.php">Products</a> |
            <a href="orders.php">Orders</a> |
            <a href="logout.php">Logout</a>
        </nav>

        <h2>Admin Dashboard</h2>
        <p>Welcome, <?= htmlspecialchars($_SESSION['admin_username']) ?>!</p>

        <ul>
            <li><a href="products.php">Manage Products</a></li>
            <li><a href="orders.php">Manage Orders</a></li>
        </ul>
    </div>

    <?php include '../includes/footer.php'; ?>
</body>
</html>
