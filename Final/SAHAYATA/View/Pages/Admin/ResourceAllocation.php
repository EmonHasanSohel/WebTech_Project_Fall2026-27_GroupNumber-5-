<?php
include "../../../Controller/Admin/ResourceAllocationController.php";
$Title = "Resource Allocation";
include "Header.php";
?>
    <h3>Unassigned Donations</h3>
    <p>Available volunteers: <?php echo count($Volunteers); ?></p>
    <?php if(empty($Donations)) { ?>
        <p>No donations awaiting allocation.</p>
    <?php } else{ ?>
    <div class="table-box">
    <table>
        <tr><th>Donation</th><th>Donator</th><th>Resource</th><th>Amount</th><th>Location</th><th>Assign Volunteer</th></tr>
        <?php foreach($Donations as $Donation) { ?>
        <tr>
            <td><?php echo $Donation["id"]; ?></td>
            <td><?php echo $Donation["donator_name"]; ?></td>
            <td><?php echo $Donation["resource"]; ?></td>
            <td><?php echo $Donation["amount"]; ?></td>
            <td><?php echo $Donation["location"]; ?></td>
            <td>
                <?php if(empty($Volunteers)) { ?>
                    No volunteers available
                <?php } else{ ?>
                <form method="post" action="">
                    <input type="hidden" name="DonationID" value="<?php echo $Donation["id"]; ?>">
                    <select name="VolunteerID" aria-label="Select Volunteer">
                        <option value="">Select Volunteer</option>
                        <?php foreach($Volunteers as $Volunteer) { ?>
                        <option value="<?php echo $Volunteer["id"]; ?>"><?php echo $Volunteer["name"]." - ".$Volunteer["phone"]; ?></option>
                        <?php } ?>
                    </select>
                    <input type="submit" value="Assign">
                </form>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>
    <?php } ?>
    <h3>Assigned Deliveries</h3>
    <?php if(empty($Assignments)) { ?>
        <p>No deliveries assigned yet.</p>
    <?php } else{ ?>
    <div class="table-box">
    <table>
        <tr><th>ID</th><th>Volunteer</th><th>Resource</th><th>Amount</th><th>Location</th><th>Status</th></tr>
        <?php foreach($Assignments as $Assignment) { ?>
        <tr>
            <td><?php echo $Assignment["id"]; ?></td>
            <td><?php echo $Assignment["volunteer_name"]; ?></td>
            <td><?php echo $Assignment["resource"]; ?></td>
            <td><?php echo $Assignment["amount"]; ?></td>
            <td><?php echo $Assignment["location"]; ?></td>
            <td><?php echo $Assignment["status"]; ?></td>
        </tr>
        <?php } ?>
    </table>
    </div>
    <?php } ?>
<?php include "Footer.php"; ?>
