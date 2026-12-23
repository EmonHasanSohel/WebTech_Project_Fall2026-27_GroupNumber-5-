<?php
require_once __DIR__."/../../Model/Donator/DonatorModel.php";
session_start();
if(!isset($_SESSION["loged_in"], $_SESSION["role"], $_SESSION["user_id"]) || $_SESSION["role"] != "donator")
    {
        if(isset($_POST["checkDelivery"]))
            {
                http_response_code(403);
                exit("Please log in again.");
            }
        header("Location: DonatorLogin.php");
        exit();
    }
$Message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);

$db = new DonatorModel();
$Donations = $db->getDonatorDonations($_SESSION["user_id"]);
if(isset($_POST["checkDelivery"]))
    {
        include __DIR__."/../../View/Pages/Donator/DonatorTrackingTable.php";
        exit();
    }
?>
