<?php

session_start();

require_once __DIR__ . "/../models/Recipe.php";

$id = "";
$have = array();
$cond = array();
$error = "";
$recipe = "";
$back_link = "recipes.php";

$allergy_list = array("egg" => "Egg Allergy", "milk" => "Milk Allergy", "shrimp" => "Shrimp Allergy", "peanut" => "Peanut Allergy", "beef" => "Beef Allergy");
$health_list = array("diabetes" => "Diabetes", "gastric" => "Gastric", "high-bp" => "High Blood Pressure", "anemia" => "Anemia");

if (isset($_GET["have"])) {
    $have = $_GET["have"];
}

// allergies and health conditions the user selected on the last page
if (isset($_GET["cond"])) {
    foreach ($_GET["cond"] as $c) {
        if (isset($allergy_list[$c]) || isset($health_list[$c])) {
            $cond[] = $c;
        }
    }
}

if (empty($_GET["id"])) {
    $error = "Recipe not found";
} else {

    $id = $_GET["id"];

    $model = new Recipe($conn);
    $recipe = $model->findById($id);

    if ($recipe) {

        $ingredient_result = $model->getIngredients($id);

        // each line of the steps text is one step
        $steps = explode("\n", $recipe["steps"]);

    } else {
        $recipe = "";
        $error = "Recipe not found";
    }
}

// go back to the search with the same ingredients selected
if (!empty($have)) {

    $back_link = "recipes.php?search=1";

    foreach ($have as $h) {
        if (is_numeric($h)) {
            $back_link = $back_link . "&have[]=" . $h;
        }
    }

    // keep the same allergy filter on the search page
    foreach ($cond as $c) {
        if (isset($allergy_list[$c])) {
            $back_link = $back_link . "&allergy[]=" . $c;
        }
    }
}

require __DIR__ . "/../views/recipe.php";

?>
