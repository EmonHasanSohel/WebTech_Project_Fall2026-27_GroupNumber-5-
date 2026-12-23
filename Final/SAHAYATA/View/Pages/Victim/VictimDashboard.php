<?php
include "../../../Controller/Victim/VictimDashboardController.php";
$Title = "Victim Dashboard";
include "Header.php";
?>
    <h3>My Requests</h3>
    <table>
        <tr><th>Pending</th><th>Approved</th><th>Rejected</th></tr>
        <tr><td><?php echo $Pending; ?></td><td><?php echo $Approved; ?></td><td><?php echo $Rejected; ?></td></tr>
    </table>
    <a class="button" href="HelpRequest.php">New Help Request</a>
    <a class="button" href="RequestTracking.php">Track Requests</a>
<?php include "Footer.php"; ?>
