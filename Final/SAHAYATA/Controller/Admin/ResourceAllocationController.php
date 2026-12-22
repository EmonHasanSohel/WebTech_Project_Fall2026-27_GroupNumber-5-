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
        $DonationID = filter_var(trim($_POST["DonationID"] ?? ""), FILTER_VALIDATE_INT);
        $VolunteerID = filter_var(trim($_POST["VolunteerID"] ?? ""), FILTER_VALIDATE_INT);
        if($DonationID > 0 && $VolunteerID > 0 && $db->assignVolunteer($DonationID, $VolunteerID))
            {
                $_SESSION["message"] = "Volunteer Assigned Successfully";
            }
        else{
            $_SESSION["message"] = "Assignment Failed. Select an available volunteer and unassigned donation.";
        }
        header("Location: ResourceAllocation.php");
        exit();
    }
$Donations = $db->getUnassignedDonations();
$Volunteers = $db->getAvailableVolunteers();
$Assignments = $db->getAllAssignments();
?>
