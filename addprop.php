<?php
include "connection.php";
include 'header.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $loc = $_POST["loc"];
    $nm = $_POST["nm"];
    $bed = $_POST["bed"];
    $dimen = $_POST["dimen"];
    $area = $_POST["area"];
    $price = $_POST["price"];
    $img = $_POST["img"];
    $submit_time = date("Y-m-d H:i:s"); // Get current timestamp

    $sql = "INSERT INTO properties (location, name, bed, dimension, area, price, image, submit_time) VALUES ('$loc', '$nm', '$bed', '$dimen', '$area', '$price', '$img', '$submit_time')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully";
        echo "<script>location.href='properties.php'</script>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Property</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        body {
            background: url('images/back.jpg') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-top: 160px;
        }
        .form-control:focus {
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
            transition: box-shadow 0.3s ease-in-out;
        }
        .btn-primary {
            transition: background-color 0.3s ease, transform 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            transform: scale(1.05);
        }
        .containers {
            max-width: 600px;
            background: rgba(248, 249, 250, 0.9); /* Slightly transparent background */
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
           
        }
        .containers:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        h2 {
            color: #343a40;
        }
        .form-label {
            color: #495057;
        }
       
    </style>
</head>
<body>
    <div class="containers mx-auto ms col-md-10" data-aos="zoom-in-down" data-aos-duration="600" >
        <h2 class="text-center mb-4">Add Property</h2>
        <form action="addprop.php" id="add-property-form" method="POST">
        <div class="mb-3">
                <label for="propertyLocation" class="form-label">Property Location</label>
                <input type="text" class="form-control" name="loc" id="propertyLocation" placeholder="Enter property location">
            </div>
            <div class="mb-3">
                <label for="propertyTitle" class="form-label">Property Title</label>
                <input type="text" class="form-control" name="nm" id="propertyTitle" placeholder="Enter property title">
            </div>
            <div class="mb-3">
                <label for="propertybed" class="form-label">No. of Bedrooms</label>
                <input type="number" class="form-control" name="bed" id="propertybed" placeholder="Enter number of bedrooms">
            </div>
            <div class="mb-3">
                <label for="dimension" class="form-label">Dimension</label>
                <input type="text" class="form-control" name="dimen" id="propertybed" placeholder="Enter dimension  ex.10x10m">
            </div>
            <div class="mb-3">
                <label for="area" class="form-label">Tota Area</label>
                <input type="text" class="form-control" name="area" id="area" placeholder="Enter area  ex.15000sqft">
            </div>
            <div class="mb-3">
                <label for="propertyPrice" class="form-label">Property Price</label>
                <input type="number" class="form-control" name="price" id="propertyPrice" placeholder="Enter property price">
            </div>
           
            <div class="mb-3">
                <label for="propertyImage" class="form-label">Property Image</label>
                <input type="text" class="form-control" name="img" id="propertyImage">
            </div>
            <button type="submit" class="btn btn-primary w-100">Add Property</button>
        </form>
        
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="script.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init();
    </script>
    <script>
    function validateForm() {
        const propertyLocation = document.getElementById('propertyLocation');
        const propertyTitle = document.getElementById('propertyTitle');
        const propertyBed = document.getElementById('propertybed');
        const dimension = document.getElementById('dimension');
        const area = document.getElementById('area');
        const propertyPrice = document.getElementById('propertyPrice');
        const propertyDescription = document.getElementById('propertyDescription');
        const propertyImage = document.getElementById('propertyImage');

        if (!propertyLocation.value) {
            alert('Please enter the property location.');
            propertyLocation.focus();
            return false;
        }
        if (!propertyTitle.value) {
            alert('Please enter the property title.');
            propertyTitle.focus();
            return false;
        }
        if (!propertyBed.value) {
            alert('Please enter the number of bedrooms.');
            propertyBed.focus();
            return false;
        }
        if (!dimension.value) {
            alert('Please enter the dimension.');
            dimension.focus();
            return false;
        }
        if (!area.value) {
            alert('Please enter the total area.');
            area.focus();
            return false;
        }
        if (!propertyPrice.value) {
            alert('Please enter the property price.');
            propertyPrice.focus();
            return false;
        }
        if (!propertyDescription.value) {
            alert('Please enter the property description.');
            propertyDescription.focus();
            return false;
        }
        if (!propertyImage.value) {
            alert('Please upload a property image.');
            propertyImage.focus();
            return false;
        }

        return true;
    }

    document.getElementById('add-property-form').addEventListener('submit', function(event) {
        if (!validateForm()) {
            event.preventDefault();
        } else {
            alert('Property added successfully!');
            document.getElementById('add-property-form').reset();
        }
    });
</script>
</body>
</html>
