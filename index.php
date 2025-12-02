<?php
// index.php - Tech Shop homepage with search, category filter, pagination, wishlist
include 'session.php';
include 'db.php';


// Get query parameters

$search = trim($_GET['search'] ?? '');
$category = (int)($_GET['category'] ?? 0);
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset = ($page - 1) * $perPage;


// Fetch categories for filter dropdown

$cats = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();

// Build WHERE clause

$where = "WHERE 1=1";
$params = [];
if ($search !== '') {
    $where .= " AND p.name LIKE ?";
    $params[] = "%$search%";
}
if ($category > 0) {
    // Find the category name based on the ID for comparison against p.category
    $catNameStmt = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
    $catNameStmt->execute([$category]);
    $catName = $catNameStmt->fetchColumn();

    if ($catName) {
        $where .= " AND p.category = ?";
        $params[] = $catName;
    } else {
        // If category ID is invalid, prevent showing products (optional safety)
        $where .= " AND 0=1"; 
    }
}
// Get total count for pagination

$countStmt = $pdo->prepare("SELECT COUNT(*) FROM products p $where");
$countStmt->execute($params);
$totalCount = $countStmt->fetchColumn();
$totalPages = max(1, ceil($totalCount / $perPage));


// Fetch paginated products

// NOTE: LIMIT and OFFSET cannot use bound parameters in MySQL/MariaDB
$sql = "SELECT p.* FROM products p $where ORDER BY p.created_at DESC LIMIT ".(int)$perPage." OFFSET ".(int)$offset;
$stmt = $pdo->prepare($sql);
$stmt->execute($params); // only bind search/category params
$products = $stmt->fetchAll();


// Get wishlist ids for logged-in user

$wishIds = [];
if (isset($_SESSION['user_id'])) {
    $wstmt = $pdo->prepare("SELECT product_id FROM wishlists WHERE user_id = ?");
    $wstmt->execute([$_SESSION['user_id']]);
    $wishIds = $wstmt->fetchAll(PDO::FETCH_COLUMN);
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Tech Shop</title>
<link rel="stylesheet" href="style.css">
</head>
<body data-theme="<?= $_COOKIE['theme'] ?? 'light' ?>">

<div class="header">
  <div class="brand"><a href="index.php" style="color:white">Tech<span style="opacity:.9">Shop</span></a></div>

  <div class="searchbar">
    <form method="get" action="index.php" style="display:flex;gap:8px">
      <input type="search" name="search" placeholder="Search tech products..." value="<?=htmlspecialchars($search)?>">
      <select name="category" class="select">
        <option value="0">All Categories</option>
        <?php foreach($cats as $c): ?>
          <option value="<?=$c['id']?>" <?= $category == $c['id'] ? 'selected':''; ?>><?=htmlspecialchars($c['name'])?></option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="btn" style="background:#fff;color:#222">Search</button>
    </form>
  </div>

  <div class="nav-links">
    <?php if(isset($_SESSION['user_id'])): ?>
      <span style="color:white;margin-right:8px">Hi, <?=htmlspecialchars($_SESSION['name'])?></span>
      <a href="cart.php">Cart</a>
      <a href="profile.php">Dashboard</a>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login_register.php">Login</a>
      <a href="login_register.php">Register</a>
    <?php endif; ?>
    <button id="themeToggle" style="margin-left:12px;padding:6px 10px;border-radius:8px;border:none;cursor:pointer">Toggle</button>
  </div>
</div>

<div class="container">
  <div class="controls">
    <div class="select">Showing <?=count($products)?> of <?=$totalCount?> products</div>
  </div>

  <div class="product-grid">
    <?php foreach($products as $p): 
      $img = $p['image'] ? "uploads/".htmlspecialchars($p['image']) : "uploads/default.png";
    ?>
    <div class="card">
      <a href="product_view.php?id=<?=$p['id']?>" style="text-decoration:none;color:inherit">
        <div class="img"><img src="<?=$img?>" alt="<?=htmlspecialchars($p['name'])?>"></div>
      </a>
      <div class="body">
        <h3><?=htmlspecialchars($p['name'])?></h3>
        <div class="price">$<?=number_format($p['price'],2)?></div>
        <div class="meta"><?=htmlspecialchars($p['category'] ?? '')?></div>

        <div class="actions">
          <form method="post" action="cart_action.php" style="display:flex;gap:8px;width:100%">
            <input type="hidden" name="product_id" value="<?=$p['id']?>">
            <input type="number" name="quantity" value="1" min="1" style="width:70px">
            <button class="btn btn-add" type="submit" name="add_to_cart">Add to Cart</button>
          </form>

          <?php if(isset($_SESSION['user_id'])): 
            $inWish = in_array($p['id'], $wishIds);
          ?>
            <form method="post" action="wishlist_action.php" style="margin-top:8px">
              <input type="hidden" name="product_id" value="<?=$p['id']?>">
              <?php if($inWish): ?>
                <button class="btn btn-wish" name="remove_wish" type="submit">Remove ♥</button>
              <?php else: ?>
                <button class="btn btn-wish" name="add_wish" type="submit">Add ♥</button>
              <?php endif; ?>
            </form>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="pagination">
    <?php for($i=1;$i<=$totalPages;$i++): ?>
      <a class="page-btn" href="?<?= http_build_query(array_merge($_GET, ['page'=>$i])) ?>"><?= $i ?></a>
    <?php endfor; ?>
  </div>
</div>

<script>
// Theme toggle (dark mode)
const btn = document.getElementById('themeToggle');
btn.addEventListener('click', () => {
  const current = document.body.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
  const next = current === 'dark' ? 'light' : 'dark';
  document.body.setAttribute('data-theme', next);
  document.cookie = "theme="+next+"; path=/; max-age=" + (60*60*24*365);
});
</script>
</body>
</html>