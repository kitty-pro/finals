<?php
include 'session.php';
include 'db.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php'); exit;
}

$cart = $_SESSION['cart']??[];
if(!$cart) {
    $_SESSION['error'] = 'Cart is empty.'; 
    header('Location: cart.php'); exit;
}

$total = 0;
// Fetch products in cart
$ids = implode(',', array_keys($cart));
$stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
$products = $stmt->fetchAll();

// Calculate total
foreach($products as $p){
    $total += $p['price'] * $cart[$p['id']];
}

// Insert order
try{
    $pdo->beginTransaction();
    $stmt = $pdo->prepare("INSERT INTO orders(user_id,total,created_at) VALUES(?,?,NOW())");
    $stmt->execute([$_SESSION['user_id'], $total]);
    $order_id = $pdo->lastInsertId();

    // Insert order items
    $stmt = $pdo->prepare("INSERT INTO order_items(order_id,product_id,quantity,price) VALUES(?,?,?,?)");
    foreach($products as $p){
        $qty = $cart[$p['id']];
        $stmt->execute([$order_id, $p['id'], $qty, $p['price']]);
    }

    $pdo->commit();
    unset($_SESSION['cart']);
    $_SESSION['success'] = "Order #$order_id placed successfully!";
    header('Location: orders.php'); exit;

}catch(PDOException $e){
    $pdo->rollBack();
    die("Error processing order: ".$e->getMessage());
}
?>
