<?php
require_once '../includes/data.php';
session_start();
include '../includes/header.php';
?>

<link rel="stylesheet" href="../css/style_user.css">

<nav>
  <?php if (isset($_SESSION['user_id'])): ?>
    Welcome, <?= htmlspecialchars($_SESSION['name']) ?> |
    <a href="cart.php">Cart</a> |
    <a href="orders.php">My Orders</a> |
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="login.php">Login</a> |
    <a href="register.php">Register</a>
  <?php endif; ?>
</nav>
<style>
    form {
        max-width: 600px;
        margin: 20px auto;
        background: #f9f9f9;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    label {
        font-weight: bold;
        display: block;
        margin-bottom: 10px;
    }
    textarea, select, input[type="text"] {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border-radius: 4px;
        border: 1px solid #ccc;
        box-sizing: border-box;
    }
    button[type="submit"] {
        padding: 12px 20px;
        background-color: #28a745;
        color: white;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-size: 16px;
        margin-top: 20px;
    }
    .error {
        background: #ffdddd;
        color: #d8000c;
        border: 1px solid #d8000c;
        padding: 10px;
        margin: 10px auto;
        max-width: 600px;
        border-radius: 5px;
    }
</style>


<h2>Available Fruits</h2>
<h3> for fresh and sweet fruits order here</h3> 

<div class="product-grid">
<?php
$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
if ($result->num_rows === 0) {
    echo "<p class='no-products'>No products found.</p>";
} else {
    while ($product = $result->fetch_assoc()) {
        echo '<div class="product-card">';
        if ($product['image']) {
            echo '<img src="../' . htmlspecialchars($product['image']) . '" alt="Product Image">';
        } else {
            echo '<img src="../images/fruit.jpg" alt="No Image">';
        }
        echo '<h3>' . htmlspecialchars($product['name']) . '</h3>';
        echo '<p>' . htmlspecialchars($product['description']) . '</p>';
        echo '<p class="price">Ksh ' . number_format($product['price'], 2) . '</p>';
        echo '<p class="stock">Stock: ' . $product['stock'] . '</p>';

        if ($product['stock'] > 0) {
            echo '<form method="post" action="cart.php">';
            echo '<input type="hidden" name="product_id" value="' . $product['id'] . '">';
            echo '<input type="number" name="quantity" value="1" min="1" max="' . $product['stock'] . '">';
            echo '<button type="submit" name="add_to_cart">Add to Cart</button>';
            echo '</form>';
        } else {
            echo '<p class="out-of-stock">Out of stock</p>';
        }

        echo '</div>';
    }
}
?>
<p><a href="/fruitstores/index.php" style="color:black;">← Back to Homepage</a></p>
</div>

<?php include '../includes/footer.php'; ?>
