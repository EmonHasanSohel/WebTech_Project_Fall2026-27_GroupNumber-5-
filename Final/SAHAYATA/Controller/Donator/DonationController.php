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

function validateResource($Resource)
{
    if($Resource == "" || strlen($Resource) > 100)
        {
            return "Resource is required (maximum 100 characters)";
        }
    return "";
}
function validateAmount($Amount)
{
    if(!preg_match("/^\d{1,8}(\.\d{1,2})?$/", $Amount) || !is_numeric($Amount) || $Amount <= 0)
        {
            return "Enter a positive amount with up to two decimal places";
        }
    return "";
}
$Resource = $Amount = $ResourceError = $AmountError = $DonationError = "";
$RequestID = filter_var($_GET["id"] ?? "", FILTER_VALIDATE_INT);
$db = new DonatorModel();
$Request = null;
if($RequestID > 0)
    {
        $Request = $db->getApprovedRequest($RequestID);
    }
if(!$Request)
    {
        http_response_code(404);
        $DonationError = "Approved request not found.";
    }
if($Request && ($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
    {
        $Resource = trim($_POST["Resource"] ?? "");
        $Amount = trim($_POST["Amount"] ?? "");
        $ResourceError = validateResource($Resource);
        $AmountError = validateAmount($Amount);
        if($ResourceError == "" && $AmountError == "")
            {
                if($db->createDonation($_SESSION["user_id"], $RequestID, $Resource, $Amount))
                    {
                        $_SESSION["message"] = "Donation Submitted Successfully";
                        header("Location: DonationTracking.php");
                        exit();
                    }
                $DonationError = "Donation Failed. Please try again.";
            }
    }
?>
