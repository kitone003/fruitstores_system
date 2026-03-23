<?php
require_once 'includes/data.php';
$name = $_GET['name'];
$sql = "SELECT * FROM orders WHERE customer_name='$name'";
$res = $conn->query($sql);

echo "<h2>Orders for $name</h2>";
while ($row = $res->fetch_assoc()) {
  echo "<p>Order ID: {$row['id']} | Product: {$row['product_id']} | Qty: {$row['quantity']} | Payment: {$row['payment_method']}</p>";
}
?>
