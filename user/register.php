<?php
session_start();
require_once '../includes/data.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (!$username || !$email || !$password || !$confirm_password) {
        $error = 'Please fill all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Invalid email address.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        // Check if username or email exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE 'name' = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'Username or email already taken.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt2 = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt2->bind_param("sss", $username, $email, $hash);
            if ($stmt2->execute()) {
                $_SESSION['user_id'] = $stmt2->insert_id;
                $_SESSION['name'] = $name;
                header('Location: index.php');
                exit;
            } else {
                $error = 'Database error.';
            }
            $stmt2->close();
        }
        $stmt->close();
    }
}

include '../includes/header.php';
?>
<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}
.form-group {
    margin-bottom: 15px; /* space between each attribute */
}
body {
    font-family: Arial, sans-serif;
    background-color: #f0f0f0; /* light grey */
}
 h2 {
    background-color: green;
    text-align: center;
    margin-bottom: 20px;}

/* Header section */
.header-bar {
    background-color: green;
    color: white;
    padding: 20px;
    font-size: 22px;
    text-align: center;
    font-weight: bold;
}

/* Centering the form */
.page-content {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 70px); /* leave space for header */
}

/* Form box */
.form-container {
    background: #fff;
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
    width: 100%;
    max-width: 400px;
}

/* Labels and Inputs */
.form-container label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
    color: #444;
}
.form-container input[type="name"],
.form-container input[type="email"],
.form-container input[type="password"] 
.form-container input[type=" Confirm Password"] 
{
    width: 100%;
    display: block;
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 14px;
    outline: none;
    transition: border-color 0.3s ease;
}
.form-container input:focus {
    border-color: #ff5722;
}

/* Button */
.form-container button {
    width: 100%;
    background: #ff5722;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s ease;
}
.form-container button:hover {
    background: #e64a19;
}

/* Error message */
.error {
    background: #ffdddd;
    color: #d8000c;
    padding: 10px;
    border-radius: 6px;
    margin-bottom: 15px;
    font-size: 14px;
}

/* Links */
.form-container p {
    text-align: center;
    font-size: 14px;
    margin-top: 10px;
}
.form-container a {
    color: #ff5722;
    text-decoration: none;
}
.form-container a:hover {
    text-decoration: underline;
}
</style>

<div class="auth-form">
<h2>User Registration</h2>

<?php if ($error): ?>
<p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post">
    <div class="form-group">
    <label>name:
        <input type="text" name="name" required>
</div>
<div class="form-group">
    </label>
    <label>Email:
        <input type="email" name="email" required>
</div>
<div class="form-group">
    </label>
    <label>Password:
        <input type="password" name="password" required>
</div>
  <div class="form-group">
    </label>
    <label>Confirm Password:
        <input type="password" name="confirm_password" required>
</div>
        <div class="form-group">
    </label>
    <button type="submit">Register</button>
</div>
</form>


<p>Already have an account? <a href="login.php">Login here</a>.</p>

<?php include '../includes/footer.php'; ?>
