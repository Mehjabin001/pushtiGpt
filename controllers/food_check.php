<?php

session_start();

if (!isset($_SESSION["id"])) {
    header("Location: login.php?msg=login");
    exit();
}

require_once __DIR__ . "/../models/Recipe.php";
require_once __DIR__ . "/../models/Subscription.php";

// only premium members can use this page
$subscription = new Subscription($conn);
$status = $subscription->getStatus($_SESSION["id"], $_SESSION["role"]);

if (!$status["is_premium"]) {
    header("Location: plans.php?msg=premium");
    exit();
}

$food = "";
$conditions = array();
$error = "";
$checked = false;
$foods = array();
$safe_count = 0;
$unsafe_count = 0;

$allergy_list = array("egg" => "Egg Allergy", "milk" => "Milk Allergy", "shrimp" => "Shrimp Allergy", "peanut" => "Peanut Allergy", "beef" => "Beef Allergy");
$health_list = array("diabetes" => "Diabetes", "gastric" => "Gastric", "high-bp" => "High Blood Pressure", "anemia" => "Anemia");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $food = trim($_POST["food"]);

    if (isset($_POST["conditions"])) {
        $conditions = $_POST["conditions"];
    }

    if (empty($conditions)) {
        $error = "Select at least one allergy or health condition";
    } else {

        $checked = true;

        $recipe = new Recipe($conn);

        // empty food name = check all foods
        $result = $recipe->searchByName($food);

        if (mysqli_num_rows($result) == 0) {
            $error = "No food found with the name \"" . htmlspecialchars($food) . "\". Try another name, like dal or egg.";
        }

        while ($row = mysqli_fetch_assoc($result)) {

            $allergens = explode(",", $row["allergens"]);
            $avoid_for = explode(",", $row["avoid_for"]);

            // reasons why this food is not safe
            $reasons = array();

            foreach ($conditions as $c) {

                if (isset($allergy_list[$c]) && in_array($c, $allergens)) {
                    $reasons[] = "Contains " . $c . " (" . $allergy_list[$c] . ")";
                }

                if (isset($health_list[$c]) && in_array($c, $avoid_for)) {
                    $reasons[] = "Not good for " . $health_list[$c];
                }
            }

            $row["reasons"] = $reasons;
            $row["options"] = array();

            if (count($reasons) == 0) {
                $safe_count++;
            } else {
                $unsafe_count++;

                // safer foods of the same meal type ("Try instead")
                $row["options"] = $recipe->getSafeOptions($row["meal_type"], $row["id"], $conditions, $allergy_list, $health_list);
            }

            $foods[] = $row;
        }
    }
}

// send the selected allergies and conditions to the recipe page
$cond_link = "";

foreach ($conditions as $c) {
    if (isset($allergy_list[$c]) || isset($health_list[$c])) {
        $cond_link = $cond_link . "&cond[]=" . $c;
    }
}

require __DIR__ . "/../views/food_check.php";

?>
