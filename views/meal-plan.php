<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Get My Meal Plan</title>

    <link rel="icon" type="image/png" href="../images/logo.png">
    <link rel="stylesheet" href="../css/meal-plan.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

    <!-- Header -->
    <header>
        <div class="container">

            <a href="home.php" class="logo">
                <img src="../images/logo.png" alt="PushtiGPT Logo">
                <span>PushtiGPT</span>
            </a>

            <a href="<?php echo $back_link; ?>" class="back-home">
                <i class="fa-solid fa-arrow-left"></i>
                <?php echo $back_text; ?>
            </a>

        </div>
    </header>


    <!-- Meal Plan Section -->
    <section class="meal-section">

        <div class="meal-container">

            <!-- Page Heading -->
            <div class="page-heading">

                <div class="heading-icon">
                    <i class="fa-solid fa-bowl-food"></i>
                </div>

                <h1>Get Your Personal Meal Plan</h1>

                <p>
                    Tell us a little about yourself so we can suggest
                    healthy and budget-friendly Bangladeshi meals.
                </p>

            </div>


            <!-- Form Card -->
            <div class="meal-card">

<?php

if($error!="")
{
    echo "<p class='form-error'><span style='color:red;'><i class='fa-solid fa-circle-exclamation'></i> ".$error."</span></p>";
}

?>

                <form action="meal-plan.php#result" method="post">

                    <!-- Personal Information -->
                    <div class="form-heading">
                        <i class="fa-solid fa-user"></i>
                        <h2>Personal Information</h2>
                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label for="age">Age</label>

                            <input type="number"
                            id="age"
                            name="age"
                            placeholder="Enter your age"
                            value="<?php echo $age; ?>">
                        </div>


                        <div class="form-group">
                            <label for="gender">Gender</label>

                            <select id="gender" name="gender">
                                <option value="">Select gender</option>
                                <option value="male" <?php if($gender=="male") echo "selected"; ?>>Male</option>
                                <option value="female" <?php if($gender=="female") echo "selected"; ?>>Female</option>
                                <option value="other" <?php if($gender=="other") echo "selected"; ?>>Other</option>
                            </select>
                        </div>

                    </div>


                    <div class="form-row">

                        <div class="form-group">
                            <label for="height">Height (cm)</label>

                            <input type="number"
                            id="height"
                            name="height"
                            placeholder="e.g. 165"
                            value="<?php echo $height; ?>">
                        </div>


                        <div class="form-group">
                            <label for="weight">Weight (kg)</label>

                            <input type="number"
                            id="weight"
                            name="weight"
                            placeholder="e.g. 60"
                            step="0.1"
                            value="<?php echo $weight; ?>">
                        </div>

                    </div>


                    <!-- Activity Level -->
                    <div class="form-group">

                        <label for="activity">
                            Daily Activity Level
                        </label>

                        <select id="activity" name="activity">

                            <option value="">Select your activity level</option>

                            <option value="sedentary" <?php if($activity=="sedentary") echo "selected"; ?>>
                                Sedentary (Little or no exercise)
                            </option>

                            <option value="light" <?php if($activity=="light") echo "selected"; ?>>
                                Lightly Active (1-3 days per week)
                            </option>

                            <option value="moderate" <?php if($activity=="moderate") echo "selected"; ?>>
                                Moderately Active (3-5 days per week)
                            </option>

                            <option value="active" <?php if($activity=="active") echo "selected"; ?>>
                                Very Active (6-7 days per week)
                            </option>

                        </select>

                    </div>


                    <hr>


                    <!-- Health Conditions -->
                    <div class="form-heading">
                        <i class="fa-solid fa-heart-pulse"></i>
                        <h2>Health Conditions and Allergies</h2>
                    </div>

                    <p class="section-description">
                        Select any food allergies or health conditions you have.
                    </p>


                    <div class="checkbox-section">

                        <h3>Food Allergies</h3>

                        <div class="checkbox-grid">

<?php

foreach($allergy_list as $key=>$label)
{
    $checked="";

    if(in_array($key,$conditions))
    {
        $checked="checked";
    }

    echo "<label>";
    echo "<input type='checkbox' name='conditions[]' value='".$key."' ".$checked.">";
    echo $label;
    echo "</label>";
}

?>

                        </div>


                        <h3>Health Conditions</h3>

                        <div class="checkbox-grid">

<?php

foreach($health_list as $key=>$label)
{
    $checked="";

    if(in_array($key,$conditions))
    {
        $checked="checked";
    }

    echo "<label>";
    echo "<input type='checkbox' name='conditions[]' value='".$key."' ".$checked.">";
    echo $label;
    echo "</label>";
}

?>

                        </div>

                    </div>


                    <hr>


                    <!-- Budget -->
                    <div class="form-heading">
                        <i class="fa-solid fa-wallet"></i>
                        <h2>Daily Food Budget</h2>
                    </div>

                    <div class="form-group">

                        <label for="budget">
                            How much can you spend on food daily?
                        </label>

                        <div class="budget-input">

                            <span>৳</span>

                            <input type="number"
                            id="budget"
                            name="budget"
                            placeholder="Enter your daily budget"
                            value="<?php echo $budget; ?>">

                        </div>

                    </div>


                    <!-- Submit Button -->
                    <button type="submit" class="meal-submit">
                        Generate My Meal Plan
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                    <p class="form-note">
                        <i class="fa-solid fa-shield-halved"></i>
                        Your information helps us create a more suitable meal plan.
                    </p>

                </form>

            </div>


<?php

if($show_plan)
{

?>

            <!-- RESULT -->
            <div id="result" class="result-section">

                <h2 class="result-title">Your Meal Plan for Today</h2>

                <!-- Summary Boxes -->
                <div class="summary-grid">

                    <div class="summary-box">
                        <span>BMI</span>
                        <strong><?php echo $bmi; ?></strong>
                        <small><?php echo $bmi_status; ?></small>
                    </div>

                    <div class="summary-box">
                        <span>Daily Need</span>
                        <strong><?php echo $calories; ?></strong>
                        <small>kcal</small>
                    </div>

                    <div class="summary-box">
                        <span>This Plan</span>
                        <strong><?php echo $total_calories; ?></strong>
                        <small>kcal (<?php echo $percent_done; ?>%)</small>
                    </div>

                    <div class="summary-box">
                        <span>Total Cost</span>
                        <strong>৳<?php echo $total_cost; ?></strong>
                        <small>of ৳<?php echo $budget; ?> budget</small>
                    </div>

                </div>

<?php

    // 4 meal cards
    foreach($plan as $meal=>$m)
    {
        echo "<div class='plan-card'>";

        echo "<div class='plan-top'>";
        echo "<h3>".$meal."</h3>";
        echo "<span>".$m["calories"]." kcal | ৳".$m["cost"]." of ৳".$m["budget"]."</span>";
        echo "</div>";

        if(empty($m["items"]))
        {
            echo "<p class='plan-empty'>No safe food fits this budget. Try a higher budget.</p>";
        }

        foreach($m["items"] as $item)
        {
            echo "<div class='plan-item'>";

            echo "<div class='item-left'>";

            // small recipe photo (shown only if the file exists)
            $photo="../images/recipe_".$item["id"]."_s.jpg";

            if(file_exists(__DIR__."/".$photo))
            {
                echo "<img src='".$photo."' alt='".$item["name"]."' class='item-photo'>";
            }

            echo "<div>";
            echo "<p class='item-name'>".$item["name"]."</p>";
            echo "<p class='item-info'>".$item["calories"]." kcal | ৳".$item["cost"]." | ".$item["cook_time"]." min</p>";
            echo "</div>";

            echo "</div>";

            echo "<a href='recipe.php?id=".$item["id"].$cond_link."' class='get-recipe-btn'>";
            echo "Get Recipe <i class='fa-solid fa-arrow-right'></i>";
            echo "</a>";

            echo "</div>";
        }

        echo "</div>";
    }

    // budget too low for the calorie need
    if($percent_done<85)
    {
        echo "<p class='plan-note plan-note-warning'>";
        echo "<i class='fa-solid fa-circle-info'></i> ";
        echo "Your budget covers about ".$percent_done."% of your daily calorie need. ";
        echo "Add 1 more cup of rice (৳12, 200 kcal) or 2 ruti (৳8, 160 kcal), or increase your budget.";
        echo "</p>";
    }

    // health tips for the selected conditions
    $tips_shown=false;

    foreach($conditions as $c)
    {
        if(isset($health_tips[$c]))
        {
            if(!$tips_shown)
            {
                echo "<div class='tips-box'>";
                echo "<h3><i class='fa-solid fa-heart-pulse'></i> Health Tips</h3>";
                $tips_shown=true;
            }

            echo "<p><strong>".$health_list[$c].":</strong> ".$health_tips[$c]."</p>";
        }
    }

    if($tips_shown)
    {
        echo "</div>";
    }

    echo "<p class='plan-note'>";
    echo "<i class='fa-solid fa-shield-halved'></i> ";
    echo "PushtiGPT gives general guidance, not medical advice. If you have a serious condition, follow your doctor's advice.";
    echo "</p>";

?>

            </div>

<?php

}

?>


            <!-- Get Recipe Box -->
            <div class="recipe-box">

                <div class="recipe-box-icon">
                    <i class="fa-solid fa-kitchen-set"></i>
                </div>

                <div class="recipe-box-text">
                    <h3>Have ingredients at home?</h3>
                    <p>Select what you have and find recipes you can cook right now.</p>
                </div>

                <a href="recipes.php" class="recipe-btn">
                    Get Recipe
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

            </div>

        </div>

    </section>


    <!-- Footer -->
    <footer>
        <p>
            Copyright &copy; <?php echo date("Y"); ?> PushtiGPT |
            Web Technologies Project, AIUB
        </p>
    </footer>

</body>
</html>
