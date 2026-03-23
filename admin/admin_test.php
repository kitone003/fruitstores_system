<?php
$conn = new mysqli("localhost", "root", "", "fruits");
$conn->set_charset("utf8mb4");

$username = 'admin';
$password_input = 'admin234';

$stmt = $conn->prepare("SELECT id, password FROM admins WHERE username = ?");
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->bind_result($admin_id, $hashed_password);

if ($stmt->fetch()) {
    echo "<p><strong>From DB (hashed password):</strong> " . htmlspecialchars($hashed_password) . "</p>";

    if (password_verify($password_input, $hashed_password)) {
        echo "<p style='color:green;'>✅ Login successful. User ID: $admin_id</p>";
    } else {
        echo "<p style='color:red;'>❌ Password did not match.</p>";
    }
} else {
    echo "<p style='color:red;'>❌ Admin user not found.</p>";
}
$stmt->close();
