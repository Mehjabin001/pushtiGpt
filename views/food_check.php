<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Food Safety Checker</title>

    <link rel="icon" type="image/png" href="../images/logo.png">
    <link rel="stylesheet" href="../css/recipe.css">
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/premium.css">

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

            <a href="dashboard.php" class="back-home">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Dashboard
            </a>

        </div>
    </header>


    <section class="recipe-section">

        <div class="recipe-container">

            <!-- Page Heading -->
            <div class="page-heading">

                <div class="heading-icon">
                    <i class="fa-solid fa-shield-heart"></i>
                </div>

                <h1>Food Safety Checker</h1>
                <p>Type a food name and select your allergy or health condition. Leave the name empty to check all foods.</p>

            </div>

            <div class="recipe-card">

<?php

if($error!="" && !$checked)
{
    echo "<p class='form-error'><span style='color:red;'><i class='fa-solid fa-circle-exclamation'></i> ".$error."</span></p>";
}

?>

                <form action="food_check.php#result" method="post">

                    <div class="form-group">
                        <label for="food">Food Name</label>
                        <input type="text" id="food" name="food" placeholder="e.g. Dim Bhuna, Payesh, Dal"
                        value="<?php echo htmlspecialchars($food); ?>">
                    </div>

                    <div class="checkbox-section">

                        <h3>Food Allergies</h3>

                        <div class="checkbox-grid">

<?php

foreach($allergy_list as $key=>$label)
{
    $check="";

    if(in_array($key,$conditions))
    {
        $check="checked";
    }

    echo "<label>";
    echo "<input type='checkbox' name='conditions[]' value='".$key."' ".$check.">";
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
    $check="";

    if(in_array($key,$conditions))
    {
        $check="checked";
    }

    echo "<label>";
    echo "<input type='checkbox' name='conditions[]' value='".$key."' ".$check.">";
    echo $label;
    echo "</label>";
}

?>

                        </div>

                    </div>

                    <button type="submit" class="recipe-submit">
                        <i class="fa-solid fa-magnifying-glass"></i>
                        Check Food
                    </button>

                </form>

            </div>


<?php

if($checked)
{
    echo "<div id='result' class='results'>";

    if($error!="")
    {
        echo "<p class='message'><i class='fa-solid fa-circle-info'></i> ".$error."</p>";
    }
    else
    {
        echo "<h2 class='results-title'>".count($foods)." Food Checked</h2>";
        echo "<p class='results-subtitle'><strong>".$safe_count."</strong> safe and <strong>".$unsafe_count."</strong> not safe for you</p>";
    }

    foreach($foods as $row)
    {
        echo "<div class='result-box'>";

        echo "<div class='result-top'>";
        echo "<div class='result-head'>";

        // small recipe photo (shown only if the file exists)
        $photo="../images/recipe_".$row["id"]."_s.jpg";

        if(file_exists(__DIR__."/".$photo))
        {
            echo "<img src='".$photo."' alt='".$row["name"]."' class='result-photo'>";
        }

        echo "<div>";
        echo "<h3>".$row["name"]."</h3>";
        echo "<p class='result-description'>".$row["description"]."</p>";
        echo "</div>";

        echo "</div>";

        if(count($row["reasons"])==0)
        {
            echo "<span class='status status-ready'><i class='fa-solid fa-circle-check'></i> Safe</span>";
        }
        else
        {
            echo "<span class='status status-unsafe'><i class='fa-solid fa-ban'></i> Not Safe</span>";
        }

        echo "</div>";

        echo "<div class='result-info'>";
        echo "<span><i class='fa-solid fa-utensils'></i> ".$row["meal_type"]."</span>";
        echo "<span><i class='fa-solid fa-fire'></i> ".$row["calories"]." kcal</span>";
        echo "<span><i class='fa-solid fa-wallet'></i> ৳".$row["cost"]."</span>";
        echo "</div>";

        if(count($row["reasons"])==0)
        {
            echo "<p class='safe-text'><i class='fa-solid fa-check'></i> No problem found for your selected conditions.</p>";
        }
        else
        {
            echo "<ul class='reason-list'>";

            foreach($row["reasons"] as $r)
            {
                echo "<li><i class='fa-solid fa-triangle-exclamation'></i> ".$r."</li>";
            }

            echo "</ul>";

            // safer foods found by the controller
            $options="";

            foreach($row["options"] as $o)
            {
                if($options!="")
                {
                    $options=$options.", ";
                }

                $options=$options."<a href='recipe.php?id=".$o["id"].$cond_link."'>".$o["name"]."</a>";
            }

            if($options!="")
            {
                echo "<p class='try-text'><strong>Try instead:</strong> ".$options."</p>";
            }
        }

        echo "<a href='recipe.php?id=".$row["id"].$cond_link."' class='view-btn'>View Recipe <i class='fa-solid fa-arrow-right'></i></a>";

        echo "</div>";
    }

    echo "<p class='pay-note'>PushtiGPT gives general guidance, not medical advice. Always follow your doctor's advice.</p>";

    echo "</div>";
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
