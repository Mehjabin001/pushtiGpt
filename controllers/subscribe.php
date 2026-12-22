<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php?msg=login");
    exit();
}

require_once __DIR__ . "/../models/Subscription.php";

// admin does not need a plan
if ($_SESSION["role"] == "admin") {
    header("Location: plans.php");
    exit();
}

$subscription = new Subscription($conn);
$plan_list = $subscription->plans;

$user_id = $_SESSION["id"];

// plan comes from the link: subscribe.php?plan=monthly
$plan = "";

if (isset($_GET["plan"])) {
    $plan = $_GET["plan"];
}

if (isset($_POST["plan"])) {
    $plan = $_POST["plan"];
}

// unknown plan, or a request is already waiting
if (!isset($plan_list[$plan]) || $subscription->hasPending($user_id)) {
    header("Location: plans.php");
    exit();
}

$method = "";
$phone = "";
$trx_id = "";
$error = "";

$method_list = array("bKash", "Nagad", "Rocket");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $method = $_POST["method"];
    $phone = trim($_POST["phone"]);
    $trx_id = strtoupper(trim($_POST["trx_id"]));

    if (!in_array($method, $method_list)) {
        $error = "Select Payment Method";
    } else if (empty($phone)) {
        $error = "Enter your Phone Number";
    } else if (!is_numeric($phone) || strlen($phone) != 11 || substr($phone, 0, 2) != "01") {
        $error = "Enter a valid 11 digit Phone Number (01XXXXXXXXX)";
    } else if (empty($trx_id)) {
        $error = "Enter Transaction ID";
    } else if (strlen($trx_id) < 8 || strlen($trx_id) > 20 || !ctype_alnum($trx_id)) {
        $error = "Transaction ID must be 8 to 20 letters or numbers";
    } else if ($subscription->trxExists($trx_id)) {
        $error = "This Transaction ID is already used";
    } else {

        $subscription->insert($user_id, $plan, $method, $phone, $trx_id);

        header("Location: plans.php?msg=requested");
        exit();
    }
}

$selected = $plan_list[$plan];

require __DIR__ . "/../views/subscribe.php";

?>
