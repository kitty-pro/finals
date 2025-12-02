<?php
include 'session.php';
if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
$cart = $_SESSION['cart'];
if(empty($cart)){ echo 'Cart is empty'; exit; }

$ids = implode(',', array_keys($cart));
$stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
$products = $stmt->fetchAll();

$total = 0;
echo '<table><tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th><th>Action</th></tr>';
foreach($products as $p){
    $qty = $cart[$p['id']];
    $sub = $p['price']*$qty;
    $total += $sub;
    echo '<tr>
        <td>'.htmlspecialchars($p['name']).'</td>
        <td>'.$p['price'].'</td>
        <td><input type="number" value="'.$qty.'" id="qty-'.$p['id'].'" style="width:50px;">
            <button class="update" data-id="'.$p['id'].'">Update</button>
        </td>
        <td>'.$sub.'</td>
        <td><button class="remove" data-id="'.$p['id'].'">Remove</button></td>
    </tr>';
}
echo '<tr><td colspan="3"><strong>Total</strong></td><td colspan="2"><strong>'.$total.'</strong></td></tr>';
echo '</table>';
