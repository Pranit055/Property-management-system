<?php
include 'header.php';
include 'connection.php';
$sid = $_GET['sid'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="./media.css">
    <!-- custom css link  -->
    <link rel="stylesheet" href="css/bootstrap.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="J-Query/jquery-3.7.1.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        .mlm {
            margin-left: 200px;
        }
        .kk{
            height: 60px;
        }

        .rou {
            border-radius: 55px;
        }
        .bb{
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
        background-position: center;
    }
    .po{
        margin-top:130px;
    }
    .btn-primary.kk {
        transition: background-color 0.3s ease, transform 0.3s ease, color 0.3s ease;
        position: relative;
        top: 10px;
        left: 20px;
    }
    .btn-success.kk:hover {
        background-color:rgb(203, 45, 64);
        transform: scale(1.05);
        color: #fff;
    }
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .product-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }
    .mbb{
        margin-bottom: 200px;
    }
    </style>
</head>

<body background="images/back.jpg " class="bb po">

    <div class=" col-md-8 shadow-lg  mx-auto mt-5 rou" data-aos="fade-down" data-aos-easing="linear" data-aos-duration="700">
        <div class="product-info ">
            <h2 class="product-title mlm mt-4">
                Our Popular Residence
            </h2>
            <a href="addprop.php" class="btn btn-success kk mx-2 mt-4">Add Your Property</a>
        </div>
    </div>

    <div class="col-md-10 shadow-lg mx-auto mt-5 p-4 " data-aos="zoom-in-up" data-aos-duration="1200">

        <div class=" row col-md-12 mx-auto">
            <?php
                $sql = "SELECT * FROM properties WHERE location = '$sid'";
                $res = mysqli_query($conn, $sql);
                if(mysqli_num_rows($res) > 0){

                    while($display = mysqli_fetch_assoc($res)) 
                    {
                
            ?>

            <div class=" col-4 mx-auto" data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="1500">
                <!-- property 1 -->
                <div class="product-card">
                    <img src="<?= $display['image'] ?>" alt="" class="product-img" width="100%">
                    <div class="card-info">

                        <div class="card-info-content">

                            <img src="./images/location.svg" alt="">
                            <p class="location-name"><?= $display['location'] ?>, <?= $display['name'] ?></p>
                        </div>
                        <div class="card-info-content">
                            <div class="content">
                                <img src="./images/bed.svg" alt="">
                                <p><?= $display['bed'] ?></p>
                            </div>
                            <div class="content">
                                <img src="./images/size.svg" alt="">
                                <p><?= $display['dimension'] ?></p>
                            </div>
                            <div class="content">
                                <img src="./images/area.svg" alt="">
                                <p><?= $display['area'] ?></p>
                            </div>
                        </div>
                        <div class="price ">
                            <h5 class="mx-5">Per night</h5>
                            <h5 class="mx-auto">₹<?= $display['price'] ?></h5>
                        </div>
                        <div class="price">
                            <a href="booknow.php" class="booking-btn text-white">Book Now</a>
                            <a href="property1.php" class="booking-btn text-white">Show More</a>
                        </div>

                    </div>
                </div>
            </div> 

            <?php 
                    }
                }
                else 
                {
                    ?>
                    <div class="col-md-12 text-center mbb">
                        <h1 class="text-dark mt-5">No Properties Found</h1>
                    </div> 

              <?php  }
            ?>
        </div>
    </div>


<!-- Footer  -->
<div class="row bg-dark text-white p-4 text-center  mt-5" data-aos="fade-zoom-out" data-aos-easing="ease-in-back"
        data-aos-delay="200" data-aos-offset="0" data-aos-duration="15">
        <div>
        <h3>Contact:</h3>
            <h5>Stay Hub Office - 889861XXXX, 702846XXXX, 749961XXXX, 838000XXXX, 837908XXXX.</h5>

            <h5> Mail ID - <a href="mailto:info@stayhub.ind.in">info@stayhub.ind.in</a> </h5>
            <h6>This Website functions best with latest web browsers like Chrome, Opera.</h6>
        </div>
    </div>

    <script>
        AOS.init();
    </script>

        
</body>

</html>