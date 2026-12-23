<?php
include "../../../Controller/Volunteer/VolunteerDashboardController.php";
$Title = "Volunteer Dashboard";
include "Header.php";
?>
    <button type="button" onclick="CheckDelivery()">Refresh</button>
    <span id="refreshmessage">Updates every 10 seconds</span>
    <div id="deliveryresponse">
        <?php include "VolunteerTaskTable.php"; ?>
    </div>
    <script src="../../JS/Volunteer/CheckDelivery.js"></script>
    <script>setInterval(CheckDelivery, 10000);</script>
<?php include "Footer.php"; ?>
