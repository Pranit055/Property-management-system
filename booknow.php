<?php
include "connection.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Now</title>
    <link rel="stylesheet" href="mmm.css">
    <link rel="stylesheet" href="css2/bootstrap.css">
    <style>
        .bgc { background-color: rgb(245, 98, 98); }
        #tw { position: absolute; top: 30%; left: 0; margin: 10px; }
        .bgc2 { background-color: rgb(160, 160, 188); position: absolute; top: 15%; left: 0; margin: 10px; border-radius: 25px; }
        .bb { background-size: cover; background-repeat: no-repeat; background-attachment: fixed; background-position: center; }
        .mar { margin-top: 100px; }
        .ms { margin-top: 135px; }
        form { width: 650px; }
        .rou { border-radius: 10px; }
        .ml { margin-left: 130px; }
    </style>
</head>
<body class="mx-auto bb mar" background="images/back.jpg">
    <h1 class="text-center ml mb-5">𝐁𝐨𝐨𝐤𝐢𝐧𝐠 𝐅𝐨𝐫𝐦</h1>
    <div class="bgc2 text-white p-3 ms">
        <h1 class="text-center">Book Your Rooms Now.</h1>
        <p class="text-center mb-5">Fill in the form below to book your rooms now.</p>
        <p class="text-center">We will get back to you as soon as possible.</p>
        <p class="text-center">Thank you for choosing us.</p>
        <p class="text-center">We are looking forward to hosting you.</p>
        <p class="text-center">Have a great day</p>
        <h2 class="text-black mx-5" id="tw"></h2>
    </div>
    <form id="bookingForm">
        <div class="shadow-lg mb-4 p-3 bg-white rou col-md-12">
            <div class="elem-group">
                <label for="name">Your Name</label>
                <input type="text" class="form-control" id="name" name="name" placeholder="Enter Your Name" pattern="[A-Z\sa-z]{3,20}" required>
            </div>
            <div class="elem-group">
                <label for="email">Your E-mail</label>
                <input type="email" class="form-control" id="email" name="email" placeholder="thome.doe@email.com" required>
            </div>
            <div class="elem-group">
                <label for="dur">Expected Duration to Stay</label>
                <input type="text" class="form-control" id="phone" name="phone" placeholder="ex.1year" required>
            </div>
            <hr>
            <div class="elem-group inlined">
                <label for="adult">Adults</label>
                <input type="number" class="form-control" id="adult" name="adults" placeholder="1" min="1" required>
            </div>
            <div class="elem-group inlined">
                <label for="child">Children</label>
                <input type="number" class="form-control" id="child" name="children" placeholder="1" min="0" required>
            </div>
            <hr>
            <div class="elem-group">
                <label for="message">Anything Else?</label>
                <textarea id="message" class="form-control" name="any" placeholder="Tell us anything else that might be important." required></textarea>
            </div>

            <!-- Single button for both payment and form submission -->
            <button type="button" id="bookAndPayButton" class="mb-3 form-control bgc">Book and Pay Now</button>
            <hr>
        </div>
    </form>

    <!-- Razorpay Integration -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
    // ...existing code...
document.getElementById('bookAndPayButton').onclick = function (e) {
    // Validate form fields
    var form = document.getElementById('bookingForm');
    var isValid = form.checkValidity();
    if (!isValid) {
        alert("Please fill out all required fields.");
        return;
    }

    // Collect form data
    var formData = new FormData(form);

    // Razorpay payment options
    var options = {
        "key": "rzp_test_0UMsjYgsVFPp5e", // Replace with your Razorpay test key
        "amount": "1500000", // Amount in paise (150000 paise = 1500 INR)
        "currency": "INR",
        "name": "Stay Hub",
        "description": "Transaction",
        "handler": function (response) {
            // Payment successful, send data to server
            const paymentDetails = {
                payment_id: response.razorpay_payment_id,
                status: "Successful",
                amount: 15000 // Amount in INR
            };

            // Append payment details to form data
            formData.append('payment_id', paymentDetails.payment_id);
            formData.append('status', paymentDetails.status);
            formData.append('amount', paymentDetails.amount);

            // Send booking and payment details to save_booking_payment.php
            fetch('save_booking_payment.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    alert("Booking and payment recorded successfully!");
                    location.href = 'booknow.php';
                } else {
                    alert("Error recording booking and payment: " + data.message);
                }
            })
            .catch(err => {
                console.error("Error:", err);
                alert("An error occurred while recording the booking and payment.");
            });
        },
        "theme": {
            "color": "#3399cc"
        }
    };

    var rzp1 = new Razorpay(options);
    rzp1.open();
    e.preventDefault();
};
    </script>

    <script>
    var i = 0;
    var txt = 'Book Your Rooms Now.';
    var speed = 50;

    function typeWriter() {
        if (i < txt.length) {
            document.getElementById("tw").innerHTML += txt.charAt(i);
            i++;
            setTimeout(typeWriter, speed);
        }
    }

    typeWriter();
    </script>
</body>
</html>