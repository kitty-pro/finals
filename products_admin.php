<?php
// product_admin.php - Admin interface for Product CRUD operations
include 'session.php';
include 'db.php';

// --- SECURITY CHECK ---
if(!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin'){
    header('Location: login.php'); exit;
}

$errors = [];
$message = '';
$productToEdit = null; // Variable for editing mode

// --- 1. HANDLE DELETE ACTION ---
if(isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    
    // Fetch image name before deletion
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
    $stmt->execute([$delete_id]);
    $old_image = $stmt->fetchColumn();

    try {
        $stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
        $stmt->execute([$delete_id]);
        $message = '<p class="message success">Product deleted successfully!</p>';
        
        // Delete image file if it exists
        if($old_image && file_exists('uploads/' . $old_image)) {
             unlink('uploads/' . $old_image);
        }

    } catch(PDOException $e) {
        $errors[] = 'DB Error: Cannot delete product. Check if it\'s linked to orders.';
    }
    // Redirect to clear GET parameters
    header('Location: product_admin.php'); exit;
}

// --- 2. HANDLE EDIT FETCH ---
if(isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$edit_id]);
    $productToEdit = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$productToEdit) {
        $message = '<p class="message error">Product not found.</p>';
    }
}


// --- 3. HANDLE ADD / UPDATE PRODUCT (POST REQUEST) ---
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = trim($_POST['name']);
    $price = floatval($_POST['price']);
    $category = trim($_POST['category']); // Using 'category' column name based on your original SQL
    $product_id = $_POST['product_id'] ?? null;
    $current_image = $_POST['current_image'] ?? ''; 
    $description = trim($_POST['description'] ?? ''); // Added description for completeness

    if($name==='' || $price<=0 || $category==='') {
        $errors[] = "Product Name, Price, and Category are required.";
    }

    $image_name = $current_image; // Default to existing image name

    if(empty($errors)) {
        // Handle image upload
        if(!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK){
            $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
            $image_name = uniqid('prod_',true).'.'.$ext;
            
            // Move new image
            if(move_uploaded_file($_FILES['image']['tmp_name'],'uploads/'.$image_name)){
                // If updating and new image uploaded, delete old one
                if($product_id && $current_image && $current_image !== $image_name && file_exists('uploads/' . $current_image)) {
                    unlink('uploads/' . $current_image);
                }
            } else {
                 $errors[] = "Error uploading image file.";
                 $image_name = $current_image; // Revert if upload fails
            }
        }
        
        try{
            if($product_id){
                // UPDATE
                $stmt = $pdo->prepare("UPDATE products SET name=?, price=?, category=?, description=?, image=? WHERE id=?");
                // Note: Description column assumed to exist for completeness.
                $stmt->execute([$name, $price, $category, $description, $image_name, $product_id]);
                $message = '<p class="message success">Product updated successfully!</p>';
            } else {
                // INSERT
                $stmt = $pdo->prepare("INSERT INTO products(name, price, category, description, image, created_at) VALUES(?,?,?,?,?,NOW())");
                // Note: Description column assumed to exist for completeness.
                $stmt->execute([$name, $price, $category, $description, $image_name]);
                $message = '<p class="message success">Product added successfully!</p>';
            }
            // Redirect to prevent form resubmission and clear GET parameters
            header('Location: product_admin.php'); 
            exit;
        } catch(PDOException $e){
            $errors[]='DB Error: ' . htmlspecialchars($e->getMessage());
        }
    }
}

// --- 4. FETCH PRODUCTS (READ) ---
// Using the simple SELECT * query as in your original code
$products = $pdo->query("SELECT * FROM products ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Products</title>
<style>
    /* 🌠 Tech Admin Look CSS */
    :root {
        --color-primary: #00e5ff; /* Cyan/Electric Blue */
        --color-background-dark: #121217;
        --color-surface-dark: #1d1d23;
        --color-text-dark: #e8e8ff;
        --color-border: #333333;
    }

    body {
        background-color: #f4f4f9;
        color: #222;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin: 0;
        padding: 0;
        transition: background-color 0.4s, color 0.4s;
    }
    body[data-theme="dark"] {
        background-color: var(--color-background-dark);
        color: var(--color-text-dark);
    }
    /* Theme switching is usually done via JS/cookie, added for completeness */
    body[data-theme="dark"] .admin-container {
         background: var(--color-surface-dark);
         box-shadow: 0 4px 20px rgba(0, 229, 255, 0.1);
    }

    .admin-container {
        max-width: 1200px;
        margin: 50px auto;
        padding: 30px;
        border-radius: 12px;
        background: white;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    
    .admin-container h2 {
        font-size: 2rem;
        color: var(--color-primary);
        margin-bottom: 25px;
        border-bottom: 2px solid #ddd;
        padding-bottom: 10px;
    }
    body[data-theme="dark"] .admin-container h2 {
        border-bottom-color: var(--color-border);
    }
    .admin-container h3 {
         color: var(--color-primary);
         margin-top: 30px;
         margin-bottom: 15px;
    }
    .form-section {
        border: 1px solid #ddd;
        padding: 20px;
        border-radius: 8px;
        margin-bottom: 30px;
    }
    body[data-theme="dark"] .form-section {
        border-color: #444;
    }

    /* --- Forms & Inputs --- */
    form label {
        display: block;
        margin-bottom: 15px;
        font-weight: bold;
    }
    form input[type="text"], 
    form input[type="number"], 
    form textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        background-color: white;
        color: #222;
        box-sizing: border-box;
        margin-top: 5px;
    }
    form textarea {
        resize: vertical;
        min-height: 80px;
    }
    body[data-theme="dark"] form input[type="text"], 
    body[data-theme="dark"] form input[type="number"], 
    body[data-theme="dark"] form textarea {
        background-color: #2b2b35;
        border-color: var(--color-border);
        color: var(--color-text-dark);
    }
    
    /* --- Buttons --- */
    .btn {
        padding: 10px 18px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        text-decoration: none;
        display: inline-block;
        transition: background-color 0.3s, box-shadow 0.3s;
        margin-right: 10px;
    }
    .btn-primary {
         background-color: var(--color-primary);
         color: var(--color-background-dark);
    }
    .btn-primary:hover {
        opacity: 0.9;
        box-shadow: 0 0 8px rgba(0, 229, 255, 0.5);
    }
    .btn-delete {
         background-color: #cc0000 !important;
         color: white !important;
         padding: 5px 10px; /* Smaller in table */
    }
    .btn-delete:hover {
         background-color: #990000 !important;
    }
    .btn-back { 
         background-color: #34495e; 
         color: white;
         margin-bottom: 20px;
    }
    .btn-back:hover {
         background-color: #2c3e50;
         box-shadow: none;
    }
    .btn-edit {
         background-color: #008000;
         color: white;
         padding: 5px 10px;
    }
    .btn-edit:hover {
         background-color: #006400;
    }

    /* --- Table Styling --- */
    .product-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }
    .product-table th, .product-table td {
        border: 1px solid #ddd;
        padding: 12px 15px;
        text-align: left;
    }
    body[data-theme="dark"] .product-table th, 
    body[data-theme="dark"] .product-table td {
        border-color: #444;
        color: var(--color-text-dark);
    }
    .product-table th {
        background-color: #f0f0f0;
        color: #333;
    }
    body[data-theme="dark"] .product-table th {
         background-color: #333;
         color: #ccc;
    }
    .product-table tr:nth-child(even) {
        background-color: #f9f9f9;
    }
    body[data-theme="dark"] .product-table tr:nth-child(even) {
         background-color: #24242e;
    }
    .action-btns {
        display: flex;
        gap: 8px;
        align-items: center;
    }

    /* --- Message Box --- */
    .message {
        padding: 10px;
        margin-bottom: 20px;
        border-radius: 6px;
        font-weight: bold;
    }
    .error { 
        background-color: #fdd; 
        color: #a00;
        border: 1px solid #a00;
    }
    .success { 
        background-color: #ddf; 
        color: #008000;
        border: 1px solid #008000;
    }
    body[data-theme="dark"] .error {
         background-color: #400;
         color: #fdd;
         border-color: #a00;
    }
    body[data-theme="dark"] .success {
         background-color: #040;
         color: #dfd;
         border-color: #0a0;
    }
</style>
</head>
<body data-theme="<?= $_COOKIE['theme'] ?? 'light' ?>">

<div class="admin-container">

    <a href="admin_dashboard.php" class="btn btn-back">⬅️ Go to Dashboard</a>
    <h2>Manage Products</h2>
    
    <?php 
    echo $message; 
    
    if(!empty($errors)){ 
        echo '<div class="message error"><ul>';
        foreach($errors as $e) {
            echo "<li>$e</li>"; 
        }
        echo '</ul></div>';
    }
    ?>

    <div class="form-section">
        <h3><?= $productToEdit ? 'Edit Product: ' . htmlspecialchars($productToEdit['name']) : 'Add New Product' ?></h3>
        
        <form method="post" action="product_admin.php" enctype="multipart/form-data">
            
            <input type="hidden" name="product_id" value="<?= htmlspecialchars($productToEdit['id'] ?? '') ?>">
            <input type="hidden" name="current_image" value="<?= htmlspecialchars($productToEdit['image'] ?? '') ?>">

            <label>
                Name: 
                <input type="text" name="name" value="<?= htmlspecialchars($productToEdit['name'] ?? '') ?>" required>
            </label>

            <label>
                Price (₱): 
                <input type="number" step="0.01" name="price" value="<?= htmlspecialchars($productToEdit['price'] ?? '') ?>" required>
            </label>

            <label>
                Category: 
                <input type="text" name="category" value="<?= htmlspecialchars($productToEdit['category'] ?? '') ?>" required>
            </label>
            
            <label>
                Description: 
                <textarea name="description"><?= htmlspecialchars($productToEdit['description'] ?? '') ?></textarea>
            </label>

            <label>
                Image: 
                <input type="file" name="image">
                <?php if ($productToEdit && $productToEdit['image']): ?>
                    <p style="margin-top: 10px;">Current Image: 
                        <img src='uploads/<?= htmlspecialchars($productToEdit['image']) ?>' width='50' style='vertical-align: middle; border: 1px solid #444; border-radius: 4px;'>
                    </p>
                <?php endif; ?>
            </label>

            <div class="action-btns">
                <button type="submit" class="btn btn-primary">
                    <?= $productToEdit ? 'Save Changes' : 'Add New Product' ?>
                </button>
                <?php if ($productToEdit): ?>
                    <a href="products_admin.php" class="btn" style="background: gray; color: white;">Cancel Edit</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <h3>Existing Products (<?= count($products) ?>)</h3>
    <?php if (count($products) > 0): ?>
    <table class="product-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Image</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($products as $p): ?>
            <tr>
                <td><?= $p['id'] ?></td>
                <td>
                    <?php if($p['image']): ?>
                        <img src='uploads/<?= htmlspecialchars($p['image']) ?>' width='50' height='50' style="object-fit: cover; border-radius: 4px;">
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td>$<?= number_format($p['price'], 2) ?></td>
                <td><?= htmlspecialchars($p['category']) ?></td>
                <td class="action-btns">
                    <a href="?edit_id=<?= $p['id'] ?>" class="btn btn-edit">Edit</a>
                    <a href="?delete_id=<?= $p['id'] ?>" 
                       class="btn btn-delete" 
                       onclick="return confirm('Are you sure you want to delete \'<?= htmlspecialchars($p['name']) ?>\'?');">Delete</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php else: ?>
        <p style="margin-top: 20px;">No products found.</p>
    <?php endif; ?>
</div>

</body>
</html>