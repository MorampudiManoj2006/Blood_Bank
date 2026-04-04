<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "root", "", "blood_bank");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$search_result = null;

if (isset($_POST['search'])) {

    $recipient = $_POST['blood_group'];

    $compatible = [];

    switch($recipient){

        case "O-":
            $compatible = ["O-"];
            break;

        case "O+":
            $compatible = ["O-","O+"];
            break;

        case "A-":
            $compatible = ["O-","A-"];
            break;

        case "A+":
            $compatible = ["O-","O+","A-","A+"];
            break;

        case "B-":
            $compatible = ["O-","B-"];
            break;

        case "B+":
            $compatible = ["O-","O+","B-","B+"];
            break;

        case "AB-":
            $compatible = ["O-","A-","B-","AB-"];
            break;

        case "AB+":
            $compatible = ["O-","O+","A-","A+","B-","B+","AB-","AB+"];
            break;
    }

    $group_list = "'" . implode("','", $compatible) . "'";

    $search_result = mysqli_query($conn,
        "SELECT * FROM donors WHERE blood_group IN ($group_list)");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Emergency Blood Match</title>

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
}
.header {
    background: #c0392b;
    color: white;
    padding: 20px;
    text-align: center;
    font-size: 26px;
}
.navbar {
    background: #e74c3c;
    padding: 12px;
    text-align: center;
}
.navbar a {
    color: white;
    text-decoration: none;
    margin: 0 20px;
    font-weight: bold;
}
.container {
    width: 85%;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
select {
    padding: 8px;
    width: 200px;
}
button {
    background: #c0392b;
    color: white;
    padding: 8px 15px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background: #922b21;
}
table {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
}
th, td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: center;
}
th {
    background: #c0392b;
    color: white;
}
</style>
</head>

<body>

<div class="header">
    🚨 Emergency Blood Matching System
</div>

<div class="navbar">
    <a href="index.php">Home</a>
    <a href="donor_register.php">Register Donor</a>
    <a href="view_donors.php">View Donors</a>
    <a href="blood_request.php">Blood Request</a>
    <a href="view_requests.php">View Requests</a>
    <a href="emergency_match.php">Emergency Match</a>
</div>

<div class="container">
<h2>Search Compatible Donors</h2>

<form method="post">
    <select name="blood_group" required>
        <option value="">Select Blood Group</option>
        <option>O-</option>
        <option>O+</option>
        <option>A-</option>
        <option>A+</option>
        <option>B-</option>
        <option>B+</option>
        <option>AB-</option>
        <option>AB+</option>
    </select>

    <button type="submit" name="search">Search</button>
</form>

<?php if ($search_result) { ?>

<h3>Compatible Donors</h3>

<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Age</th>
<th>Gender</th>
<th>Blood Group</th>
<th>City</th>
</tr>

<?php while($row = mysqli_fetch_assoc($search_result)) { ?>
<tr>
<td><?php echo $row['id']; ?></td>
<td><?php echo $row['name']; ?></td>
<td><?php echo $row['age']; ?></td>
<td><?php echo $row['gender']; ?></td>
<td><?php echo $row['blood_group']; ?></td>
<td><?php echo $row['city']; ?></td>
</tr>
<?php } ?>

</table>

<?php } ?>

</div>

</body>
</html>
