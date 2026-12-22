<?php

session_start();

// only a logged in admin can delete
if (!isset($_SESSION["id"])) {
    header("Location: login.php?msg=login");
    exit();
}

if ($_SESSION["role"] != "admin") {
    header("Location: dashboard.php?msg=admin");
    exit();
}

require_once __DIR__ . "/../models/Recipe.php";

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["id"])) {

    $recipe = new Recipe($conn);
    $recipe->delete($_POST["id"]);

    header("Location: admin.php?msg=deleted");
    exit();
}

header("Location: admin.php");
exit();

?>
