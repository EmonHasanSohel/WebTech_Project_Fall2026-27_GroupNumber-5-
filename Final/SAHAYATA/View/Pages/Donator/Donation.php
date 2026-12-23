<?php
include "../../../Controller/Donator/DonationController.php";
$Title = "Make a Donation";
include "Header.php";
?>
    <?php if($Request) { ?>
        <h3>Request #<?php echo $Request["id"]; ?>: <?php echo $Request["disaster_type"]; ?></h3>
        <p>Location: <?php echo $Request["location"]; ?></p>
        <p>Urgency: <?php echo $Request["urgency"]; ?></p>
        <p><?php echo $Request["description"]; ?></p>
        <form method="post" action="">
            <fieldset>
            <legend>Donation Details</legend>
            <label for="Resource">Resource:</label>
            <input type="text" id="Resource" name="Resource" placeholder="e.g. Rice (kg)" value="<?php echo $Resource; ?>">
            <span class="error"><?php echo $ResourceError; ?></span>
            <label for="Amount">Amount / Quantity:</label>
            <input type="number" id="Amount" name="Amount" step="0.01" min="0.01" value="<?php echo $Amount; ?>">
            <span class="error"><?php echo $AmountError; ?></span>
            </fieldset>
            <input type="submit" value="Submit Donation">
            <input type="reset" value="Reset">
        </form>
    <?php } ?>
    <p class="error"><?php echo $DonationError; ?></p>
    <a href="DonatorDashboard.php">Back to Approved Requests</a>
<?php include "Footer.php"; ?>
