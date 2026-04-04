<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost","root","","blood_bank");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

/* ✅ APPROVE REQUEST */
if(isset($_GET['approve'])){
    $id = intval($_GET['approve']);

    mysqli_query($conn,"UPDATE blood_request SET status='Approved' WHERE request_id=$id");

    header("Location: view_requests.php");
    exit();
}

/* ✅ FETCH REQUESTS */
$sql = "SELECT * FROM blood_request ORDER BY request_date DESC";
$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Blood Requests</title>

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
font-size:26px;
}

.navbar{
background:#e74c3c;
padding:12px;
text-align:center;
}

.navbar a{
color:white;
text-decoration:none;
margin:0 20px;
font-weight:bold;
}

.container{
width:90%;
margin:40px auto;
background:white;
padding:30px;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}

table{
width:100%;
border-collapse:collapse;
}

th,td{
padding:10px;
border:1px solid #ddd;
text-align:center;
}

th{
background:#c0392b;
color:white;
}

tr:nth-child(even){
background:#f9f9f9;
}

.approve-btn{
background:green;
color:white;
padding:6px 12px;
border-radius:5px;
text-decoration:none;
}

.approved{
color:green;
font-weight:bold;
}

.pending{
color:orange;
font-weight:bold;
}

</style>
</head>

<body>

<div class="header">
🩸 Blood Bank & Emergency Matching System
</div>

<div class="navbar">
<a href="index.php">Dashboard</a>
<a href="aadhaar_verify.php">Register Donor</a>
<a href="view_donors.php">View Donors</a>
<a href="blood_request.php">Blood Request</a>
<a href="view_requests.php">View Requests</a>
<a href="logout.php">Logout</a>
</div>

<div class="container">

<h2>Blood Requests</h2>

<table>

<tr>
<th>ID</th>
<th>Patient Name</th>
<th>Blood Group</th>
<th>Units</th>
<th>Hospital</th>
<th>State</th>
<th>City</th>
<th>Date</th>
<th>Contact</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php

if($result && mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

echo "<tr>";

echo "<td>".$row['request_id']."</td>";
echo "<td>".$row['patient_name']."</td>";
echo "<td>".$row['blood_group']."</td>";
echo "<td>".$row['units_required']."</td>";
echo "<td>".$row['hospital_name']."</td>";
echo "<td>".($row['state'] ?? 'N/A')."</td>";
echo "<td>".$row['city']."</td>";
echo "<td>".$row['request_date']."</td>";
echo "<td>".$row['contact']."</td>";

/* STATUS */
if($row['status']=="Approved"){
    echo "<td class='approved'>Approved</td>";
}else{
    echo "<td class='pending'>Pending</td>";
}

echo "<td>";

if($row['status']=="Pending"){
echo "<a class='approve-btn' href='view_requests.php?approve=".$row['request_id']."'>Approve</a>";
}else{
echo "✔ Done";
}

echo "</td>";

echo "</tr>";
}

}else{

echo "<tr><td colspan='11'>No Requests Found</td></tr>";

}

?>

</table>

</div>

</body>
</html>
