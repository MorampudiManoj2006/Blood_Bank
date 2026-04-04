<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost","root","","blood_bank");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

/* COUNTS */
$donors = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM donors"));
$requests = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM blood_request"));
$approved = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM blood_request WHERE status='Approved'"));
$pending = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM blood_request WHERE status='Pending'"));

/* BLOOD AVAILABILITY */
$a_pos = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM donors WHERE blood_group='A+'"));
$b_pos = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM donors WHERE blood_group='B+'"));
$o_pos = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM donors WHERE blood_group='O+'"));
$ab_pos = mysqli_fetch_assoc(mysqli_query($conn,"SELECT COUNT(*) as total FROM donors WHERE blood_group='AB+'"));

/* MATCHING */
$match_query = mysqli_query($conn,"
SELECT br.patient_name, br.blood_group, br.state, br.city, br.contact,
d.name AS donor_name, d.contact AS donor_contact
FROM blood_request br
JOIN donors d
ON br.blood_group = d.blood_group
AND br.state = d.state
AND br.city = d.city
WHERE br.status='Pending'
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
color:white;padding:20px;text-align:center;font-size:28px;
}

.navbar{
background:#e74c3c;padding:12px;text-align:center;
}
.navbar a{
color:white;text-decoration:none;margin:0 15px;font-weight:bold;
}

.container{
width:85%;margin:40px auto;background:white;padding:30px;
border-radius:10px;box-shadow:0 5px 15px rgba(0,0,0,0.1);
text-align:center;
}

.cards{
display:flex;justify-content:center;gap:20px;flex-wrap:wrap;
}
.card{
background:#ecf0f1;padding:20px;border-radius:10px;width:200px;
}
.card h1{color:#c0392b;}

/* TABLE */
table{
width:90%;margin:30px auto;border-collapse:collapse;
background:white;box-shadow:0 5px 10px rgba(0,0,0,0.1);
border-radius:10px;overflow:hidden;
}
th{
background:#c0392b;color:white;padding:12px;
}
td{
padding:10px;border-bottom:1px solid #ddd;
}
tr:hover{background:#f2f2f2;}

/* BADGE */
.badge{
padding:5px 10px;border-radius:5px;color:white;font-size:12px;
}
.match{background:green;}

/* BUTTON */
.call-btn{
background:green;color:white;padding:6px 12px;
border:none;border-radius:5px;cursor:pointer;
}
</style>

</head>

<body>

<div class="header">🩸 Blood Bank Dashboard</div>

<div class="navbar">
<a href="index.php">Dashboard</a>
<a href="aadhaar_verify.php">Register Donor</a>
<a href="view_donors.php">View Donors</a>
<a href="blood_request.php">Blood Request</a>
<a href="view_requests.php">View Requests</a>
</div>

<div class="container">

<h2>Dashboard Overview</h2>

<div class="cards">
<div class="card"><h3>Total Donors</h3><h1><?php echo $donors['total']; ?></h1></div>
<div class="card"><h3>Total Requests</h3><h1><?php echo $requests['total']; ?></h1></div>
<div class="card"><h3>Approved</h3><h1><?php echo $approved['total']; ?></h1></div>
<div class="card"><h3>Pending</h3><h1><?php echo $pending['total']; ?></h1></div>
</div>

<br>

<h2>📊 Blood Availability</h2>

<div class="cards">
<div class="card"><h3>A+</h3><h1><?php echo $a_pos['total']; ?></h1></div>
<div class="card"><h3>B+</h3><h1><?php echo $b_pos['total']; ?></h1></div>
<div class="card"><h3>O+</h3><h1><?php echo $o_pos['total']; ?></h1></div>
<div class="card"><h3>AB+</h3><h1><?php echo $ab_pos['total']; ?></h1></div>
</div>

</div>

<!-- MATCHING -->

<h2 style="text-align:center;">🚨 Smart Emergency Matching</h2>

<table>

<tr>
<th>Patient</th>
<th>Blood</th>
<th>Location</th>
<th>Patient Contact</th>
<th>Donor</th>
<th>Donor Contact</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php
if(mysqli_num_rows($match_query) > 0){
while($row = mysqli_fetch_assoc($match_query)){
?>

<tr>
<td><?php echo $row['patient_name']; ?></td>
<td><?php echo $row['blood_group']; ?></td>
<td><?php echo $row['city']." , ".$row['state']; ?></td>
<td><?php echo $row['contact']; ?></td>
<td><?php echo $row['donor_name']; ?></td>
<td><?php echo $row['donor_contact']; ?></td>
<td><span class="badge match">Matched</span></td>
<td>
<a href="tel:<?php echo $row['donor_contact']; ?>">
<button class="call-btn">Call</button>
</a>
</td>
</tr>

<?php
}
}else{
echo "<tr><td colspan='8'>No Matches Found</td></tr>";
}
?>

</table>

</body>
</html>
