<?php
require_once '../includes/data.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $address = trim($_POST['address']);
    $payment_method = $_POST['payment_method'];
    $mpesa_code = isset($_POST['mpesa_code']) ? trim($_POST['mpesa_code']) : '';

    if (!$address || !$payment_method) {
        $error = 'Please fill all required fields.';
    } elseif ($payment_method === 'm-pesa' && !$mpesa_code) {
        $error = 'Please enter your M-Pesa confirmation code.';
    } else {
        $total_price = 0;
        $cart = $_SESSION['cart'];
        $conn->begin_transaction();
        try {
            foreach ($cart as $pid => $qty) {
                $stmt = $conn->prepare("SELECT price, stock FROM products WHERE id = ? FOR UPDATE");
                $stmt->bind_param("i", $pid);
                $stmt->execute();
                $stmt->bind_result($price, $stock);
                if (!$stmt->fetch() || $stock < $qty) {
                    throw new Exception("Insufficient stock for product ID $pid");
                }
                $stmt->close();
                $total_price += $price * $qty;
            }

            // Save the order
            $stmt = $conn->prepare("INSERT INTO orders (user_id, total_price, status, payment_method, mpesa_code, address, created_at) 
                                    VALUES (?, ?, 'Pending', ?, ?, ?, NOW())");
            $stmt->bind_param("idsss", $_SESSION['user_id'], $total_price, $payment_method, $mpesa_code, $address);
            $stmt->execute();
            $order_id = $stmt->insert_id;
            $stmt->close();

            foreach ($cart as $pid => $qty) {
                $stmt = $conn->prepare("SELECT price FROM products WHERE id = ?");
                $stmt->bind_param("i", $pid);
                $stmt->execute();
                $stmt->bind_result($price);
                $stmt->fetch();
                $stmt->close();

                $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                $stmt->bind_param("iiid", $order_id, $pid, $qty, $price);
                $stmt->execute();
                $stmt->close();

                $stmt = $conn->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt->bind_param("ii", $qty, $pid);
                $stmt->execute();
                $stmt->close();
            }

            $conn->commit();
            unset($_SESSION['cart']);
            header('Location: orders.php?success=1');
            exit;

        } catch (Exception $e) {
            $conn->rollback();
            $error = $e->getMessage();
        }
    }
}

include '../includes/header.php';
?>

<nav class= "nav-bar">
  <a href="index.php">Home</a> |
  <a href="cart.php">Cart</a> |
  <a href="orders.php">My Orders</a> |
  <a href="logout.php">Logout</a>
</nav>
<style>

    /* Navigation Bar Container */
.nav-bar {
    background-color: #4CAF50; /* Green background */
    padding: 12px 0;
    text-align: center;
    border-radius: 5px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

/* Links inside the Nav Bar */
.nav-bar a {
    color: white;
    font-weight: bold;
    text-decoration: none;
    margin: 0 15px;
    padding: 8px 14px;
    transition: background-color 0.3s, color 0.3s;
    border-radius: 4px;
}


.nav-bar a:hover {
    background-color: white;
    color: #4CAF50;
}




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
        background: #ffd700;
        color: #d8000c;
        border: 1px solid #d8000c;
        padding: 10px;
        margin: 10px auto;
        max-width: 600px;
        border-radius: 5px;
    }
</style>

<div class= "checkout-background">
<div class="checkout-container">
    <h2>Checkout</h2>
    <p> if you are paying via mpesa pay to pochi la biashara</p>
    <p> nuber for payment is 0720234512</p>

    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="post" class="checkout-form">
        <label>Shipping Address:
            <textarea name="address" rows="4" required><?= isset($_POST['address']) ? htmlspecialchars($_POST['address']) : '' ?></textarea>
        </label>

        <label>Payment Method:
            <select name="payment_method" id="payment_method" required onchange="toggleMpesaField()">
                <option value="">Select</option>
                <option value="m-pesa" <?= (isset($_POST['payment_method']) && htmlspecialchars($_POST['payment_method']) === 'm-pesa') ? 'selected' : '' ?>>M-Pesa</option>
                <option value="pay on delivery" <?= (isset($_POST['payment_method']) && htmlspecialchars($_POST['payment_method']) === 'pay on delivery') ? 'selected' : '' ?>>Pay on Delivery</option>
            </select>
        </label>

        <div id="mpesa_code_field" style="display: none;">
            <label>M-Pesa Code:
                <input type="text" name="mpesa_code" value="<?= htmlspecialchars($mpesa_code ?? '') ?>">
            </label>
        </div>

        <button type="submit">Place Order</button>
    </form>
</div>
    </div>


<script>
function toggleMpesaField() {
    const payment = document.getElementById("payment_method").value;
    const mpesaField = document.getElementById("mpesa_code_field");
    mpesaField.style.display = (payment === 'm-pesa') ? 'block' : 'none';
}
window.addEventListener('DOMContentLoaded', toggleMpesaField);
window.onload = toggleMpesaField;
</script>

<?php include '../includes/footer.php'; ?>
