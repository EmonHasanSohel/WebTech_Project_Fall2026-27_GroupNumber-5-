<?php
require_once __DIR__."/../../Model/Admin/AdminModel.php";
session_start();
if(!isset($_SESSION["loged_in"], $_SESSION["role"], $_SESSION["user_id"]) || $_SESSION["role"] != "admin")
    {
        header("Location: AdminLogin.php");
        exit();
    }
$Message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);

$db = new AdminModel();
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $RequestID = filter_var(trim($_POST["RequestID"] ?? ""), FILTER_VALIDATE_INT);
        $Status = trim($_POST["Status"] ?? "");
        if($RequestID > 0 && in_array($Status, ["Approved", "Rejected"]))
            {
                if($db->updateRequest($RequestID, $Status))
                    {
                        $_SESSION["message"] = "Request ".$Status." Successfully";
                    }
                else{
                    $_SESSION["message"] = "Only pending requests can be changed.";
                }
            }
        else{
            $_SESSION["message"] = "Invalid Request or Status";
        }
        header("Location: RequestManagement.php");
        exit();
    }
$Requests = $db->getAllRequests();
?>
