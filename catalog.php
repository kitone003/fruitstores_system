<?php
 include '../includes/header.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Fruit Catalog</title>
  <link rel="stylesheet" href="../CSS/style_user.css"> <!-- assuming centralized CSS -->
  <style>
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f0f0f0;
      background-image: url('../images/fruits.jpg'); /* Add this image */
      background-size: cover;
      background-repeat: no-repeat;
      background-attachment: fixed;
    }

    .catalog-container {
      max-width: 1000px;
      margin: 50px auto;
      background-color: rgba(255, 255, 255, 0.95);
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
    }

    h1 {
      text-align: center;
      color: #2d572c;
      margin-bottom: 30px;
    }

    #search {
      display: block;
      width: 100%;
      max-width: 400px;
      margin: 0 auto 30px;
      padding: 10px;
      font-size: 16px;
      border: 1px solid #ccc;
      border-radius: 8px;
    }

    #product-list {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      gap: 20px;
    }

    .product-card {
      background-color: #ffffff;
      border-radius: 10px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
      padding: 15px;
      text-align: center;
    }

    .product-card img {
      max-width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 10px;
    }

    .product-card h4 {
      color: #333;
      margin: 5px 0;
    }

    .product-card p {
      margin: 5px 0;
      color: #444;
    }

    .product-card button {
      padding: 8px 12px;
      background-color: #2d572c;
      color: white;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }

    .product-card button:hover {
      background-color: #3e8140;
    }
  </style>
</head>
<body>

<div class="catalog-container">
  <h1>Fruit Catalog</h1>
  <input type="text" id="search" placeholder="Search fruits..." onkeyup="searchProducts()" />
  <div id="product-list" class="product-grid"> </div>
</div>

<script>
  function loadProducts(query = '') {
    fetch('../php/search.php?q=' + query)
      .then(res => res.text())
      .then(data => document.getElementById('product-list').innerHTML = data);
  }

  function searchProducts() {
    const query = document.getElementById('search').value;
    loadProducts(query);
  }

  window.onload = () => loadProducts();
</script>

</body>
</html>
<?php include '../includes/footer.php'; ?>
