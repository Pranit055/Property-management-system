<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Table with Six Columns and Eleven Rows</title>
<link rel="stylesheet" href="admin.css">
<link rel="stylesheet" href="css/bootstrap.css">
<style>
  .rou{
    border-radius: 25px;
    background-color:rgb(162, 195, 227);
  }
  th{
    background-color:rgb(159, 185, 211);
   
  }
 
  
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
            width: 230px;
            height: 100vh;
            background-color: rgb(133, 182, 228);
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
<body class="">

<!-- NAV -->
 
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
 <!-- NAV END -->

  <div class="col-md-6 mx-auto rou mt-3 p-4 shadow-lg">
  <center><h1 class="text-white ">Stay Hub</h1></center>
  </div>
  <div class="col-md-4 mx-auto shadow-lg rou">
<center><h3 class="mt-2  p-3 text-white">Userwise Bookings Report</h3></center>
</div>
<div class="date">
    <h5>
      <p>Date: <?php echo date("14-01-Y"); ?></p>
      <p>Time: <?php echo date("h:i:s A", strtotime("+2 hours")); ?></p>
    </h5>
  </div>
<center><table>
  <thead>
    <tr class="text-center">
      <th>Sr.no</th>
      <th>Property_Name</th>
      <th>User_Name</th>
      <th>Rental_duration</th>
      <th>Adults</th>
      <th>Children</th>
      
      <th>Comment</th>
      <th>Status</th> 
    </tr>
  </thead>
  <tbody>
    <tr>

 
    <?php
$conn = mysqli_connect("localhost","root","","major");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$start_date = '';
$end_date = '';

if (isset($_POST['generate_report'])) {
    $report_type = $_POST['report_type'];
    $report_date = $_POST['report_date'];

    if ($report_type == 'day') {
        // Day-wise report
        
$start_date = $report_date;
$end_date = $report_date;
        $sql = "SELECT * FROM booknow WHERE DATE(submit_time) = '$report_date'";
        echo "<h5>Day-wise Bookings Report for " . date('d-m-Y', strtotime($report_date)) . "</h5>";
    } else {
        // Week-wise report
        $start_date = date('Y-m-d', strtotime('monday this week', strtotime($report_date)));
        $end_date = date('Y-m-d', strtotime('sunday this week', strtotime($report_date)));
        $sql = "SELECT * FROM booknow WHERE DATE(submit_time) BETWEEN '$start_date' AND '$end_date'";
        echo "<h5>Week-wise Bookings Report from " . date('d-m-Y', strtotime($start_date)) . " to " . date('d-m-Y', strtotime($end_date)) . "</h5>";
    }

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr><td>" . $row["id"] . "</td><td>" .
                $row["p_id"] . "</td><td>" .
                 $row["name"] . "</td><td>" .
                $row["phone"] . "</td><td>" .
                $row["adults"] . "</td><td>" .
                $row["children"] . "</td><td>" .
               
                $row["any"] . "</td><td>" .
                $row["submit_time"] . "</td></tr>";
        }
        echo "</tbody></table>";
    } else {
        echo "<tr><td colspan='11'>0 results</td></tr>";
    }

    // Count and display the total number of bookings for the selected period
    $sql_count = "SELECT COUNT(*) AS total_bookings FROM booknow WHERE DATE(submit_time) BETWEEN '$start_date' AND '$end_date'";
    $result_count = $conn->query($sql_count);
    if ($result_count->num_rows > 0) {
        $row_count = $result_count->fetch_assoc();
        echo "<div class='last-login-id'><strong><h4>Total Number of Bookings:</strong> " . $row_count["total_bookings"] . "</div></h4>";
    } else {
        echo "<div class='last-login-id'><strong>No booking records found for the selected period.</strong></div>";
    }
}

$conn->close();
?>
  </tbody>
</table></center>
<div class="col-md-4 mx-auto mt-5">
    <form method="post" action="">
      <label for="report_type">Select Report Type:</label>
      <select name="report_type" id="report_type" class="form-control">
        <option value="day">Daywise</option>
        <option value="week">Weekwise</option>
      </select>
      <label for="report_date">Select Date:</label>
      <input type="date" name="report_date" id="report_date" class="form-control" required>
      <input type="submit" name="generate_report" value="Generate Report" class="btn btn-primary mt-3">
    </form>
  </div>

  <script>
    function toggleDropdown(id) {
        const dropdownContent = document.getElementById(id);
        dropdownContent.style.display = dropdownContent.style.display === "block" ? "none" : "block";
    }
    </script>


</body>
</html>
