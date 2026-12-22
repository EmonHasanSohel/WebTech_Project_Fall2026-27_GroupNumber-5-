<?php
include "../../../Controller/Admin/AdminRegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Design/Design.css">
    <title>Admin Registration - SAHAYATA</title>
</head>
<body>
    <main class="form-page">
        <a href="../Home.php">Choose another user</a>
        <h1>SAHAYATA</h1>
        <h2>Admin Portal</h2>
        <p class="center">
            <a class="button secondary" href="AdminLogin.php">Login</a>
            <a class="button " href="AdminRegistration.php">Sign Up</a>
        </p>
        <h3>Registration</h3>
        <?php if(!$CanRegister) { ?>
        <p class="error">The first Admin must register locally. After that, an existing Admin must log in to create another Admin account.</p>
        <?php } else{ ?>
        <form method="post" action="">
        <fieldset>
        <legend>Administrator Details</legend>
        <label for="FullName">Full Name:</label>
        <input type="text" id="FullName" name="FullName" value="<?php echo $FullName; ?>">
        <span class="error"><?php echo $FullNameError; ?></span>
        <label for="email">Email Address:</label>
        <input type="email" name="Email" id="email" value="<?php echo $Email; ?>" oninput="CheckEmail()">
        <span class="error" id="emailresponse"><?php echo $EmailError; ?></span>
        <label for="Phone">Phone Number:</label>
        <input type="tel" id="Phone" name="Phone" value="<?php echo $Phone; ?>">
        <span class="error"><?php echo $PhoneError; ?></span>
        <label>Gender:</label>
        <label class="radio"><input type="radio" name="Gender" value="Male" <?php if($Gender == "Male") echo "checked"; ?>> Male</label>
        <label class="radio"><input type="radio" name="Gender" value="Female" <?php if($Gender == "Female") echo "checked"; ?>> Female</label>
        <label class="radio"><input type="radio" name="Gender" value="Other" <?php if($Gender == "Other") echo "checked"; ?>> Other</label>
        <span class="error"><?php echo $GenderError; ?></span>
        <label for="Age">Age:</label>
        <input type="number" id="Age" name="Age" value="<?php echo $Age; ?>" min="18" max="120">
        <span class="error"><?php echo $AgeError; ?></span>
        <label for="Address">Address:</label>
        <textarea id="Address" name="Address" rows="3"><?php echo $Address; ?></textarea>
        <span class="error"><?php echo $AddressError; ?></span>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?php echo $UserName; ?>" oninput="CheckUser()">
        <span class="error" id="userresponse"><?php echo $UserNameError; ?></span>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" value="">
        <span class="error"><?php echo $PasswordError; ?></span>
        <label for="ConfirmPassword">Confirm Password:</label>
        <input type="password" id="ConfirmPassword" name="ConfirmPassword" value="">
        <span class="error"><?php echo $ConfirmPasswordError; ?></span>
        <p class="small">Password: 8 or more characters, uppercase, lowercase, number and special character.</p>
        </fieldset>
        <p class="error"><?php echo $RegisterError; ?></p>
        <input type="submit" value="Register Admin">
        <input type="reset" value="Reset">
        </form>
        <?php } ?>
        <p>Already registered? <a href="AdminLogin.php">Log In</a></p>
    </main>
    <script src="../../JS/Admin/CheckUser.js"></script>
    <script src="../../JS/Admin/CheckEmail.js"></script>
</body>
</html>
