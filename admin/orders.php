<?php
require_once '../includes/auth_admin.php';
require_once '../includes/data.php';
include '../includes/header.php';?>

<style>
  body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    margin: 20px;
    background-color: grey;
  }

  nav {
    margin-bottom: 20px;
  }

  nav a {
    margin-right: 15px;
    text-decoration: none;
    color: black;
    font-weight: bold;
  }

  nav a:hover {
    text-decoration: underline;
  }

  h2 {
    color: green;
    margin-bottom: 15px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    background: grey;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  }

  th, td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
    vertical-align: top;
  }

  th {
    background-color: white;
    color: #444;
  }

  tr:nth-child(even) {
    background-color: grey;
  }

  ul {
    padding-left: 20px;
  }

  select {
    padding: 5px;
    border-radius: 4px;
    border: 1px solid #ccc;
  }

  input[type="submit"] {
    padding: 6px 12px;
    margin-top: 8px;
    background-color: #28a745;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
  }

  input[type="submit"]:hover {
    background-color: #218838;
  }
</style>
<?php

if (isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $status, $order_id);
    $stmt->execute();
    $stmt->close();
}

$result = $conn->query("SELECT orders.*, users.name FROM orders JOIN users ON orders.user_id = users.id ORDER BY created_at DESC");
?>

<nav>
  <a href="dashboard.php">Dashboard</a> |
  <a href="products.php">Products</a> |
  <a href="orders.php">Orders</a> |
  <a href="logout.php">Logout</a>
</nav>

<h2>Manage Orders</h2>

<table>
  <tr>
    <th>Order ID</th>
    <th>User</th>
    <th>Total Price</th>
    <th>Status</th>
    <th>Placed At</th>
    <th>Items</th>
    <th>Update Status</th>
  </tr>
  <?php while ($order = $result->fetch_assoc()): ?>
  <tr>
    <td><?= $order['id'] ?></td>
    <td><?= htmlspecialchars($order['name']) ?></td>
    <td>$<?= number_format($order['total_price'], 2) ?></td>
    <td><?= htmlspecialchars($order['status']) ?></td>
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
    <td>
      <form method="post" style="margin:0;">
        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
        <select name="status">
          <?php
          $statuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
          foreach ($statuses as $st) {
              $selected = $st === $order['status'] ? 'selected' : '';
              echo "<option value=\"$st\" $selected>$st</option>";
          }
          ?>
        </select><br><br>
        <input type="submit" name="update_status" value="Update">
      </form>
    </td>
  </tr>
  <?php endwhile; ?>
</table>

<?php include '../includes/footer.php'; ?>
