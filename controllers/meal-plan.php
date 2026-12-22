<?php

session_start();

require_once __DIR__ . "/../models/Recipe.php";

// sort recipes: more calories per taka comes first
function compare_value($a, $b)
{
    $value_a = $a["calories"] / $a["cost"];
    $value_b = $b["calories"] / $b["cost"];

    if ($value_a == $value_b) {
        return 0;
    }

    if ($value_a > $value_b) {
        return -1;
    }

    return 1;
}

// group of a food, found from its name
// rice: Plain Rice, Khichuri    meat: chicken, fish, beef, shrimp curry
function food_group($name)
{
    $name = strtolower($name);

    if (strpos($name, "khichuri") !== false || $name == "plain rice") {
        return "rice";
    }

    if (strpos($name, "chicken") !== false || strpos($name, "mach") !== false || strpos($name, "fish") !== false || strpos($name, "beef") !== false || strpos($name, "mangsho") !== false || strpos($name, "chingri") !== false || strpos($name, "shrimp") !== false) {
        return "meat";
    }

    return "other";
}

$age = "";
$gender = "";
$height = "";
$weight = "";
$activity = "";
$budget = "";
$conditions = array();
$error = "";
$show_plan = false;

$allergy_list = array("egg" => "Egg Allergy", "milk" => "Milk Allergy", "shrimp" => "Shrimp Allergy", "peanut" => "Peanut Allergy", "beef" => "Beef Allergy");
$health_list = array("diabetes" => "Diabetes", "gastric" => "Gastric", "high-bp" => "High Blood Pressure", "anemia" => "Anemia");

$activity_list = array(
    "sedentary" => 1.2,
    "light" => 1.375,
    "moderate" => 1.55,
    "active" => 1.725
);

// health tips for each condition
$health_tips = array(
    "diabetes" => "Sweet and high sugar foods like Payesh and Alu Bhorta are removed. Eat rice in small portions and prefer ruti, dal and vegetables.",
    "gastric" => "Spicy, oily and fried foods are removed. Eat on time and do not keep long gaps between meals.",
    "high-bp" => "Red meat is removed. Use less salt while cooking and avoid extra salt on rice.",
    "anemia" => "Eat iron rich foods like shak (spinach), dal, eggs and fish. A little lemon with meals helps the body take iron."
);

// back link: dashboard for logged in users, home for others
$back_link = "home.php";
$back_text = "Back to Home";

if (isset($_SESSION["id"])) {
    $back_link = "dashboard.php";
    $back_text = "Back to Dashboard";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $age = $_POST["age"];
    $gender = $_POST["gender"];
    $height = $_POST["height"];
    $weight = $_POST["weight"];
    $activity = $_POST["activity"];
    $budget = $_POST["budget"];

    if (isset($_POST["conditions"])) {
        $conditions = $_POST["conditions"];
    }

    if (empty($age) || $age < 15 || $age > 100) {
        $error = "Enter a valid Age (15 to 100)";
    } else if ($gender != "male" && $gender != "female" && $gender != "other") {
        $error = "Select Gender";
    } else if (empty($height) || $height < 100 || $height > 250) {
        $error = "Enter a valid Height in cm (100 to 250)";
    } else if (empty($weight) || $weight < 25 || $weight > 250) {
        $error = "Enter a valid Weight in kg (25 to 250)";
    } else if (!isset($activity_list[$activity])) {
        $error = "Select Activity Level";
    } else if (empty($budget) || $budget < 50) {
        $error = "Daily budget must be at least 50 Tk";
    } else {

        $show_plan = true;

        // 1. BMI = weight (kg) / height (m) x height (m)
        $height_m = $height / 100;
        $bmi = round($weight / ($height_m * $height_m), 1);

        if ($bmi < 18.5) {
            $bmi_status = "Underweight";
        } else if ($bmi < 25) {
            $bmi_status = "Normal";
        } else if ($bmi < 30) {
            $bmi_status = "Overweight";
        } else {
            $bmi_status = "Obese";
        }

        // 2. BMR (Mifflin-St Jeor formula)
        $bmr = (10 * $weight) + (6.25 * $height) - (5 * $age);

        if ($gender == "male") {
            $bmr = $bmr + 5;
        } else if ($gender == "female") {
            $bmr = $bmr - 161;
        } else {
            $bmr = $bmr - 78;
        }

        // 3. daily calories = BMR x activity level (never less than 1200 kcal)
        $calories = round($bmr * $activity_list[$activity]);

        if ($calories < 1200) {
            $calories = 1200;
        }

        // 4. load safe recipes from the model (allergy and health condition foods removed)
        $recipe = new Recipe($conn);
        $pool = $recipe->getSafe($conditions, $allergy_list, $health_list);

        usort($pool, "compare_value");

        // 5. split the budget and calories into 4 meals
        $meal_split = array("Breakfast" => 20, "Lunch" => 35, "Snack" => 10, "Dinner" => 35);

        // which recipe types can be used for each meal
        $meal_types = array(
            "Breakfast" => array("Breakfast"),
            "Lunch" => array("Lunch", "Dinner"),
            "Snack" => array("Snack"),
            "Dinner" => array("Lunch", "Dinner")
        );

        $plan = array();
        $used_today = array();
        $carry = 0;
        $total_calories = 0;
        $total_cost = 0;

        foreach ($meal_split as $meal => $percent) {

            // leftover money from the last meal is added here
            $meal_budget = round($budget * $percent / 100) + $carry;
            $meal_target = round($calories * $percent / 100);

            $items = array();
            $item_ids = array();
            $groups = array();
            $meal_calories = 0;
            $meal_cost = 0;

            // lunch and dinner: add one fish or meat curry first if the budget allows
            // (keep at least 12 Tk for a cup of rice)
            if ($meal == "Lunch" || $meal == "Dinner") {

                $best_meat = "";

                foreach ($pool as $r) {
                    if (food_group($r["name"]) == "meat" && !in_array($r["id"], $used_today) && $r["cost"] + 12 <= $meal_budget && $r["calories"] <= $meal_target) {
                        if ($best_meat == "" || $r["calories"] > $best_meat["calories"]) {
                            $best_meat = $r;
                        }
                    }
                }

                if ($best_meat != "") {
                    $items[] = $best_meat;
                    $item_ids[] = $best_meat["id"];
                    $groups[] = "meat";
                    $used_today[] = $best_meat["id"];
                    $meal_calories = $best_meat["calories"];
                    $meal_cost = $best_meat["cost"];
                }
            }

            // round 1: foods not eaten yet today
            // round 2: foods already eaten today are also allowed
            for ($round = 1; $round <= 2; $round++) {

                foreach ($pool as $r) {

                    if ($meal_calories >= $meal_target) {
                        break;
                    }

                    if (!in_array($r["meal_type"], $meal_types[$meal])) {
                        continue;
                    }

                    if (in_array($r["id"], $item_ids)) {
                        continue;
                    }

                    // at most 4 dishes in one meal
                    if (count($items) >= 4) {
                        break;
                    }

                    // only one rice dish and one meat or fish curry in one meal
                    $group = food_group($r["name"]);

                    if ($group != "other" && in_array($group, $groups)) {
                        continue;
                    }

                    if ($round == 1 && in_array($r["id"], $used_today)) {
                        continue;
                    }

                    // do not go more than 15% over this meal's calorie target
                    if ($meal_calories + $r["calories"] > $meal_target * 1.15) {
                        continue;
                    }

                    if ($meal_cost + $r["cost"] <= $meal_budget) {
                        $items[] = $r;
                        $item_ids[] = $r["id"];
                        $groups[] = $group;
                        $used_today[] = $r["id"];
                        $meal_calories = $meal_calories + $r["calories"];
                        $meal_cost = $meal_cost + $r["cost"];
                    }
                }
            }

            // nothing fitted the target: take the lightest food that fits the budget
            if (empty($items)) {

                $lightest = "";

                foreach ($pool as $r) {
                    if (in_array($r["meal_type"], $meal_types[$meal]) && $r["cost"] <= $meal_budget) {
                        if ($lightest == "" || $r["calories"] < $lightest["calories"]) {
                            $lightest = $r;
                        }
                    }
                }

                if ($lightest != "") {
                    $items[] = $lightest;
                    $used_today[] = $lightest["id"];
                    $meal_calories = $lightest["calories"];
                    $meal_cost = $lightest["cost"];
                }
            }

            $carry = $meal_budget - $meal_cost;

            $plan[$meal] = array(
                "items" => $items,
                "budget" => $meal_budget,
                "target" => $meal_target,
                "calories" => $meal_calories,
                "cost" => $meal_cost
            );

            $total_calories = $total_calories + $meal_calories;
            $total_cost = $total_cost + $meal_cost;
        }

        $percent_done = round($total_calories / $calories * 100);
    }
}

// send the selected allergies and conditions to the recipe page
$cond_link = "";

foreach ($conditions as $c) {
    if (isset($allergy_list[$c]) || isset($health_list[$c])) {
        $cond_link = $cond_link . "&cond[]=" . $c;
    }
}

require __DIR__ . "/../views/meal-plan.php";

?>
