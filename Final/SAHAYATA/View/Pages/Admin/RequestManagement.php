<?php
include "../../../Controller/Admin/RequestManagementController.php";
$Title = "Manage Help Requests";
include "Header.php";
?>
    <?php if(empty($Requests)) { ?>
        <p>No help requests submitted yet.</p>
    <?php } else{ ?>
    <div class="table-box">
    <table>
        <tr><th>ID</th><th>Victim</th><th>Disaster</th><th>Location</th><th>Description</th><th>Urgency</th><th>Status</th><th>Action</th></tr>
        <?php foreach($Requests as $Request) { ?>
        <tr>
            <td><?php echo $Request["id"]; ?></td>
            <td><?php echo $Request["victim_name"]; ?></td>
            <td><?php echo $Request["disaster_type"]; ?></td>
            <td><?php echo $Request["location"]; ?></td>
            <td><?php echo $Request["description"]; ?></td>
            <td><?php echo $Request["urgency"]; ?></td>
            <td><?php echo $Request["status"]; ?></td>
            <td>
                <?php if($Request["status"] == "Pending") { ?>
                <form method="post" action="">
                    <input type="hidden" name="RequestID" value="<?php echo $Request["id"]; ?>">
                    <button type="submit" name="Status" value="Approved">Approve</button>
                    <button type="submit" name="Status" value="Rejected" class="secondary">Reject</button>
                </form>
                <?php } else{ ?>Reviewed<?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
    </div>
    <?php } ?>
<?php include "Footer.php"; ?>
