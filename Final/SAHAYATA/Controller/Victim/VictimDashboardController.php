<?php
require_once __DIR__."/../../Model/Victim/VictimModel.php";
session_start();
if(!isset($_SESSION["loged_in"], $_SESSION["role"], $_SESSION["user_id"]) || $_SESSION["role"] != "victim")
    {
        header("Location: VictimLogin.php");
        exit();
    }
$Message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);

$db = new VictimModel();
$Requests = $db->getVictimRequests($_SESSION["user_id"]);
$Pending = 0;
$Approved = 0;
$Rejected = 0;
foreach($Requests as $Request)
    {
        if($Request["status"] == "Pending")
            {
                $Pending++;
            }
        else if($Request["status"] == "Approved")
            {
                $Approved++;
            }
        else if($Request["status"] == "Rejected")
            {
                $Rejected++;
            }
    }
?>
