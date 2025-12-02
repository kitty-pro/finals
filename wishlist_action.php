<?php
include 'session.php';
include 'db.php';

if(!isset($_SESSION['user_id'])) { header('Location: login.php'); exit; }

$uid = $_SESSION['user_id'];
$pid = (int)($_POST['product_id'] ?? 0);

if(isset($_POST['add_wish'])) {
    // insert if not exists
    $stmt = $pdo->prepare("INSERT IGNORE INTO wishlists (user_id, product_id) VALUES (?, ?)");
    $stmt->execute([$uid, $pid]);
} elseif(isset($_POST['remove_wish'])) {
    $stmt = $pdo->prepare("DELETE FROM wishlists WHERE user_id=? AND product_id=?");
    $stmt->execute([$uid, $pid]);
}

header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? 'index.php'));
exit;
