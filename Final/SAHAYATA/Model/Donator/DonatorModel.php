<?php
require_once __DIR__."/../db.php";
class DonatorModel{
    private $db;
    private $conn;

    public function __construct()
    {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    public function getProfile($UserID)
    {
        $sql = "SELECT first_name, last_name, username, email, phone FROM donators WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $UserID);
        $stmt->execute();
        $Profile = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $Profile;
    }

    public function userExist($UserName, $Email)
    {
        $sql = "SELECT id FROM donators WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $UserName, $Email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function createUser($FirstName, $LastName, $Email, $Phone, $UserName, $Password)
    {
        $hashpassword = password_hash($Password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO donators (first_name, last_name, email, phone, username, password) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $FirstName, $LastName, $Email, $Phone, $UserName, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT * FROM donators WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $User = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if($User && password_verify($Password, $User["password"]))
            {
                $User["name"] = $User["first_name"]." ".$User["last_name"];
                return $User;
            }
        return null;
    }

    public function getApprovedRequests()
    {
        $sql = "SELECT * FROM help_requests WHERE status = 'Approved' ORDER BY id DESC";
        $result = $this->conn->query($sql);
        $Requests = [];
        while($row = $result->fetch_assoc())
            {
                $Requests[] = $row;
            }
        return $Requests;
    }

    public function getApprovedRequest($RequestID)
    {
        $Request = $this->db->getRequest($RequestID);
        if($Request && $Request["status"] == "Approved")
            {
                return $Request;
            }
        return null;
    }

    public function createDonation($DonatorID, $RequestID, $Resource, $Amount)
    {
        if(!$this->getApprovedRequest($RequestID))
            {
                return false;
            }
        $sql = "INSERT INTO donations (donator_id, request_id, resource, amount) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iisd", $DonatorID, $RequestID, $Resource, $Amount);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getDonatorDonations($DonatorID)
    {
        $sql = "SELECT * FROM donations WHERE donator_id = ? ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $DonatorID);
        $stmt->execute();
        $result = $stmt->get_result();
        $Donations = [];
        while($row = $result->fetch_assoc())
            {
                // Read the related request and assignment separately.
                $Request = $this->db->getRequest($row["request_id"]);
                $row["disaster_type"] = $Request["disaster_type"];
                $row["location"] = $Request["location"];
                $Assignment = $this->db->getAssignment($row["id"]);
                $row["status"] = "Awaiting assignment";
                $row["volunteer_name"] = "Not assigned";
                if($Assignment)
                    {
                        $Volunteer = $this->db->getPerson("volunteers", $Assignment["volunteer_id"]);
                        $row["status"] = $Assignment["status"];
                        $row["volunteer_name"] = $Volunteer["first_name"]." ".$Volunteer["last_name"];
                    }
                $Donations[] = $row;
            }
        $stmt->close();
        return $Donations;
    }

    public function updateProfile($UserID, $FirstName, $LastName, $Email, $Phone)
    {
        $sql = "SELECT id FROM donators WHERE email = ? AND id != ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $Email, $UserID);
        $stmt->execute();
        $stmt->store_result();
        $Exists = $stmt->num_rows > 0;
        $stmt->close();
        if($Exists) return false;
        $sql = "UPDATE donators SET first_name = ?, last_name = ?, email = ?, phone = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssi", $FirstName, $LastName, $Email, $Phone, $UserID);
        $Success = $stmt->execute();
        $stmt->close();
        return $Success;
    }

    public function changePassword($UserID, $CurrentPassword, $NewPassword)
    {
        $stmt = $this->conn->prepare("SELECT password FROM donators WHERE id = ?");
        $stmt->bind_param("i", $UserID);
        $stmt->execute();
        $User = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if(!$User || !password_verify($CurrentPassword, $User["password"])) return false;
        $Hash = password_hash($NewPassword, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE donators SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $Hash, $UserID);
        $Success = $stmt->execute();
        $stmt->close();
        return $Success;
    }

}
?>
