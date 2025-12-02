<?php
include 'session.php';
include 'db.php';

$cart = $_SESSION['cart']??[];
$products = [];
$total = 0;

if($cart){
    $ids = implode(',',array_keys($cart));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll();
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Cart</title><link rel="stylesheet" href="style.css"></head>
<body>
<h2>Your Shopping Cart</h2>
<p><a href="index.php">Continue Shopping</a></p>

<?php if(!$products): ?>
<p>Cart is empty.</p>
<?php else: ?>
<form method="post" action="cart_action.php">
<table border="1" cellpadding="5">
<tr><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr>
<?php foreach($products as $p):
$qty = $cart[$p['id']];
$subtotal = $p['price']*$qty;
$total += $subtotal;
?>
<tr>
<td><?=htmlspecialchars($p['name'])?></td>
<td>$<?=number_format($p['price'],2)?></td>
<td><input type="number" name="quantity" value="<?=$qty?>" min="1"></td>
<td>$<?=number_format($subtotal,2)?></td>
<td>
<button type="submit" name="update_cart" value="<?=$p['id']?>">Update</button>
<button type="submit" name="remove_cart" value="<?=$p['id']?>">Remove</button>
</td>
</tr>
<?php endforeach; ?>
<tr><td colspan="3">Total</td><td colspan="2">$<?=number_format($total,2)?></td></tr>
</table>
</form>
<p><a href="checkout.php">Proceed to Checkout</a></p>
<?php endif; ?>
</body>
</html>
