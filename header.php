<?php
if(!isset($_SESSION)) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Voting System</title>
    <link rel="stylesheet" href="./style.css">
</head>

<body>
<div class="header">
    <h2>Welcome to Online Voting System</h2>
    <p>Please login or register to continue.</p>

    <?php if(isset($_SESSION['user'])) { ?>
        <p>Welcome, <?php echo $_SESSION['user']['username']; ?></p>
    <?php } ?>
</div>

<div class="navbar">
    <a href="index.php">Home</a>

    <?php if(isset($_SESSION['user'])) { ?>

        <a href="dashboard.php">Dashboard</a>

        <?php if($_SESSION['user']['role'] == 'admin'){ ?>
            <a href="add_candidate.php">Add Candidate</a>
            <a href="result.php">Results</a>
        <?php } else { ?>
            <a href="vote.php">Vote</a>
        <?php } ?>

        <a href="logout.php">Logout</a>

    <?php } else { ?>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    <?php } ?>
</div>

<div class="container">