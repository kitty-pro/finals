<?php
include 'session.php';
include 'db.php';

// Only admin allowed
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login_register.php");
    exit;
}

// COUNT PRODUCTS
$p = $pdo->query("SELECT COUNT(*) FROM products");
$totalProducts = $p->fetchColumn();

// COUNT USERS
$u = $pdo->query("SELECT COUNT(*) FROM users");
$totalUsers = $u->fetchColumn();

// COUNT ORDERS
$o = $pdo->query("SELECT COUNT(*) FROM orders");
$totalOrders = $o->fetchColumn();

// COUNT CATEGORIES
$c = $pdo->query("SELECT COUNT(*) FROM categories");
$totalCategories = $c->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard</title>
<link rel="stylesheet" href="style.css">

<style>
/* ========= TECH DASHBOARD LAYOUT ========== */

.admin-wrapper {
    display: flex;
    min-height: 100vh;
}

/* ---------- SIDEBAR ---------- */
.admin-sidebar {
    width: 250px;
    background: #111827;
    padding: 20px;
    color: #fff;
    box-shadow: 3px 0 10px rgba(0,0,0,0.4);
}

.admin-sidebar h2 {
    text-align: center;
    font-size: 1.6rem;
    margin-bottom: 25px;
    letter-spacing: 1px;
    color: #0ab9ff;
}

.admin-sidebar a {
    display: block;
    padding: 12px 15px;
    color: #cbd5e1;
    border-radius: 6px;
    margin-bottom: 10px;
    transition: .3s;
}

.admin-sidebar a:hover {
    background: #0ab9ff;
    color: #fff;
    transform: translateX(5px);
}

/* ---------- MAIN CONTENT ---------- */
.admin-main {
    flex: 1;
    padding: 30px;
}

.admin-title {
    font-size: 2rem;
    font-weight: bold;
    color: #0ab9ff;
    margin-bottom: 25px;
}

/* ---------- CARDS ---------- */
.admin-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
    gap: 20px;
}

.admin-card {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    border-left: 6px solid #0ab9ff;
    box-shadow: 0 3px 12px rgba(0,0,0,0.15);
    transition: .2s;
}

body[data-theme="dark"] .admin-card {
    background: #1e1e1e;
    box-shadow: 0 3px 12px rgba(0,0,0,0.5);
}

.admin-card:hover {
    transform: translateY(-5px);
}

.admin-card h3 {
    font-size: 1.2rem;
    margin-bottom: 10px;
    color: #0ab9ff;
}

.admin-card p {
    font-size: 1rem;
    color: #333;
}

body[data-theme="dark"] .admin-card p {
    color: #ddd;
}

.admin-card a {
    display: inline-block;
    margin-top: 12px;
    padding: 8px 12px;
    background: #0ab9ff;
    color: white;
    border-radius: 6px;
    transition: .3s;
    text-decoration: none;
}

.admin-card a:hover {
    background: #0077aa;
}

/* ---------- TOP BAR ---------- */
.admin-top {
    background: #0ab9ff;
    color: white;
    padding: 12px 20px;
    font-size: 1rem;
    margin-bottom: 20px;
    border-radius: 8px;
}
</style>

</head>
<body data-theme="<?= $_COOKIE['theme'] ?? 'light' ?>">

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <div class="admin-sidebar">
        <h2>TechAdmin</h2>
        <a href="admin_dashboard.php">📊 Dashboard</a>
        <a href="products_admin.php">🛒 Manage Products</a>
        <a href="view_users.php">👤 Manage Users</a>
        <a href="manage_categories.php">📂 Manage Categories</a>
        <a href="order_details.php">📦 Manage Orders</a>
        <a href="logout.php">🚪 Logout</a>
    </div>

    <!-- MAIN CONTENT -->
    <div class="admin-main">

        <div class="admin-top">
            Welcome Admin, <?= htmlspecialchars($_SESSION['name']) ?>
        </div>

        <div class="admin-title">Dashboard Overview</div>

        <!-- CARDS -->
        <div class="admin-cards">

            <div class="admin-card">
                <h3>Total Products</h3>
                <p><?= $totalProducts ?> products available</p>
                <a href="products_admin.php">Manage</a>
            </div>

            <div class="admin-card">
                <h3>Total Users</h3>
                <p><?= $totalUsers ?> registered users</p>
                <a href="view_users.php">View Users</a>
            </div>

            <div class="admin-card">
                <h3>Total Orders</h3>
                <p><?= $totalOrders ?> customer orders</p>
                <a href="order_details.php">View Orders</a>
            </div>

            <div class="admin-card">
                <h3>Categories</h3>
                <p><?= $totalCategories ?> product categories</p>
                <a href="manage_categories.php">Manage Categories</a>
            </div>

        </div>

    </div>

</div>

</body>
</html>
