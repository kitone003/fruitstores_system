<?php
require_once '../includes/data.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

include '../includes/header.php';

$user_id = $_SESSION['user_id'];

$result = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$result->bind_param("i", $user_id);
$result->execute();
$res = $result->get_result();
?>

<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #f4f4f4;
    margin: 0;
    padding: 20px;
  }

  nav {
    background-color: #2e8b57;
    padding: 10px 15px;
    margin-bottom: 20px;
    text-align: center;
  }

  nav a {
    color: white;
    text-decoration: none;
    margin: 0 10px;
    font-weight: bold;
  }

  h2 {
    color: #333;
    margin-bottom: 20px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }

  th, td {
    padding: 12px 15px;
    text-align: left;
  }

  th {
    background-color: #2e8b57;
    color: white;
  }

  tr:nth-child(even) {
    background-color: #f9f9f9;
  }

  ul {
    margin: 0;
    padding-left: 20px;
  }

  p {
    font-size: 16px;
    color: #444;
  }

  .success {
    padding: 10px;
    background-color: #d4edda;
    border: 1px solid #c3e6cb;
    color: #155724;
    margin-bottom: 20px;
    border-radius: 4px;
  }
</style>


<nav>
  <a href="index.php">Home</a> |
  <a href="cart.php">Cart</a> |
  <a href="logout.php">Logout</a>
</nav>

<h2>My Orders</h2>

<?php if (isset($_GET['success'])): ?>
  <p class="success">✅ Order placed successfully!</p>
<?php endif; ?>

<?php if ($res->num_rows === 0): ?>
  <p>You have no orders.</p>
<?php else: ?>
  <table>
    <tr>
      <th>Order ID</th><th>Status</th><th>Total Price</th><th>Placed At</th><th>Items</th>
    </tr>
    <?php while ($order = $res->fetch_assoc()): ?>
    <tr>
      <td><?= $order['id'] ?></td>
      <td><?= htmlspecialchars($order['status']) ?></td>
      <td>$<?= number_format($order['total_price'], 2) ?></td>
      <td><?= $order['created_at'] ?></td>
      <td>
        <ul>
        <?php
          $stmt2 = $conn->prepare("SELECT product_id, quantity, price FROM order_items WHERE order_id = ?");
          $stmt2->bind_param("i", $order['id']);
          $stmt2->execute();
          $res_items = $stmt2->get_result();
          while ($item = $res_items->fetch_assoc()) {
              $stmt3 = $conn->prepare("SELECT name FROM products WHERE id = ?");
              $stmt3->bind_param("i", $item['product_id']);
              $stmt3->execute();
              $stmt3->bind_result($product_name);
              $stmt3->fetch();
              $stmt3->close();
              echo "<li>" . htmlspecialchars($product_name) . " x " . $item['quantity'] . " @ $" . number_format($item['price'], 2) . "</li>";
          }
          $stmt2->close();
        ?>
        </ul>
      </td>
    </tr>
    <?php endwhile; ?>
  </table>
<?php endif; ?>

<?php include '../includes/footer.php'; ?>
