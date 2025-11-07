<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin dashboard</title>
    <!-- boostrap css link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">

  <!-- font awesome CSS-->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- css link -->
     <link rel="stylesheet" href="../style.css">
</head>
<body>
<!-- navbar -->
  <div class="container-fluid p-0">
   <nav class="nav navbar-expand-lg navbar-light bg-info">
      <div class="container-fluid d-flex align-items-center justify-content-between">
         <img src="../images/admin logo.png" alt="Admin Logo" class="navbar-brand">
         <nav class="navbar navbar-expand-lg">
            <ul class="navbar-nav">
               <li class="nav-item">
                  <a href="#" class="nav-link">Welcome guest</a>
               </li>
            </ul>
         </nav>
      </div>
   </nav>
   
   <!-- second child -->
    <div class="bg-light">
        <h3 class="text-center p-2">Manage Details </h3>
    </div>  

   

<!-- third child -->
<div class="row">
    <div class="col-md-12 bg-secondary p-2 d-flex align-items-center justify-content-between">
       
        
<div class="d-flex align-items-center p-1">
    <a href="#"><img src="../images/ganesh_store_logo__1_-removebg-preview.png" alt="Admin" class="admin-image" style="width: 90px; height: 90px;"></a>
    <h6 class="text-light ms-0 mt-1">Ganesh Ganeral store</h6>
</div>
  <div class="col-md-12 bg-secondary p-1 text-center">
    <a href="insert_product.php" class="btn btn-info m-1">Insert Products</a>
    <a href="index.php?view_products" class="btn btn-info m-1">View Products</a>
    <a href="index.php?insert_category" class="btn btn-info m-1">Insert Categories</a>
    <a href="index.php?admin_categories" class="btn btn-info m-1">View Categories</a>
    <a href="index.php?admin_view_orders" class="btn btn-info m-1">All Orders</a>
    <a href="stock_alert.php" class="btn btn-info m-1">Stock Alert</a>
    <a href="#" class="btn btn-info m-1">All Payments</a>
    <a href="index.php?adnin_view_" class="btn btn-info m-1">List Users</a>
    <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
  <button type="button" class="btn btn-primary m-0">report</button>
 
  
</div>
    <br>
    <a href="#" class="btn btn-info mt-3">Logout</a>
  </div>
</div>
</div>

<!-- fourth child -->
<div class="container my-3">
 <?php
     if(isset($_GET['insert_category'])){
        include('insert_categories.php');
     }
     if(isset($_GET['view_products'])){
      include('view_products.php');
   }
     ?>
</div>
    <!-- boostap js link --><script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>

</body>
</html>

