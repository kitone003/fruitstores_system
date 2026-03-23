<?php
session_start();
require_once '../includes/data.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
    $product_id = (int)$_POST['product_id'];
    $quantity = max(1, (int)$_POST['quantity']);

    
    $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
    $stmt->bind_param("i", $product_id);
    $stmt->execute();
    $stmt->bind_result($stock);
    if ($stmt->fetch() && $stock >= $quantity) {
        if (isset($_SESSION['cart'][$product_id])) {
            $_SESSION['cart'][$product_id] += $quantity;
            if ($_SESSION['cart'][$product_id] > $stock) {
                $_SESSION['cart'][$product_id] = $stock;
            }
        } else {
            $_SESSION['cart'][$product_id] = $quantity;
        }
    }
    $stmt->close();
    header('Location: cart.php');
    exit;
}

// Handle remove from cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    $remove_id = (int)$_POST['remove'];
    unset($_SESSION['cart'][$remove_id]);
    header('Location: cart.php');
    exit;
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['quantities'] as $pid => $qty) {
        $pid = (int)$pid;
        $qty = max(1, (int)$qty);
        
        $stmt = $conn->prepare("SELECT stock FROM products WHERE id = ?");
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $stmt->bind_result($stock);
        if ($stmt->fetch()) {
            $_SESSION['cart'][$pid] = ($qty > $stock) ? $stock : $qty;
        }
        $stmt->close();
    }
    header('Location: cart.php');
    exit;
}

include '../includes/header.php';
?>

<style>
  body {
    font-family: "Segoe UI", sans-serif;
    margin: 0;
    background: #f4f6f8;
    color: #333;
  }

  nav {
    background-color: #2e8b57;
    padding: 12px 20px;
    text-align: center;
  }

  nav a {
    color: #fff;
    margin: 0 12px;
    text-decoration: none;
    font-weight: bold;
  }

  .cart-background {
    padding: 40px 10px;
    background-color: #f9f9f9;
    min-height: 100vh;
  }

  .cart-container {
    max-width: 900px;
    margin: auto;
    background: white;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }

  h2 {
    text-align: center;
    margin-bottom: 30px;
    color: #2e8b57;
  }

  .empty-cart {
    text-align: center;
    font-size: 1.1em;
  }

  .empty-cart a {
    color: #2e8b57;
    text-decoration: underline;
  }

  .cart-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
  }

  .cart-table th, .cart-table td {
    padding: 14px 12px;
    border-bottom: 1px solid #ddd;
    text-align: center;
  }

  .cart-table th {
    background-color: #2e8b57;
    color: white;
  }

  input[type="number"] {
    width: 60px;
    padding: 6px;
    border-radius: 5px;
    border: 1px solid #ccc;
    text-align: center;
  }

  button {
    background-color: #dc3545;
    color: white;
    border: none;
    padding: 7px 14px;
    border-radius: 5px;
    cursor: pointer;
  }

  button:hover {
    background-color: #c82333;
  }

  .checkout-btn {
    display: inline-block;
    padding: 10px 20px;
    background-color: #2e8b57;
    color: white;
    text-decoration: none;
    font-weight: bold;
    border-radius: 5px;
  }

  .checkout-btn:hover {
    background-color: #256a44;
  }

  form button[name="update_cart"] {
    background-color: #007bff;
    margin-top: 10px;
  }

  form button[name="update_cart"]:hover {
    background-color: #0062cc;
  }
</style>


<nav>
  <?php if (isset($_SESSION['user_id'])): ?>
    Welcome, <?= htmlspecialchars($_SESSION['name']) ?> |
    <a href="index.php">Home</a> |
    <a href="orders.php">My Orders</a> |
    <a href="logout.php">Logout</a>
  <?php else: ?>
    <a href="login.php">Login</a> |
    <a href="register.php">Register</a>
  <?php endif; ?>
</nav>


<div class="cart-background">
  <div class="cart-container">
    <h2>Your Shopping Cart</h2>

    <?php if (empty($_SESSION['cart'])): ?>
        <p class="empty-cart">Your cart is empty. <a href="index.php">Browse products</a>.</p>
    <?php else: ?>
        <form method="post">
        <table class="cart-table">
            <tr>
                <th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th>
            </tr>
            <?php
            $total = 0;
            foreach ($_SESSION['cart'] as $product_id => $qty):
                $stmt = $conn->prepare("SELECT name, price, stock FROM products WHERE id = ?");
                $stmt->bind_param("i", $product_id);
                $stmt->execute();
                $stmt->bind_result($name, $price, $stock);
                $stmt->fetch();
                $stmt->close();

                $subtotal = $price * $qty;
                $total += $subtotal;
            ?>
            <tr>
                <td><?= htmlspecialchars($name) ?></td>
                <td>Ksh <?= number_format($price, 2) ?></td>
                <td><input type="number" name="quantities[<?= $product_id ?>]" value="<?= $qty ?>" min="1" max="<?= $stock ?>"></td>
                <td>Ksh <?= number_format($subtotal, 2) ?></td>
                <td>
                    <button type="submit" name="remove" value="<?= $product_id ?>" onclick="return confirm('Remove this item?')">Remove</button>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3" style="text-align:right;"><strong>Total:</strong></td>
                <td colspan="2"><strong>Ksh <?= number_format($total, 2) ?></strong></td>
            </tr>
        </table>
        <button type="submit" name="update_cart">Update Cart</button>
        </form>

        <?php if (isset($_SESSION['user_id'])): ?>
          <p><a href="checkout.php" class="checkout-btn">Proceed to Checkout</a></p>
        <?php else: ?>
          <p><a href="login.php" class="checkout-btn">Login to checkout</a></p>
        <?php endif; ?>
    <?php endif; ?>
  </div>
</div>

