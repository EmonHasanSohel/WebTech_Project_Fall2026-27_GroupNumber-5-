<?php
require_once __DIR__."/../../Model/Victim/VictimModel.php";
session_start();
if(!isset($_SESSION["loged_in"], $_SESSION["role"], $_SESSION["user_id"]) || $_SESSION["role"] != "victim")
    {
        if(isset($_POST["checkRequest"]))
            {
                http_response_code(403);
                exit("Please log in again.");
            }
        header("Location: VictimLogin.php");
        exit();
    }
$Message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);

$db = new VictimModel();
$Requests = $db->getVictimRequests($_SESSION["user_id"]);
$Deliveries = $db->getVictimDeliveries($_SESSION["user_id"]);
if(isset($_POST["checkRequest"]))
    {
        include __DIR__."/../../View/Pages/Victim/VictimTrackingTable.php";
        exit();
    }
?>
