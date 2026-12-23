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

function validateDisasterType($DisasterType)
{
    if(!in_array($DisasterType, ["Flood", "Cyclone", "Earthquake", "Fire", "Landslide", "Other"]))
        {
            return "Select a Disaster Type";
        }
    return "";
}
function validateLocation($Location)
{
    if($Location == "" || strlen($Location) > 150)
        {
            return "Location is required (maximum 150 characters)";
        }
    return "";
}
function validateDescription($Description)
{
    if($Description == "" || strlen($Description) > 1000)
        {
            return "Description is required (maximum 1000 characters)";
        }
    return "";
}
function validateUrgency($Urgency)
{
    if(!in_array($Urgency, ["Low", "Medium", "High", "Critical"]))
        {
            return "Select an Urgency Level";
        }
    return "";
}
$DisasterType = $Location = $Description = $Urgency = "";
$DisasterTypeError = $LocationError = $DescriptionError = $UrgencyError = "";
$RequestError = "";
if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $DisasterType = trim($_POST["DisasterType"] ?? "");
        $Location = trim($_POST["Location"] ?? "");
        $Description = trim($_POST["Description"] ?? "");
        $Urgency = trim($_POST["Urgency"] ?? "");
        $DisasterTypeError = validateDisasterType($DisasterType);
        $LocationError = validateLocation($Location);
        $DescriptionError = validateDescription($Description);
        $UrgencyError = validateUrgency($Urgency);
        if($DisasterTypeError == "" && $LocationError == "" && $DescriptionError == "" && $UrgencyError == "")
            {
                $db = new VictimModel();
                if($db->createRequest($_SESSION["user_id"], $DisasterType, $Location, $Description, $Urgency))
                    {
                        $_SESSION["message"] = "Help Request Submitted Successfully";
                        header("Location: RequestTracking.php");
                        exit();
                    }
                $RequestError = "Request Submission Failed";
            }
    }
?>
