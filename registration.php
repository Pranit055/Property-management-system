<?php
include "connection.php";
include "header.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $cpassword = $_POST["cpassword"];
    $register_time = date("Y-m-d H:i:s"); // Get current timestamp

    if ($password == $cpassword) {
        
        $sql = "INSERT INTO registration (name, email, password, confirm_password, reg_time) VALUES ('$name', '$email', '$password', '$cpassword', '$register_time')";

        if ($conn->query($sql) === TRUE) {
            echo "<script>alert('Registration successfully'); location.href='login.php'</script>";
        } 
        else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
    } 
    else {
        echo "Passwords do not match";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>

    <link rel="stylesheet" href="css/bootstrap.css">
  <script src="J-Query/jquery-3.7.1.js"></script>
  <script src="js/bootstrap.bundle.js"></script>
  <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">
 
  <link rel="stylesheet" href="css/bootstrap.css">
  <style>
    .bgc{
        background-color:rgb(238, 232, 223);
    }
    .bgt{
        background-image: url('images//banner.png');
        background-size: cover;
        background-repeat: no-repeat;
        background-attachment: fixed;
        background-position: center;
           }
           .mar{
                margin-top: 140px;
           }
           .ma{
                margin-top: 50px;
           }
  </style>
</head>
<div class="mar">
<body class="bgt">
    

    <div class=" col-md-4  mx-auto p-3 shadow-lg bgc rounded " data-aos="zoom-in-down" data-aos-duration="1100">
        <img src="images/logo.png" alt="" height="80" width="100" class="mx-auto d-block" data-aos="fade-down"data-aos-easing="linear" data-aos-duration="900">
       <div  data-aos="flip-up" data-aos-duration="3000"> <h2 class="text-center " >𝐑𝐞𝐠𝐢𝐬𝐭𝐫𝐚𝐭𝐢𝐨𝐧</h2></div>
        <div class="col-md-8 mx-auto mt-4 ">
<form action="registration.php" method="post">
  <div data-aos="fade-right" data-aos-duration="1500" class="ma">    𝐄𝐧𝐭𝐞𝐫 𝐘𝐨𝐮𝐫 𝐍𝐚𝐦𝐞:-  <input type="text" name="name" id="nm" class="form-control mt-2" required></div>


  <div data-aos="fade-left" data-aos-duration="1500">    𝐄𝐧𝐭𝐞𝐫 𝐘𝐨𝐮𝐫 𝐄𝐦𝐚𝐢𝐥:-  <input type="email" name="email" id="em" class="form-control  mt-2" required></div>


  <div data-aos="fade-right" data-aos-duration="1500">    𝐄𝐧𝐭𝐞𝐫 𝐘𝐨𝐮𝐫 𝐏𝐚𝐬𝐬𝐰𝐨𝐫𝐝:-  <input type="password" name="password" id="ps" class="form-control mt-2" required></div>


   <div data-aos="fade-left" data-aos-duration="1300">    𝐂𝐨𝐧𝐟𝐢𝐫𝐦 𝐏𝐚𝐬𝐬𝐰𝐨𝐫𝐝:-  <input type="password" name="cpassword" id="cps" class="form-control mt-2" required></div>
<div class="text-center" data-aos="zoom-in-up" data-aos-duration="1500">
    <input type="submit"  value="Submit" class="btn btn-primary mt-3 col-4 mx-auto ">
  
</div>
<div class="text-center mt-3 " >
    Already have an account?
<a href="login.php" class=""> Login-Here</a>
</div>
</form>
</div>
        </div>
        
        
    </div>



    <!-- Footer  -->
    <div class="row bg-dark text-white p-4 mt-5 text-center rou" data-aos="fade-zoom-out" data-aos-easing="ease-in-back"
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
    </script>
</body>
</html>


