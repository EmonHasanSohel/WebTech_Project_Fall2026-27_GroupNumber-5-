<?php
include "../../../Controller/Volunteer/VolunteerProfileController.php";
$Title = "My Profile";
include "Header.php";
?>
    <?php if($Profile) { ?>
        <div class="table-box">
            <table>
                <tr><th>Information</th><th>Details</th></tr>
                <tr><td>First Name</td><td><?php echo $Profile["first_name"]; ?></td></tr>
                <tr><td>Last Name</td><td><?php echo $Profile["last_name"]; ?></td></tr>
                <tr><td>Username</td><td><?php echo $Profile["username"]; ?></td></tr>
                <tr><td>Email Address</td><td><?php echo $Profile["email"]; ?></td></tr>
                <tr><td>Phone Number</td><td><?php echo $Profile["phone"]; ?></td></tr>
            </table>
        </div>
        <h3>Update Profile </h3>
        <form method="post" action="VolunteerProfile.php">
            <label>First Name</label><input type="text" name="FirstName" value="<?php echo $Profile["first_name"]; ?>" required>
            <label>Last Name</label><input type="text" name="LastName" value="<?php echo $Profile["last_name"]; ?>" required>
            <label>Email Address</label><input type="email" name="Email" value="<?php echo $Profile["email"]; ?>" required>
            <label>Phone Number</label><input type="tel" name="Phone" value="<?php echo $Profile["phone"]; ?>" required>
            <input type="submit" name="updateProfile" value="Update Profile">
        </form>
    <?php } else { ?><p class="error">Profile not found.</p><?php } ?>
    <h3>Reset Password</h3>
    <form method="post" action="VolunteerProfile.php">
        <label>Current Password</label><input type="password" name="CurrentPassword" required>
        <label>New Password</label><input type="password" name="NewPassword" required>
        <label>Confirm New Password</label><input type="password" name="ConfirmPassword" required>
        <input type="submit" name="changePassword" value="Change Password">
    </form>
    <a class="button" href="VolunteerDashboard.php">Back to Dashboard</a>
<?php include "Footer.php"; ?>