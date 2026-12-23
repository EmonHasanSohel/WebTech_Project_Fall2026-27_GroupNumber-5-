<?php if(!isset($Requests, $Deliveries)) exit(); ?>
    <h3>My Help Requests</h3>
    <?php if(empty($Requests)) { ?>
        <p>You have not submitted any requests.</p>
    <?php } else{ ?>
    <div class="table-box">
    <table>
        <tr><th>ID</th><th>Disaster</th><th>Location</th><th>Description</th><th>Urgency</th><th>Status</th></tr>
        <?php foreach($Requests as $Request) { ?>
        <tr>
            <td><?php echo $Request["id"]; ?></td>
            <td><?php echo $Request["disaster_type"]; ?></td>
            <td><?php echo $Request["location"]; ?></td>
            <td><?php echo $Request["description"]; ?></td>
            <td><?php echo $Request["urgency"]; ?></td>
            <td><?php echo $Request["status"]; ?></td>
        </tr>
        <?php } ?>
    </table>
    </div>
    <?php } ?>
    <h3>Assigned Volunteers and Relief Deliveries</h3>
    <?php if(empty($Deliveries)) { ?>
        <p>No volunteers assigned yet.</p>
    <?php } else{ ?>
    <div class="table-box">
    <table>
        <tr><th>Request</th><th>Resource</th><th>Amount</th><th>Volunteer</th><th>Phone</th><th>Status</th></tr>
        <?php foreach($Deliveries as $Delivery) { ?>
        <tr>
            <td><?php echo $Delivery["request_id"]; ?></td>
            <td><?php echo $Delivery["resource"]; ?></td>
            <td><?php echo $Delivery["amount"]; ?></td>
            <td><?php echo $Delivery["volunteer_name"]; ?></td>
            <td><?php echo $Delivery["phone"]; ?></td>
            <td><?php echo $Delivery["status"]; ?></td>
        </tr>
        <?php } ?>
    </table>
    </div>
    <?php } ?>
