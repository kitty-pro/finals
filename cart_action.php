<?php
session_start();
include 'db.php';

// Initialize cart if not already
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cart = &$_SESSION['cart'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Add product to cart
    if (isset($_POST['add_to_cart']) && isset($_POST['product_id'], $_POST['quantity'])) {
        $pid = (int)$_POST['product_id'];
        $qty = max(1, (int)$_POST['quantity']);

        if (isset($cart[$pid])) {
            $cart[$pid] += $qty; // increment quantity
        } else {
            $cart[$pid] = $qty; // add new product
        }
        $_SESSION['success'] = "Product added to cart.";
        header('Location: index.php');
        exit;
    }

    // Update product quantity
    if (isset($_POST['update_cart'], $_POST['product_id'], $_POST['quantity'])) {
        $pid = (int)$_POST['product_id'];
        $qty = max(1, (int)$_POST['quantity']);

        if (isset($cart[$pid])) {
            $cart[$pid] = $qty;
            $_SESSION['success'] = "Cart updated.";
        }
        header('Location: cart.php');
        exit;
    }

    // Remove product from cart
    if (isset($_POST['remove_cart'], $_POST['product_id'])) {
        $pid = (int)$_POST['product_id'];
        if (isset($cart[$pid])) {
            unset($cart[$pid]);
            $_SESSION['success'] = "Product removed from cart.";
        }
        header('Location: cart.php');
        exit;
    }
}

// fallback redirect
header('Location: index.php');
exit;
