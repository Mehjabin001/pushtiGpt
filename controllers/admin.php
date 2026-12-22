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

require_once __DIR__ . "/../models/Recipe.php";

$message = "";

// message after add / update / delete
if (isset($_GET["msg"])) {

    if ($_GET["msg"] == "added") {
        $message = "Recipe added successfully";
    } else if ($_GET["msg"] == "updated") {
        $message = "Recipe updated successfully";
    } else if ($_GET["msg"] == "deleted") {
        $message = "Recipe deleted successfully";
    }
}

$recipe = new Recipe($conn);

// all recipes with their number of ingredients
$result = $recipe->getAllWithCount();
$total = mysqli_num_rows($result);

require __DIR__ . "/../views/admin.php";

?>
