<?php

session_start();

require_once __DIR__ . "/../models/User.php";

$email = "";
$password = "";
$error = "";
$success = "";
$remember_checked = "";

// already logged in
if (isset($_SESSION["id"])) {
    header("Location: dashboard.php");
    exit();
}

// email saved by "Remember me" (cookie)
if (isset($_COOKIE["remember_email"])) {
    $email = $_COOKIE["remember_email"];
    $remember_checked = "checked";
}

// message after registration or logout
if (isset($_GET["msg"])) {

    if ($_GET["msg"] == "registered") {
        $success = "Account created successfully. Please log in.";
    } else if ($_GET["msg"] == "loggedout") {
        $success = "You have logged out successfully.";
    } else if ($_GET["msg"] == "login") {
        $error = "Please log in first";
    } else if ($_GET["msg"] == "admin") {
        $error = "Only admin can open that page";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $success = "";

    if (empty($email)) {
        $error = "Enter Email Address";
    } else if (empty($password)) {
        $error = "Enter Password";
    } else {

        $user = new User($conn);
        $row = $user->login($email, $password);

        if ($row) {

            $_SESSION["id"] = $row["id"];
            $_SESSION["fullname"] = $row["fullname"];
            $_SESSION["email"] = $row["email"];
            $_SESSION["role"] = $row["role"];

            // Remember me: keep the email for 30 days
            if (isset($_POST["remember"])) {
                setcookie("remember_email", $row["email"], time() + (86400 * 30), "/");
            } else {
                setcookie("remember_email", "", time() - 3600, "/");
            }

            // name for the "Welcome back" message on the home page (30 days)
            setcookie("username", $row["fullname"], time() + (86400 * 30), "/");

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Invalid Email or Password";
        }
    }
}

require __DIR__ . "/../views/login.php";

?>
