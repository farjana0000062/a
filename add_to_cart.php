<?php
session_start();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = intval($_GET['id']);

// Initialize cart if not already
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Add product to cart - simple version, push ID
// Optionally, you can check if product exists and add quantity logic here
if (!in_array($id, $_SESSION['cart'])) {
    $_SESSION['cart'][] = $id;
}

// Redirect back to the previous page or cart
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;
