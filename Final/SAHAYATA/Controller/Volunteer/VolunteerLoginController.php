<?php
require_once __DIR__."/../../Model/Volunteer/VolunteerModel.php";
session_start();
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

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";
$LoginError = "";
$Remember = false;
$Message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);

if(isset($_COOKIE["remember_volunteer"]))
    {
        $UserName = $_COOKIE["remember_volunteer"];
        $Remember = true;
    }

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $UserName = trim($_POST["username"] ?? "");
        $Password = $_POST["password"] ?? "";
        $Remember = isset($_POST["remember"]);
        $UserNameError = validateUserName($UserName);
        $PasswordError = validatePassword($Password);

        if($UserNameError == "" && $PasswordError == "")
            {
                $db = new VolunteerModel();
                $User = $db->loginUser($UserName, $Password);
                if($User)
                    {
                        session_regenerate_id(true);
                        $_SESSION["loged_in"] = true;
                        $_SESSION["role"] = "volunteer";
                        $_SESSION["user_id"] = $User["id"];
                        $_SESSION["name"] = $User["name"];
                        $_SESSION["username"] = $UserName;
                        if($Remember)
                            {
                                setcookie("remember_volunteer", $UserName, time() + 86400 * 3, "/");
                            }
                        else{
                            setcookie("remember_volunteer", "", time() - 86400 * 3, "/");
                        }
                        header("Location: VolunteerDashboard.php");
                        exit();
                    }
                else{
                    $LoginError = "Wrong Username or Password";
                }
            }
    }
?>
