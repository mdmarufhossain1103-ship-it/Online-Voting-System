<?php include('header.php'); ?>

<?php include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$user = $_SESSION['user'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="./style.css">
</head>
<body>

<div class="container">

<h1>Welcome <?php echo $user['username']; ?></h1>

<h3>Role: <?php echo $user['role']; ?></h3>

<?php

// ADMIN PANEL
if($user['role'] == 'admin'){
?>

<a href="add_candidate.php"><button>Add Candidate</button></a>

<a href="result.php"><button>View Results</button></a>

<?php

}else{
?>
<a href="vote.php"><button>Vote Now</button></a>

<?php
}
?>
<br><br>
<a href="logout.php">
<button>Logout</button>
</a>
</div>
</body>
</html>

<?php include('footer.php'); ?>