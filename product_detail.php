<?php
include 'config/db.php';

// ✅ Get product ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid product ID.");
}

$id = $_GET['id'];

// ✅ Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    die("Product not found!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo htmlspecialchars($product['name']); ?> - Product Details</title>
  <link rel="stylesheet" href="style/product_detail.css">
</head>
<body>

<div class="product-detail-container">
    <img src="admin/<?php echo htmlspecialchars($product['image']); ?>" 
         alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-detail-img">

    <div class="product-detail-info">
        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
        <p class="category">Category: <?php echo htmlspecialchars($product['category']); ?></p>
        <p class="desc">Description: <?php echo htmlspecialchars($product['description']); ?></p>

        <div class="product-prices">
            <?php if (!empty($product['oldPrice'])): ?>
                <span class="old-price">$<?php echo number_format($product['oldPrice'], 2); ?></span>
            <?php endif; ?>
            <span class="new-price">$<?php echo number_format($product['newPrice'], 2); ?></span>
        </div>

        <div class="button-group">
            <button class="add-cart-btn">
                <a href="add_to_cart.php?id=<?php echo $product['id']; ?>">Add to Cart</a>
            </button>
            <button class="order-now-btn" id="orderNowBtn">Order Now</button>
        </div>
    </div>
</div>

<!-- ✅ Hidden Order Form -->
<div class="order-section" id="orderForm" style="display:none;">
  <h3>Place Your Order</h3>
  <form action="place_order.php" method="post" class="order-form">
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

    <label for="customer_name">Full Name:</label>
    <input type="text" id="customer_name" name="customer_name" required>

    <label for="customer_email">Email:</label>
    <input type="email" id="customer_email" name="customer_email" required>

    <label for="customer_phone">Phone Number:</label>
    <input type="text" id="customer_phone" name="customer_phone" required>

    <label for="customer_address">Address:</label>
    <textarea id="customer_address" name="customer_address" required></textarea>

    <label for="quantity">Quantity:</label>
    <input type="number" id="quantity" name="quantity" value="1" min="1" required>

    <button type="submit" class="order-btn">Confirm Order</button>
  </form>
</div>

<script>
document.getElementById("orderNowBtn").addEventListener("click", function() {
    document.getElementById("orderForm").style.display = "block";
    window.scrollTo({ top: document.getElementById("orderForm").offsetTop, behavior: 'smooth' });
});
</script>

</body>
</html>
