<?php
include 'session.php';
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin'){
    header('Location: login.php'); exit;
}

// Fetch all orders
$orders = $pdo->query("SELECT o.*, u.name as customer FROM orders o JOIN users u ON o.user_id=u.id ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Orders</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<h2>All Orders</h2>
<p><a href="admin_dashboard.php">Dashboard</a></p>

<table border="1" cellpadding="5">
<tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Date</th><th>Items</th></tr>
<?php foreach($orders as $o):
$stmt_items = $pdo->prepare("SELECT oi.quantity, oi.price, p.name FROM order_items oi JOIN products p ON oi.product_id=p.id WHERE oi.order_id=?");
$stmt_items->execute([$o['id']]);
$items = $stmt_items->fetchAll();
?>
<tr>
<td><?=$o['id']?></td>
<td><?=htmlspecialchars($o['customer'])?></td>
<td>$<?=number_format($o['total'],2)?></td>
<td><?=$o['created_at']?></td>
<td><ul>
<?php foreach($items as $i): ?>
<li><?=htmlspecialchars($i['name'])?> x <?=$i['quantity']?> ($<?=$i['price']?> each)</li>
<?php endforeach; ?>
</ul></td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
