<?php
require_once __DIR__."/../../Model/Volunteer/VolunteerModel.php";
session_start();
if(!isset($_SESSION["loged_in"], $_SESSION["role"], $_SESSION["user_id"]) || $_SESSION["role"] != "volunteer")
    {
        header("Location: VolunteerLogin.php");
        exit();
    }
$Message = $_SESSION["message"] ?? "";
unset($_SESSION["message"]);

$AssignmentID = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
$db = new VolunteerModel();
$Tasks = $db->getVolunteerTasks($_SESSION["user_id"]);
$Task = null;
foreach($Tasks as $Row)
    {
        if($Row["id"] == $AssignmentID)
            {
                $Task = $Row;
            }
    }
$StatusError = "";
$NextStatus = "";
if(!$Task)
    {
        http_response_code(404);
        $StatusError = "Assigned task not found.";
    }
else{
    if($Task["status"] == "Pending")
        {
            $NextStatus = "Picked Up";
        }
    else if($Task["status"] == "Picked Up")
        {
            $NextStatus = "In Transit";
        }
    else if($Task["status"] == "In Transit")
        {
            $NextStatus = "Delivered";
        }
}
if($Task && ($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Status = trim($_POST["Status"] ?? "");
        if($NextStatus == "" || $Status != $NextStatus)
            {
                $StatusError = "Select the next delivery status.";
            }
        else if($db->updateDelivery($AssignmentID, $_SESSION["user_id"], $Status, $Task["status"]))
            {
                $_SESSION["message"] = "Delivery Status Updated Successfully";
                header("Location: VolunteerDashboard.php");
                exit();
            }
        else{
            $StatusError = "Update Failed. Reload the page and try again.";
        }
    }
?>
