<?php
// order_details.php
include 'session.php';
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login_register.php');
    exit;
}

// Get the specific order ID from the URL
$order_id = (int)($_GET['order_id'] ?? 0);

if ($order_id === 0) {
    die("Error: No order ID specified.");
}

$user_id = $_SESSION['user_id'];
$order = null;
$customer_profile = null;

// --- 1. Fetch Order Details (Shipping, Payment, Status) ---
// Note: Assuming your 'orders' table contains shipping/payment info or links to them.
// We also ensure the order belongs to the logged-in user for security.
$orderSql = "
    SELECT 
        o.order_status, o.total_amount, o.payment_method, o.created_at,
        o.shipping_address, o.shipping_city, o.shipping_zip, o.shipping_country
    FROM orders o
    WHERE o.id = ? AND o.user_id = ?
";
$orderStmt = $pdo->prepare($orderSql);
$orderStmt->execute([$order_id, $user_id]);
$order = $orderStmt->fetch(PDO::FETCH_ASSOC);

if (!$order) {
    die("Error: Order not found or you do not have permission to view it.");
}

// --- 2. Fetch Customer Profile Details ---
// Assuming a separate 'users' table holds profile data.
$profileSql = "
    SELECT 
        name, email, phone, created_at AS member_since 
    FROM users 
    WHERE id = ?
";
$profileStmt = $pdo->prepare($profileSql);
$profileStmt->execute([$user_id]);
$customer_profile = $profileStmt->fetch(PDO::FETCH_ASSOC);

?>
<!doctype html>
<html>
<head>
    <title>Order #<?= $order_id ?> Details</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Details for Order #<?= $order_id ?></h1>

        <div class="card-group">
            
            <div class="card">
                <h2>👤 Customer Profile</h2>
                <?php if ($customer_profile): ?>
                    <p><strong>Name:</strong> <?= htmlspecialchars($customer_profile['name']) ?></p>
                    <p><strong>Email:</strong> <?= htmlspecialchars($customer_profile['email']) ?></p>
                    <p><strong>Phone:</strong> <?= htmlspecialchars($customer_profile['phone'] ?? 'N/A') ?></p>
                    <p><strong>Member Since:</strong> <?= date("F j, Y", strtotime($customer_profile['member_since'])) ?></p>
                <?php else: ?>
                    <p>Error: Customer profile not found.</p>
                <?php endif; ?>
            </div>
            
            <div class="card">
                <h2>🚚 Shipping Address & Status</h2>
                <p><strong>Status:</strong> <span class="status-<?= strtolower($order['order_status']) ?>"><?= htmlspecialchars($order['order_status']) ?></span></p>
                <p><strong>Address:</strong> <?= htmlspecialchars($order['shipping_address']) ?></p>
                <p><strong>City:</strong> <?= htmlspecialchars($order['shipping_city']) ?></p>
                <p><strong>ZIP/Postal:</strong> <?= htmlspecialchars($order['shipping_zip']) ?></p>
                <p><strong>Country:</strong> <?= htmlspecialchars($order['shipping_country']) ?></p>
                <p><strong>Order Date:</strong> <?= date("Y-m-d H:i", strtotime($order['created_at'])) ?></p>
            </div>

            <div class="card">
                <h2>💳 Payment Method</h2>
                <p><strong>Total Paid:</strong> $<?= number_format($order['total_amount'], 2) ?></p>
                <p><strong>Method:</strong> <?= htmlspecialchars($order['payment_method']) ?></p>
                <?php 
                    // Example: Displaying sensitive info based on method (in a real app, this should be masked/tokenized)
                    if ($order['payment_method'] === 'Credit Card') {
                        echo '<p>Card: **** **** **** 1234</p>';
                    }
                ?>
            </div>

        </div> <a href="customer_dashboard.php">Back to Dashboard</a>

    </div>
</body>
</html>