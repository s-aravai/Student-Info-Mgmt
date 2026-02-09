<?php
require_once __DIR__ . "/../model/Student.php";

class StudentController
{
    private function requireLogin()
    {
        if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] !== true) {
            header("Location: index.php?action=login");
            exit;
        }
    }

    public function index()
    {
        $this->requireLogin();

        $studentModel = new Student();
        $students = $studentModel->getAll();

        require __DIR__ . "/../views/students/StudentListView.php";
    }

    public function showCreate($error = "")
    {
        $this->requireLogin();
        require __DIR__ . "/../views/students/StudentCreateView.php";
    }

    public function store()
    {
        $this->requireLogin();

        $studentId = trim($_POST["student_id"] ?? "");
        $name      = trim($_POST["name"] ?? "");
        $email     = trim($_POST["email"] ?? "");

        if ($studentId === "" || $name === "" || $email === "") {
            $error = "Fill all fields.";
            require __DIR__ . "/../views/students/StudentCreateView.php";
            return;
        }

        $studentModel = new Student();

        if ($studentModel->create($studentId, $name, $email)) {
            header("Location: index.php?action=students");
            exit;
        }

        $error = "Could not add student. Student ID / Email might already exist.";
        require __DIR__ . "/../views/students/StudentCreateView.php";
    }

    public function delete()
    {
        $this->requireLogin();

        $id = intval($_POST["id"] ?? 0);
        if ($id > 0) {
            $studentModel = new Student();
            $studentModel->deleteById($id);
        }

        header("Location: index.php?action=students");
        exit;
    }
}
