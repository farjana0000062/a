<?php
include 'config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $product_id = (int)$_POST['product_id'];
    $name = trim($_POST['customer_name']);
    $email = trim($_POST['customer_email']);
    $phone = trim($_POST['customer_phone']);
    $address = trim($_POST['customer_address']);
    $quantity = (int)$_POST['quantity'];

    // Simple validation
    if (!$name || !$email || !$phone || !$address || $quantity < 1) {
        die("Please fill in all required fields correctly.");
    }

    // Insert order into DB
    $stmt = $conn->prepare("INSERT INTO orders (product_id, customer_name, customer_email, customer_phone, customer_address, quantity) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issssi", $product_id, $name, $email, $phone, $address, $quantity);

    if ($stmt->execute()) {
        echo "Order placed successfully! Thank you.";
        echo '<br><a href="index.php">Back to Shop</a>';
    } else {
        echo "Error placing order.";
    }
} else {
    header("Location: index.php");
    exit;
}
?>
