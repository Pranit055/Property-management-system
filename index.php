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
        .bb {
            background-size: cover;

            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center;
        }

        .bc {
            background-color: rgb(238, 210, 174);
        }
        .rou{
            border-radius: 8px;
        }
        .search-inputt {
            height: 50px; /* Increase the height of the search box */
        }

      
    </style>
</head>

<body background="images/back.2jpg.jpg " class="bb">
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
                    <input type="text" name="search" class="search-inputt rou" id="search" placeholder="Search..." onkeyup="searchFunction()">
                    <button type="submit" name="btn-search" class="search-btn rou search-inputt mx-3 bg-primary">
                        <span class="fass fa-search" style="color: white;">Search</span>
                    </button>
                </form>
                </div>
            <!-- Search box end -->

                <ul class="nav-list">
                    <li><a href="index.php" class="list-item " style="color: aliceblue;">Home</a></li>
                    <li><a href="properties.php" class="list-item " style="color: aliceblue;">Residencies</a></li>
                    <li><a href="about.php" class="list-item" style="color: aliceblue;">About us</a></li>
                    <li><a href="contactus.php" class="list-item " style="color: aliceblue;">Contact us</a></li>
                    <li><a href="login.php" class="list-item " style="color: aliceblue;">Login</a></li>
                </ul>



               
            </div>
        </nav>
    </div>
    <!-- navbar  -->

    <!-- header  -->
    <section class="header">
        <div class="container " data-aos="zoom-in-up" data-aos-duration="1500">
            <div class="header-info">
                <h1 class="header-headline">your perfect home waiting for you</h1>
                <p class="header-subtitle">
                    we help you get your dream house with us.
                    We are professional house consultant
                </p>

                <a href="properties.php" class="cta" data-aos="fade-down" data-aos-easing="linear"
                    data-aos-duration="1500" style="text-decoration: none; color: aliceblue;">Explore
                    Now</a>
            </div>
        </div>
    </section>
    <!-- header  -->

    <!-- search box -->
    <form>
        <div class="container" data-aos="fade-down" data-aos-easing="ease-in-back" data-aos-delay="1000"
            data-aos-offset="0">
            <h3> 𝙐𝙣𝙡𝙤𝙘𝙠𝙞𝙣𝙜 𝙩𝙝𝙚 𝙋𝙤𝙩𝙚𝙣𝙩𝙞𝙖𝙡 𝙤𝙛 𝙔𝙤𝙪𝙧 𝙋𝙧𝙤𝙥𝙚𝙧𝙩𝙮 𝙒𝙝𝙚𝙧𝙚 𝘿𝙧𝙚𝙖𝙢𝙨
                𝘽𝙚𝙘𝙤𝙢𝙚 𝙃𝙤𝙢𝙚𝙨</h3>
        </div>
    </form>
    <!-- search box -->

    <!-- product  -->
    <section id="product">
        <div class="product-info ">
            <h2 class="product-title mx-5" data-aos="fade-right" data-aos-duration="1500">
                our Popular Residence
            </h2>


            </a>
        </div>
        <div class="container" data-aos="zoom-in-down" data-aos-duration="1500">
            <div class="product-card" data-aos="flip-left" data-aos-easing="ease-out-cubic" data-aos-duration="1500">
                <img src="./images/house1.webp" alt="" class="product-img">
                <div class="card-info">

                    <div class="card-info-content">
                        <img src="./images/location.svg" alt="">
                        <p class="location-name">Goa Baga Road</p>
                    </div>
                    <div class="card-info-content">
                        <div class="content">
                            <img src="./images/bed.svg" alt="">
                            <p>4 Bed</p>
                        </div>
                        <div class="content">
                            <img src="./images/size.svg" alt="">
                            <p>10x10m</p>
                        </div>
                        <div class="content">
                            <img src="./images/area.svg" alt="">
                            <p>14000M</p>
                        </div>
                    </div>
                    <div class="price ">
                        <h5 class="mx-5">Per night</h5>
                        <h5 class="mx-auto">₹10,500 </h5>
                    </div>
                    <div class="price">
                        <a href="booknow.php" class="booking-btn text-white">Book Now</a>
                        <a href="property1.php" class="booking-btn text-white">Show More</a>
                    </div>



                </div>
            </div>
            <div class="product-card" data-aos="flip-up" data-aos-duration="1500">
                <img src="./images/house2.png" alt="" class="product-img">
                <div class="card-info">

                    <div class="card-info-content">
                        <img src="./images/location.svg" alt="">
                        <p class="location-name">Badalapur Exclusive</p>
                    </div>
                    <div class="card-info-content">
                        <div class="content">
                            <img src="./images/bed.svg" alt="">
                            <p>3 Bed</p>
                        </div>
                        <div class="content">
                            <img src="./images/size.svg" alt="">
                            <p>12x10m</p>
                        </div>
                        <div class="content">
                            <img src="./images/area.svg" alt="">
                            <p>16000M</p>
                        </div>
                    </div>
                    <div class="price ">
                        <h5 class="mx-5">Per night</h5>
                        <h5 class="mx-auto">₹16,500 </h5>
                    </div>
                    <div class="price">
                        <a href="booknow.php" class="booking-btn text-white">Book Now</a>
                        <a href="property2.php" class="booking-btn text-white">Show More</a>
                    </div>

                </div>
            </div>
            <div class="product-card" data-aos="flip-right" data-aos-duration="1500">
                <img src="./images/house3.png" alt="" class="product-img">
                <div class="card-info">

                    <div class="card-info-content">
                        <img src="./images/location.svg" alt="">
                        <p class="location-name">Ramada Plaza by Wyndham Murud</p>
                    </div>
                    <div class="card-info-content">
                        <div class="content">
                            <img src="./images/bed.svg" alt="">
                            <p>5 Bed</p>
                        </div>
                        <div class="content">
                            <img src="./images/size.svg" alt="">
                            <p>11x11m</p>
                        </div>
                        <div class="content">
                            <img src="./images/area.svg" alt="">
                            <p>16700M</p>
                        </div>
                    </div>
                    <div class="price ">
                        <h5 class="mx-5">Per night</h5>
                        <h5 class="mx-auto">₹15,000 </h5>
                    </div>
                    <div class="price">
                        <a href="booknow.php" class="booking-btn text-white">Book Now</a>
                        <a href="property3.php" class="booking-btn text-white">Show More</a>
                    </div>

                </div>
            </div>



            <div class="col-md-11 row mt-3 mx-auto p-4 ">
                <div class="product-card col-md-4 " data-aos="flip-left" data-aos-easing="ease-out-cubic"
                    data-aos-duration="1500">
                    <img src="./images/oberoi1.avif" alt="" class="product-img rounded" width="100%">
                    <div class="card-info">

                        <div class="card-info-content">
                            <img src="./images/location.svg" alt="">
                            <p class="location-name">The Oberoi Bangluru</p>
                        </div>
                        <div class="card-info-content">
                            <div class="content">
                                <img src="./images/bed.svg" alt="">
                                <p>4 Bed</p>
                            </div>
                            <div class="content">
                                <img src="./images/size.svg" alt="">
                                <p>9x10m</p>
                            </div>
                            <div class="content">
                                <img src="./images/area.svg" alt="">
                                <p>12000M</p>
                            </div>
                        </div>
                        <div class="price ">
                            <h5 class="mx-5">Per night</h5>
                            <h5 class="mx-auto">₹19,000 </h5>
                        </div>
                        <div class="price">
                            <a href="booknow.php" class="booking-btn text-white">Book Now</a>
                            <a href="property4.php" class="booking-btn text-white">Show More</a>
                        </div>

                    </div>
                </div>


                <div class="product-card col-md-4 mx-auto" data-aos="flip-up" data-aos-duration="1500">
                    <img src="./images/itc.jpg" alt="" class="product-img rounded" width="100%">
                    <div class="card-info">

                        <div class="card-info-content">
                            <img src="./images/location.svg" alt="">
                            <p class="location-name">ITC Gardenia Bengluru</p>
                        </div>
                        <div class="card-info-content">
                            <div class="content">
                                <img src="./images/bed.svg" alt="">
                                <p>3 Bed</p>
                            </div>
                            <div class="content">
                                <img src="./images/size.svg" alt="">
                                <p>15x10m</p>
                            </div>
                            <div class="content">
                                <img src="./images/area.svg" alt="">
                                <p>15700M</p>
                            </div>
                        </div>
                        <div class="price ">
                            <h5 class="mx-5">Per night</h5>
                            <h5 class="mx-auto">₹18,000 </h5>
                        </div>
                        <div class="price">
                            <a href="booknow.php" class="booking-btn text-white">Book Now</a>
                            <a href="property5.php" class="booking-btn text-white">Show More</a>
                        </div>

                    </div>
                </div>



                <div class="product-card col-md-4 " data-aos="flip-right" data-aos-duration="1500">
                    <img src="./images/radisson.jpg" alt="" class="product-img rounded" width="100%">
                    <div class="card-info">

                        <div class="card-info-content">
                            <img src="./images/location.svg" alt="">
                            <p class="location-name">Radisson Exclusive Mumbai</p>
                        </div>
                        <div class="card-info-content">
                            <div class="content">
                                <img src="./images/bed.svg" alt="">
                                <p>4 Bed</p>
                            </div>
                            <div class="content">
                                <img src="./images/size.svg" alt="">
                                <p>11x9m</p>
                            </div>
                            <div class="content">
                                <img src="./images/area.svg" alt="">
                                <p>13500M</p>
                            </div>
                        </div>
                        <div class="price ">
                            <h5 class="mx-5">Per night</h5>
                            <h5 class="mx-auto">₹10,000 </h5>
                        </div>
                        <div class="price">
                            <a href="booknow.php" class="booking-btn text-white">Book Now</a>
                            <a href="property6.php" class="booking-btn text-white">Show More</a>
                        </div>

                    </div>
                </div>



            </div>









        </div>





        </div>

        </div>


        </div>


        </div>






    </section>

    <section id="faq" class="faq-section">
        <div class="container">
            <h2 class="faq-title" data-aos="fade-down" data-aos-easing="linear" data-aos-duration="1000">Frequently
                Asked Questions</h2>
            <div class="faq-item">
                <h3 class="faq-question" data-aos="fade-right" data-aos-easing="linear"  data-aos-duration="1500">What is the check-in and check-out time?</h3>
                <p class="faq-answer" data-aos="fade-right" data-aos-easing="linear"  data-aos-duration="1500">Check-in is from 2:00 PM and check-out is until 12:00 PM.</p>
            </div>
            <div class="faq-item">
                <h3 class="faq-question" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1500">Do you offer free Wi-Fi?</h3>
                <p class="faq-answer" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1500">Yes, we offer complimentary high-speed Wi-Fi in all rooms and public areas.
                </p>
            </div>
            <div class="faq-item">
                <h3 class="faq-question" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1500">Is breakfast included in the room rate?</h3>
                <p class="faq-answer" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1500">Yes, a complimentary breakfast is included with your stay.</p>
            </div>
            <div class="faq-item">
                <h3 class="faq-question" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1500">Do you have parking facilities?</h3>
                <p class="faq-answer" data-aos="fade-left" data-aos-easing="linear" data-aos-duration="1500">Yes, we have free parking available for all our guests.</p>
            </div>
            <div class="faq-item">
                <h3 class="faq-question" data-aos="fade-right" data-aos-easing="linear"  data-aos-duration="1500">Are pets allowed?</h3>
                <p class="faq-answer" data-aos="fade-right" data-aos-easing="linear" data-aos-duration="1500">Unfortunately, pets are not allowed in our hotel.</p>
            </div>
        </div>
    </section>





    <!-- Footer  -->
    <div class="row bg-dark text-white p-4 text-center rou" data-aos="fade-zoom-out" data-aos-easing="ease-in-back"
        data-aos-delay="300" data-aos-offset="0" data-aos-duration="20">
        <div>
            <h3>Contact:</h3>
            <h5>Stay Hub Office - 889861XXXX, 702846XXXX, 749961XXXX, 838000XXXX, 837908XXXX.</h5>

            <h5> Mail ID - <a href="mailto:info@stayhub.ind.in">info@stayhub.ind.in</a> </h5>

            <h6>This Website functions best with latest web browsers like Chrome, Opera.</h6>
        </div>
    </div>








    <script>
        AOS.init();



        var i = 0;
        var txt = 'Book Your Rooms Now.';
        var speed = 50;

        function typeWriter() {
            if (i < txt.length) {
                document.getElementById("tw").innerHTML += txt.charAt(i);
                i++;
                setTimeout(typeWriter, speed);
            } else {
                // Reset and run again
                i = 0;
                document.getElementById("tw").innerHTML = '';
                setTimeout(typeWriter, 700);
            }
        }

        typeWriter();
    </script>

</body>

</html>