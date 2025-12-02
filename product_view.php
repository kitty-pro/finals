<?php
// product_view.php - show full product details and add-to-cart
include 'session.php';
include 'db.php';

$id = (int)($_GET['id'] ?? 0);
if($id <= 0) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$p = $stmt->fetch();
if(!$p){ header('Location: index.php'); exit; }

// check wishlist status
$inWish = false;
if(isset($_SESSION['user_id'])){
  $w = $pdo->prepare("SELECT id FROM wishlists WHERE user_id=? AND product_id=?");
  $w->execute([$_SESSION['user_id'], $id]);
  $inWish = (bool)$w->fetch();
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title><?=htmlspecialchars($p['name'])?></title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <a href="index.php">← Back to Shop</a>
  <div class="product-detail">
    <div>
      <div style="background:#fff;padding:12px;border-radius:10px">
        <img src="<?= $p['image'] ? 'uploads/'.htmlspecialchars($p['image']) : 'uploads/default.png' ?>" style="width:100%;max-height:500px;object-fit:contain">
      </div>
    </div>
    <div>
      <h1><?=htmlspecialchars($p['name'])?></h1>
      <p class="price">$<?=number_format($p['price'],2)?></p>
      <p class="meta"><?=htmlspecialchars($p['category'] ?? '')?></p>
      <p><?=nl2br(htmlspecialchars($p['description'] ?? 'No description'))?></p>

      <form method="post" action="cart_action.php" style="display:flex;gap:8px;margin-top:12px">
        <input type="hidden" name="product_id" value="<?=$p['id']?>">
        <input type="number" name="quantity" value="1" min="1" style="width:80px">
        <button class="btn btn-add" type="submit" name="add_to_cart">Add to Cart</button>
      </form>

      <?php if(isset($_SESSION['user_id'])): ?>
        <form method="post" action="wishlist_action.php" style="margin-top:12px">
          <input type="hidden" name="product_id" value="<?=$p['id']?>">
          <?php if($inWish): ?>
            <button class="btn btn-wish" name="remove_wish">Remove from Wishlist</button>
          <?php else: ?>
            <button class="btn btn-wish" name="add_wish">Add to Wishlist</button>
          <?php endif; ?>
        </form>
      <?php endif; ?>

    </div>
  </div>
</div>
</body>
</html>
