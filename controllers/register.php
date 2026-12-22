<?php

session_start();

require_once __DIR__ . "/../models/User.php";

$fullname = "";
$email = "";
$password = "";
$confirm_password = "";
$error = "";

// already logged in
if (isset($_SESSION["id"])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = trim($_POST["fullname"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm_password = $_POST["confirm_password"];

    $user = new User($conn);

    if (empty($fullname)) {
        $error = "Enter Full Name";
    } else if (empty($email)) {
        $error = "Enter Email Address";
    } else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Enter a valid Email Address";
    } else if (empty($password)) {
        $error = "Enter Password";
    } else if (strlen($password) < 6) {
        $error = "Password must be at least 6 characters";
    } else if ($password != $confirm_password) {
        $error = "Passwords do not match";
    } else if (!isset($_POST["terms"])) {
        $error = "Please agree to the Terms and Conditions";
    } else if ($user->emailExists($email)) {
        $error = "This email is already registered";
    } else {

        $user->register($fullname, $email, $password);

        header("Location: login.php?msg=registered");
        exit();
    }
}

require __DIR__ . "/../views/register.php";

?>
