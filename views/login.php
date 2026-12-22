<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Log In</title>

    <link rel="icon" type="image/png" href="../images/logo.png">
    <link rel="stylesheet" href="../css/login.css">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

</head>

<body>

    <!-- Header -->
    <header>
        <div class="container">
            <a href="home.php" class="logo">
                <img src="../images/logo.png" alt="PushtiGPT Logo">
                <span>PushtiGPT</span>
            </a>

            <a href="home.php" class="back-home">
                <i class="fa-solid fa-arrow-left"></i> Back to Home
            </a>
        </div>
    </header>


    <!-- Login Section -->
    <section class="login-section">

        <div class="login-container">

            <!-- Welcome Text -->
            <div class="login-heading">
                <div class="welcome-icon">
                    <i class="fa-solid fa-leaf"></i>
                </div>

                <h1>Welcome Back!</h1>

                <p>Log in to continue your healthy eating journey.</p>
            </div>


            <!-- Login Form -->
            <div class="login-card">

                <h2>Log In to Your Account</h2>

                <p class="form-description">
                    Enter your details to access your account.
                </p>

<?php

if($success!="")
{
    echo "<p class='form-success'><i class='fa-solid fa-circle-check'></i> ".$success."</p>";
}

if($error!="")
{
    echo "<p class='form-error'><span style='color:red;'><i class='fa-solid fa-circle-exclamation'></i> ".$error."</span></p>";
}

?>

                <form method="post">

                    <!-- Email -->
                    <div class="form-group">
                        <label for="email">Email Address</label>

                        <div class="input-box">
                            <i class="fa-solid fa-envelope"></i>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Enter your email address"
                                value="<?php echo htmlspecialchars($email); ?>">
                        </div>
                    </div>


                    <!-- Password -->
                    <div class="form-group">
                        <label for="password">Password</label>

                        <div class="input-box">
                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Enter your password">
                        </div>
                    </div>


                    <!-- Remember Me and Forgot Password -->
                    <div class="form-options">

                        <label class="remember-me">
                            <input type="checkbox" name="remember" <?php echo $remember_checked; ?>>
                            Remember me
                        </label>

                        <a href="#" class="forgot-password">
                            Forgot Password?
                        </a>

                    </div>


                    <!-- Login Button -->
                    <button type="submit" class="login-submit">
                        Log In <i class="fa-solid fa-arrow-right"></i>
                    </button>

                </form>


                <!-- Register Link -->
                <div class="register-link">
                    Don't have an account?
                    <a href="register.php">Sign Up</a>
                </div>

            </div>

            <p class="login-note">
                <i class="fa-solid fa-shield-halved"></i>
                Your health journey starts with a healthier choice.
            </p>

        </div>

    </section>


    <!-- Footer -->
    <footer>
        <p>Copyright &copy; <?php echo date("Y"); ?> PushtiGPT | Web Technologies Project, AIUB</p>
    </footer>

</body>
</html>
