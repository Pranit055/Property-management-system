<?php
// Database connection
$host = "localhost";
$username = "root";
$password = "";
$database = "major";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Fetch counts
$totalUsers = 0;
$totalPasses = 0;
$totalEnquiries = 0;
$totalPayments = 0;
$totalProperties = 0;

// Count total users from tbllogin and tblsign
$result1 = $conn->query("SELECT COUNT(*) AS count FROM login");
$result2 = $conn->query("SELECT COUNT(*) AS count FROM registration");
if ($result1 && $result2) {
    $totalUsers = $result1->fetch_assoc()['count'] + $result2->fetch_assoc()['count'];
}

// Count total passes from booknow table
$result3 = $conn->query("SELECT COUNT(*) AS count FROM booknow");
if ($result3) {
    $totalPasses = $result3->fetch_assoc()['count'];
}

// Count total enquiries from contactus table
$result4 = $conn->query("SELECT COUNT(*) AS count FROM contactus");
if ($result4) {
    $totalEnquiries = $result4->fetch_assoc()['count'];
}

// Count total payments from payments table
 $result5 = $conn->query("SELECT COUNT(*) AS count FROM payments");
if ($result5) {
     $totalPayments = $result5->fetch_assoc()['count'];
 }

 // Count total properties from properties table
 $result6 = $conn->query("SELECT COUNT(*) AS count FROM properties");
 if ($result6) {
     $totalProperties = $result6->fetch_assoc()['count'];
 }

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Property Management Dashboard</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
        }
        .bgc {
            background-color: rgb(207, 169, 112);
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            background-color: rgb(168, 191, 129);
            color: white;
            position: fixed;
            padding: 20px 0;
            overflow-y: auto;
        }
        .sidebar h1 {
            text-align: center;
            margin-bottom: 30px;
            font-size: 24px;
        }
        .sidebar div {
            cursor: pointer;
            padding: 10px 20px;
            margin-bottom: 5px;
            background-color: transparent;
        }
        .sidebar div:hover {
            background-color: #005959;
        }
        .dropdown-content {
            display: none;
            padding-left: 20px;
        }
        .dropdown-content a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 5px 0;
        }
        .dropdown-content a:hover {
            text-decoration: underline;
        }
        .main {
            margin-left: 250px;
            padding: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: rgb(47, 55, 125);
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
        }
        .dashboard-cards {
            display: flex;
            gap: 20px;
            margin-top: 25px;
            flex-wrap: wrap;
        }
        .card {
            flex: 1;
            min-width: 200px;
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .card:nth-child(1) { background-color: rgb(91, 81, 82); }
        .card:nth-child(2) { background-color: rgb(28, 81, 35); }
        .card:nth-child(3) { background-color: rgb(67, 176, 160); }
        .card:nth-child(4) { background-color: rgb(226, 81, 19); }
        .card:nth-child(5) { background-color: rgb(91, 81, 82); }
        .card h3 {
            margin: 0;
            font-size: 20px;
            color: white;
        }
        .user-icon {
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .user-icon img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #ddd;
        }
        .logout-btn {
            background-color: rgb(229, 9, 9);
            color: white;
            border: none;
            padding: 8px 16px;
            cursor: pointer;
            border-radius: 5px;
        }
        .logout-btn:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>

<div class="sidebar text-center">
    <h1 class="shadow-lg rounded mt-3 p-3 bgc text-secondary">Property Management Dashboard</h1>
    <div onclick="toggleDropdown('userdataDropdown')" class="shadow-lg col-md-8 mx-auto rounded bg-dark">
        User data
    </div>
    <div id="userdataDropdown" class="dropdown-content">
        <a href="reportlog.php">Login Data</a>
        <a href="reportreg.php">Registration Data</a>
    </div>
    <div onclick="toggleDropdown('enquiryDropdown')" class="shadow-lg col-md-8 mx-auto rounded bg-dark">
        Enquiry
    </div>
    <div id="enquiryDropdown" class="dropdown-content">
        <a href="contactus.php">Contactus</a>
        <a href="reportcontact.php">View Enquiries</a>
    </div>
    <div onclick="toggleDropdown('searchDropdown')" class="shadow-lg col-md-8 mx-auto rounded bg-dark">
        Bookings
    </div>
    <div id="searchDropdown" class="dropdown-content">
        <a href="reportbook.php">Show Bookings</a>
    </div>
    <div onclick="toggleDropdown('paymentDropdown')" class="shadow-lg col-md-8 mx-auto rounded bg-dark">
        Payment
    </div>
    <div id="paymentDropdown" class="dropdown-content">
        <a href="reportpay.php">Payment Details</a>
    </div>
    <div onclick="toggleDropdown('addpropDropdown')" class="shadow-lg col-md-8 mx-auto rounded bg-dark">
        Properties
    </div>
    <div id="addpropDropdown" class="dropdown-content">
        <a href="reportaddp.php">Show Properties</a>
    </div>
</div>

<div class="main">
    <div class="header">
        <h2>Dashboard</h2>
        <div class="user-icon">
            <span>Admin panel</span>
            <button class="logout-btn" onclick="logout()">Logout</button>
        </div>
    </div>

    <div class="dashboard-cards">
        <div class="card">
            <h3>Total Bookings</h3>
            <p class="text-white"><?php echo $totalPasses; ?></p>
        </div>
        <div class="card">
            <h3>Total Users</h3>
            <p class="text-white"><?php echo $totalUsers; ?></p>
        </div>
        <div class="card">
            <h3>Total Enquiries</h3>
            <p class="text-white"><?php echo $totalEnquiries; ?></p>
        </div>
        <div class="card">
            <h3>Total Payments</h3>
            <p class="text-white"><?php echo $totalPayments; ?></p>
        </div>
        <div class="card">
            <h3>Total Properties</h3>
            <p class="text-white"><?php echo $totalProperties; ?></p>
        </div>
    </div>
</div>

<script>
    function toggleDropdown(id) {
        const dropdownContent = document.getElementById(id);
        dropdownContent.style.display = dropdownContent.style.display === "block" ? "none" : "block";
    }

    function logout() {
        window.location.href = 'index.php'; // Replace with actual login page
    }
</script>

</body>
</html>