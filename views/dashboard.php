<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Dashboard</title>

    <link rel="icon" type="image/png" href="../images/logo.png">
    <link rel="stylesheet" href="../css/recipe.css">
    <link rel="stylesheet" href="../css/dashboard.css">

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

            <div class="user-menu">
                <span>
                    <i class="fa-solid fa-circle-user"></i>
                    Logged in as <strong><?php echo $_SESSION["fullname"]; ?></strong>
                </span>

                <a href="logout.php" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
            </div>

        </div>
    </header>


    <section class="recipe-section">

        <div class="dashboard-container">

            <!-- Welcome -->
            <div class="welcome-box">

                <div>
                    <h1>Hello, <?php echo $_SESSION["fullname"]; ?>!</h1>
                    <p>What would you like to do today?</p>
                </div>

<?php

if($_SESSION["role"]=="admin")
{
    echo "<span class='role-badge'><i class='fa-solid fa-user-shield'></i> Admin</span>";
}
else
{
    echo "<span class='role-badge'><i class='fa-solid fa-user'></i> Student</span>";
}

?>

            </div>


<?php

if($warning!="")
{
    echo "<p class='message'><span style='color:red;'><i class='fa-solid fa-triangle-exclamation'></i> ".$warning."</span></p>";
}

?>

            <!-- Small Info Boxes -->
            <div class="stat-row">

                <div class="stat-box">
                    <i class="fa-solid fa-bowl-food"></i>
                    <strong><?php echo $total_recipes; ?></strong>
                    <span>Recipes</span>
                </div>

                <div class="stat-box">
                    <i class="fa-solid fa-carrot"></i>
                    <strong><?php echo $total_ingredients; ?></strong>
                    <span>Ingredients</span>
                </div>

                <div class="stat-box">
                    <i class="fa-solid fa-envelope"></i>
                    <strong class="small-text"><?php echo $_SESSION["email"]; ?></strong>
                    <span>Your Email</span>
                </div>

                <a href="plans.php" class="stat-box">
                    <i class="fa-solid fa-crown"></i>
                    <strong class="small-text"><?php echo $plan_name; ?></strong>
<?php

if($end_date!="")
{
    echo "<span>Until ".date("d M Y",strtotime($end_date))."</span>";
}
else if($plan_name=="Admin")
{
    echo "<span>All features open</span>";
}
else
{
    echo "<span>Upgrade Plan</span>";
}

?>
                </a>

            </div>


            <!-- Menu Cards -->
            <h2 class="menu-title">Dashboard</h2>

            <div class="menu-grid">

                <a href="meal-plan.php" class="menu-card">
                    <div class="menu-icon">
                        <i class="fa-solid fa-utensils"></i>
                    </div>
                    <h3>Get My Meal Plan</h3>
                    <p>Daily meal plan by your age, weight, health and budget.</p>
                </a>

                <a href="recipes.php" class="menu-card">
                    <div class="menu-icon">
                        <i class="fa-solid fa-kitchen-set"></i>
                    </div>
                    <h3>Get Recipe</h3>
                    <p>Find recipes from the ingredients you have at home.</p>
                </a>

                <a href="food_check.php" class="menu-card">
                    <?php echo $lock_tag; ?>
                    <div class="menu-icon">
                        <i class="fa-solid fa-shield-heart"></i>
                    </div>
                    <h3>Food Safety Checker</h3>
                    <p>Check if a food is safe for your allergy or health condition.</p>
                </a>

                <a href="meal_log.php" class="menu-card">
                    <?php echo $lock_tag; ?>
                    <div class="menu-icon">
                        <i class="fa-solid fa-chart-line"></i>
                    </div>
                    <h3>Meal Log</h3>
                    <p>Write down what you eat and see your daily calories.</p>
                </a>

                <a href="plans.php" class="menu-card">
                    <div class="menu-icon">
                        <i class="fa-solid fa-crown"></i>
                    </div>
                    <h3>My Plan</h3>
                    <p>Monthly, 6 Months and Yearly Premium plans.</p>
                </a>

<?php

// admin can also see the admin panel
if($_SESSION["role"]=="admin")
{
    echo "<a href='admin.php' class='menu-card'>";
    echo "<div class='menu-icon'><i class='fa-solid fa-user-shield'></i></div>";
    echo "<h3>Admin Panel</h3>";
    echo "<p>Add, edit and delete recipes.</p>";
    echo "</a>";

    echo "<a href='admin_subscriptions.php' class='menu-card'>";

    if($total_pending>0)
    {
        echo "<span class='premium-tag'>".$total_pending." waiting</span>";
    }

    echo "<div class='menu-icon'><i class='fa-solid fa-money-check'></i></div>";
    echo "<h3>Subscriptions</h3>";
    echo "<p>Approve or reject student payments.</p>";
    echo "</a>";
}

?>

                <a href="logout.php" class="menu-card">
                    <div class="menu-icon menu-icon-red">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </div>
                    <h3>Logout</h3>
                    <p>Sign out of your account safely.</p>
                </a>

            </div>


            <!-- Reminders (script.js) -->
            <h2 class="menu-title reminder-title">Reminders</h2>

            <p id="reminderMessage" class="reminder-message">
                Keep this page open to get your reminders.
            </p>

            <div class="reminder-grid">

                <!-- Water Reminder -->
                <div class="reminder-card">

                    <div class="reminder-head">
                        <div class="menu-icon">
                            <i class="fa-solid fa-glass-water"></i>
                        </div>
                        <h3>Water Reminder</h3>
                    </div>

                    <div id="waterGlasses" class="water-glasses"></div>

                    <p id="waterText" class="reminder-text"></p>

                    <button onclick="addGlass()" class="small-btn small-btn-green">
                        <i class="fa-solid fa-plus"></i> I drank a glass
                    </button>

                    <hr>

                    <label for="waterInterval" class="reminder-label">Remind me every</label>

                    <select id="waterInterval" class="reminder-select">
                        <option value="30">30 minutes</option>
                        <option value="60" selected>60 minutes</option>
                        <option value="90">90 minutes</option>
                    </select>

                    <div class="reminder-buttons">
                        <button onclick="startWater()" class="small-btn small-btn-green">Start</button>
                        <button onclick="stopWater()" class="small-btn">Stop</button>
                    </div>

                    <p id="waterStatus" class="status-off"></p>

                </div>


                <!-- Meal Reminder -->
                <div class="reminder-card">

                    <div class="reminder-head">
                        <div class="menu-icon">
                            <i class="fa-solid fa-bell"></i>
                        </div>
                        <h3>Meal Reminder</h3>
                    </div>

                    <div id="mealTimes"></div>

                    <div class="reminder-buttons">
                        <button onclick="startMeals()" class="small-btn small-btn-green">Start</button>
                        <button onclick="stopMeals()" class="small-btn">Stop</button>
                    </div>

                    <p id="mealStatus" class="status-off"></p>

                </div>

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

    <script src="../js/script.js"></script>

</body>
</html>
