<?php
include "../../../Controller/Admin/AdminDashboardController.php";
$Title = "Admin Dashboard";
include "Header.php";
?>
    <h3>Registered Users</h3>
    <table>
        <tr><th>Victims</th><th>Donators</th><th>Volunteers</th></tr>
        <tr><td><?php echo $Victims; ?></td><td><?php echo $Donators; ?></td><td><?php echo $Volunteers; ?></td></tr>
    </table>
    <a class="button" href="UserManagement.php">Manage Users</a>
    <a class="button" href="RequestManagement.php">Manage Requests</a>
    <a class="button" href="ResourceAllocation.php">Resource Allocation</a>
<?php include "Footer.php"; ?>
