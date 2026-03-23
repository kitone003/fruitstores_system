<?php
$currentFile = basename($_SERVER['PHP_SELF']);
$authPages = ['login.php', 'register.php'];
$authClass = in_array($currentFile, $authPages) ? 'auth-background' : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>FRUITSTORE</title>
<link rel="stylesheet" href="/CSS/style_user.css" />
</head>
<body class="<?= $bodyclass ?>">
<div class="container">
<header>
  <h1>fruitstore </h1>
</header>
<hr>

