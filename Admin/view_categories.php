<?php
include('../includes/connection.php');

// Handle delete request
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    $delete_query = "DELETE FROM `categories` WHERE category_id=$delete_id";
    $result_delete = mysqli_query($conn, $delete_query);
    if ($result_delete) {
        echo "<script>alert('Category deleted successfully'); window.location.href='admin_categories.php';</script>";
    } else {
        echo "<script>alert('Error deleting category: " . mysqli_error($conn) . "');</script>";
    }
}

// Handle update form submission
if (isset($_POST['update_cat'])) {
    $update_id = $_POST['cat_id'];
    $updated_name = $_POST['cat_name'];

    $update_query = "UPDATE `categories` SET category_name='$updated_name' WHERE category_id=$update_id";
    $result_update = mysqli_query($conn, $update_query);

    if ($result_update) {
        echo "<script>alert('Category updated successfully'); window.location.href='admin_categories.php';</script>";
    } else {
        echo "<script>alert('Update failed: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Manage Categories</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="text-center mb-4">Admin - Manage Categories</h2>

    <?php
    // Show update form if 'edit' is set
    if (isset($_GET['edit'])) {
        $edit_id = $_GET['edit'];
        $select_query = "SELECT * FROM `categories` WHERE category_id=$edit_id";
        $result_edit = mysqli_query($conn, $select_query);
        $row_edit = mysqli_fetch_assoc($result_edit);
        $cat_name = $row_edit['category_name'];
        echo "
        <form method='post' class='mb-4'>
            <input type='hidden' name='cat_id' value='$edit_id'>
            <div class='mb-3'>
                <label for='cat_name' class='form-label'>Edit Category Name</label>
                <input type='text' name='cat_name' class='form-control' value='$cat_name' required>
            </div>
            <button type='submit' name='update_cat' class='btn btn-success'>Update Category</button>
            <a href='admin_categories.php' class='btn btn-secondary'>Cancel</a>
        </form>";
    }
    ?>

    <table class="table table-bordered text-center">
        <thead class="table-info">
        <tr>
            <th>#</th>
            <th>Category Name</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $select_query = "SELECT * FROM `categories` ORDER BY category_id DESC";
        $result = mysqli_query($conn, $select_query);
        $serial = 1;

        while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
                <td>{$serial}</td>
                <td>{$row['category_name']}</td>
                <td>
                    <a href='admin_categories.php?edit={$row['category_id']}' class='btn btn-warning btn-sm'>Edit</a>
                    <a href='admin_categories.php?delete={$row['category_id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure you want to delete this category?');\">Delete</a>
                </td>
            </tr>";
            $serial++;
        }
        ?>
        </tbody>
    </table>

    <a href="insert_category.php" class="btn btn-primary mt-3">Insert New Category</a>
</div>
</body>
</html>
