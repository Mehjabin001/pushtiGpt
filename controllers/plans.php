<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php?msg=login");
    exit();
}

require_once __DIR__ . "/../models/Subscription.php";

$message = "";
$warning = "";

if (isset($_GET["msg"])) {

    if ($_GET["msg"] == "premium") {
        $warning = "This feature is only for Premium members. Choose a plan to unlock it.";
    } else if ($_GET["msg"] == "requested") {
        $message = "Payment submitted. Admin will check it and activate your plan soon.";
    }
}

$subscription = new Subscription($conn);

$plan_list = $subscription->plans;

$status = $subscription->getStatus($_SESSION["id"], $_SESSION["role"]);
$is_premium = $status["is_premium"];
$plan_name = $status["plan_name"];
$end_date = $status["end_date"];

// all requests of this user
$history = $subscription->getHistory($_SESSION["id"]);
$total_history = mysqli_num_rows($history);

// is there a request waiting for admin?
$has_pending = $subscription->hasPending($_SESSION["id"]);

require __DIR__ . "/../views/plans.php";

?>
