<?php
include "../../../Controller/Admin/AdminProfileController.php";
$Title = "My Profile";
include "Header.php";
?>
    <?php if($Profile) { ?>
        <div class="table-box">
            <table>
                <tr><th>Information</th><th>Details</th></tr>
                <tr><td>Full Name</td><td><?php echo $Profile["full_name"]; ?></td></tr>
                <tr><td>Username</td><td><?php echo $Profile["username"]; ?></td></tr>
                <tr><td>Email Address</td><td><?php echo $Profile["email"]; ?></td></tr>
                <tr><td>Phone Number</td><td><?php echo $Profile["phone"]; ?></td></tr>
                <tr><td>Gender</td><td><?php echo $Profile["gender"]; ?></td></tr>
                <tr><td>Age</td><td><?php echo $Profile["age"]; ?></td></tr>
                <tr><td>Address</td><td><?php echo $Profile["address"]; ?></td></tr>
            </table>
        </div>
        <h3>Update Profile</h3>
        <form method="post" action="AdminProfile.php">
            <label>Full Name</label><input type="text" name="FullName" value="<?php echo $Profile["full_name"]; ?>" required>
            <label>Email Address</label><input type="email" name="Email" value="<?php echo $Profile["email"]; ?>" required>
            <label>Phone Number</label><input type="tel" name="Phone" value="<?php echo $Profile["phone"]; ?>" required>
            <label>Gender</label><select name="Gender" required><option value="Male" <?php if($Profile["gender"]=="Male") echo "selected"; ?>>Male</option><option value="Female" <?php if($Profile["gender"]=="Female") echo "selected"; ?>>Female</option><option value="Other" <?php if($Profile["gender"]=="Other") echo "selected"; ?>>Other</option></select>
            <label>Age</label><input type="number" name="Age" min="1" max="120" value="<?php echo $Profile["age"]; ?>" required>
            <label>Address</label><textarea name="Address" required><?php echo $Profile["address"]; ?></textarea>
            <input type="submit" name="updateProfile" value="Update Profile">
        </form>
    <?php } else { ?><p class="error">Profile not found.</p><?php } ?>
    <h3>Reset Password</h3>
    <form method="post" action="AdminProfile.php">
        <label>Current Password</label><input type="password" name="CurrentPassword" required>
        <label>New Password</label><input type="password" name="NewPassword" required>
        <label>Confirm New Password</label><input type="password" name="ConfirmPassword" required>
        <input type="submit" name="changePassword" value="Change Password">
    </form>
    <a class="button" href="AdminDashboard.php">Back to Dashboard</a>
<?php include "Footer.php"; ?>