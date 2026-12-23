<?php if(!isset($Donations)) exit(); ?>
    <h3>My Donations</h3>
    <?php if(empty($Donations)) { ?>
        <p>You have not submitted any donations.</p>
    <?php } else{ ?>
    <div class="table-box">
    <table>
        <tr><th>ID</th><th>Disaster</th><th>Location</th><th>Resource</th><th>Amount</th><th>Volunteer</th><th>Status</th></tr>
        <?php foreach($Donations as $Donation) { ?>
        <tr>
            <td><?php echo $Donation["id"]; ?></td>
            <td><?php echo $Donation["disaster_type"]; ?></td>
            <td><?php echo $Donation["location"]; ?></td>
            <td><?php echo $Donation["resource"]; ?></td>
            <td><?php echo $Donation["amount"]; ?></td>
            <td><?php echo $Donation["volunteer_name"]; ?></td>
            <td><?php echo $Donation["status"]; ?></td>
        </tr>
        <?php } ?>
    </table>
    </div>
    <?php } ?>
