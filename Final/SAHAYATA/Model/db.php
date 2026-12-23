<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "sahayata_final5";
    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
            {
                die("Database Connection Failed");
            }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if($this->conn)
            {
                $this->conn->close();
            }
    }

    public function getConnection()
    {
        return $this->conn;
    }

    // These common methods read one record at a time.
    public function getPerson($Table, $ID)
    {
        if(!in_array($Table, ["victims", "donators", "volunteers"]))
            {
                return null;
            }
        $sql = "SELECT first_name, last_name, phone FROM $Table WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $ID);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function getRequest($RequestID)
    {
        $sql = "SELECT * FROM help_requests WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $RequestID);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function getDonation($DonationID)
    {
        $sql = "SELECT * FROM donations WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $DonationID);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }

    public function getAssignment($DonationID)
    {
        $sql = "SELECT * FROM assignments WHERE donation_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $DonationID);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row;
    }
}
?>
