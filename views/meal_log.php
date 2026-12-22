<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Meal Log</title>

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

        <div class="admin-container">

            <!-- Page Heading -->
            <div class="page-heading">

                <div class="heading-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>

                <h1>Meal Log</h1>
                <p>Write down what you eat and see your daily calories and cost.</p>

            </div>

<?php

if($message!="")
{
    echo "<p class='success-message'><i class='fa-solid fa-circle-check'></i> ".$message."</p>";
}

?>

            <div class="log-layout">

                <!-- Add Food Form -->
                <div class="recipe-card">

                    <div class="form-heading">
                        <i class="fa-solid fa-plus"></i>
                        <h2>Add Food</h2>
                    </div>

<?php

if($error!="")
{
    echo "<p class='form-error'><span style='color:red;'><i class='fa-solid fa-circle-exclamation'></i> ".$error."</span></p>";
}

?>

                    <form action="meal_log.php" method="post">

                        <div class="form-group">
                            <label for="log_date">Date</label>
                            <input type="date" id="log_date" name="log_date" max="<?php echo $today; ?>"
                            value="<?php echo $log_date; ?>">
                        </div>

                        <div class="form-group">
                            <label for="recipe_id">Food</label>

                            <select id="recipe_id" name="recipe_id">
                                <option value="">Select food</option>

<?php

while($row=mysqli_fetch_assoc($recipe_result))
{
    $sel="";

    if($recipe_id==$row["id"])
    {
        $sel="selected";
    }

    echo "<option value='".$row["id"]."' ".$sel.">".$row["name"]." (".$row["calories"]." kcal)</option>";
}

?>

                            </select>
                        </div>

                        <div class="form-row">

                            <div class="form-group">
                                <label for="meal_type">Meal Time</label>

                                <select id="meal_type" name="meal_type">
                                    <option value="">Select</option>

<?php

foreach($meal_list as $m)
{
    $sel="";

    if($meal_type==$m)
    {
        $sel="selected";
    }

    echo "<option value='".$m."' ".$sel.">".$m."</option>";
}

?>

                                </select>
                            </div>

                            <div class="form-group">
                                <label for="servings">Servings</label>
                                <input type="number" id="servings" name="servings" min="1" max="5"
                                value="<?php echo htmlspecialchars($servings); ?>">
                            </div>

                        </div>

                        <button type="submit" class="recipe-submit">
                            <i class="fa-solid fa-plus"></i>
                            Add to Log
                        </button>

                    </form>

                </div>


                <!-- Day Log -->
                <div class="recipe-card">

                    <div class="log-top">

                        <div class="form-heading">
                            <i class="fa-solid fa-calendar-day"></i>
                            <h2><?php echo date("d M Y",strtotime($log_date)); ?></h2>
                        </div>

                        <form action="meal_log.php" method="get" class="date-form">
                            <input type="date" name="date" max="<?php echo $today; ?>" value="<?php echo $log_date; ?>">
                            <button type="submit" class="small-btn-green">Show</button>
                        </form>

                    </div>

                    <div class="pay-summary">

                        <div>
                            <span>Foods</span>
                            <strong><?php echo $total_logs; ?></strong>
                        </div>

                        <div>
                            <span>Calories</span>
                            <strong><?php echo $total_kcal; ?> kcal</strong>
                        </div>

                        <div>
                            <span>Cost</span>
                            <strong>৳<?php echo $total_cost; ?></strong>
                        </div>

                    </div>

<?php

if($total_logs==0)
{
    echo "<p class='plan-date'>Nothing logged on this day yet.</p>";
}

foreach($logs as $row)
{
    echo "<div class='log-item'>";

    echo "<div>";
    echo "<span class='log-meal'>".$row["meal_type"]."</span>";
    echo "<strong>".$row["name"]."</strong>";

    if($row["servings"]>1)
    {
        echo " x".$row["servings"];
    }

    echo "<p>".($row["calories"]*$row["servings"])." kcal | ৳".($row["cost"]*$row["servings"])."</p>";
    echo "</div>";

    echo "<form action='delete_log.php' method='post' onsubmit=\"return confirm('Remove this food?');\">";
    echo "<input type='hidden' name='id' value='".$row["id"]."'>";
    echo "<input type='hidden' name='date' value='".$log_date."'>";
    echo "<button type='submit' class='delete-btn'><i class='fa-solid fa-trash'></i> Remove</button>";
    echo "</form>";

    echo "</div>";
}

?>

                </div>

            </div>


            <!-- Last 7 Days -->
            <h2 class="history-title">Last 7 Days</h2>

            <div class="recipe-card">

<?php

if(count($week)==0)
{
    echo "<p class='plan-date'>No food logged in the last 7 days.</p>";
}

foreach($week as $row)
{
    $width=round(($row["kcal"]/$max_kcal)*100);

    echo "<div class='week-row'>";
    echo "<a href='meal_log.php?date=".$row["log_date"]."' class='week-date'>".date("D, d M",strtotime($row["log_date"]))."</a>";
    echo "<div class='match-bar week-bar'><div class='match-fill' style='width:".$width."%;'></div></div>";
    echo "<span class='week-kcal'>".$row["kcal"]." kcal | ৳".$row["cost"]."</span>";
    echo "</div>";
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
