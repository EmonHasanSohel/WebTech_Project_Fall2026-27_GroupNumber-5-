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
    <h2>Admin Portal</h2>
    <nav>
        <a href="AdminDashboard.php">Dashboard</a>
        <a href="UserManagement.php">Manage Users</a>
        <a href="RequestManagement.php">Manage Requests</a>
        <a href="ResourceAllocation.php">Resource Allocation</a>
        <a href="AdminRegistration.php">Register Admin</a>
        <a href="AdminProfile.php">Profile</a>
        <a href="../Home.php">Home</a>
        <form method="post" action="../../../Controller/LogoutController.php">
            <input type="submit" value="Logout">
        </form>
    </nav>
    <h2><?php echo $Title; ?></h2>
    <p>Welcome, <?php echo $_SESSION["name"]; ?></p>
    <p class="notice"><?php echo $Message; ?></p>
