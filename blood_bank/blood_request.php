<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost","root","","blood_bank");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $patient_name = $_POST['patient_name'];
    $blood_group = $_POST['blood_group'];
    $units_required = $_POST['units_required'];
    $hospital_name = $_POST['hospital_name'];
    $state = $_POST['state'];
    $city = $_POST['city'];
    $contact = $_POST['contact'];
    $request_date = $_POST['request_date'];

    $sql = "INSERT INTO blood_request(patient_name,blood_group,units_required,hospital_name,state,city,contact,request_date)
            VALUES('$patient_name','$blood_group','$units_required','$hospital_name','$state','$city','$contact','$request_date')";

    if(mysqli_query($conn,$sql)){
        echo "<script>alert('Blood Request Submitted Successfully');</script>";
    } else {
        echo "Error: ".mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Blood Request</title>

<style>
body{font-family:Arial;background:#f4f6f9;margin:0;}
.header{background:#c0392b;color:white;padding:20px;text-align:center;font-size:26px;}
.navbar{background:#e74c3c;padding:12px;text-align:center;}
.navbar a{color:white;text-decoration:none;margin:0 20px;font-weight:bold;}
.container{width:60%;margin:40px auto;background:white;padding:30px;border-radius:10px;}
input, select{width:100%;padding:8px;margin:8px 0;}
button{background:#c0392b;color:white;padding:10px;border:none;border-radius:5px;}
</style>

</head>

<body>

<div class="header">🩸 Blood Bank & Emergency Matching System</div>

<div class="navbar">
<a href="index.php">Home</a>
<a href="index.php">Dashboard</a>
<a href="aadhaar_verify.php">Register Donor</a>
<a href="view_donors.php">View Donors</a>
<a href="blood_request.php">Blood Request</a>
<a href="view_requests.php">View Requests</a>
</div>

<div class="container">

<h2>Blood Request Form</h2>

<form method="post">

Patient Name:
<input type="text" name="patient_name" required>

Blood Group:
<select name="blood_group" required>
<option value="">Select</option>
<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>O+</option>
<option>O-</option>
<option>AB+</option>
<option>AB-</option>
</select>

Units Required:
<input type="number" name="units_required" required>

Hospital Name:
<input type="text" name="hospital_name" required>

State:
<select name="state" required>
<option value="">Select State</option>

<option>Andhra Pradesh</option>
<option>Arunachal Pradesh</option>
<option>Assam</option>
<option>Bihar</option>
<option>Chhattisgarh</option>
<option>Goa</option>
<option>Gujarat</option>
<option>Haryana</option>
<option>Himachal Pradesh</option>
<option>Jharkhand</option>
<option>Karnataka</option>
<option>Kerala</option>
<option>Madhya Pradesh</option>
<option>Maharashtra</option>
<option>Manipur</option>
<option>Meghalaya</option>
<option>Mizoram</option>
<option>Nagaland</option>
<option>Odisha</option>
<option>Punjab</option>
<option>Rajasthan</option>
<option>Sikkim</option>
<option>Tamil Nadu</option>
<option>Telangana</option>
<option>Tripura</option>
<option>Uttar Pradesh</option>
<option>Uttarakhand</option>
<option>West Bengal</option>

<!-- Union Territories -->
<option>Delhi</option>
<option>Jammu and Kashmir</option>
<option>Ladakh</option>
<option>Chandigarh</option>
<option>Dadra and Nagar Haveli and Daman and Diu</option>
<option>Lakshadweep</option>
<option>Puducherry</option>
<option>Andaman and Nicobar Islands</option>

</select>
City:
<input type="text" name="city" placeholder="Enter City" required>

Contact:
<input type="text" name="contact" required>

Request Date:
<input type="date" name="request_date" required>

<button type="submit">Submit Request</button>

</form>

</div>

</body>
</html>
