<?php
include "../../../Controller/Volunteer/DeliveryStatusController.php";
$Title = "Update Delivery Status";
include "Header.php";
?>
    <?php if($Task) { ?>
        <h3>Task #<?php echo $Task["id"]; ?></h3>
        <p>Resource: <?php echo $Task["resource"]; ?></p>
        <p>Amount: <?php echo $Task["amount"]; ?></p>
        <p>Location: <?php echo $Task["location"]; ?></p>
        <p>Current Status: <?php echo $Task["status"]; ?></p>
        <?php if($NextStatus != "") { ?>
        <form method="post" action="">
            <label for="Status">Next Status:</label>
            <select name="Status" id="Status">
                <option value="">Select Status</option>
                <option value="<?php echo $NextStatus; ?>"><?php echo $NextStatus; ?></option>
            </select>
            <input type="submit" value="Update Status">
        </form>
        <?php } else{ ?>
            <p class="success">This delivery is completed.</p>
        <?php } ?>
    <?php } ?>
    <p class="error"><?php echo $StatusError; ?></p>
    <a href="VolunteerDashboard.php">Back to My Tasks</a>
<?php include "Footer.php"; ?>
