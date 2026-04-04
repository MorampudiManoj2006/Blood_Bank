<?php
$conn = mysqli_connect("localhost","root","","blood_bank");

if(!$conn){
    die("Connection Failed: ".mysqli_connect_error());
}

$id = $_GET['id'];

mysqli_query($conn,"UPDATE blood_request SET status='Approved' WHERE id='$id'");

header("Location:view_requests.php");
?>