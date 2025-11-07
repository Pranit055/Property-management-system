<?php
include('../includes/connection.php'); // Ensure this file sets up $con properly
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Stock Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .low-stock {
            background-color:rgb(249, 246, 246);
            font-weight: bold;
            color: #a00;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4 text-center">📦 Product Stock Management</h2>
    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>Current Stock</th>
                <th>Price</th>
                <th>Image</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            $threshold = 1;
            $query = "SELECT * FROM products ORDER BY stock_quantity ASC";
            $result = mysqli_query($con, $query);

            while ($row = mysqli_fetch_assoc($result)) {
                $low = $row['stock_quantity'] <= $threshold;
                echo "<tr class='".($low ? "low-stock" : "")."'>
                        <td>{$i}</td>
                        <td>{$row['product_name']}</td>
                        <td>{$row['stock_quantity']}</td>
                        <td>₹{$row['Product_price']}</td>
                        <td><img src='../Admin/product_images/{$row['product_image']}' width='60'></td>
                        <td>".($low ? "Low Stock" : "In Stock")."</td>
                      </tr>";
                $i++;
            }
            ?>
        </tbody>
    </table>
    <a href="index.php" class="btn btn-secondary mt-3">Back to Admin Panel</a>
</div>
</body>
</html>
