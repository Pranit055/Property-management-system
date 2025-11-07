<?php
include "connection.php";
include "header.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $adults = $_POST["adults"];
    $children = $_POST["children"];
    $checkin = $_POST["checkin"];
    $checkout = $_POST["checkout"];
    $roompref = $_POST["roompref"];
    $any = $_POST["any"];

    $payment_id = $_POST["payment_id"]; // This will come from Razorpay
    $payment_status = $_POST["payment_status"];
    $payment_amount = $_POST["payment_amount"];

    // Insert booking data
    $sql_booking = "INSERT INTO booknow (name, email, phone, adults, children, checkin, checkout, roompref, any) 
                    VALUES ('$name', '$email', '$phone', '$adults', '$children', '$checkin', '$checkout', '$roompref', '$any')";

    if ($conn->query($sql_booking) === TRUE) {
        // Insert payment data
        $sql_payment = "INSERT INTO payments (payment_id, status, amount, email) 
                        VALUES ('$payment_id', '$payment_status', '$payment_amount', '$email')";

        if ($conn->query($sql_payment) === TRUE) {
            echo "Booking and payment recorded successfully";
        } else {
            echo "Error recording payment: " . $sql_payment . "<br>" . $conn->error;
        }

        echo "<script>location.href='thankyou.php'</script>"; // Redirect to a thank you page after successful booking and payment
    } else {
        echo "Error: " . $sql_booking . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="mmm.css">
    <link rel="stylesheet" href="css2/bootstrap.css">
    <style>
        .bgc { background-color: rgb(245, 98, 98); }
        .bgc2 { background-color: rgb(160, 160, 188); position: absolute; top: 15%; left: 0; margin: 10px; border-radius: 25px; }
        .bb { background-size: cover; background-repeat: no-repeat; background-attachment: fixed; background-position: center; }
        .mar { margin-top: 100px; }
        form { width: 650px; }
        .rou { border-radius: 10px; }
    </style>
</head>
<body class="mx-auto bb mar " background="images/back.jpg">
    <h1 class="text-center ml mb-5">𝐁𝐨𝐨𝐤𝐢𝐧𝐠 𝐅𝐨𝐫𝐦</h1>
    <div class="bgc2 text-white p-3 ms">
        <h1 class="text-center">Book Your Rooms Now.</h1>
        <p class="text-center">Fill in the form below to book your rooms now and proceed with payment.</p>
    </div>

    <form id="bookingForm" action="booknow.php" method="post">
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
                <label for="phone">Your Phone</label>
                <input type="tel" class="form-control" id="phone" name="phone" placeholder="498-348-3872" pattern="(\d{3})-?\s?(\d{3})-?\s?(\d{4})" required>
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
            <div class="elem-group inlined">
                <label for="checkin-date">Check-in Date</label>
                <input type="date" class="form-control" id="checkin-date" name="checkin" required>
            </div>
            <div class="elem-group inlined">
                <label for="checkout-date">Check-out Date</label>
                <input type="date" class="form-control" id="checkout-date" name="checkout" required>
            </div>
            <div class="elem-group">
                <label for="room-selection">Select Room Preference</label>
                <select id="room-selection" class="form-control" name="roompref" required>
                    <option value="">Choose a Room from the List</option>
                    <option value="connecting">Connecting</option>
                    <option value="adjoining">Adjoining</option>
                    <option value="adjacent">Adjacent</option>
                </select>
            </div>
            <hr>
            <div class="elem-group">
                <label for="message">Anything Else?</label>
                <textarea id="message" class="form-control" name="any" placeholder="Tell us anything else that might be important." required></textarea>
            </div>

            <!-- Combined submit and pay button -->
            <button type="button" id="bookAndPayButton" class="mb-3 form-control bgc">Book and Pay Now</button>

            <input type="hidden" id="payment_id" name="payment_id">
            <input type="hidden" id="payment_status" name="payment_status">
            <input type="hidden" id="payment_amount" name="payment_amount">
        </div>
    </form>

    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <script>
    document.getElementById('bookAndPayButton').onclick = function (e) {
        // Validate form fields
        var form = document.getElementById('bookingForm');
        if (!form.checkValidity()) {
            alert("Please fill out all required fields.");
            return;
        }

        // Razorpay payment options
        var options = {
            "key": "rzp_test_0UMsjYgsVFPp5e", // Replace with your Razorpay test key
            "amount": "1500000", // Amount in paise (1500000 paise = 15000 INR)
            "currency": "INR",
            "name": "Stay Hub",
            "description": "Transaction",
            "handler": function (response) {
                // Payment successful, store the payment details in hidden fields
                document.getElementById('payment_id').value = response.razorpay_payment_id;
                document.getElementById('payment_status').value = "Successful";
                document.getElementById('payment_amount').value = 15000;

                // Submit the form after payment is successful
                form.submit();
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
            } else {
                i = 0;
                document.getElementById("tw").innerHTML = '';
                setTimeout(typeWriter, 700);
            }
        }

        typeWriter();
    </script>
</body>
</html>
