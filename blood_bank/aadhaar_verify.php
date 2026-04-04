<?php
session_start();

if(isset($_POST['send_otp']))
{
    $aadhaar = $_POST['aadhaar'];

    if(strlen($aadhaar) == 12)
    {
        $otp = rand(100000,999999);

        $_SESSION['otp'] = $otp;
        $_SESSION['aadhaar'] = $aadhaar;

        echo "<script>alert('Your OTP is: $otp');</script>";
    }
    else
    {
        echo "<script>alert('Enter valid 12 digit Aadhaar');</script>";
    }
}

if(isset($_POST['verify_otp']))
{
    $entered_otp = $_POST['otp'];

    if($entered_otp == $_SESSION['otp'])
    {
        header("Location: donor_register.php");
    }
    else
    {
        echo "<script>alert('Invalid OTP');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Aadhaar Verification</title>

<style>

body{
font-family: Arial;
background:#f4f6f9;
text-align:center;
}

.container{
background:white;
width:400px;
margin:auto;
margin-top:100px;
padding:30px;
box-shadow:0 0 10px gray;
}

input{
width:90%;
padding:10px;
margin:10px;
}

button{
background:#c0392b;
color:white;
padding:10px;
border:none;
cursor:pointer;
}

</style>

</head>

<body>

<div class="container">

<h2>🔐 Aadhaar Verification</h2>

<form method="post">

<input type="text" name="aadhaar" placeholder="Enter Aadhaar Number" required>

<button type="submit" name="send_otp">Send OTP</button>

</form>

<form method="post">

<input type="text" name="otp" placeholder="Enter OTP" required>

<button type="submit" name="verify_otp">Verify OTP</button>

</form>

</div>

</body>
</html>