<?php
include('../includes/connection.php');

if (isset($_POST['insert_product'])) {
    // Initialize variables
    $product_name = $_POST['product_name'] ?? '';
    $description = $_POST['description'] ?? '';
    $product_keywords = $_POST['product_keywords'] ?? '';
    $product_category = $_POST['product_category'] ?? '';
    $Product_price = $_POST['Product_price'] ?? ''; // Ensure Product_price is initialized
    $Product_unit = $_POST['Product_unit'] ?? '';
    $product_status = 'true';

    // Accessing images
    $product_image = $_FILES['product_image']['name'] ?? '';
    $temp_image = $_FILES['product_image']['tmp_name'] ?? '';

    // Validate file input
    if (empty($product_image)) {
        echo "<script>alert('Please upload a product image');</script>";
        exit();
    }

    // Checking empty condition
    if (
        empty($product_name) || empty($description) || empty($product_keywords) ||
        empty($product_category) || empty($Product_price) || empty($Product_unit)
    ) {
        echo "<script>alert('Please fill all the fields');</script>";
        exit();
    } else {
        // Move uploaded file
        $upload_dir = "./product_images/";
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        move_uploaded_file($temp_image, $upload_dir . $product_image);

        // Insert query
        $insert_products = "INSERT INTO `products` (product_name, description, product_keywords, category_id, product_image, Product_price, Product_unit, date, status)
            VALUES ('$product_name', '$description', '$product_keywords', '$product_category', '$product_image', '$Product_price', '$Product_unit', NOW(), '$product_status')";

        // Execute the query
        $result = mysqli_query($con, $insert_products);

        // Check if the query was successful
        if ($result) {
            echo "<script>alert('Product inserted successfully');</script>";
        } else {
            echo "<script>alert('Error inserting product: " . mysqli_error($con) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert Products - Admin Dashboard</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Custom CSS -->
    <link rel="stylesheet" href="../style.css">
</head>
<body class="bg-light">
    <div class="container mt-3">
        <h1 class="text-center">Insert Products</h1>
        <div class="d-flex justify-content-center">
            <form action="" method="post" enctype="multipart/form-data" class="border border-info p-4 bg-light shadow w-75 m-auto">
                
                <!-- Product Name -->
                <div class="form-outline mb-3 w-50 m-auto">
                    <label for="product_name" class="form-label">Product Name</label>
                    <input type="text" name="product_name" id="product_name" class="form-control"
                    placeholder="Enter product name" autocomplete="off" required>
                </div>

                <!-- Product Description -->
                <div class="form-outline mb-3 w-50 m-auto">
                    <label for="description" class="form-label">Product Description</label>
                    <input type="text" name="description" id="description" class="form-control"
                    placeholder="Enter product description" autocomplete="off" required>
                </div>

                <!-- Product Keywords -->
                <div class="form-outline mb-3 w-50 m-auto">
                    <label for="product_keywords" class="form-label">Product Keywords</label>
                    <input type="text" name="product_keywords" id="product_keywords" class="form-control"
                    placeholder="Enter product keywords" autocomplete="off" required>
                </div>

                <!-- Categories -->
                <div class="form-outline mb-3 w-50 m-auto">
                    <label for="product_category" class="form-label">Select Category</label>
                    <select name="product_category" id="product_category" class="form-select" required>
                        <option value="">Select a category</option>
                        <?php
                        $select_query = "SELECT * FROM `categories`";
                        $result_select = mysqli_query($con, $select_query);
                        while ($row = mysqli_fetch_assoc($result_select)) {
                            $category_name = $row['category_name'];
                            $category_id = $row['category_id'];
                            echo "<option value='$category_id'>$category_name</option>";
                        }
                        ?>
                    </select>
                </div>

               <!-- Product Image -->
               <div class="form-outline mb-3 w-50 m-auto">
               <label for="product_image" class="form-label">Product Image</label>
               <input type="file" name="product_image" id="product_image" class="form-control" required>
               </div>

                  <!-- Product Price -->
                <div class="form-outline mb-3 w-50 m-auto">
                    <label for="Product_price" class="form-label">Product Price</label>
                    <input type="text" name="Product_price" id="Product_price" class="form-control"
                    placeholder="Enter product price" autocomplete="off" required>
                </div>

                <!-- Product Unit -->
                <div class="form-outline mb-3 w-50 m-auto">
                    <label for="Product_unit" class="form-label">Product Unit</label>
                    <input type="text" name="Product_unit" id="Product_unit" class="form-control"
                    placeholder="e.g., kg, pcs, liters" autocomplete="off" required>
                </div>

                <!-- Submit Button -->
                <div class="form-outline mb-4 w-50 m-auto text-center">
                    <input type="submit" name="insert_product" class="btn btn-info px-4" value="Insert Product">
                </div>
            </form>
        </div>
    </div>
</body>
</html>