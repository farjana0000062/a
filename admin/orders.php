<?php
include '../config/db.php';

// Process status update if any
if (isset($_GET['action'], $_GET['id'])) {
    $id = (int)$_GET['id'];
    $action = $_GET['action'];

    if (in_array($action, ['accept', 'cancel'])) {
        $new_status = $action === 'accept' ? 'Accepted' : 'Cancelled';
        $stmt = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->bind_param("si", $new_status, $id);
        $stmt->execute();
    }
}

// Fetch all orders
$result = $conn->query("SELECT orders.*, products.name AS product_name FROM orders JOIN products ON orders.product_id = products.id ORDER BY order_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Orders</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-top: 20px;}
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left;}
        th { background: #eee; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 4px;}
        .accept { background: #4CAF50; color: white; }
        .cancel { background: #f44336; color: white; }
    </style>
</head>
<body>
<h2>Orders Management</h2>

<table>
    <thead>
        <tr>
            <th>Order ID</th>
            <th>Product</th>
            <th>Customer</th>
            <th>Quantity</th>
            <th>Status</th>
            <th>Order Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($order = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo $order['id']; ?></td>
                <td><?php echo htmlspecialchars($order['product_name']); ?></td>
                <td>
                    <?php echo htmlspecialchars($order['customer_name']); ?><br>
                    <?php echo htmlspecialchars($order['customer_email']); ?><br>
                    <?php echo htmlspecialchars($order['customer_phone']); ?><br>
                    <?php echo nl2br(htmlspecialchars($order['customer_address'])); ?>
                </td>
                <td><?php echo $order['quantity']; ?></td>
                <td><?php echo $order['status']; ?></td>
                <td><?php echo $order['order_date']; ?></td>
                <td>
                    <?php if ($order['status'] === 'Pending'): ?>
                        <a href="?action=accept&id=<?php echo $order['id']; ?>" class="btn accept" onclick="return confirm('Accept this order?')">Accept</a>
                        <a href="?action=cancel&id=<?php echo $order['id']; ?>" class="btn cancel" onclick="return confirm('Cancel this order?')">Cancel</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>
