<?php
include "../../../Controller/Donator/DonatorDashboardController.php";
$Title = "Approved Disaster Requests";
include "Header.php";
?>
    <?php if(empty($Requests)) { ?>
        <p>No approved requests available yet.</p>
    <?php } ?>
    <?php foreach($Requests as $Request) { ?>
        <div class="request">
            <h3><?php echo $Request["disaster_type"]; ?> (Request #<?php echo $Request["id"]; ?>)</h3>
            <p>Location: <?php echo $Request["location"]; ?></p>
            <p>Urgency: <?php echo $Request["urgency"]; ?></p>
            <p>Description: <?php echo $Request["description"]; ?></p>
            <p class="approved">Approved</p>
            <a class="button" href="Donation.php?id=<?php echo $Request["id"]; ?>">Donate Resources</a>
        </div>
    <?php } ?>
<?php include "Footer.php"; ?>
