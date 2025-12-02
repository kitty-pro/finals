<?php
include 'session.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin') {
    header('Location: index.php'); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Products</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>Admin Product Management</h2>

<div class="form-center">
    <form id="product-form">
        <input type="hidden" name="id" id="product-id">
        <label>Name:</label>
        <input type="text" name="name" id="product-name" required>
        <label>Description:</label>
        <textarea name="description" id="product-description" rows="3"></textarea>
        <label>Price:</label>
        <input type="number" name="price" id="product-price" step="0.01" required>
        <label>Stock:</label>
        <input type="number" name="stock" id="product-stock" required>
        <label>Category:</label>
        <select name="category_id" id="product-category"></select>
        <label>Image:</label>
        <input type="file" name="image" id="product-image">
        <button type="submit">Save Product</button>
        <button type="button" id="reset-btn">Reset</button>
    </form>
</div>

<div id="products-list"></div>

<script src="js/main.js"></script>
</body>
</html>
