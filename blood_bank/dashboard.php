<?php
error_reporting(E_ALL);
ini_set('display_errors',1);

$conn = mysqli_connect("localhost","root","","blood_bank");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

/* DASHBOARD COUNTS */

$donor_row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM donors"));
$request_row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM blood_request"));
$approved_row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM blood_request WHERE status='Approved'"));
$pending_row = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM blood_request WHERE status='Pending'"));

/* ✅ SMART BLOOD COMPATIBILITY MATCHING */

$match_query = mysqli_query($conn,"
SELECT 
br.patient_name, br.blood_group, br.city, br.contact,
d.name AS donor_name, d.blood_group AS donor_blood, d.contact AS donor_contact
FROM blood_request br
JOIN donors d
ON br.city = d.city
WHERE br.status='Pending'
AND (
    (br.blood_group='A+' AND d.blood_group IN ('A+','A-','O+','O-')) OR
    (br.blood_group='A-' AND d.blood_group IN ('A-','O-')) OR

    (br.blood_group='B+' AND d.blood_group IN ('B+','B-','O+','O-')) OR
    (br.blood_group='B-' AND d.blood_group IN ('B-','O-')) OR

    (br.blood_group='AB+' AND d.blood_group IN ('A+','A-','B+','B-','AB+','AB-','O+','O-')) OR
    (br.blood_group='AB-' AND d.blood_group IN ('A-','B-','AB-','O-')) OR

    (br.blood_group='O+' AND d.blood_group IN ('O+','O-')) OR
    (br.blood_group='O-' AND d.blood_group IN ('O-'))
)
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<style>
body{font-family:Arial;background:#f4f6f9;margin:0;}

.header{
background:linear-gradient(45deg,#c0392b,#e74c3c);
color:white;padding:20px;text-align:center;font-size:26px;
}

.navbar{
background:#e74c3c;padding:12px;text-align:center;
}
.navbar a{
color:white;text-decoration:none;margin:0 20px;font-weight:bold;
}

.container{
width:90%;margin:40px auto;
display:flex;justify-content:center;gap:30px;flex-wrap:wrap;
}

.card{
background:white;padding:30px;border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
text-align:center;width:220px;
}
.card h1{color:#c0392b;}

.table-container{
width:90%;margin:30px auto;
}

table{
width:100%;border-collapse:collapse;background:white;
}
th,td{
padding:10px;border:1px solid #ddd;text-align:center;
}
th{
background:#c0392b;color:white;
}
</style>

</head>

<body>

<div class="header">🩸 Blood Bank Dashboard</div>

<div class="navbar">
<a href="dashboard.php">Home</a>
<a href="donor_register.php">Register Donor</a>
<a href="view_donors.php">View Donors</a>
<a href="blood_request.php">Blood Request</a>
<a href="view_requests.php">View Requests</a>
</div>

<div class="container">

<div class="card">
<h2>Total Donors</h2>
<h1><?php echo $donor_row['total']; ?></h1>
</div>

<div class="card">
<h2>Total Requests</h2>
<h1><?php echo $request_row['total']; ?></h1>
</div>

<div class="card">
<h2>Approved</h2>
<h1><?php echo $approved_row['total']; ?></h1>
</div>

<div class="card">
<h2>Pending</h2>
<h1><?php echo $pending_row['total']; ?></h1>
</div>

</div>

<div class="table-container">

<h2>🚨 Smart Emergency Matching</h2>

<table>

<tr>
<th>Patient</th>
<th>Blood Group</th>
<th>City</th>
<th>Patient Contact</th>
<th>Donor</th>
<th>Donor Contact</th>
<th>Donor Blood</th>
</tr>

<?php
if($match_query && mysqli_num_rows($match_query) > 0){
while($row = mysqli_fetch_assoc($match_query)){
?>

<tr>
<td><?php echo $row['patient_name']; ?></td>
<td><?php echo $row['blood_group']; ?></td>
<td><?php echo $row['city']; ?></td>
<td><?php echo $row['contact']; ?></td>
<td><?php echo $row['donor_name']; ?></td>
<td><?php echo $row['donor_contact']; ?></td>
<td><?php echo $row['donor_blood']; ?></td>
</tr>

<?php
}
}else{
echo "<tr><td colspan='7'>No emergency matches found</td></tr>";
}
?>

</table>

</div>

</body>
</html>
