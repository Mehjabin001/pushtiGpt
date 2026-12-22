<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Sign Up</title>

    <link rel="icon" type="image/png" href="../images/logo.png">
    <link rel="stylesheet" href="../css/register.css">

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


    <!-- Registration Section -->
    <section class="register-section">

        <div class="register-container">

            <!-- Welcome Heading -->
            <div class="register-heading">

                <div class="welcome-icon">
                    <i class="fa-solid fa-leaf"></i>
                </div>

                <h1>Join PushtiGPT!</h1>

                <p>Create your account and start eating healthier.</p>

            </div>


            <!-- Registration Card -->
            <div class="register-card">

                <h2>Create Your Account</h2>

                <p class="form-description">
                    Fill in your details to get started.
                </p>

<?php

if($error!="")
{
    echo "<p class='form-error'><span style='color:red;'><i class='fa-solid fa-circle-exclamation'></i> ".$error."</span></p>";
}

?>

                <form method="post">

                    <!-- Full Name -->
                    <div class="form-group">

                        <label for="fullname">Full Name</label>

                        <div class="input-box">
                            <i class="fa-solid fa-user"></i>

                            <input
                                type="text"
                                id="fullname"
                                name="fullname"
                                placeholder="Enter your full name"
                                value="<?php echo $fullname; ?>">
                        </div>

                    </div>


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
                                value="<?php echo $email; ?>">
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
                                placeholder="Create a password (at least 6 characters)">
                        </div>

                    </div>


                    <!-- Confirm Password -->
                    <div class="form-group">

                        <label for="confirm-password">Confirm Password</label>

                        <div class="input-box">
                            <i class="fa-solid fa-lock"></i>

                            <input
                                type="password"
                                id="confirm-password"
                                name="confirm_password"
                                placeholder="Confirm your password">
                        </div>

                    </div>


                    <!-- Terms and Conditions -->
                    <div class="terms">

                        <label>
                            <input type="checkbox" name="terms">

                            <span>
                                I agree to the
                                <a href="#">Terms and Conditions</a>
                            </span>
                        </label>

                    </div>


                    <!-- Create Account Button -->
                    <button type="submit" class="register-submit">
                        Create Account
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>

                </form>


                <!-- Login Link -->
                <div class="login-link">

                    Already have an account?
                    <a href="login.php">Log In</a>

                </div>

            </div>


            <!-- Bottom Note -->
            <p class="register-note">
                <i class="fa-solid fa-shield-halved"></i>
                Start building healthier eating habits with PushtiGPT.
            </p>

        </div>

    </section>


    <!-- Footer -->
    <footer>
        <p>Copyright &copy; <?php echo date("Y"); ?> PushtiGPT | Web Technologies Project, AIUB</p>
    </footer>

</body>
</html>
