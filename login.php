<?php include('header.php'); ?>
<?php
include "db.php";

if(isset($_POST['login'])){

    $user = $_POST['user'];
    $password = $_POST['password'];

    $query = "SELECT * FROM users 
    WHERE (username='$user' OR email='$user')
    AND password='$password'";

    $result = mysqli_query($conn,$query);

    if(mysqli_num_rows($result) > 0){

        $_SESSION['user'] = mysqli_fetch_assoc($result);

        header("Location: dashboard.php");

    } else {
        echo "<script>alert('Invalid login');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>

<div class="container">

<h2>Login</h2>

<form method="POST">

<input type="text" name="user" placeholder="Username or Email" required>

<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>

</form>

</div>

</body>
</html>

<?php include('footer.php'); ?>