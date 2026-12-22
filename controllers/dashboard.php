<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php?msg=login");
    exit();
}

require_once __DIR__ . "/../models/Recipe.php";
require_once __DIR__ . "/../models/Ingredient.php";
require_once __DIR__ . "/../models/Subscription.php";

$warning = "";

// message when a student tries to open an admin page
if (isset($_GET["msg"]) && $_GET["msg"] == "admin") {
    $warning = "Only admin can open that page";
}

$recipe = new Recipe($conn);
$ingredient = new Ingredient($conn);
$subscription = new Subscription($conn);

// numbers for the small info boxes
$total_recipes = $recipe->countAll();
$total_ingredients = $ingredient->countAll();

$status = $subscription->getStatus($_SESSION["id"], $_SESSION["role"]);
$is_premium = $status["is_premium"];
$plan_name = $status["plan_name"];
$end_date = $status["end_date"];

// admin: number of payments waiting
$total_pending = 0;

if ($_SESSION["role"] == "admin") {
    $total_pending = $subscription->countPending();
}

// small label on premium cards
$lock_tag = "";

if (!$is_premium) {
    $lock_tag = "<span class='premium-tag'><i class='fa-solid fa-lock'></i> Premium</span>";
}

require __DIR__ . "/../views/dashboard.php";

?>
