<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php?msg=login");
    exit();
}

require_once __DIR__ . "/../models/MealLog.php";

if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST["id"]) || !is_numeric($_POST["id"])) {
    header("Location: meal_log.php");
    exit();
}

$date = "";

if (isset($_POST["date"])) {
    $date = $_POST["date"];
}

$meal_log = new MealLog($conn);
$meal_log->delete($_POST["id"], $_SESSION["id"]);

header("Location: meal_log.php?date=" . urlencode($date) . "&msg=deleted");
exit();

?>
