<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PushtiGPT - Home</title>
    <link rel="icon" type="image/png" href="../images/logo.png">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <link rel="stylesheet" href="../css/style.css">


</head>

<body>

    <!-- Header and Navigation -->
    <header>
        <div class="container">
            <a href="home.php" class="logo">
    <img src="../images/logo.png" alt="PushtiGPT Logo">
    <span>PushtiGPT</span>
</a>

            <nav>
                <a href="#home" class="n">Home</a> 
                <a href="#features" class="n">Features</a> 
                <a href="#how" class="n">How It Works</a> 
                <a href="#conditions" class="n">Health Conditions</a> 
                <a href="#pricing" class="n">Pricing</a> 
<?php

// logged in: show Dashboard and Log Out, otherwise Log In and Sign Up
if(isset($_SESSION["id"]))
{
    echo "<a href='logout.php' class='login-btn'>Log Out</a> ";
    echo "<a href='dashboard.php' class='signup-btn'>Dashboard</a>";
}
else
{
    echo "<a href='login.php' class='login-btn'>Log In</a> ";
    echo "<a href='register.php' class='signup-btn'>Sign Up</a>";
}

?>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">

            <div class="hero-text">
                <p class="badge">For University and College Students</p>
                <br><br>

<?php

// welcome back message from the cookie saved at login
if(isset($_COOKIE["username"]) && !isset($_SESSION["id"]))
{
    echo "<p class='welcome-back'>Welcome back, ".htmlspecialchars($_COOKIE["username"])."!</p>";
    echo "<br>";
}

?>

                <h1>Eat healthy, stay within budget, stay safe.</h1>
                <br>

                <p>
                    PushtiGPT makes a daily meal plan from local Bangladeshi food
                    based on your age, weight, health condition and daily budget.
                </p>
                <br><br>

                <form action="meal-plan.php" class="button-form">
                    <button type="submit" class="btn-green">Get My Meal Plan &#10140;</button>
                </form>

                <form action="#features" class="button-form">
                    <button type="submit" class="btn-white">Learn More</button>
                </form>
            </div>      
        </div>
    </section>

    
<section class="problem">
    <div class="container">
        <h2>Why Students Need PushtiGPT</h2>

        <div class="problem-box box-peach">
            <div class="problem-icon">
                <i class="fa-solid fa-utensils"></i>
            </div>
            <div class="problem-text">
                <h3>Skipped Meals</h3>
                <p>Classes, tuition and late nights make students skip breakfast and dinner.</p>
            </div>
        </div>

        <div class="problem-box box-butter">
            <div class="problem-icon">
                <i class="fa-solid fa-wallet"></i>
            </div>
            <div class="problem-text">
                <h3>Tight Budget</h3>
                <p>With little money, students choose the cheapest food, not the healthy food.</p>
            </div>
        </div>

        <div class="problem-box box-lilac">
            <div class="problem-icon">
                <i class="fa-solid fa-heart-pulse"></i>
            </div>
            <div class="problem-text">
                <h3>Health Risk</h3>
                <p>Students with allergy, diabetes or gastric problem have no easy food guide.</p>
            </div>
        </div>

    </div>
</section>




<!-- Features Section -->
<section id="features" class="features">
    <div class="container">
        <h2>Our Features</h2>

        <div class="feature-grid">

            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fa-solid fa-calculator"></i>
                </div>
                <div class="feature-text">
                    <h3>Nutrition Calculator</h3>
                    <p>Find your BMI and daily calorie need from your age, height, weight and activity.</p>
                </div>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fa-solid fa-bowl-food"></i>
                </div>
                <div class="feature-text">
                    <h3>Local Meal Plan</h3>
                    <p>Daily plan with rice, dal, egg, fish, roti, shak and khichuri.</p>
                </div>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fa-solid fa-wallet"></i>
                </div>
                <div class="feature-text">
                    <h3>Budget Filter</h3>
                    <p>Set your daily budget and the meal plan will stay within it.</p>
                </div>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fa-solid fa-shield-heart"></i>
                </div>
                <div class="feature-text">
                    <h3>Food Safety Checker</h3>
                    <p>Search any food to see if it is safe for your allergy or health condition.</p>
                </div>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fa-solid fa-chart-line"></i>
                </div>
                <div class="feature-text">
                    <h3>Meal Log</h3>
                    <p>Write down what you eat and see your calorie and weight progress.</p>
                </div>
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <div class="feature-text">
                    <h3>Reminders</h3>
                    <p>Get meal time and water reminders so you never skip a meal.</p>
                </div>
            </div>

        </div>
    </div>
</section>



    <!-- How It Works Section -->
    <section id="how" class="how">
        <div class="container">
            <h2>How It Works</h2>

            <div class="step-box">
                <p class="step-number">1</p>
                <h3>Create Profile</h3>
                <p>Give your age, gender, height, weight and activity level.</p>
            </div>

            <div class="step-box">
                <p class="step-number">2</p>
                <h3>Add Health Condition</h3>
                <p>Select your allergy or condition like diabetes or gastric.</p>
            </div>

            <div class="step-box">
                <p class="step-number">3</p>
                <h3>Set Budget</h3>
                <p>Tell us how much money you can spend on food each day.</p>
            </div>

            <div class="step-box">
                <p class="step-number">4</p>
                <h3>Get Meal Plan</h3>
                <p>Receive a safe and budget friendly daily meal plan.</p>
            </div>
        </div>
    </section>

    <!-- Health Conditions Section -->
    <section id="conditions" class="conditions">
        <div class="container">
            <h2>Health Conditions We Support</h2>

            <span class="tag tag-red">Egg Allergy</span>
            <span class="tag tag-red">Milk Allergy</span>
            <span class="tag tag-red">Shrimp Allergy</span>
            <span class="tag tag-red">Peanut Allergy</span>
            <span class="tag tag-red">Beef Allergy</span>
            <span class="tag tag-green">Diabetes</span>
            <span class="tag tag-green">Gastric</span>
            <span class="tag tag-green">High Blood Pressure</span>
            <span class="tag tag-green">Anemia</span>
            <br><br>

            <p class="note">
                Note: PushtiGPT gives general guidance, not medical advice.
                If you have a serious condition, always follow your doctor's advice.
            </p>
        </div>
    </section>

    <!-- Pricing Section -->
    <section id="pricing" class="pricing">
        <div class="container">
            <h2>Simple Student Pricing</h2>

            <div class="price-box">
                <h3>Free</h3>
                <p class="price">৳0</p>
                <p class="price-time">forever</p>
                <p class="price-text">Meal Plan, Get Recipe and Reminders</p>
            </div>

            <div class="price-box">
                <h3>Monthly</h3>
                <p class="price">৳99</p>
                <p class="price-time">for 1 month</p>
                <p class="price-text">Free features plus Food Safety Checker and Meal Log</p>
            </div>

            <div class="price-box price-popular">
                <p class="price-tag">Most Popular</p>
                <h3>6 Months</h3>
                <p class="price">৳499</p>
                <p class="price-time">৳83 per month</p>
                <p class="price-text">Free features plus Food Safety Checker and Meal Log</p>
            </div>

            <div class="price-box">
                <h3>Yearly</h3>
                <p class="price">৳899</p>
                <p class="price-time">৳75 per month</p>
                <p class="price-text">Free features plus Food Safety Checker and Meal Log</p>
            </div>

            <br><br>

            <p class="note">
                Pay with bKash, Nagad or Rocket after you log in. Your plan starts when admin approves the payment.
            </p>
        </div>
    </section>

    <!-- Call To Action Section -->
    <section class="cta">
        <div class="container">
            <h2 class="cta-title">Away from home? Start eating right today.</h2>
            <p>Free for students. Your first meal plan takes less than 2 minutes.</p>
            <br><br>

<?php

if(isset($_SESSION["id"]))
{
    echo "<form action='dashboard.php' class='button-form'>";
    echo "<button type='submit' class='btn-dark'>Go to Dashboard</button>";
    echo "</form>";
}
else
{
    echo "<form action='register.php' class='button-form'>";
    echo "<button type='submit' class='btn-dark'>Create Free Account</button>";
    echo "</form>";
}

?>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p class="footer-logo">PushtiGPT</p>
            <p>Healthy and budget friendly meal plan for university students in Bangladesh.</p>
            <br>

            <p class="footer-links">
                <a href="#features">Features</a> |
                <a href="#how">How It Works</a> |
                <a href="#pricing">Pricing</a> |
<?php

if(isset($_SESSION["id"]))
{
    echo "<a href='dashboard.php'>Dashboard</a> | ";
    echo "<a href='logout.php'>Log Out</a>";
}
else
{
    echo "<a href='login.php'>Log In</a> | ";
    echo "<a href='register.php'>Sign Up</a>";
}

?>
            </p>

            <hr>

            <p>Copyright &copy; <?php echo date("Y"); ?> PushtiGPT | Web Technologies Project, AIUB</p>
        </div>
    </footer>

</body>
</html>