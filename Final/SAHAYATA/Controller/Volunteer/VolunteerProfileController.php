<?php
require_once __DIR__."/../../Model/Volunteer/VolunteerModel.php";
session_start();
if(!isset($_SESSION["loged_in"], $_SESSION["role"], $_SESSION["user_id"]) || $_SESSION["role"] != "volunteer")
    {
        header("Location: VolunteerLogin.php");
        exit();
    }
$Message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);
$db = new VolunteerModel();

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        if(isset($_POST["updateProfile"]))
            {
                $FirstName = trim($_POST["FirstName"] ?? "");
        $LastName = trim($_POST["LastName"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $Phone = trim($_POST["Phone"] ?? "");
        if($FirstName == "" || $LastName == "" || !filter_var($Email, FILTER_VALIDATE_EMAIL) || !preg_match('/^(?:\+?88)?01[3-9]\d{8}$/', $Phone))
            $_SESSION["message"] = "Please enter valid profile information.";
        else if($db->updateProfile($_SESSION["user_id"], $FirstName, $LastName, $Email, $Phone))
            $_SESSION["message"] = "Profile updated successfully.";
        else
            $_SESSION["message"] = "Profile update failed. Email may already be in use.";
            }
        else if(isset($_POST["changePassword"]))
            {
                $CurrentPassword = $_POST["CurrentPassword"] ?? "";
                $NewPassword = $_POST["NewPassword"] ?? "";
                $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";
                if(strlen($NewPassword) < 8 || strlen($NewPassword) > 72 || !preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\\d)(?=.*[\\W_]).{8,}$/", $NewPassword))
                    $_SESSION["message"] = "New password must contain uppercase, lowercase, number and special character (8-72 characters).";
                else if($NewPassword !== $ConfirmPassword)
                    $_SESSION["message"] = "New password and confirmation do not match.";
                else if($db->changePassword($_SESSION["user_id"], $CurrentPassword, $NewPassword))
                    $_SESSION["message"] = "Password changed successfully.";
                else
                    $_SESSION["message"] = "Current password is incorrect.";
            }
        header("Location: VolunteerProfile.php");
        exit();
    }
$Profile = $db->getProfile($_SESSION["user_id"]);
?>