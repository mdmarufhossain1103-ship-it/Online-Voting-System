<?php include('header.php'); ?>
<?php
include "db.php";

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $email = $_POST['email'];
    $nid = $_POST['nid'];
    $password = $_POST['password'];

    $query = "INSERT INTO users(username,email,nid,password,role)
    VALUES('$username','$email','$nid','$password','user')";

    mysqli_query($conn,$query);

    echo "<script>alert('Registration Successful'); window.location='login.php';</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>

<div class="container">

<h2>User Registration</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="email" name="email" placeholder="Email" required>

<input type="text" name="nid" placeholder="NID Number" required>

<input type="password" name="password" placeholder="Password" required>

<button name="register">Register</button>

</form>

<a href="login.php">Already have account? Login</a>

</div>

</body>
</html>

<?php include('footer.php'); ?>