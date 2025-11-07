<?php
header('Content-Type: application/json');

// Database connection settings
$servername = "localhost";
$username = "root"; // Replace with your database username
$password = ""; // Replace with your database password
$dbname = "major"; // Replace with your database name

// Connect to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check database connection
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed: " . $conn->connect_error]);
    exit;
}

// Retrieve and sanitize form data
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$phone = $conn->real_escape_string($_POST['phone']);
$adults = $conn->real_escape_string($_POST['adults']);
$children = $conn->real_escape_string($_POST['children']);
$any = $conn->real_escape_string($_POST['any']);
$payment_id = $conn->real_escape_string($_POST['payment_id']);
$status = $conn->real_escape_string($_POST['status']);
$amount = $conn->real_escape_string($_POST['amount']);
$submit_time = date("Y-m-d H:i:s"); // Get current timestamp

// Insert booking data into the database
$sql_booking = "INSERT INTO booknow (name, email, phone, adults, children, any, submit_time) VALUES ('$name', '$email', '$phone', '$adults', '$children', '$any', '$submit_time')";
if ($conn->query($sql_booking) === TRUE) {
    // Insert payment data into the database
    $sql_payment = "INSERT INTO payments (payment_id, status, amount,submit_time) VALUES ('$payment_id', '$status', '$amount','$submit_time')";
    if ($conn->query($sql_payment) === TRUE) {
        echo json_encode(["success" => true, "message" => "Booking and payment recorded successfully."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error saving payment: " . $conn->error]);
    }
} else {
    echo json_encode(["success" => false, "message" => "Error saving booking: " . $conn->error]);
}

// Close the database connection
$conn->close();
?>
