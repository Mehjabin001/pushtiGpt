<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Recipe</title>

    <link rel="icon" type="image/png" href="../images/logo.png">
    <link rel="stylesheet" href="../css/recipe.css">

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
                Back to Recipes
            </a>

        </div>
    </header>


    <section class="recipe-section">

        <div class="recipe-container">

<?php

if($error!="")
{
    echo "<p class='message'>";
    echo "<i class='fa-solid fa-circle-info'></i> ";
    echo $error." ";
    echo "<a href='recipes.php'>Search recipes</a>";
    echo "</p>";
}
else
{

?>

            <!-- Recipe Heading -->
            <div class="page-heading">

<?php

// recipe photo: images/recipe_<id>.jpg, otherwise the icon
$photo="../images/recipe_".$recipe["id"].".jpg";

if(file_exists(__DIR__."/".$photo))
{
    echo "<img src='".$photo."' alt='".$recipe["name"]."' class='recipe-photo'>";
}
else
{
    echo "<div class='heading-icon'><i class='fa-solid fa-bowl-food'></i></div>";
}

?>

                <h1><?php echo $recipe["name"]; ?></h1>

                <p><?php echo $recipe["description"]; ?></p>

            </div>


            <div class="recipe-card">

                <!-- Quick Info -->
                <div class="info-grid">

                    <div class="info-box">
                        <i class="fa-solid fa-utensils"></i>
                        <span>Meal</span>
                        <strong><?php echo $recipe["meal_type"]; ?></strong>
                    </div>

                    <div class="info-box">
                        <i class="fa-regular fa-clock"></i>
                        <span>Time</span>
                        <strong><?php echo $recipe["cook_time"]; ?> min</strong>
                    </div>

                    <div class="info-box">
                        <i class="fa-solid fa-fire"></i>
                        <span>Calories</span>
                        <strong><?php echo $recipe["calories"]; ?> kcal</strong>
                    </div>

                    <div class="info-box">
                        <i class="fa-solid fa-wallet"></i>
                        <span>Cost</span>
                        <strong>৳<?php echo $recipe["cost"]; ?></strong>
                    </div>

                </div>


                <hr>


                <!-- Ingredients -->
                <div class="form-heading">
                    <i class="fa-solid fa-basket-shopping"></i>
                    <h2>Ingredients</h2>
                </div>

                <ul class="ingredient-list">

<?php

while($row=mysqli_fetch_assoc($ingredient_result))
{
    // green tick if the user has this ingredient
    if(in_array($row["id"],$have))
    {
        echo "<li class='has'><i class='fa-solid fa-circle-check'></i> ".$row["name"]."</li>";
    }
    else
    {
        echo "<li class='need'><i class='fa-regular fa-circle'></i> ".$row["name"]."</li>";
    }
}

?>

                    <li class="has">
                        <i class="fa-solid fa-circle-check"></i>
                        Salt, oil and basic spices
                    </li>

                </ul>


                <hr>


                <!-- Steps -->
                <div class="form-heading">
                    <i class="fa-solid fa-list-ol"></i>
                    <h2>How to Cook</h2>
                </div>

                <ol class="step-list">

<?php

foreach($steps as $step)
{
    if(trim($step)!="")
    {
        echo "<li>".trim($step)."</li>";
    }
}

?>

                </ol>

<?php

$allergens=explode(",",$recipe["allergens"]);
$avoid_for=explode(",",$recipe["avoid_for"]);

// 1. is this recipe safe for the user's own selection?
if(!empty($cond))
{
    $reasons=array();
    $safe_names=array();

    foreach($cond as $c)
    {
        if(isset($allergy_list[$c]))
        {
            if(in_array($c,$allergens))
            {
                $reasons[]="Contains ".ucfirst($c)." (".$allergy_list[$c].")";
            }
            else
            {
                $safe_names[]=$allergy_list[$c];
            }
        }

        if(isset($health_list[$c]))
        {
            if(in_array($c,$avoid_for))
            {
                $reasons[]="Not good for ".$health_list[$c];
            }
            else
            {
                $safe_names[]=$health_list[$c];
            }
        }
    }

    if(count($reasons)==0)
    {
        echo "<p class='safe-box'>";
        echo "<i class='fa-solid fa-circle-check'></i> ";
        echo "Safe for your ".implode(", ",$safe_names);
        echo "</p>";
    }
    else
    {
        echo "<div class='unsafe-box'>";
        echo "<p><i class='fa-solid fa-triangle-exclamation'></i> Not safe for you</p>";
        echo "<ul>";

        foreach($reasons as $r)
        {
            echo "<li>".$r."</li>";
        }

        echo "</ul>";
        echo "</div>";
    }
}

// 2. general information about this recipe (same for everyone)
if($recipe["allergens"]!="")
{
    echo "<p class='recipe-note'>";
    echo "<i class='fa-solid fa-circle-info'></i> ";
    echo "Contains: ".ucwords(str_replace(",",", ",$recipe["allergens"]));
    echo "</p>";
}

if($recipe["avoid_for"]!="")
{
    $avoid_text="";

    foreach($avoid_for as $h)
    {
        if(isset($health_list[$h]))
        {
            if($avoid_text!="")
            {
                $avoid_text=$avoid_text.", ";
            }

            $avoid_text=$avoid_text.$health_list[$h];
        }
    }

    echo "<p class='recipe-note'>";
    echo "<i class='fa-solid fa-heart-pulse'></i> ";
    echo "Not good for: ".$avoid_text;
    echo "</p>";
}

?>

            </div>

<?php

}

?>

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
