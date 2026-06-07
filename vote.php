<?php include('header.php') ?>
<?php
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
}

$user = $_SESSION['user'];

if($user['voted'] == 1){
    die("You already voted!");
}

$result = mysqli_query($conn, "SELECT * FROM candidates");

if(isset($_POST['vote'])){

    $candidate = $_POST['candidate'];

    mysqli_query($conn,"UPDATE candidates SET votes=votes+1 WHERE id='$candidate'");

    mysqli_query($conn, "UPDATE users SET voted=1 WHERE id='".$user['id']."'");

    $_SESSION['user']['voted'] = 1;

    echo "Vote Submitted Successfully";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Vote</title>
<link rel="stylesheet" href="./style.css">
</head>
<body>

<div class="container">

<h2>Select Candidate</h2>

<form method="POST">

<?php while($row = mysqli_fetch_assoc($result)){ ?>

<div class="candidate">

<input type="radio" name="candidate" value="<?php echo $row['id']; ?>" required>

<?php echo $row['name']; ?>

</div>

<?php } ?>

<button name="vote">Submit Vote</button>

</form>

</div>

</body>
</html>

<?php include('footer.php'); ?>