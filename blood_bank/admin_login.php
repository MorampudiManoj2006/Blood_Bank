<?php
session_start();

if(isset($_POST['login'])){
    
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 🔐 Simple Admin Credentials
    if($username == "admin" && $password == "admin123"){
        $_SESSION['admin'] = true;
        header("Location: view_requests.php");
    } else {
        echo "<script>alert('Invalid Login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Login</title>
<style>
body{font-family:Arial;background:#f4f6f9;text-align:center;}
.container{
width:300px;margin:100px auto;background:white;
padding:30px;border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,0.1);
}
input{width:100%;padding:10px;margin:10px 0;}
button{background:#c0392b;color:white;padding:10px;border:none;}
</style>
</head>

<body>

<div class="container">
<h2>🔐 Admin Login</h2>

<form method="post">
<input type="text" name="username" placeholder="Username" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>

</div>

</body>
</html>