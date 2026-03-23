<?php
require_once '../includes/data.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$sql = "SELECT * FROM products";
$params = [];

if ($q !== '') {
    $sql .= " WHERE name LIKE ?";
    $params[] = '%' . $q . '%';
}

$sql .= " ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);

if ($params) {
    $stmt->bind_param("s", $params[0]);
}

$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows === 0) {
    echo "<p style='color: gray;'>No products found.</p>";
} else {
    while ($row = $res->fetch_assoc()) {
        $img = !empty($row['image']) ? '../' . htmlspecialchars($row['image']) : '../images/fruit.jpg';
        echo "<div class='product-card'>
                <img src='{$img}' alt='" . htmlspecialchars($row['name']) . "width='150' height='150'>
                <h3>" . htmlspecialchars($row['name']) . "</h3>
                <p>Ksh " . number_format($row['price'], 2) . "</p>
                <form method='post' action='../users/add_to_cart.php'>
                    <input type='hidden' name='product_id' value='" . $row['id'] . "'>
                    <button type='submit'>Add to Cart</button>
                </form>
              </div>";
    }
}
$stmt->close();
$conn->close();
?>

