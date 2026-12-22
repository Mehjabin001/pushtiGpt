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
require_once __DIR__ . "/../models/Ingredient.php";

$recipe = new Recipe($conn);
$ingredient = new Ingredient($conn);

$id = "";
$name = "";
$meal_type = "";
$cook_time = "";
$calories = "";
$cost = "";
$description = "";
$steps = "";
$allergens = array();
$avoid_for = array();
$ingredients = array();
$error = "";

$meal_list = array("Breakfast", "Lunch", "Snack", "Dinner");
$allergy_list = array("egg", "milk", "shrimp", "peanut", "beef");
$health_list = array("diabetes" => "Diabetes", "gastric" => "Gastric", "high-bp" => "High Blood Pressure", "anemia" => "Anemia");

// EDIT MODE: load the old recipe into the form
if (isset($_GET["id"]) && $_SERVER["REQUEST_METHOD"] != "POST") {

    $row = $recipe->findById($_GET["id"]);

    if (!$row) {
        header("Location: admin.php");
        exit();
    }

    $id = $row["id"];
    $name = $row["name"];
    $meal_type = $row["meal_type"];
    $cook_time = $row["cook_time"];
    $calories = $row["calories"];
    $cost = $row["cost"];
    $description = $row["description"];
    $steps = $row["steps"];

    if ($row["allergens"] != "") {
        $allergens = explode(",", $row["allergens"]);
    }

    if ($row["avoid_for"] != "") {
        $avoid_for = explode(",", $row["avoid_for"]);
    }

    $ingredients = $recipe->getIngredientIds($id);
}

// FORM SUBMITTED: check and save
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = $_POST["id"];
    $name = trim($_POST["name"]);
    $meal_type = $_POST["meal_type"];
    $cook_time = $_POST["cook_time"];
    $calories = $_POST["calories"];
    $cost = $_POST["cost"];
    $description = trim($_POST["description"]);
    $steps = trim($_POST["steps"]);

    if (isset($_POST["allergens"])) {
        $allergens = $_POST["allergens"];
    }

    if (isset($_POST["avoid_for"])) {
        $avoid_for = $_POST["avoid_for"];
    }

    if (isset($_POST["ingredients"])) {
        $ingredients = $_POST["ingredients"];
    }

    if (empty($name)) {
        $error = "Enter Recipe Name";
    } else if (!in_array($meal_type, $meal_list)) {
        $error = "Select Meal Type";
    } else if (empty($cook_time) || $cook_time <= 0) {
        $error = "Enter Cooking Time";
    } else if (empty($calories) || $calories <= 0) {
        $error = "Enter Calories";
    } else if (empty($cost) || $cost <= 0) {
        $error = "Enter Cost";
    } else if (empty($description)) {
        $error = "Enter Short Description";
    } else if (empty($ingredients)) {
        $error = "Select at least one ingredient";
    } else if (empty($steps)) {
        $error = "Enter Cooking Steps";
    } else {

        // Windows line break (\r\n) becomes a simple line break (\n)
        $steps = str_replace("\r\n", "\n", $steps);

        // keep only allowed allergens: "egg,milk"
        $allergen_list = array();

        foreach ($allergens as $a) {
            if (in_array($a, $allergy_list)) {
                $allergen_list[] = $a;
            }
        }

        $allergen_text = implode(",", $allergen_list);

        // keep only allowed health conditions: "diabetes,gastric"
        $avoid_list = array();

        foreach ($avoid_for as $h) {
            if (isset($health_list[$h])) {
                $avoid_list[] = $h;
            }
        }

        $avoid_text = implode(",", $avoid_list);

        if (empty($id)) {

            // ADD a new recipe
            $id = $recipe->insert($name, $meal_type, $cook_time, $calories, $cost, $allergen_text, $avoid_text, $description, $steps);
            $msg = "added";

        } else {

            // UPDATE the old recipe
            $recipe->update($id, $name, $meal_type, $cook_time, $calories, $cost, $allergen_text, $avoid_text, $description, $steps);
            $msg = "updated";
        }

        // save the selected ingredients of this recipe
        $recipe->setIngredients($id, $ingredients);

        header("Location: admin.php?msg=" . $msg);
        exit();
    }
}

// all ingredients for the checkboxes
$ingredient_result = $ingredient->getAll();

// page title: Add or Edit
if (empty($id)) {
    $page_title = "Add New Recipe";
    $button_text = "Save Recipe";
} else {
    $page_title = "Edit Recipe";
    $button_text = "Update Recipe";
}

require __DIR__ . "/../views/recipe_form.php";

?>
