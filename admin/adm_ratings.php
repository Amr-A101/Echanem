<?php
    $page_title = 'Admin | Echanem';
    include ('../incl/web_title.html');

    session_start();

    $adm_name = $_SESSION['admin_name'];

    if (!isset($_SESSION['admin_id'])) {
        header('Location: adm_login.php');
        exit();
    }

    // DELETE rating
    if (isset($_GET['delete'])) {
        $delete_id = intval($_GET['delete']);
        mysqli_query($dbc, "DELETE FROM product_ratings WHERE id = $delete_id");
        header("Location: adm_ratings.php");
        exit();
    }

    // GET all ratings
    $query = "
        SELECT 
            pr.id AS rating_id,
            pr.rating,
            pr.comment,
            c.firstname,
            c.lastname,
            p.name AS product_name,
            oi.size AS purchased_size
        FROM product_ratings pr
        JOIN orders o ON pr.order_id = o.id
        JOIN customers c ON o.user_id = c.id
        JOIN products p ON pr.product_id = p.id
        LEFT JOIN order_items oi
            ON oi.order_id = pr.order_id
            AND oi.product_id = pr.product_id
        ORDER BY pr.id DESC
    ";

    $result = mysqli_query($dbc, $query);

    // Count the number of returned rows
    $rate_num = mysqli_num_rows($result);
?>

<body>
    <div class="cont">
        <?php
            // Include sidebar
            include 'adm_navbar.php';
        ?>
        <main>
            <div class="main-head">
                <span class="material-symbols-outlined">star</span>
                <p>Manage all the customer ratings and reviews of the products.</p>
                <h5>Manage Ratings</h5>
            </div>
            <div class="main-content">
                <div class="content-cont">
                    <div id="user-list">
                        <h3>⭐ Ratings List</h3>
                        <?php
                        if ($rate_num > 0) { // If it ran OK, display the records
                            echo "<p>There are currently $rate_num ratings & reviews.</p>";
                            echo '<div class="table-rx"><table class="table-dsgn">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Size Purchased</th>
                                    <th>Rating</th>
                                    <th>Review</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>';

                            while ($res = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
                                // Get the rating value
                                $rating = (int) $res['rating']; // Make sure it's an integer

                                // Generate the star rating string
                                $stars = str_repeat('★', $rating) . str_repeat('☆', 5 - $rating);

                                // Display the row with the star rating
                                echo '
                                <tr>
                                    <td>' . htmlspecialchars($res['firstname']) . ' ' . htmlspecialchars($res['lastname']) . '</td>
                                    <td>' . htmlspecialchars($res['product_name']) . '</td>
                                    <td>' . htmlspecialchars($res['purchased_size']) . '</td>
                                    <td>' . $stars . ' (' . $rating . ')</td>
                                    <td>' . nl2br(htmlspecialchars($res['comment'])) . '</td>
                                    <td>
                                        <a class="delete-btn" 
                                        href="adm_ratings.php?delete=' . urlencode($res['rating_id']) . '" 
                                        onclick="return confirm(\'Are you sure you want to delete this rating?\');">
                                        DELETE
                                        </a>
                                    </td>
                                </tr>';
                            }

                            echo '</tbody></table></div>';
                            mysqli_free_result($result); // Free memory associated with $r    

                        } else { // If no records were returned
                            echo '<p class="error">There are currently no registered customers.</p>';
                        }

                        // Have to delete order and order items

                        if (isset($_POST['del_id'])) {
                            $del_id = $_POST['del_id'];
                            $q = "DELETE FROM `customers` WHERE `id` = '$del_id'";
                            $r = mysqli_query($dbc, $q);
                            if ($r) { 
                                echo '<script>alert("User deleted successfully."); window.location.href="adm_users.php"</script>';
                            } 
                            else { echo '<script>alert("Error deleting user: ' . mysqli_error($dbc) . '");</script>'; }
                        }

                        mysqli_close($dbc); // Close the database connection
                        ?>
                    </div>
                </div>
            </div>
        </main>
</body>
