<?php
session_start();
require_once '../includes/data.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['name']);
    $password = $_POST['password'];

    if (!$username || !$password) {
        $error = 'Please fill all fields.';
    } else {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE  name = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($user_id, $hashed_password);
        if ($stmt->fetch()) {
            if (password_verify($password, $hashed_password)) {
                $_SESSION['user_id'] = $user_id;
                $_SESSION['name'] = $username;
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid credentials.';
            }
        } else {
            $error = 'Invalid credentials.';
        }
        $stmt->close();
    }
}

include '../includes/header.php';
?>
<style>
.auth-form {
    max-width: 350px;
    margin: 50px auto;
    padding: 20px;
    background: #e8f5e9; /* light green background */
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.auth-form h2 {
    text-align: center;
    margin-bottom: 20px;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block; /* ensures label is above input */
    margin-bottom: 5px;
    font-weight: bold;
}

.form-group input {
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

.auth-form button {
    width: 100%;
    padding: 10px;
    background-color: #2e7d32; /* dark green button */
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

.auth-form button:hover {
    background-color: #1b5e20;
}

.error {
    color: red;
    text-align: center;
    margin-bottom: 10px;
}
</style>

<div class="auth-form">
<h2>User Login</h2>

<?php if ($error): ?>
<p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <div class="form-group">
    <label>Username:
        <input type="text" name="name" required>
</div>
<div class="form-group">
    </label>
    <label>Password:
        <input type="password" name="password" required>
    </label>
    <button type="submit">Login</button>
</form>


<p>Don't have an account? <a href="register.php">Register here</a>.</p>

<?php include '../includes/footer.php'; ?>
