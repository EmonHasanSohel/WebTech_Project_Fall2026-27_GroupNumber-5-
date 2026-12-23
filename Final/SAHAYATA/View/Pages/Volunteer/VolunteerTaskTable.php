<?php if(!isset($Tasks)) exit(); ?>
    <h3>My Assigned Tasks</h3>
    <?php if(empty($Tasks)) { ?>
        <p> No delivery tasks assigned yet. </p>
    <?php } else{ ?>
    <div class="table-box">
    <table>
        <tr><th>ID</th><th>Resource</th><th>Amount</th><th>Disaster</th><th>Location</th><th>Victim</th><th>Phone</th><th>Status</th><th>Action</th></tr>
        <?php foreach($Tasks as $Task) { ?>
        <tr>
            <td><?php echo $Task["id"]; ?></td>
            <td><?php echo $Task["resource"]; ?></td>
            <td><?php echo $Task["amount"]; ?></td>
            <td><?php echo $Task["disaster_type"]; ?></td>
            <td><?php echo $Task["location"]; ?></td>
            <td><?php echo $Task["victim_name"]; ?></td>
            <td><?php echo $Task["phone"]; ?></td>
            <td><?php echo $Task["status"]; ?></td>
            <td><?php if($Task["status"] != "Delivered") { ?>
                <a class="button" href="DeliveryStatus.php?id=<?php echo $Task["id"]; ?>">Update Status</a>
                <?php } else{ ?>Completed<?php } ?></td>
        </tr>
        <?php } ?>
    </table>
    </div>
    <?php } ?>
