<?php
if(isset($_POST['btn-search'])){
    $loc = ucfirst($_POST['search']);
    echo "<script>window.location.href='search.php?sid=$loc'</script>";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>House Rent Services</title>
    <!-- custom css link  -->
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="./media.css">
    <!-- custom css link  -->
    <link rel="stylesheet" href="css/bootstrap.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="J-Query/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* Search */ 

        .bb {
            background-size: cover;

            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
        }

        .bc {
            background-color: rgb(238, 210, 174);
        }
        .roud{
            border-radius: 8px;
        }
        .search-inputt {
            height: 50px; /* Increase the height of the search box */
        }
    </style>
</head>

<body>
   <!-- navbar  -->
   <div class="fixed-top ">
        <nav class="navbar nbg ">
            <div class="container " data-aos="zoom-in-down" data-aos-duration="1000">
                <div class="logo">
                    <img src="images/logo.png" alt="" height="50" width="80" class="mx-auto ">
                    Home Stays
                </div>



                 <!-- Search box -->
                <div class="search-box mt-5">
                <form action="header.php" method="POST">
                    <input type="text" name="search" class="search-inputt roud" id="search" placeholder="Search..." onkeyup="searchFunction()">
                    <button type="submit" name="btn-search" class="search-btn roud search-inputt mx-3 bg-primary">
                        <span class="fass fa-search" style="color: white;">Search</span>
                    </button>
                </form>
                </div>
                <!-- <div id="dropdown-results" class="dropdown-results"></div> -->

            <!-- Search box end -->


                <ul class="nav-list">
                    <li><a href="index.php" class="list-item " style="color: aliceblue; text-decoration:none;">Home</a></li>
                    <li><a href="properties.php" class="list-item " style="color: aliceblue; text-decoration:none;">Residencies</a></li>
                    <li><a href="about.php" class="list-item" style="color: aliceblue; text-decoration:none;">About us</a></li>
                    <li><a href="contactus.php" class="list-item " style="color: aliceblue; text-decoration:none;">Contact us</a></li>
                    <li><a href="login.php" class="list-item " style="color: aliceblue; text-decoration:none;">Login</a></li>
                </ul>



               
            </div>
        </nav>
    </div>
    <!-- navbar  -->

    <script>
        AOS.init();
       

// function searchFunction() {
//     let searchValue = document.getElementById("search").value;
    
//     if (searchValue.length === 0) {
//         document.getElementById("dropdown-results").innerHTML = ""; // Clear dropdown when search is empty
//         return;
//     }

//     // Create an AJAX request
//     let xhr = new XMLHttpRequest();
//     xhr.open("GET", "search.php?q=" + searchValue, true);
//     xhr.onreadystatechange = function () {
//         if (xhr.readyState == 4 && xhr.status == 200) {
//             document.getElementById("dropdown-results").innerHTML = xhr.responseText; // Display search results in the dropdown
//         }
//     };
//     xhr.send();
// }
</script>
</body>

</html>