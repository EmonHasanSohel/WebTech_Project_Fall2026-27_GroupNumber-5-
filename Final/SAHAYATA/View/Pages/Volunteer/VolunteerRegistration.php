<?php
include "../../../Controller/Volunteer/VolunteerRegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Design/Design.css">
    <title>Volunteer Registration - SAHAYATA </title>
</head>
<body>
    <main class="form-page">
        <a href="../Home.php">Choose another user </a>
        <h1>SAHAYATA</h1>
        <h2>Volunteer Portal</h2>
        <p class="center">
            <a class="button secondary" href="VolunteerLogin.php">Login</a>
            <a class="button " href="VolunteerRegistration.php">Sign Up</a>
        </p>
        <h3>Registration</h3>
        <form method="post" action="">
        <fieldset>
        <legend> Personal Information </legend>
        <label for="FirstName">First Name:</label>
        <input type="text" id="FirstName" name="FirstName" value="<?php echo $FirstName; ?>">
        <span class="error"><?php echo $FirstNameError; ?></span>
        <label for="LastName">Last Name:</label>
        <input type="text" id="LastName" name="LastName" value="<?php echo $LastName; ?>">
        <span class="error"><?php echo $LastNameError; ?></span>
        <label for="email">Email Address:</label>
        <input type="email" name="Email" id="email" value="<?php echo $Email; ?>" oninput="CheckEmail()">
        <span class="error" id="emailresponse"><?php echo $EmailError; ?></span>
        <label for="Phone">Phone Number:</label>
        <input type="tel" id="Phone" name="Phone" value="<?php echo $Phone; ?>">
        <span class="error"><?php echo $PhoneError; ?></span>
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?php echo $UserName; ?>" oninput="CheckUser()">
        <span class="error" id="userresponse"><?php echo $UserNameError; ?></span>
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" value="">
        <span class="error"><?php echo $PasswordError; ?></span>
        <label for="ConfirmPassword">Retype Password:</label>
        <input type="password" id="ConfirmPassword" name="ConfirmPassword" value="">
        <span class="error"><?php echo $ConfirmPasswordError; ?></span>
        <p class="small">Password: 8 or more characters, uppercase, lowercase, number and special character.</p>
        </fieldset>
        <p class="error"><?php echo $RegisterError; ?></p>
        <input type="submit" value="Create Account">
        <input type="reset" value="Reset">
        </form>
        <p>Already registered? <a href="VolunteerLogin.php">Log In</a></p>
    </main>
    <script src="../../JS/Volunteer/CheckUser.js"></script>
    <script src="../../JS/Volunteer/CheckEmail.js"></script>
</body>
</html>
