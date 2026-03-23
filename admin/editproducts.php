<?php
require_once '../includes/auth_admin.php';
require_once '../includes/data.php';

if (!isset($_GET['id'])) {
    header('Location: products.php');
    exit;
}

$id = (int)$_GET['id'];
$error = '';
$message = '';

$stmt = $conn->prepare("SELECT name, description, price, stock, image FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($name, $description, $price, $stock, $image);
if (!$stmt->fetch()) {
    $stmt->close();
    header('Location: products.php');
    exit;
}
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name_new = trim($_POST['name']);
    $desc_new = trim($_POST['description']);
    $price_new = (float)$_POST['price'];
    $stock_new = (int)$_POST['stock'];
    $image_path = $image;

    if (!$name_new || $price_new <= 0 || $stock_new < 0) {
        $error = "Please fill valid product details.";
    } else {
        if (!empty($_FILES['image']['name'])) {
            $allowed = ['image/jpeg','image/png','image/gif'];
            if (in_array($_FILES['image']['type'], $allowed)) {
                $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
                $image_path = 'uploads/' . uniqid() . '.' . $ext;
                if (!move_uploaded_file($_FILES['image']['tmp_name'], '../' . $image_path)) {
                    $error = "Failed to upload image.";
                }
            } else {
                $error = "Invalid image type.";
            }
        }
        if (!$error) {
            $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, image=? WHERE id=?");
            $stmt->bind_param("ssdisi", $name_new, $desc_new, $price_new, $stock_new, $image_path, $id);
            if ($stmt->execute()) {
                $message = "Product updated successfully.";
                $name = $name_new;
                $description = $desc_new;
                $price = $price_new;
                $stock = $stock_new;
                $image = $image_path;
            } else {
                $error = "DB error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}

include '../includes/header.php';
?>

<nav>
  <a href="dashboard.php">Dashboard</a> |
  <a href="products.php">Products</a> |
  <a href="orders.php">Orders</a> |
  <a href="logout.php">Logout</a>
</nav>

<h2>Edit Product</h2>

<?php if ($error): ?>
<p class="error"><?= htmlspecialchars($error) ?></p>
<?php elseif ($message): ?>
<p class="message"><?= htmlspecialchars($message) ?></p>
<?php endif; ?>

<form method="post" enctype="multipart/form-data">
  <label>Name:<br><input type="text" name="name" required value="<?= htmlspecialchars($name) ?>"></label><br><br>
  <label>Description:<br><textarea name="description"><?= htmlspecialchars($description) ?></textarea></label><br><br>
  <label>Price:<br><input type="number" name="price" step="0.01" min="0" required value="<?= htmlspecialchars($price) ?>"></label><br><br>
   <label>Stock:<br><input type="number" name="stock" min="0" required value="<?= htmlspecialchars($stock) ?>"></label><br><br>
  <label>Current Image:<br>
    <?php if ($image): ?>
      <img src="../<?= htmlspecialchars($image) ?>" alt="Product Image" class="product-image"><br>
    <?php else: ?>
      No image uploaded.<br>
    <?php endif; ?>
  </label><br>
  <label>Change Image:<br><input type="file" name="image" accept="image/*"></label><br><br>
  <button type="submit">Update Product</button>
</form>

<?php include '../includes/footer.php'; ?>

