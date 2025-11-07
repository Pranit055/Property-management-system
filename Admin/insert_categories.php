
<?php
include('../includes/connection.php');

if (isset($_POST['insert_cat'])) {
    $category_name = $_POST['cat_name'];

    //select data from the database
    $select_query = "SELECT * FROM `categories` WHERE category_name='$category_name'";
    $result_select = mysqli_query($conn, $select_query);

    if (!$result_select) {
        die("Error in SELECT query: " . mysqli_error($conn));
    }

    $number = mysqli_num_rows($result_select);

    if ($number > 0) {
        echo "<script>alert('This category already exists in the database');</script>";
    } else {
        // Insert the new category into the database
        $insert_query = "INSERT INTO `categories` (`category_name`) VALUES ('$category_name')";
        $result = mysqli_query($conn, $insert_query);

        if ($result) {
            echo "<script>alert('Category has been inserted successfully');</script>";
        } else {
            echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
        }
    }
}
?>

<h2 class="text-center">Insert categories</h2>
<form action="" method="post" class="mb-2">
    <div class="input-group w-70 mb-2">
        <span class="input-group-text bg-info" id="basic-addon1"><i class="fa-solid fa-receipt"></i></span>
        <input type="text" class="form-control" name="cat_name" placeholder="Insert category" aria-label="Category Name" aria-describedby="basic-addon1" required>
    </div>

    <div class="input-group w-10 mb-2 my-auto">
        <input type="submit" class="bg-info border-0 p-2 my-auto" name="insert_cat" value="Insert Category">
    </div>
</form>