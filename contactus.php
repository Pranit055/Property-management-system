<?php
include "connection.php";
include "header.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $name = $_POST["name"];
    $email = $_POST["email"];
	$message = $_POST["message"];
    $submit_time = date("Y-m-d H:i:s"); // Get current timestamp

        
        $sql = "INSERT INTO contactus ( name,email,message,submit_time) VALUES ('$name','$email','$message','$submit_time')";

        if ($conn->query($sql) === TRUE) {
            echo "New record created successfully";
            echo "<script>location.href='index.php'</script>";
        } else {
            echo "Error: " . $sql . "<br>" . $conn->error;
        }
}


?>


<!DOCTYPE html>
<html>

<head>
	<title>Contact Us </title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="stylesheet" href="R/style.css">
	<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
	<link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
	<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
	
	
	<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
	<style>
		.bb {
			margin-top:200px;
		}
	</style>
</head>

<body class="bb">
	<form action="contactus.php" method="post">
					<div class="mt-5" data-aos="zoom-in-up" data-aos-duration="700" >
					<div class="row ">
					<div class="col-md-4 mx-auto">    
				<div class="transparent-box">
					<div class="contact-heading col-md-6 mx-auto" data-aos="fade-up" data-aos-anchor-placement="bottom-bottom" data-aos-duration="1500">Contact Us</div>
					<div class="response-box">
						<form class="col-md-10 col-sm-12 mx-auto">
							<div class="form-group" data-aos="fade-down-right" data-aos-duration="1000">
								<label for="name"> <b> Name: </b><span>*</span> </label>
								<input type="text" class="form-control" id="nm" name="name" placeholder="Enter your name" required>
							</div>
							<div class="form-group" data-aos="fade-down-left" data-aos-duration="1000">
								<label for="email"> <b>Email:</b><span>*</span> </label>
								<input type="email" class="form-control" id="eml" name="email" placeholder="Enter your email" required>
							</div>
							<div class="form-group" data-aos="zoom-in-down" data-aos-duration="1000">
								<label for="message"><b>Message:</b><span>*</span> </label>
								<textarea class="form-control" id="msg" name="message" rows="5" required></textarea>
							</div>

							<div data-aos="fade-down" data-aos-easing="linear" data-aos-duration="800">
								<button type="submit" class="btn btn-primary col-12" onclick="ctn()">Submit</button>
							</div>
						
						</form>
					</div>
				</div>
			</div>
			</form>
			
		
    <!-- Footer  -->
    <div class="row bg-dark text-white p-4 text-center mt-5 pos" data-aos="fade-zoom-out" data-aos-easing="ease-in-back"
        data-aos-delay="300" data-aos-offset="0" data-aos-duration="20">
        <div>
        <h3>Contact:</h3>
            <h5>Stay Hub Office - 889861XXXX, 702846XXXX, 749961XXXX, 838000XXXX, 837908XXXX.</h5>

            <h5> Mail ID - <a href="mailto:info@stayhub.ind.in">info@stayhub.ind.in</a> </h5>
            <h6>This Website functions best with latest web browsers like Chrome, Opera.</h6>
        </div>
    </div>	
			
			
			<script>
			AOS.init();</script>

			<script>
			function ctn(){
			alert('Your message has been sent successfully!');
			}
			
			</script>
			
</body>

</html>