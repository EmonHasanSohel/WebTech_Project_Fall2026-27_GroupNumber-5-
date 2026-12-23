<?php
include "../../../Controller/Victim/RequestTrackingController.php";
$Title = "Request Tracking";
include "Header.php";
?>
    <button type="button" onclick="CheckRequest()">Refresh</button>
    <span id="refreshmessage">Updates every 10 seconds</span>
    <div id="requestresponse">
        <?php include "VictimTrackingTable.php"; ?>
    </div>
    <script src="../../JS/Victim/CheckRequest.js"></script>
    <script>setInterval(CheckRequest, 10000);</script>
<?php include "Footer.php"; ?>
