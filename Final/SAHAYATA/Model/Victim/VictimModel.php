<?php
require_once __DIR__."/../db.php";
class VictimModel{
    private $db;
    private $conn;

    public function __construct()
    {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    public function getProfile($UserID)
    {
        $sql = "SELECT first_name, last_name, username, email, phone FROM victims WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $UserID);
        $stmt->execute();
        $Profile = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $Profile;
    }

    public function userExist($UserName, $Email)
    {
        $sql = "SELECT id FROM victims WHERE username = ? OR email = ?";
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
        $sql = "INSERT INTO victims (first_name, last_name, email, phone, username, password) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $FirstName, $LastName, $Email, $Phone, $UserName, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT * FROM victims WHERE username = ?";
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

    public function createRequest($VictimID, $DisasterType, $Location, $Description, $Urgency)
    {
        $sql = "INSERT INTO help_requests (victim_id, disaster_type, location, description, urgency) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issss", $VictimID, $DisasterType, $Location, $Description, $Urgency);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getVictimRequests($VictimID)
    {
        $sql = "SELECT * FROM help_requests WHERE victim_id = ? ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $VictimID);
        $stmt->execute();
        $result = $stmt->get_result();
        $Requests = [];
        while($row = $result->fetch_assoc())
            {
                $Requests[] = $row;
            }
        $stmt->close();
        return $Requests;
    }

    public function getRequestDonations($RequestID)
    {
        $sql = "SELECT * FROM donations WHERE request_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $RequestID);
        $stmt->execute();
        $result = $stmt->get_result();
        $Donations = [];
        while($row = $result->fetch_assoc())
            {
                $Donations[] = $row;
            }
        $stmt->close();
        return $Donations;
    }

    public function getVictimDeliveries($VictimID)
    {
        $Requests = $this->getVictimRequests($VictimID);
        $Deliveries = [];
        foreach($Requests as $Request)
            {
                $Donations = $this->getRequestDonations($Request["id"]);
                foreach($Donations as $Donation)
                    {
                        $Assignment = $this->db->getAssignment($Donation["id"]);
                        if($Assignment)
                            {
                                $Volunteer = $this->db->getPerson("volunteers", $Assignment["volunteer_id"]);
                                $Donation["status"] = $Assignment["status"];
                                $Donation["volunteer_name"] = $Volunteer["first_name"]." ".$Volunteer["last_name"];
                                $Donation["phone"] = $Volunteer["phone"];
                                $Deliveries[] = $Donation;
                            }
                    }
            }
        return $Deliveries;
    }

    public function updateProfile($UserID, $FirstName, $LastName, $Email, $Phone)
    {
        $sql = "SELECT id FROM victims WHERE email = ? AND id != ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $Email, $UserID);
        $stmt->execute();
        $stmt->store_result();
        $Exists = $stmt->num_rows > 0;
        $stmt->close();
        if($Exists) return false;
        $sql = "UPDATE victims SET first_name = ?, last_name = ?, email = ?, phone = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssi", $FirstName, $LastName, $Email, $Phone, $UserID);
        $Success = $stmt->execute();
        $stmt->close();
        return $Success;
    }

    public function changePassword($UserID, $CurrentPassword, $NewPassword)
    {
        $stmt = $this->conn->prepare("SELECT password FROM victims WHERE id = ?");
        $stmt->bind_param("i", $UserID);
        $stmt->execute();
        $User = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if(!$User || !password_verify($CurrentPassword, $User["password"])) return false;
        $Hash = password_hash($NewPassword, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE victims SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $Hash, $UserID);
        $Success = $stmt->execute();
        $stmt->close();
        return $Success;
    }

}
?>
