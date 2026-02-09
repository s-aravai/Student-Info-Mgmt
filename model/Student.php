<?php
require_once __DIR__ . "/../config/Database.php";

class Student
{
    private $conn;

    public function __construct()
    {
        $db = new Database();
        $this->conn = $db->connect();
    }

    public function getAll()
    {
        $sql = "SELECT id, student_id, name, email FROM students ORDER BY id DESC";
        return $this->conn->query($sql);
    }

    public function create($studentId, $name, $email)
    {
        $sql = "INSERT INTO students (student_id, name, email) VALUES (?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sss", $studentId, $name, $email);
        return $stmt->execute();
    }

    public function deleteById($id)
    {
        $sql = "DELETE FROM students WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
