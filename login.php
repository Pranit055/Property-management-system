<?php
include 'header.php';
include "connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get user inputs
    $adminuseremail = "property@gmail.com";
    $admin_password = "pranit2004@";
    $email = $_POST["email"];
    $password = $_POST["password"];
    $login_time = date("Y-m-d H:i:s"); // Get current timestamp

    // Server-side validation for password strength
    if ($email === $adminuseremail && $password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        echo "<script>alert('Login successfully'); location.href='admin22.php'</script>"; // Redirect to admin page
    } else {
        // Using prepared statements to avoid SQL injection
        $stmt = $conn->prepare("SELECT * FROM registration WHERE email = ? AND password = ?");
        $stmt->bind_param("ss", $email, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            // User found, log them in
            $_SESSION['user_logged_in'] = true;

            // Insert login record into Login table
            $stmt_insert = $conn->prepare("INSERT INTO login (email, password, login_time) VALUES (?, ?, ?)");
            $stmt_insert->bind_param("sss", $email, $password, $login_time);
            $stmt_insert->execute();
            $stmt_insert->close();

            echo "<script>alert('Login successfully'); location.href='index.php'</script>";
        } else {
            // User not found
            echo "<script>alert('Invalid email or password');</script>";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="stylesheet" href="css/bootstrap.css">
    <script src="J-Query/jquery-3.7.1.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.0/css/all.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <script>
        function validatePassword() {
            var password = document.getElementById("ps").value;
            var passwordPattern = /^(?=.*[A-Za-z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;

            if (!passwordPattern.test(password)) {
                alert("Password must be at least 8 characters long and contain a number, a letter, and a special character.");
                return false;
            }
            return true;
        }
    </script>
</head>
<style>
    .bgc {
        background-color: rgb(239, 229, 211);
    }
    .btc {
        background-color: rgb(13, 84, 87);
    }
    .mar {
        margin-top: 13%;
    }
    .rou {
        border-radius: 5px;
    }
    .pos{
        margin-top:210px;
    }
</style>
<body background="images/banner.png" >
    <form action="login.php" method="post" onsubmit="return validatePassword()" >
        <div class="col-4 mx-auto shadow-lg mar rou p-3 bgc" data-aos="zoom-in">
            <div><img src="images/logo.png" alt="" height="80" width="100" class="mx-auto d-block" data-aos="fade-down" data-aos-easing="linear" data-aos-duration="600"></div>
            <h2 class="text-center text-dark">𝐋𝐨𝐠𝐢𝐧</h2>
            <div class="col-md-8 mx-auto mt-4" data-aos="flip-up" data-aos-duration="1000">
                  𝐄𝐧𝐭𝐞𝐫 𝐘𝐨𝐮𝐫 𝐄𝐦𝐚𝐢𝐥: <input type="email" name="email" id="em" class="form-control mt-2" required>
                
                  𝐄𝐧𝐭𝐞𝐫 𝐘𝐨𝐮𝐫 𝐏𝐚𝐬𝐬𝐰𝐨𝐫𝐝: <input type="password" name="password" id="ps" class="form-control mt-2" required>
                
                     </div>
            <div class="text-center" data-aos="zoom-out" data-aos-duration="1500">
                <input type="submit" value="Submit" class="btn btc mt-3 col-4 mx-auto text-white">
            </div>
            <div class="text-center mt-3" data-aos="fade-zoom-in" data-aos-easing="ease-in-back" data-aos-delay="300" data-aos-offset="0">
                Don’t have an account? <a href="registration.php" class=""> Register-Here</a>
            </div>
        </div>
    </form>


    
    <!-- Footer  -->
    <div class="row bg-dark text-white p-4 text-center  pos" data-aos="fade-zoom-out" data-aos-easing="ease-in-back"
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
