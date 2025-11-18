<?php
require '../incl/db_conn.php'; 

$order_id = $_GET['order_id'] ?? null;
if (!$order_id) die("Invalid order.");

// Get all products in the order
$query = "
    SELECT p.id AS product_id, p.name AS product_name
    FROM order_items oi
    JOIN products p ON oi.product_id = p.id
    WHERE oi.order_id = ?
";

$stmt = mysqli_prepare($dbc, $query);
mysqli_stmt_bind_param($stmt, 'i', $order_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$products = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Rate Your Products</title>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    text-align: center;
    margin: 0;
    padding: 0;
}
.rating-container {
    background: #fff;
    width: 400px;
    margin: 40px auto;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    text-align: left;
}
.rating-container h3 {
    margin: 0 0 10px;
}
.stars {
    display: flex;
    gap: 8px;
    font-size: 28px;
    cursor: pointer;
}
.stars i {
    color: #ccc;
    transition: color 0.2s;
}
.stars i.active,
.stars i:hover,
.stars i.hovered {
    color: gold;
}
textarea {
    width: 100%;
    height: 70px;
    margin-top: 10px;
    padding: 10px;
    resize: none;
    border-radius: 5px;
    border: 1px solid #ccc;
    font-size: 14px;
}
button {
    margin-top: 15px;
    padding: 8px 16px;
    background: #4CAF50;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}
button:hover {
    background: #45a049;
}
</style>
</head>
<body>

<h2>Rate Your Products (Order #<?php echo htmlspecialchars($order_id); ?>)</h2>

<form action="handler/submit_rating.php" method="POST">
    <input type="hidden" name="order_id" value="<?php echo htmlspecialchars($order_id); ?>">

    <?php foreach ($products as $product): ?>
        <div class="rating-container">
            <h3><?php echo htmlspecialchars($product['product_name']); ?></h3>
            <div class="stars" data-product="<?php echo $product['product_id']; ?>">
                <i data-value="1">★</i>
                <i data-value="2">★</i>
                <i data-value="3">★</i>
                <i data-value="4">★</i>
                <i data-value="5">★</i>
            </div>
            <input type="hidden" name="ratings[<?php echo $product['product_id']; ?>]" id="rating-<?php echo $product['product_id']; ?>">
            <textarea name="comments[<?php echo $product['product_id']; ?>]" placeholder="Leave a comment for this product..."></textarea>
        </div>
    <?php endforeach; ?>

    <button type="submit">Submit All Ratings</button>
</form>

<script>
// Star rating hover + click effect
document.querySelectorAll('.stars').forEach(starGroup => {
    const stars = starGroup.querySelectorAll('i');
    const productId = starGroup.getAttribute('data-product');

    stars.forEach((star, index) => {
        // Hover effect
        star.addEventListener('mouseenter', () => {
            stars.forEach((s, i) => s.classList.toggle('hovered', i <= index));
        });
        star.addEventListener('mouseleave', () => {
            const selectedVal = document.getElementById('rating-' + productId).value;
            stars.forEach((s, i) => {
                s.classList.toggle('active', i < selectedVal);
                s.classList.remove('hovered');
            });
        });

        // Click effect
        star.addEventListener('click', () => {
            document.getElementById('rating-' + productId).value = index + 1;
            stars.forEach((s, i) => s.classList.toggle('active', i <= index));
        });
    });
});
</script>

</body>
</html>
