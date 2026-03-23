<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Fruit Stores</title>
<style>
  html, body {
    margin: 0; padding: 0;
    height: 100%;
    font-family: Arial, sans-serif;
  }

  .hero {
    position: relative;
    height: 100vh;
    background-image: url('images/fruit.jpg');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    color: white;
  }

  .hero::before {
    content: "";
    position: absolute;
    top: 0; left: 0; right: 0; bottom: 0;
    background: rgba(0, 0, 0, 0.4);
    z-index: 1;
  }

  .hero-content {
    position: relative;
    z-index: 2;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    padding: 0 20px;
  }

  h1 {
    font-size: 3rem;
    margin: 0 0 15px;
    text-shadow: 2px 2px 6px rgba(0,0,0,0.7);
  }

  p {
    font-size: 1.3rem;
    margin-bottom: 30px;
    text-shadow: 1px 1px 4px rgba(0,0,0,0.7);
  }

  a.button {
    padding: 12px 30px;
    background: #4caf50;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    font-size: 1.1rem;
    margin: 0 10px;
    transition: background-color 0.3s ease;
  }

  a.button:hover {
    background: #388e3c;
  }

  .bottom-links {
    margin-top: 40px;
    font-size: 1rem;
  }

  .bottom-links a {
    color: #fff;
    text-decoration: underline;
    margin: 0 10px;
  }

  .bottom-links a:hover {
    color: #ccc;
  }
</style>
</head>
<body>

<div class="hero">
  <div class="hero-content">
    <h1>Welcome to Fruit Stores!</h1>
    <h3>Your online fresh fruit marketplace</h3>
    <div>
      <a href="user/index.php" class="button">Enter Store</a>
      <a href="admin/login.php" class="button">Admin Login</a>
    </div>

    <!-- ⬇️ Links inside the hero image -->
    <div class="bottom-links">
      <a href="about.php">About Us</a> |
      <a href="contact.php">Contact</a>
    </div>
  </div>
</div>

</body>
</html>
