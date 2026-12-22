<?php

session_start();

// only a logged in admin can open this page
if (!isset($_SESSION["id"])) {
    header("Location: login.php?msg=login");
    exit();
}

if ($_SESSION["role"] != "admin") {
    header("Location: dashboard.php?msg=admin");
    exit();
}

require_once __DIR__ . "/../models/Subscription.php";

$message = "";

if (isset($_GET["msg"])) {

    if ($_GET["msg"] == "approved") {
        $message = "Subscription approved and activated";
    } else if ($_GET["msg"] == "rejected") {
        $message = "Subscription rejected";
    }
}

$subscription = new Subscription($conn);

$plan_list = $subscription->plans;

// all requests with the user name, pending first
$result = $subscription->getAllWithUsers();
$total = mysqli_num_rows($result);

// numbers for the top boxes
$total_pending = $subscription->countPending();
$total_active = $subscription->countActive();
$total_income = $subscription->totalIncome();

require __DIR__ . "/../views/admin_subscriptions.php";

?>
