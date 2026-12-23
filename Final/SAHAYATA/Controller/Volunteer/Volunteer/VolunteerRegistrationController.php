<?php
require_once __DIR__."/../../Model/Volunteer/VolunteerModel.php";
session_start();
function validateName($Name)
{
    if($Name == "")
        {
            return "Name Is Required";
        }
    if(!preg_match("/^[a-zA-Z. ]{2,50}$/", $Name))
        {
            return "Name Must be 2-50 letters (Space and dot will be allowed)";
        }
    return "";
}
function validatePhone($Phone)
{
    $pattern = '/^(?:\+?88)?01[3-9]\d{8}$/';
    if($Phone == "")
        {
            return "Phone Is Required";
        }
    if(!preg_match($pattern, $Phone))
        {
            return "Enter a Valid Phone Number";
        }
    return "";
}
function validateEmail($Email)
{
    if($Email == "")
        {
            return "Email Is Required";
        }
    if(strlen($Email) > 100 || !filter_var($Email, FILTER_VALIDATE_EMAIL))
        {
            return "Enter a Valid Email Address";
        }
    return "";
}
function validateUserName($UserName)
{
    if($UserName == "")
        {
            return "Username Is Required";
        }
    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
        {
            return "Username Must be 4-20 characters (letters, numbers, underscore)";
        }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
        {
            return "Password Is Required";
        }
    if(strlen($Password) < 8)
        {
            return "Password Must be at least 8 characters";
        }
    if(strlen($Password) > 72)
        {
            return "Password Must not exceed 72 characters";
        }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
        {
            return "Use uppercase, lowercase, number and special character";
        }
    return "";
}
function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($ConfirmPassword == "")
        {
            return "Confirm Password Is Required";
        }
    if($Password !== $ConfirmPassword)
        {
            return "Passwords Do Not Match";
        }
    return "";
}

$FirstName = "";
$FirstNameError = "";
$LastName = "";
$LastNameError = "";
$Email = "";
$EmailError = "";
$UserName = "";
$UserNameError = "";
$Phone = "";
$PhoneError = "";
$Password = "";
$PasswordError = "";
$ConfirmPassword = "";
$ConfirmPasswordError = "";
$RegisterError = "";
if(isset($_POST["checkEmail"]))
    {
        $Email = trim($_POST["email"] ?? "");
        $EmailError = validateEmail($Email);
        if($EmailError == "")
            {
                $db = new VolunteerModel();
                if($db->userExist("", $Email))
                    {
                        $EmailError = "Email Already Exist";
                    }
            }
        echo $EmailError == "" ? "<span class='success'>Email Available</span>" : $EmailError;
        exit();
    }

if(isset($_POST["checkUser"]))
    {
        $UserName = trim($_POST["username"] ?? "");
        $UserNameError = validateUserName($UserName);
        if($UserNameError == "")
            {
                $db = new VolunteerModel();
                if($db->userExist($UserName, ""))
                    {
                        $UserNameError = "User Name Already Exist";
                    }
            }
        echo $UserNameError == "" ? "<span class='success'>User Name Available</span>" : $UserNameError;
        exit();
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $FirstName = trim($_POST["FirstName"] ?? "");
        $LastName = trim($_POST["LastName"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $UserName = trim($_POST["username"] ?? "");
        $Phone = trim($_POST["Phone"] ?? "");
        $Password = $_POST["password"] ?? "";
        $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

        $FirstNameError = validateName($FirstName);
        $LastNameError = validateName($LastName);
        $EmailError = validateEmail($Email);
        $UserNameError = validateUserName($UserName);
        $PhoneError = validatePhone($Phone);
        $PasswordError = validatePassword($Password);
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

        if($FirstNameError == "" && $LastNameError == "" && $EmailError == "" && $UserNameError == "" && $PhoneError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
            {
                $db = new VolunteerModel();
                if($db->userExist($UserName, ""))
                    {
                        $UserNameError = "User Name Already Exist";
                    }
                else if($db->userExist("", $Email))
                    {
                        $EmailError = "Email Already Exist";
                    }
                else if($db->createUser($FirstName, $LastName, $Email, $Phone, $UserName, $Password))
                    {
                        $_SESSION["message"] = "Registration Successful. Please log in.";
                        header("Location: VolunteerLogin.php");
                        exit();
                    }
                else{
                    $RegisterError = "Registration Failed. Please try again.";
                }
            }
    }
?>
