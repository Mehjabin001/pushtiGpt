<?php

session_start();

require_once __DIR__ . "/../models/Recipe.php";
require_once __DIR__ . "/../models/Ingredient.php";

$have = array();
$allergy = array();
$error = "";
$searched = false;
$total_found = 0;
$ready_count = 0;
$recipes = array();

$allergy_list = array("egg", "milk", "shrimp", "peanut", "beef");

if (isset($_GET["have"])) {
    $have = $_GET["have"];
}

if (isset($_GET["allergy"])) {
    $allergy = $_GET["allergy"];
}

if (isset($_GET["search"])) {

    $searched = true;

    if (empty($have)) {
        $error = "Please select at least one ingredient";
    } else {

        $recipe = new Recipe($conn);
        $result = $recipe->findByIngredients($have, $allergy, $allergy_list);

        $total_found = mysqli_num_rows($result);

        while ($row = mysqli_fetch_assoc($result)) {

            $recipes[] = $row;

            if ($row["total"] == $row["matched"]) {
                $ready_count++;
            }
        }

        if ($total_found == 0) {
            $error = "No recipes found with these ingredients. Try selecting a few more.";
        }
    }
}

// used in the "View Recipe" links
$have_link = "";

foreach ($have as $id) {
    if (is_numeric($id)) {
        $have_link = $have_link . "&have[]=" . $id;
    }
}

// send the selected allergies to the recipe page too
foreach ($allergy as $a) {
    if (in_array($a, $allergy_list)) {
        $have_link = $have_link . "&cond[]=" . $a;
    }
}

// all ingredients for the checkboxes
$ingredient = new Ingredient($conn);
$ingredient_result = $ingredient->getAll();

require __DIR__ . "/../views/recipes.php";

?>
