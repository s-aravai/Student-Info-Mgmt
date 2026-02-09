<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";          // XAMPP usually empty
    private $db   = "student_info_mgmt"; // change if your DB name is different

    public function connect()
    {
        $conn = new mysqli($this->host, $this->user, $this->pass, $this->db);

        if ($conn->connect_error) {
            die("DB connection failed: " . $conn->connect_error);
        }

        return $conn;
    }
}
