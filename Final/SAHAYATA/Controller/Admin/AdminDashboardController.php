<?php
// Database connection class for SAHAYATA project (Admin module)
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
$Victims = $db->countUsers("victims");
$Donators = $db->countUsers("donators");
$Volunteers = $db->countUsers("volunteers");
?>
