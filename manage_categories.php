<?php
// manage_categories.php - Admin interface for Category CRUD operations
include 'session.php';
include 'db.php';

// --- Security Check: Ensure only Admins can access ---
// Assuming you set a role in session upon login (e.g., 'admin')
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // Redirect to login or show an access denied message
    header("Location: login_register.php");
    exit;
}

$message = ''; // To store success or error messages

// --- 1. HANDLE CRUD ACTIONS ---

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- CREATE/UPDATE Category ---
    if (isset($_POST['category_name'])) {
        $name = trim($_POST['category_name']);
        $cat_id = (int)($_POST['category_id'] ?? 0);

        if (empty($name)) {
            $message = '<p class="message error">Category name cannot be empty.</p>';
        } else {
            try {
                if ($cat_id > 0) {
                    // UPDATE
                    $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
                    $stmt->execute([$name, $cat_id]);
                    $message = '<p class="message success">Category updated successfully!</p>';
                } else {
                    // CREATE
                    $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
                    $stmt->execute([$name]);
                    $message = '<p class="message success">Category added successfully!</p>';
                }
            } catch (PDOException $e) {
                // Check for duplicate entry error (common error code for MySQL/MariaDB)
                if ($e->getCode() == '23000') {
                    $message = '<p class="message error">Error: Category name already exists.</p>';
                } else {
                    $message = '<p class="message error">Database Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
                }
            }
        }
    }

    // --- DELETE Category ---
    if (isset($_POST['delete_id'])) {
        $delete_id = (int)$_POST['delete_id'];
        
        try {
            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$delete_id]);
            $message = '<p class="message success">Category deleted successfully!</p>';
        } catch (PDOException $e) {
             // Foreign key constraint violation check
             if ($e->getCode() == '23000') {
                $message = '<p class="message error">Error: Cannot delete category because products are still linked to it.</p>';
            } else {
                $message = '<p class="message error">Database Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
            }
        }
    }
}

// --- 2. HANDLE EDIT FETCH ---
$categoryToEdit = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id = ?");
    $stmt->execute([$edit_id]);
    $categoryToEdit = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$categoryToEdit) {
        $message = '<p class="message error">Category not found.</p>';
    }
}

// --- 3. FETCH ALL CATEGORIES (READ) ---
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories - Admin</title>
    <style>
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

        .admin-container {
            max-width: 900px;
            margin: 50px auto;
            padding: 30px;
            border-radius: 12px;
            background: white;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        body[data-theme="dark"] .admin-container {
             background: var(--color-surface-dark);
             box-shadow: 0 4px 20px rgba(0, 229, 255, 0.1);
        }
        
        .admin-container h2 {
            font-size: 2rem;
            color: var(--color-primary);
            margin-bottom: 25px;
            border-bottom: 2px solid var(--color-border);
            padding-bottom: 10px;
        }
        .admin-container h3 {
             color: var(--color-primary);
             margin-top: 30px;
             margin-bottom: 15px;
        }

        /* --- Forms & Inputs --- */
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .form-group input[type="text"] {
            width: calc(100% - 22px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            background-color: white;
            color: #222;
        }
        body[data-theme="dark"] .form-group input[type="text"] {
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
        }
        .btn-primary {
             background-color: var(--color-primary);
             color: var(--color-background-dark);
        }
        .btn:not(.btn-delete):not(.btn-back) {
            background-color: var(--color-primary);
            color: var(--color-background-dark);
        }
        .btn:hover {
            opacity: 0.9;
            box-shadow: 0 0 8px rgba(0, 229, 255, 0.5);
        }
        .btn-delete {
             background-color: #cc0000 !important;
             color: white !important;
        }
        .btn-delete:hover {
             background-color: #990000 !important;
        }
        .btn-back { /* Style for Dashboard Button */
             background-color: #34495e; 
             color: white;
             margin-bottom: 20px;
        }
        .btn-back:hover {
             background-color: #2c3e50;
             box-shadow: none;
        }

        /* --- Table Styling --- */
        .category-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .category-table th, .category-table td {
            border: 1px solid #ddd;
            padding: 12px 15px;
            text-align: left;
        }
        body[data-theme="dark"] .category-table th, 
        body[data-theme="dark"] .category-table td {
            border-color: #444;
            color: var(--color-text-dark);
        }
        .category-table th {
            background-color: #f0f0f0;
            color: #333;
        }
        body[data-theme="dark"] .category-table th {
             background-color: #333;
             color: #ccc;
        }
        .category-table tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        body[data-theme="dark"] .category-table tr:nth-child(even) {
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
    
    <a href="admin_dashboard.php" class="btn btn-back">⬅️ Go to Admin Dashboard</a>

    <h2>Category Management</h2>
    
    <?= $message ?>

    <h3><?= $categoryToEdit ? 'Edit Category' : 'Add New Category' ?></h3>
    <form method="post" action="manage_categories.php">
        <div class="form-group">
            <label for="category_name">Category Name:</label>
            <input type="text" id="category_name" name="category_name" 
                   value="<?= htmlspecialchars($categoryToEdit['name'] ?? '') ?>" required>
            <input type="hidden" name="category_id" value="<?= $categoryToEdit['id'] ?? 0 ?>">
        </div>
        <div class="action-btns" style="gap: 15px;">
            <button type="submit" class="btn">
                <?= $categoryToEdit ? 'Save Changes' : 'Add Category' ?>
            </button>
            <?php if ($categoryToEdit): ?>
                <a href="manage_categories.php" class="btn" style="background: gray; color: white;">Cancel Edit</a>
            <?php endif; ?>
        </div>
    </form>

    <hr style="margin: 30px 0; border-color: #eee;">
    <?php if ($categoryToEdit): ?>
        <hr style="margin: 30px 0; border-color: var(--color-primary);">
    <?php endif; ?>

    <h3>Existing Categories (<?= count($categories) ?>)</h3>
    <?php if (count($categories) > 0): ?>
        <table class="category-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td><?= $cat['id'] ?></td>
                        <td><?= htmlspecialchars($cat['name']) ?></td>
                        <td class="action-btns">
                            <a href="?edit_id=<?= $cat['id'] ?>" class="btn" style="padding: 8px 15px;">Edit</a>
                            
                            <form method="post" action="manage_categories.php" onsubmit="return confirm('Are you sure you want to delete the category \'<?= htmlspecialchars($cat['name']) ?>\'? This action cannot be undone.');">
                                <input type="hidden" name="delete_id" value="<?= $cat['id'] ?>">
                                <button type="submit" class="btn btn-delete" style="padding: 8px 15px;">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p style="margin-top: 20px;">No categories found. Please add a new one above.</p>
    <?php endif; ?>

</div>

</body>
</html>