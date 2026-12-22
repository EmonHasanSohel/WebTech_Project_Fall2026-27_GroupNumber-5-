<?php
require_once __DIR__."/../db.php";
class AdminModel{
    private $db;
    private $conn;

    public function __construct()
    {
        $this->db = new Database();
        $this->conn = $this->db->getConnection();
    }

    public function getProfile($UserID)
    {
        $sql = "SELECT full_name, username, email, phone, gender, age, address FROM admins WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $UserID);
        $stmt->execute();
        $Profile = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $Profile;
    }

    public function userExist($UserName, $Email)
    {
        $sql = "SELECT id FROM admins WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $UserName, $Email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function createUser($FullName, $Email, $Phone, $Gender, $Age, $Address, $UserName, $Password)
    {
        $hashpassword = password_hash($Password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO admins (full_name, email, phone, gender, age, address, username, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssisss", $FullName, $Email, $Phone, $Gender, $Age, $Address, $UserName, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT * FROM admins WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();
        $User = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if($User && password_verify($Password, $User["password"]))
            {
                $User["name"] = $User["full_name"];
                return $User;
            }
        return null;
    }

    public function countUsers($Table)
    {
        if(!in_array($Table, ["admins", "victims", "donators", "volunteers"]))
            {
                return 0;
            }
        $result = $this->conn->query("SELECT COUNT(*) AS total FROM $Table");
        $row = $result->fetch_assoc();
        return $row["total"];
    }

    public function getAllRequests()
    {
        $result = $this->conn->query("SELECT * FROM help_requests ORDER BY id DESC");
        $Requests = [];
        while($row = $result->fetch_assoc())
            {
                $Victim = $this->db->getPerson("victims", $row["victim_id"]);
                $row["victim_name"] = $Victim["first_name"]." ".$Victim["last_name"];
                $Requests[] = $row;
            }
        return $Requests;
    }

    public function updateRequest($RequestID, $Status)
    {
        $sql = "UPDATE help_requests SET status = ? WHERE id = ? AND status = 'Pending'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $Status, $RequestID);
        $stmt->execute();
        $success = $stmt->affected_rows > 0;
        $stmt->close();
        return $success;
    }

    public function getUnassignedDonations()
    {
        $result = $this->conn->query("SELECT * FROM donations ORDER BY id DESC");
        $Donations = [];
        while($row = $result->fetch_assoc())
            {
                $Assignment = $this->db->getAssignment($row["id"]);
                if(!$Assignment)
                    {
                        $Request = $this->db->getRequest($row["request_id"]);
                        $Donator = $this->db->getPerson("donators", $row["donator_id"]);
                        $row["location"] = $Request["location"];
                        $row["donator_name"] = $Donator["first_name"]." ".$Donator["last_name"];
                        $Donations[] = $row;
                    }
            }
        return $Donations;
    }

    public function volunteerAvailable($VolunteerID)
    {
        $sql = "SELECT id FROM assignments WHERE volunteer_id = ? AND status != 'Delivered'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $VolunteerID);
        $stmt->execute();
        $stmt->store_result();
        $Available = $stmt->num_rows() == 0;
        $stmt->close();
        return $Available;
    }

    public function getAvailableVolunteers()
    {
        $result = $this->conn->query("SELECT id, first_name, last_name, phone FROM volunteers");
        $Volunteers = [];
        while($row = $result->fetch_assoc())
            {
                if($this->volunteerAvailable($row["id"]))
                    {
                        $row["name"] = $row["first_name"]." ".$row["last_name"];
                        $Volunteers[] = $row;
                    }
            }
        return $Volunteers;
    }

    public function assignVolunteer($DonationID, $VolunteerID)
    {
        $Donation = $this->db->getDonation($DonationID);
        $Volunteer = $this->db->getPerson("volunteers", $VolunteerID);
        if(!$Donation || !$Volunteer)
            {
                return false;
            }
        if($this->db->getAssignment($DonationID))
            {
                return false;
            }
        if(!$this->volunteerAvailable($VolunteerID))
            {
                return false;
            }
        $sql = "INSERT INTO assignments (donation_id, volunteer_id) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $DonationID, $VolunteerID);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getAllAssignments()
    {
        $result = $this->conn->query("SELECT * FROM assignments ORDER BY id DESC");
        $Assignments = [];
        while($row = $result->fetch_assoc())
            {
                $Donation = $this->db->getDonation($row["donation_id"]);
                $Request = $this->db->getRequest($Donation["request_id"]);
                $Volunteer = $this->db->getPerson("volunteers", $row["volunteer_id"]);
                $row["resource"] = $Donation["resource"];
                $row["amount"] = $Donation["amount"];
                $row["location"] = $Request["location"];
                $row["volunteer_name"] = $Volunteer["first_name"]." ".$Volunteer["last_name"];
                $Assignments[] = $row;
            }
        return $Assignments;
    }

    public function updateProfile($UserID, $FullName, $Email, $Phone, $Gender, $Age, $Address)
    {
        $sql = "SELECT id FROM admins WHERE email = ? AND id != ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $Email, $UserID);
        $stmt->execute();
        $stmt->store_result();
        $Exists = $stmt->num_rows > 0;
        $stmt->close();
        if($Exists) return false;
        $sql = "UPDATE admins SET full_name = ?, email = ?, phone = ?, gender = ?, age = ?, address = ? WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssisi", $FullName, $Email, $Phone, $Gender, $Age, $Address, $UserID);
        $Success = $stmt->execute();
        $stmt->close();
        return $Success;
    }

    public function changePassword($UserID, $CurrentPassword, $NewPassword)
    {
        $stmt = $this->conn->prepare("SELECT password FROM admins WHERE id = ?");
        $stmt->bind_param("i", $UserID);
        $stmt->execute();
        $User = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if(!$User || !password_verify($CurrentPassword, $User["password"])) return false;
        $Hash = password_hash($NewPassword, PASSWORD_DEFAULT);
        $stmt = $this->conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
        $stmt->bind_param("si", $Hash, $UserID);
        $Success = $stmt->execute();
        $stmt->close();
        return $Success;
    }

    public function getManagedUsers()
    {
        $Users = [];
        foreach(["victims", "donators", "volunteers"] as $Table)
        {
            $result = $this->conn->query("SELECT id, first_name, last_name, email, phone, username FROM $Table ORDER BY id DESC");
            while($row = $result->fetch_assoc())
            {
                $row["role"] = ucfirst(rtrim($Table, "s"));
                $row["table_name"] = $Table;
                $Users[] = $row;
            }
        }
        return $Users;
    }

    public function addManagedUser($Table, $FirstName, $LastName, $Email, $Phone, $UserName, $Password)
    {
        if(!in_array($Table, ["victims", "donators", "volunteers"])) return false;
        $Check = $this->conn->prepare("SELECT id FROM $Table WHERE email = ? OR username = ?");
        $Check->bind_param("ss", $Email, $UserName);
        $Check->execute();
        $Check->store_result();
        $Exists = $Check->num_rows > 0;
        $Check->close();
        if($Exists) return false;
        $Hash = password_hash($Password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO $Table (first_name, last_name, email, phone, username, password) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $FirstName, $LastName, $Email, $Phone, $UserName, $Hash);
        $Success = $stmt->execute();
        $stmt->close();
        return $Success;
    }

    public function deleteManagedUser($Table, $UserID)
    {
        if(!in_array($Table, ["victims", "donators", "volunteers"])) return false;
        $Checks = [
            "victims" => "SELECT id FROM help_requests WHERE victim_id = ?",
            "donators" => "SELECT id FROM donations WHERE donator_id = ?",
            "volunteers" => "SELECT id FROM assignments WHERE volunteer_id = ?"
        ];
        $stmt = $this->conn->prepare($Checks[$Table]);
        $stmt->bind_param("i", $UserID);
        $stmt->execute();
        $stmt->store_result();
        $HasRecords = $stmt->num_rows > 0;
        $stmt->close();
        if($HasRecords) return false;
        $stmt = $this->conn->prepare("DELETE FROM $Table WHERE id = ?");
        $stmt->bind_param("i", $UserID);
        $Success = $stmt->execute() && $stmt->affected_rows > 0;
        $stmt->close();
        return $Success;
    }

}
?>
