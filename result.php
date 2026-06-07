<?php include('header.php') ?>
<?php
include "db.php";

$result = mysqli_query($conn, "SELECT * FROM candidates");
?>

<!DOCTYPE html>
<html>
<head>
<title>Results</title>
<link rel="stylesheet" href="./style.css">
</head>
<body>

<div class="container">

<h1>Voting Results</h1>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<div class="result-box">

<h3><?php echo $row['name']; ?></h3>

<p>Total Votes:<?php echo $row['votes']; ?></p>

</div>

<?php } ?>

</div>

</body>
</html>

<?php include('footer.php') ?>