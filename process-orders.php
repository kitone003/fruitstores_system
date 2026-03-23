<?php
include 'data.php';

$name = $_POST['customer_name'];
$product = $_POST['product_id'];
$qty = $_POST['quantity'];
$payment = $_POST['payment'];
$code = $_POST['mpesa_code'] ?? '';

$sql = "INSERT INTO orders (customer_name, product_id, quantity, payment_method, mpesa_code)
        VALUES ('$name', '$product', '$qty', '$payment', '$code')";

if ($conn->query($sql)) {
  echo "Order placed! <a href='../view-my-orders.php?name=" . urlencode($name) . "'>View your orders</a>";
} else {
  echo "Error: " . $conn->error;
}
?>
