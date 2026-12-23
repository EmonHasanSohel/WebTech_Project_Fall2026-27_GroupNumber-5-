<?php
include "../../../Controller/Donator/DonationTrackingController.php";
$Title = "Donation Tracking";
include "Header.php";
?>
    <button type="button" onclick="CheckDelivery()">Refresh</button>
    <span id="refreshmessage">Updates every 10 seconds</span>
    <div id="deliveryresponse">
        <?php include "DonatorTrackingTable.php"; ?>
    </div>
    <script src="../../JS/Donator/CheckDelivery.js"></script>
    <script>setInterval(CheckDelivery, 10000);</script>
<?php include "Footer.php"; ?>
