<?php
require_once __DIR__."/../../Model/Volunteer/VolunteerModel.php";
session_start();
if(!isset($_SESSION["loged_in"], $_SESSION["role"], $_SESSION["user_id"]) || $_SESSION["role"] != "volunteer")
    {
        if(isset($_POST["checkDelivery"]))
            {
                http_response_code(403);
                exit("Please log in again.");
            }
        header("Location: VolunteerLogin.php");
        exit();
    }
$Message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);

$db = new VolunteerModel();
$Tasks = $db->getVolunteerTasks($_SESSION["user_id"]);
if(isset($_POST["checkDelivery"]))
    {
        include __DIR__."/../../View/Pages/Volunteer/VolunteerTaskTable.php";
        exit();
    }
?>
