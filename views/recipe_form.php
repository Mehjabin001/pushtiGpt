<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - <?php echo $page_title; ?></title>

    <link rel="icon" type="image/png" href="../images/logo.png">
    <link rel="stylesheet" href="../css/recipe.css">
    <link rel="stylesheet" href="../css/admin.css">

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

            <a href="admin.php" class="back-home">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Admin Panel
            </a>

        </div>
    </header>


    <section class="recipe-section">

        <div class="recipe-container">

            <!-- Page Heading -->
            <div class="page-heading">

                <div class="heading-icon">
                    <i class="fa-solid fa-pen"></i>
                </div>

                <h1><?php echo $page_title; ?></h1>

                <p>Fill in the recipe details and select the ingredients it needs.</p>

            </div>

<?php

if($error!="")
{
    echo "<div class='error-box'>";
    echo "<p><span style='color:red;'><i class='fa-solid fa-circle-exclamation'></i> ".$error."</span></p>";
    echo "</div>";
}

?>

            <div class="recipe-card">

                <form method="post">

                    <input type="hidden" name="id" value="<?php echo $id; ?>">

                    <!-- Basic Information -->
                    <div class="form-heading">
                        <i class="fa-solid fa-circle-info"></i>
                        <h2>Basic Information</h2>
                    </div>

                    <div class="form-group">
                        <label for="name">Recipe Name</label>
                        <input type="text" id="name" name="name"
                        value="<?php echo $name; ?>"
                        placeholder="e.g. Dim Bhuna (Egg Curry)">
                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label for="meal_type">Meal Type</label>

                            <select id="meal_type" name="meal_type">

<?php

foreach($meal_list as $m)
{
    $selected="";

    if($m==$meal_type)
    {
        $selected="selected";
    }

    echo "<option value='".$m."' ".$selected.">".$m."</option>";
}

?>

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="cook_time">Cooking Time (minutes)</label>
                            <input type="number" id="cook_time" name="cook_time"
                            value="<?php echo $cook_time; ?>" placeholder="e.g. 25">
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label for="calories">Calories (kcal)</label>
                            <input type="number" id="calories" name="calories"
                            value="<?php echo $calories; ?>" placeholder="e.g. 220">
                        </div>

                        <div class="form-group">
                            <label for="cost">Cost (৳)</label>
                            <input type="number" id="cost" name="cost"
                            value="<?php echo $cost; ?>" placeholder="e.g. 30">
                        </div>

                    </div>

                    <div class="form-group">
                        <label for="description">Short Description</label>
                        <input type="text" id="description" name="description"
                        value="<?php echo $description; ?>"
                        placeholder="e.g. Boiled eggs cooked in a thick onion and tomato gravy.">
                    </div>


                    <hr>


                    <!-- Ingredients -->
                    <div class="form-heading">
                        <i class="fa-solid fa-basket-shopping"></i>
                        <h2>Ingredients</h2>
                    </div>

                    <p class="section-description">
                        Select every ingredient this recipe needs (salt, oil and spices are not needed).
                    </p>

                    <div class="checkbox-section">

<?php

$last_category="";

while($row=mysqli_fetch_assoc($ingredient_result))
{
    // start a new group when the category changes
    if($row["category"]!=$last_category)
    {
        if($last_category!="")
        {
            echo "</div>";
        }

        echo "<h3>".$row["category"]."</h3>";
        echo "<div class='checkbox-grid'>";

        $last_category=$row["category"];
    }

    $checked="";

    if(in_array($row["id"],$ingredients))
    {
        $checked="checked";
    }

    echo "<label>";
    echo "<input type='checkbox' name='ingredients[]' value='".$row["id"]."' ".$checked.">";
    echo $row["name"];
    echo "</label>";
}

echo "</div>";

?>

                    </div>


                    <hr>


                    <!-- Allergens -->
                    <div class="form-heading">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <h2>Contains Allergens</h2>
                    </div>

                    <p class="section-description">
                        Users with these allergies will not see this recipe.
                    </p>

                    <div class="checkbox-section">

                        <div class="checkbox-grid">

<?php

foreach($allergy_list as $a)
{
    $checked="";

    if(in_array($a,$allergens))
    {
        $checked="checked";
    }

    echo "<label>";
    echo "<input type='checkbox' name='allergens[]' value='".$a."' ".$checked.">";
    echo ucfirst($a);
    echo "</label>";
}

?>

                        </div>

                    </div>


                    <hr>


                    <!-- Health Conditions -->
                    <div class="form-heading">
                        <i class="fa-solid fa-heart-pulse"></i>
                        <h2>Not Good For</h2>
                    </div>

                    <p class="section-description">
                        Users with these health conditions will not get this recipe in their meal plan.
                    </p>

                    <div class="checkbox-section">

                        <div class="checkbox-grid">

<?php

foreach($health_list as $key=>$label)
{
    $checked="";

    if(in_array($key,$avoid_for))
    {
        $checked="checked";
    }

    echo "<label>";
    echo "<input type='checkbox' name='avoid_for[]' value='".$key."' ".$checked.">";
    echo $label;
    echo "</label>";
}

?>

                        </div>

                    </div>


                    <hr>


                    <!-- Steps -->
                    <div class="form-heading">
                        <i class="fa-solid fa-list-ol"></i>
                        <h2>Cooking Steps</h2>
                    </div>

                    <p class="section-description">
                        Write one step per line.
                    </p>

                    <div class="form-group">
                        <textarea name="steps" rows="8"
                        placeholder="Boil the eggs for 10 minutes.&#10;Fry sliced onion until soft.&#10;Add the eggs and cook for 5 minutes."><?php echo $steps; ?></textarea>
                    </div>


                    <button type="submit" class="recipe-submit">
                        <?php echo $button_text; ?>
                        <i class="fa-solid fa-floppy-disk"></i>
                    </button>

                </form>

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
