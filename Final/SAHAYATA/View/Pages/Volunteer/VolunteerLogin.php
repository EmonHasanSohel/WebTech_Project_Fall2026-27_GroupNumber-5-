<?php
include "../../../Controller/Volunteer/VolunteerLoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../Design/Design.css">
    <title>Volunteer Login - SAHAYATA</title>
</head>
<body>
    <main class="form-page">
        <a href="../Home.php">Choose another user </a>
        <h1>SAHAYATA</h1>
        <h2>Volunteer Portal</h2>
        <p class="center">
            <a class="button " href="VolunteerLogin.php">Login</a>
            <a class="button secondary" href="VolunteerRegistration.php">Sign Up</a>
        </p>
        <h3>Login</h3>

        <p class="success"><?php echo $Message; ?></p>
        <form method="post" action="">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?php echo $UserName; ?>">
        <span class="error"><?php echo $UserNameError; ?></span>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" value="">
        <span class="error"><?php echo $PasswordError; ?></span>

        <label><input type="checkbox" name="remember" <?php if($Remember) echo "checked"; ?>> Remember Me</label>
        <p class="error"><?php echo $LoginError; ?></p>
        <input type="submit" value="Login">
        </form>
        <p>Do not have an account? <a href="VolunteerRegistration.php">Create Account</a></p>
    </main>
</body>
</html>
