<?php

session_start();

// only a logged in admin can approve or reject
if (!isset($_SESSION["id"])) {
    header("Location: login.php?msg=login");
    exit();
}

if ($_SESSION["role"] != "admin") {
    header("Location: dashboard.php?msg=admin");
    exit();
}

require_once __DIR__ . "/../models/Subscription.php";

if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_POST["id"]) || !is_numeric($_POST["id"])) {
    header("Location: admin_subscriptions.php");
    exit();
}

$subscription = new Subscription($conn);

// find the pending request
$row = $subscription->findPending($_POST["id"]);

if (!$row) {
    header("Location: admin_subscriptions.php");
    exit();
}

if ($_POST["action"] == "approve") {

    $subscription->approve($row);

    header("Location: admin_subscriptions.php?msg=approved");
    exit();

} else if ($_POST["action"] == "reject") {

    $subscription->reject($row["id"]);

    header("Location: admin_subscriptions.php?msg=rejected");
    exit();
}

header("Location: admin_subscriptions.php");
exit();

?>
