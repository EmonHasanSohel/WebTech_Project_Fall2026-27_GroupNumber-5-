<?php if(!isset($_SESSION["user_id"], $Title)) exit(); ?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $Title; ?> - SAHAYATA</title>
    <link rel="stylesheet" href="../../Design/Design.css">
</head>
<body>
<main>
    <h1>SAHAYATA</h1>
    <h2>Donator Portal</h2>
    <nav>
        <a href="DonatorDashboard.php">Approved Requests</a>
        <a href="DonationTracking.php">Track Donations</a>
        <a href="DonatorProfile.php">Profile</a>
       
        <form method="post" action="../../../Controller/LogoutController.php">
            <input type="submit" value="Logout">
        </form>
    </nav>
    <h2><?php echo $Title; ?></h2>
    <p>Welcome, <?php echo $_SESSION["name"]; ?></p>
    <p class="notice"><?php echo $Message; ?></p>
