<?php
require_once __DIR__."/../../Model/Admin/AdminModel.php";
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
function validateGender($Gender)
{
    if(!in_array($Gender, ["Male", "Female", "Other"]))
        {
            return "Select a Valid Gender";
        }
    return "";
}
function validateAge($Age)
{
    if(!filter_var($Age, FILTER_VALIDATE_INT) || $Age < 18 || $Age > 120)
        {
            return "Enter an Age between 18 and 120";
        }
    return "";
}
function validateAddress($Address)
{
    if($Address == "" || strlen($Address) > 255)
        {
            return "Address is required (maximum 255 characters)";
        }
    return "";
}
$db = new AdminModel();
$Local = in_array($_SERVER["REMOTE_ADDR"] ?? "", ["127.0.0.1", "::1"]);
$IsAdmin = ($_SESSION["loged_in"] ?? false) === true && ($_SESSION["role"] ?? "") == "admin";
$CanRegister = $IsAdmin || ($Local && $db->countUsers("admins") == 0);
if(!$CanRegister)
    {
        if(isset($_POST["checkUser"]) || isset($_POST["checkEmail"]))
            {
                http_response_code(403);
                exit("Admin registration requires authorization.");
            }
        http_response_code(403);
    }
$FullName = "";
$FullNameError = "";
$Email = "";
$EmailError = "";
$UserName = "";
$UserNameError = "";
$Phone = "";
$PhoneError = "";
$Gender = "";
$GenderError = "";
$Age = "";
$AgeError = "";
$Address = "";
$AddressError = "";
$Password = "";
$PasswordError = "";
$ConfirmPassword = "";
$ConfirmPasswordError = "";
$RegisterError = "";
if($CanRegister && isset($_POST["checkEmail"]))
    {
        $Email = trim($_POST["email"] ?? "");
        $EmailError = validateEmail($Email);
        if($EmailError == "")
            {
                $db = new AdminModel();
                if($db->userExist("", $Email))
                    {
                        $EmailError = "Email Already Exist";
                    }
            }
        echo $EmailError == "" ? "<span class='success'>Email Available</span>" : $EmailError;
        exit();
    }

if($CanRegister && isset($_POST["checkUser"]))
    {
        $UserName = trim($_POST["username"] ?? "");
        $UserNameError = validateUserName($UserName);
        if($UserNameError == "")
            {
                $db = new AdminModel();
                if($db->userExist($UserName, ""))
                    {
                        $UserNameError = "User Name Already Exist";
                    }
            }
        echo $UserNameError == "" ? "<span class='success'>User Name Available</span>" : $UserNameError;
        exit();
    }

if($CanRegister && ($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $FullName = trim($_POST["FullName"] ?? "");
        $Email = trim($_POST["Email"] ?? "");
        $UserName = trim($_POST["username"] ?? "");
        $Phone = trim($_POST["Phone"] ?? "");
        $Gender = trim($_POST["Gender"] ?? "");
        $Age = trim($_POST["Age"] ?? "");
        $Address = trim($_POST["Address"] ?? "");
        $Password = $_POST["password"] ?? "";
        $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

        $FullNameError = validateName($FullName);
        $EmailError = validateEmail($Email);
        $UserNameError = validateUserName($UserName);
        $PhoneError = validatePhone($Phone);
        $GenderError = validateGender($Gender);
        $AgeError = validateAge($Age);
        $AddressError = validateAddress($Address);
        $PasswordError = validatePassword($Password);
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

        if($FullNameError == "" && $EmailError == "" && $UserNameError == "" && $PhoneError == "" && $GenderError == "" && $AgeError == "" && $AddressError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
            {
                $db = new AdminModel();
                if($db->userExist($UserName, ""))
                    {
                        $UserNameError = "User Name Already Exist";
                    }
                else if($db->userExist("", $Email))
                    {
                        $EmailError = "Email Already Exist";
                    }
                else if($db->createUser($FullName, $Email, $Phone, $Gender, $Age, $Address, $UserName, $Password))
                    {
                        $_SESSION["message"] = "Registration Successful. Please log in.";
                        header("Location: AdminLogin.php");
                        exit();
                    }
                else{
                    $RegisterError = "Registration Failed. Email or username may already exist.";
                }
            }
    }
?>
