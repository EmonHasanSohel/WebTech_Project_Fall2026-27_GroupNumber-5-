<?php
require_once __DIR__."/../../Model/Donator/DonatorModel.php";
session_start();
if(!isset($_SESSION["loged_in"], $_SESSION["role"], $_SESSION["user_id"]) || $_SESSION["role"] != "donator")
    {
        header("Location: DonatorLogin.php");
        exit();
    }
$Message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);

$db = new DonatorModel();
$Requests = $db->getApprovedRequests();
?>
