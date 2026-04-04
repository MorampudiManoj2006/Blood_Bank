<?php
$conn = mysqli_connect("localhost", "root", "", "blood_bank");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* FILTER LOGIC */
$where = [];

if(isset($_GET['state']) && $_GET['state'] != ""){
    $state = mysqli_real_escape_string($conn, $_GET['state']);
    $where[] = "state='$state'";
}

if(isset($_GET['city']) && $_GET['city'] != ""){
    $city = mysqli_real_escape_string($conn, $_GET['city']);
    $where[] = "city LIKE '%$city%'";
}

$query = "SELECT * FROM donors";

if(count($where) > 0){
    $query .= " WHERE " . implode(" AND ", $where);
}

$result = mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Donors</title>

<style>
body{
    font-family: Arial;
    background:#f4f6f9;
    margin:0;
}

.header{
    background:#c0392b;
    color:white;
    padding:20px;
    text-align:center;
}

.navbar{
    background:#e74c3c;
    padding:12px;
    text-align:center;
}

.navbar a{
    color:white;
    margin:0 15px;
    text-decoration:none;
    font-weight:bold;
}

.container{
    width:90%;
    margin:30px auto;
    background:white;
    padding:20px;
    border-radius:10px;
    box-shadow:0 0 10px rgba(0,0,0,0.1);
}

table{
    width:100%;
    border-collapse: collapse;
}

table, th, td{
    border:1px solid #ccc;
}

th{
    background:#c0392b;
    color:white;
}

th, td{
    padding:10px;
    text-align:center;
}

button{
    background:#c0392b;
    color:white;
    padding:6px 12px;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

button:hover{
    background:#922b21;
}

.search-box{
    margin-bottom:20px;
    text-align:center;
}

select, input{
    padding:8px;
    margin:5px;
}
</style>

</head>

<body>

<div class="header">
🩸 View Donors
</div>

<div class="navbar">
<a href="index.php">Home</a>
<a href="index.php">Dashboard</a>
<a href="aadhaar_verify.php">Register Donor</a>
<a href="view_donors.php">View Donors</a>
<a href="blood_request.php">Blood Request</a>
<a href="view_requests.php">View Requests</a>
<a href="emergency_match.php">Emergency Match</a>
</div>

<div class="container">

<!-- FILTER FORM -->
<div class="search-box">
<form method="GET">

<select name="state">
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
</select>

<input type="text" name="city" placeholder="Enter City">

<button type="submit">Filter</button>

</form>
</div>

<table>

<tr>
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Gender</th>
<th>Blood Group</th>
<th>State</th>
<th>City</th>
<th>Contact</th>
</tr>

<?php

if(mysqli_num_rows($result) > 0)
{
    while($row = mysqli_fetch_assoc($result))
    {
?>

<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['age']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['blood_group']; ?></td>
<td><?php echo $row['state']; ?></td>
<td><?php echo $row['city']; ?></td>
<td><?php echo $row['contact']; ?></td>
</tr>

<?php
    }
}
else
{
    echo "<tr><td colspan='8'>No donors found</td></tr>";
}
?>

</table>

</div>

</body>
</html>
