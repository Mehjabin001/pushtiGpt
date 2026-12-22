<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php?msg=login");
    exit();
}

require_once __DIR__ . "/../models/Recipe.php";
require_once __DIR__ . "/../models/MealLog.php";
require_once __DIR__ . "/../models/Subscription.php";

// only premium members can use this page
$subscription = new Subscription($conn);
$status = $subscription->getStatus($_SESSION["id"], $_SESSION["role"]);

if (!$status["is_premium"]) {
    header("Location: plans.php?msg=premium");
    exit();
}

$recipe = new Recipe($conn);
$meal_log = new MealLog($conn);

$user_id = $_SESSION["id"];
$today = date("Y-m-d");

$recipe_id = "";
$meal_type = "";
$servings = 1;
$error = "";
$message = "";

$meal_list = array("Breakfast", "Lunch", "Snack", "Dinner");

// date to show: meal_log.php?date=2026-11-29
$log_date = $today;

if (isset($_GET["date"])) {
    $log_date = $_GET["date"];
}

if (isset($_POST["log_date"])) {
    $log_date = $_POST["log_date"];
}

// date must be real and not in the future
$parts = explode("-", $log_date);

if (count($parts) != 3 || !is_numeric($parts[0]) || !is_numeric($parts[1]) || !is_numeric($parts[2]) || !checkdate($parts[1], $parts[2], $parts[0]) || $log_date > $today) {
    $log_date = $today;
}

if (isset($_GET["msg"])) {

    if ($_GET["msg"] == "added") {
        $message = "Food added to your log";
    } else if ($_GET["msg"] == "deleted") {
        $message = "Food removed from your log";
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $recipe_id = $_POST["recipe_id"];
    $meal_type = $_POST["meal_type"];
    $servings = $_POST["servings"];

    if (empty($recipe_id) || !is_numeric($recipe_id) || !$recipe->findById($recipe_id)) {
        $error = "Select a Food";
    } else if (!in_array($meal_type, $meal_list)) {
        $error = "Select Meal Time";
    } else if (empty($servings) || !is_numeric($servings) || $servings < 1 || $servings > 5) {
        $error = "Servings must be 1 to 5";
    } else {

        $meal_log->insert($user_id, $recipe_id, $meal_type, $servings, $log_date);

        header("Location: meal_log.php?date=" . $log_date . "&msg=added");
        exit();
    }
}

// foods eaten on the selected date
$log_result = $meal_log->getByDate($user_id, $log_date);

$total_logs = mysqli_num_rows($log_result);

$total_kcal = 0;
$total_cost = 0;
$logs = array();

while ($row = mysqli_fetch_assoc($log_result)) {

    $total_kcal = $total_kcal + ($row["calories"] * $row["servings"]);
    $total_cost = $total_cost + ($row["cost"] * $row["servings"]);

    $logs[] = $row;
}

// last 7 days summary
$week_start = date("Y-m-d", strtotime("-6 day"));
$week_result = $meal_log->getWeek($user_id, $week_start);

// biggest day, used for the bar width
$week = array();
$max_kcal = 1;

while ($row = mysqli_fetch_assoc($week_result)) {

    if ($row["kcal"] > $max_kcal) {
        $max_kcal = $row["kcal"];
    }

    $week[] = $row;
}

// all foods for the select box
$recipe_result = $recipe->getNames();

require __DIR__ . "/../views/meal_log.php";

?>
