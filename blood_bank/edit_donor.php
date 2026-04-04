<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = mysqli_connect("localhost", "root", "", "blood_bank");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM donors WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $blood_group = $_POST['blood_group'];
    $city = $_POST['city'];

    mysqli_query($conn, "UPDATE donors SET 
        name='$name',
        age='$age',
        gender='$gender',
        blood_group='$blood_group',
        city='$city'
        WHERE id=$id");

    echo "<script>
            alert('Donor Updated Successfully');
            window.location='view_donors.php';
          </script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Donor</title>

<style>
body {
    font-family: Arial;
    background: #f4f6f9;
}
.container {
    width: 50%;
    margin: 40px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
}
input, select {
    width: 100%;
    padding: 8px;
    margin: 8px 0;
}
button {
    background: #c0392b;
    color: white;
    padding: 10px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background: #922b21;
}
</style>
</head>

<body>

<div class="container">
<h2>Edit Donor</h2>

<form method="post">

Name:
<input type="text" name="name" value="<?php echo $row['name']; ?>" required>

Age:
<input type="number" name="age" value="<?php echo $row['age']; ?>" required>

Gender:
<select name="gender" required>
    <option value="<?php echo $row['gender']; ?>">
        <?php echo $row['gender']; ?>
    </option>
    <option>Male</option>
    <option>Female</option>
</select>

Blood Group:
<select name="blood_group" required>
    <option><?php echo $row['blood_group']; ?></option>
    <option>O-</option>
    <option>O+</option>
    <option>A-</option>
    <option>A+</option>
    <option>B-</option>
    <option>B+</option>
    <option>AB-</option>
    <option>AB+</option>
</select>

City:
<input type="text" name="city" value="<?php echo $row['city']; ?>" required>

<button type="submit" name="update">Update Donor</button>

</form>
</div>

</body>
</html>