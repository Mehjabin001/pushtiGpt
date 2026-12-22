<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Get Recipe</title>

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

            <a href="meal-plan.php" class="back-home">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Meal Plan
            </a>

        </div>
    </header>


    <!-- Recipe Section -->
    <section class="recipe-section">

        <div class="recipe-container">

            <!-- Page Heading -->
            <div class="page-heading">

                <div class="heading-icon">
                    <i class="fa-solid fa-kitchen-set"></i>
                </div>

                <h1>Get Recipe by Ingredients</h1>

                <p>
                    Select the ingredients you have at home and we will show
                    Bangladeshi recipes you can cook right now.
                </p>

            </div>


            <!-- Ingredient Form -->
            <div class="recipe-card">

                <form method="get">

                    <div class="form-heading">
                        <i class="fa-solid fa-basket-shopping"></i>
                        <h2>What Do You Have?</h2>
                    </div>

                    <p class="section-description">
                        Salt, oil, turmeric and basic spices are already counted as available.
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

    if(in_array($row["id"],$have))
    {
        $checked="checked";
    }

    echo "<label>";
    echo "<input type='checkbox' name='have[]' value='".$row["id"]."' ".$checked.">";
    echo $row["name"];
    echo "</label>";
}

echo "</div>";

?>

                    </div>


                    <hr>


                    <div class="form-heading">
                        <i class="fa-solid fa-heart-pulse"></i>
                        <h2>Any Food Allergy?</h2>
                    </div>

                    <p class="section-description">
                        Recipes with these ingredients will be hidden.
                    </p>

                    <div class="checkbox-section">

                        <div class="checkbox-grid">

<?php

foreach($allergy_list as $a)
{
    $checked="";

    if(in_array($a,$allergy))
    {
        $checked="checked";
    }

    echo "<label>";
    echo "<input type='checkbox' name='allergy[]' value='".$a."' ".$checked.">";
    echo ucfirst($a)." Allergy";
    echo "</label>";
}

?>

                        </div>

                    </div>


                    <button type="submit" name="search" value="1" class="recipe-submit">
                        Find Recipes
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>

                </form>

            </div>


            <!-- Results -->
            <div class="results">

<?php

if($searched)
{
    if($error!="")
    {
        echo "<p class='message'>";
        echo "<i class='fa-solid fa-circle-info'></i> ";
        echo $error;
        echo "</p>";
    }
    else
    {
        echo "<h2 class='results-title'>".$total_found." Recipes Found</h2>";
        echo "<p class='results-subtitle'>You can cook <strong>".$ready_count."</strong> of them right now.</p>";

        foreach($recipes as $r)
        {
            $percent=round($r["matched"]/$r["total"]*100);

            echo "<div class='result-box'>";

            // name, description and status
            echo "<div class='result-top'>";

            echo "<div class='result-head'>";

            // small recipe photo (shown only if the file exists)
            $photo="../images/recipe_".$r["id"]."_s.jpg";

            if(file_exists(__DIR__."/".$photo))
            {
                echo "<img src='".$photo."' alt='".$r["name"]."' class='result-photo'>";
            }

            echo "<div>";
            echo "<h3>".$r["name"]."</h3>";
            echo "<p class='result-description'>".$r["description"]."</p>";
            echo "</div>";

            echo "</div>";

            if($r["total"]==$r["matched"])
            {
                echo "<span class='status status-ready'><i class='fa-solid fa-circle-check'></i> Ready to cook</span>";
            }
            else
            {
                echo "<span class='status status-missing'>Missing ".($r["total"]-$r["matched"])."</span>";
            }

            echo "</div>";

            // meal, time, calories, cost
            echo "<div class='result-info'>";
            echo "<span><i class='fa-solid fa-utensils'></i> ".$r["meal_type"]."</span>";
            echo "<span><i class='fa-regular fa-clock'></i> ".$r["cook_time"]." min</span>";
            echo "<span><i class='fa-solid fa-fire'></i> ".$r["calories"]." kcal</span>";
            echo "<span><i class='fa-solid fa-wallet'></i> ৳".$r["cost"]."</span>";
            echo "</div>";

            // match bar
            echo "<div class='match-bar'>";
            echo "<div class='match-fill' style='width: ".$percent."%;'></div>";
            echo "</div>";

            echo "<p class='match-text'>";
            echo "You have ".$r["matched"]." of ".$r["total"]." ingredients";

            if($r["total"]!=$r["matched"])
            {
                echo "<br><span class='missing-list'>Need: ".$r["missing"]."</span>";
            }

            echo "</p>";

            echo "<a href='recipe.php?id=".$r["id"].$have_link."' class='view-btn'>";
            echo "View Recipe <i class='fa-solid fa-arrow-right'></i>";
            echo "</a>";

            echo "</div>";
        }
    }
}

?>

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
