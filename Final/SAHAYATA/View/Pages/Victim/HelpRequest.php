<?php
include "../../../Controller/Victim/HelpRequestController.php";
$Title = "Disaster Help Request";
include "Header.php";
?>
    <form method="post" action="">
        <fieldset>
        <legend>Request Details</legend>
        <label for="DisasterType">Disaster Type:</label>
        <select id="DisasterType" name="DisasterType">
            <option value="">Select Disaster Type</option>
            <?php foreach(["Flood", "Cyclone", "Earthquake", "Fire", "Landslide", "Other"] as $Option) { ?>
                <option value="<?php echo $Option; ?>" <?php if($DisasterType == $Option) echo "selected"; ?>><?php echo $Option; ?></option>
            <?php } ?>
        </select>
        <span class="error"><?php echo $DisasterTypeError; ?></span>
        <label for="Location">Location:</label>
        <input type="text" id="Location" name="Location" value="<?php echo $Location; ?>">
        <span class="error"><?php echo $LocationError; ?></span>
        <label for="Description">Description:</label>
        <textarea id="Description" name="Description" rows="4"><?php echo $Description; ?></textarea>
        <span class="error"><?php echo $DescriptionError; ?></span>
        <label for="Urgency">Urgency Level:</label>
        <select id="Urgency" name="Urgency">
            <option value="">Select Urgency</option>
            <?php foreach(["Low", "Medium", "High", "Critical"] as $Option) { ?>
                <option value="<?php echo $Option; ?>" <?php if($Urgency == $Option) echo "selected"; ?>><?php echo $Option; ?></option>
            <?php } ?>
        </select>
        <span class="error"><?php echo $UrgencyError; ?></span>
        </fieldset>
        <p class="error"><?php echo $RequestError; ?></p>
        <input type="submit" value="Submit Request">
        <input type="reset" value="Reset">
    </form>
<?php include "Footer.php"; ?>
