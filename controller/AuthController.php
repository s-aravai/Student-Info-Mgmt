<?php
require_once __DIR__ . "/../model/User.php";

class AuthController
{
    public function showLogin($error = "")
    {
        require __DIR__ . "/../views/auth/LoginView.php";
    }

    public function showRegister($error = "")
    {
        require __DIR__ . "/../views/auth/RegisterView.php";
    }

    public function register()
    {
        $username = trim($_POST["username"] ?? "");
        $email    = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($username === "" || $email === "" || $password === "") {
            $error = "Please fill all fields.";
            require __DIR__ . "/../views/auth/RegisterView.php";
            return;
        }

        $userModel = new User();

        // quick check if email already exists
        if ($userModel->findByEmail($email)) {
            $error = "Email already registered. Try logging in.";
            require __DIR__ . "/../views/auth/RegisterView.php";
            return;
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        if ($userModel->create($username, $email, $hash)) {
            header("Location: index.php?action=login");
            exit;
        }

        $error = "Something went wrong. Try again.";
        require __DIR__ . "/../views/auth/RegisterView.php";
    }

    public function login()
    {
        $email    = trim($_POST["email"] ?? "");
        $password = $_POST["password"] ?? "";

        if ($email === "" || $password === "") {
            $error = "Enter email and password.";
            require __DIR__ . "/../views/auth/LoginView.php";
            return;
        }

        $userModel = new User();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user["password"])) {
            $error = "Invalid email or password.";
            require __DIR__ . "/../views/auth/LoginView.php";
            return;
        }

        // logged in
        $_SESSION["logged_in"] = true;
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_email"] = $user["email"];
        $_SESSION["username"] = $user["username"];

        header("Location: index.php?action=students");
        exit;
    }

    public function logout()
    {
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}
