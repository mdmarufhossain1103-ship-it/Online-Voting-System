<?php include('header.php') ?>

<?php include "db.php";

$user = $_SESSION['user'];

if($user['role'] != 'admin'){
    die("Access Denied");
}

if(isset($_POST['add'])){

    $name = $_POST['name'];

    mysqli_query($conn, "INSERT INTO candidates(name) VALUES('$name')");

    echo "Candidate Added";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add Candidate</title>
<link rel="stylesheet" href="./style.css">
</head>
<body>
<div class="container">

<h2>Add Candidate</h2>

<form method="POST">
<input type="text" name="name" placeholder="Candidate Name" required>
<button name="add">Add</button>
</form>

</div>
</body>
</html>

<?php include('footer.php') ?>