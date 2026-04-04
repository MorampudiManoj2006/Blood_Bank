<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

$aadhaar = isset($_SESSION['aadhaar']) ? $_SESSION['aadhaar'] : "";

$conn = mysqli_connect("localhost","root","","blood_bank");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $state = $_POST['state'];
    $city = $_POST['city'];
    $contact = $_POST['contact'];

    $sql = "INSERT INTO donors (aadhaar, name, age, gender, blood_group, state, city, contact)
            VALUES ('$aadhaar','$name','$age','$gender','$blood_group','$state','$city','$contact')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Donor Registered Successfully');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Register Donor</title>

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
<h2>Register Donor</h2>

<form method="post">

Name:
<input type="text" name="name" required>

Age:
<input type="number" name="age" required>

Gender:
<select name="gender" required>
<option value="">Select Gender</option>
<option>Male</option>
<option>Female</option>
<option>Other</option>
</select>

Blood Group:
<select name="blood_group" required>
<option value="">Select Blood Group</option>
<option>A+</option>
<option>A-</option>
<option>B+</option>
<option>B-</option>
<option>O+</option>
<option>O-</option>
<option>AB+</option>
<option>AB-</option>
</select>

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

    <!-- UNION TERRITORIES -->
    <option>Andaman and Nicobar Islands</option>
    <option>Chandigarh</option>
    <option>Dadra and Nagar Haveli and Daman and Diu</option>
    <option>Delhi</option>
    <option>Lakshadweep</option>
    <option>Puducherry</option>
    <option>Ladakh</option>
    <option>Jammu and Kashmir</option>

    </select>

City:
<input type="text" name="city" placeholder="Enter City" required>

Contact:
<input type="text" name="contact" required>

<button type="submit">Register</button>

</form>
</div>

</body>
</html>
