<?php
// my_orders.php - Page para makita ng user ang kanilang mga orders
include 'session.php';
include 'db.php';

// I-check kung naka-login ang user
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php'); 
    exit;
}

// Kunin ang lahat ng orders ng kasalukuyang user
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$orders = $stmt->fetchAll();
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Orders</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f4f9;
            color: #333;
        }
        h2 {
            color: #007bff;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
        }
        a {
            color: #007bff;
            text-decoration: none;
        }
        a:hover {
            text-decoration: underline;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            background-color: white;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        li {
            padding: 5px 0;
            border-bottom: 1px dotted #ccc;
        }
        li:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>

<h2>My Orders</h2>
<p><a href="index.php">Back to Shop</a></p>

<?php if(empty($orders)): ?>
    <p>No orders yet. Start shopping now!</p>
<?php else: ?>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Date</th>
                <th>Total</th>
                <th>Items</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($orders as $o):
            // Kunin ang order items para sa bawat order
            $stmt_items = $pdo->prepare("SELECT oi.quantity, oi.price, p.name FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
            $stmt_items->execute([$o['id']]);
            $items = $stmt_items->fetchAll();
            ?>
            <tr>
                <td><?= $o['id'] ?></td>
                <td><?= $o['created_at'] ?></td>
                <td>$<?= number_format($o['total'], 2) ?></td>
                <td>
                    <ul>
                        <?php foreach($items as $i): ?>
                            <li>
                                **<?= htmlspecialchars($i['name']) ?>** x <?= $i['quantity'] ?> 
                                ($<?= number_format($i['price'], 2) ?> each)
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

</body>
</html>