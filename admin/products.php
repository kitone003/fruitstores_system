<?php
require_once '../includes/auth_admin.php';
require_once '../includes/data.php';
include '../includes/header.php';

$error = '';
$message = '';

if (isset($_POST['add_product'])) {
    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $stock = (int)$_POST['stock'];
    $image_path = null;

    if (!$name || $price <= 0 || $stock < 0) {
        $error = "Please fill valid product details.";
    } else {
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['image/jpeg','image/png','image/gif'];
            $maxSize = 2 * 1024 * 1024; // 2MB

            if (in_array($_FILES['image']['type'], $allowed) && $_FILES['image']['size'] <= $maxSize) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $image_path = 'images/' . uniqid() . '.' . $ext;
                if (!move_uploaded_file($_FILES['image']['tmp_name'], '../' . $image_path)) {
                    $error = "Failed to upload image.";
                }
            } else {
                $error = "Invalid image type or file size too large (max 2MB).";
            }
        }

        if (!$error) {
            $stmt = $conn->prepare("INSERT INTO products (name, description, price, stock, image) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("ssdss", $name, $description, $price, $stock, $image_path);
            if ($stmt->execute()) {
                $message = "Product added successfully.";
            } else {
                $error = "Database error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

$result = $conn->query("SELECT * FROM products ORDER BY created_at DESC");
?>

<nav>
  <a href="dashboard.php">Dashboard</a> |
  <a href="products.php">Products</a> |
  <a href="orders.php">Orders</a> |
  <a href="logout.php">Logout</a>
</nav>

<h2>Manage Products</h2>

<?php if ($error): ?>
<p class="error"><?= htmlspecialchars($error) ?></p>
<?php elseif ($message): ?>
<p class="message"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<h3>Add New Product</h3>
<form method="post" enctype="multipart/form-data">
  <label>Name:<br><input type="text" name="name" required></label><br><br>
  <label>Description:<br><textarea name="description"></textarea></label><br><br>
  <label>Price:<br><input type="number" name="price" step="0.01" min="0" required></label><br><br>
  <label>Stock:<br><input type="number" name="stock" min="0" required></label><br><br>
  <label>Image:<br><input type="file" name="image" accept="image/*" required></label><br><br>
  <button type="submit" name="add_product">Add Product</button>
</form>

<h3>Existing Products</h3>

<div class="product-grid">
<?php while ($row = $result->fetch_assoc()): ?>
  <div class="product-card">
    <h4><?= htmlspecialchars($row['name']) ?></h4>
    <p>Ksh <?= number_format($row['price'], 2) ?></p>
    <p><?= htmlspecialchars($row['description']) ?></p>
    <?php if ($row['image']): ?>
      <img src="../<?= htmlspecialchars($row['image']) ?>" alt="Product Image">
    <?php endif; ?>
    <form method="post" action="../users/add_to_cart.php">
      <input type="hidden" name="product_id" value="<?= $row['id'] ?>">
      <button type="submit">Add to Cart</button>
    </form>
  </div>
<?php endwhile; ?>
</div>

<style>
  .product-grid {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
  }
  .product-card {
    width: 200px;
    border: 1px solid #ccc;
    border-radius: 10px;
    padding: 10px;
    text-align: center;
  }
  .product-card img {
    width: 100%;
    height: auto;
    border-radius: 8px;
  }
</style>

<?php include '../includes/footer.php'; ?>
