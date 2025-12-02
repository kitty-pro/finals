<?php
include 'session.php';
include 'db.php';

// Prevent access if not logged in or not customer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login_register.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// 1. Fetch Dashboard Totals (Existing)

$cartCount = $pdo->prepare("SELECT COUNT(*) FROM carts WHERE user_id=?");
$cartCount->execute([$user_id]);
$cartTotal = $cartCount->fetchColumn();

$wishCount = $pdo->prepare("SELECT COUNT(*) FROM wishlists WHERE user_id=?");
$wishCount->execute([$user_id]);
$wishTotal = $wishCount->fetchColumn();

$userStmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$userStmt->execute([$user_id]);
$user = $userStmt->fetch();

// 2. Fetch Customer's Orders (NEW)

$ordersSql = "
    SELECT 
        id, total_amount, order_status, created_at, payment_method
    FROM orders
    WHERE user_id = ?
    ORDER BY created_at DESC
";
$ordersStmt = $pdo->prepare($ordersSql);
$ordersStmt->execute([$user_id]);
$orders = $ordersStmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html>
<head>
<title>Customer Dashboard</title>
<link rel="stylesheet" href="style.css">

<style>
/* TECH DASHBOARD STYLE (MATCHES YOUR THEME) */

.dashboard-container {
    max-width: 1200px;
    margin: 30px auto;
    padding: 20px;
}

/* Title */
.dashboard-title {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: #0ab9ff;
}

/* Dashboard Cards Layout */
.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 20px;
    margin-bottom: 40px; /* Space before order list */
}

/* Tech Cards */
.dash-card {
    background: #fff;
    border-radius: 12px;
    padding: 20px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
    transition: transform .2s, box-shadow .2s;
    border-left: 5px solid #0ab9ff;
}

body[data-theme="dark"] .dash-card {
    background: #1d1d1d;
    box-shadow: 0 4px 15px rgba(0,0,0,0.6);
}

.dash-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.25);
}

/* Card Title */
.dash-card h3 {
    margin-bottom: 12px;
    font-size: 1.3rem;
    color: #0ab9ff;
}

/* Card Info Text */
.dash-card p {
    font-size: 1rem;
    color: #333;
}

body[data-theme="dark"] .dash-card p {
    color: #ddd;
}

/* Buttons */
.dash-btn {
    display: inline-block;
    margin-top: 12px;
    padding: 8px 14px;
    background: #0ab9ff;
    color: white;
    border-radius: 6px;
    text-decoration: none;
    font-size: .95rem;
    transition: background .3s, transform .2s;
}

.dash-btn:hover {
    background: #0077aa;
    transform: translateY(-2px);
}

/* NEW: Orders Table Styling */
.orders-section {
    margin-top: 40px;
}
.orders-section h2 {
    font-size: 1.7rem;
    color: #0ab9ff;
    margin-bottom: 15px;
}
.orders-table {
    width: 100%;
    border-collapse: collapse;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}
body[data-theme="dark"] .orders-table {
    background: #222;
}
.orders-table th, .orders-table td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}
body[data-theme="dark"] .orders-table th, 
body[data-theme="dark"] .orders-table td {
    border-bottom: 1px solid #333;
    color: #ddd;
}
.orders-table th {
    background-color: #f5f5f5;
    color: #333;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}
body[data-theme="dark"] .orders-table th {
    background-color: #333;
    color: #ccc;
}
.orders-table tr:hover {
    background-color: #eef;
}
body[data-theme="dark"] .orders-table tr:hover {
    background-color: #2b2b2b;
}

/* Status Badges */
.status {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 0.85rem;
    font-weight: bold;
    color: white;
}
.status-processing { background-color: orange; }
.status-shipped { background-color: #0ab9ff; }
.status-delivered { background-color: green; }
.status-cancelled { background-color: red; }

</style>

</head>
<body data-theme="<?= $_COOKIE['theme'] ?? 'light' ?>">

<?php include 'header.php'; ?>

<div class="dashboard-container">

    <div class="dashboard-title">Customer Dashboard</div>

    <div class="dashboard-grid">

        <div class="dash-card">
            <h3>Profile Info</h3>
            <p><strong>Name:</strong> <?= htmlspecialchars($user['name']) ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
            <a href="profile_edit.php" class="dash-btn">Edit Profile</a>
        </div>

        <div class="dash-card">
            <h3>Your Cart</h3>
            <p>You currently have <strong><?= $cartTotal ?></strong> item(s) in your cart.</p>
            <a href="cart.php" class="dash-btn">View Cart</a>
        </div>

        <div class="dash-card">
            <h3>Wishlist</h3>
            <p>You saved <strong><?= $wishTotal ?></strong> tech products.</p>
            <a href="wishlist.php" class="dash-btn">View Wishlist</a>
        </div>

        <div class="dash-card">
            <h3>Total Orders</h3>
            <p>You have made <strong><?= count($orders) ?></strong> orders so far.</p>
            <p>Scroll down to track your history.</p>
        </div>

    </div>

    <div class="orders-section">
        <h2>Recent Orders</h2>

        <?php if (count($orders) > 0): ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): 
                        $statusClass = strtolower($order['order_status']);
                    ?>
                        <tr>
                            <td>#<?= htmlspecialchars($order['id']) ?></td>
                            <td><?= date("M d, Y", strtotime($order['created_at'])) ?></td>
                            <td>$<?= number_format($order['total_amount'], 2) ?></td>
                            <td><?= htmlspecialchars($order['payment_method']) ?></td>
                            <td>
                                <span class="status status-<?= $statusClass ?>">
                                    <?= htmlspecialchars($order['order_status']) ?>
                                </span>
                            </td>
                            <td>
                                <a href="order_details.php?order_id=<?= $order['id'] ?>" class="dash-btn" style="padding: 5px 10px; margin:0;">View Details</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>You have not placed any orders yet. Start shopping!</p>
        <?php endif; ?>

    </div>

</div>

</body>
</html>