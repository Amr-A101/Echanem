<?php
require '../../incl/db_conn.php'; // provides $dbc

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_id = $_POST['order_id'];
    $ratings = $_POST['ratings'] ?? [];
    $comments = $_POST['comments'] ?? [];

    foreach ($ratings as $product_id => $rating) {
        $comment = $comments[$product_id] ?? '';

        if (!empty($rating)) {
            // Get product name
            $stmt2 = mysqli_prepare($dbc, "SELECT name FROM products WHERE id = ?");
            mysqli_stmt_bind_param($stmt2, "i", $product_id);
            mysqli_stmt_execute($stmt2);
            $result2 = mysqli_stmt_get_result($stmt2);
            $row = mysqli_fetch_assoc($result2);
            $product_name = $row['name'] ?? 'Unknown Product';
            mysqli_stmt_close($stmt2);

            // Insert into product_ratings
            $stmt = mysqli_prepare($dbc, "INSERT INTO product_ratings (order_id, product_id, product_name, rating, comment) VALUES (?, ?, ?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "iisss", $order_id, $product_id, $product_name, $rating, $comment); // <-- FIXED: last param is 's' for string
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
        }
    }

    // Update order status to 'completed'
    $stmt3 = mysqli_prepare($dbc, "UPDATE orders SET status = 'completed' WHERE id = ?");
    mysqli_stmt_bind_param($stmt3, "i", $order_id);
    mysqli_stmt_execute($stmt3);
    mysqli_stmt_close($stmt3);

    // Redirect user back to profile page
    header("Location: ../profile.php?msg=Thanks_for_feedback");
    exit;
}
?>
