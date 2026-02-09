<?php
session_start();

require_once __DIR__ . "/controller/AuthController.php";
require_once __DIR__ . "/controller/StudentController.php";

$action = $_GET["action"] ?? "login";

$auth = new AuthController();
$studentController = new StudentController();

switch ($action) {

    case "register":
        if ($_SERVER["REQUEST_METHOD"] === "POST") $auth->register();
        else $auth->showRegister();
        break;

    case "login":
        if ($_SERVER["REQUEST_METHOD"] === "POST") $auth->login();
        else $auth->showLogin();
        break;

    case "logout":
        $auth->logout();
        break;

    case "students":
        $studentController->index();
        break;

    case "createStudent":
        if ($_SERVER["REQUEST_METHOD"] === "POST") $studentController->store();
        else $studentController->showCreate();
        break;

    case "deleteStudent":
        if ($_SERVER["REQUEST_METHOD"] === "POST") $studentController->delete();
        else header("Location: index.php?action=students");
        break;

    default:
        header("Location: index.php?action=login");
        exit;
}
