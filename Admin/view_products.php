<?php
include('../includes/connection.php');

$query = "SELECT * FROM products";
$result = mysqli_query($con, $query);
?>

<h3 class="text-center my-4">All Products</h3>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Category ID</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?php echo $row['product_id']; ?></td>
                <td><img src="../Admin/product_images/<?php echo $row['product_image']; ?>" alt="Image" width="70"></td>
                <td><?php echo $row['product_name']; ?></td>
                <td><?php echo substr($row['description'], 0, 50); ?>...</td>
                <td><?php echo $row['Product_price']; ?></td>
                <td><?php echo $row['category_id']; ?></td>
                <td>
                    <a href="admin_panel.php?page=edit_product&id=<?php echo $row['product_id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="admin_panel.php?page=delete_product&id=<?php echo $row['product_id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </tbody>
</table>
