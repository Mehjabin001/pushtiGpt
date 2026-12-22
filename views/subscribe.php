<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Subscribe</title>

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

            <a href="plans.php" class="back-home">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Plans
            </a>

        </div>
    </header>


    <section class="recipe-section">

        <div class="recipe-container">

            <!-- Page Heading -->
            <div class="page-heading">

                <div class="heading-icon">
                    <i class="fa-solid fa-wallet"></i>
                </div>

                <h1>Pay for <?php echo $selected["name"]; ?> Plan</h1>
                <p>Send money, then enter your phone number and Transaction ID.</p>

            </div>

            <div class="recipe-card">

                <!-- Order Summary -->
                <div class="pay-summary">

                    <div>
                        <span>Plan</span>
                        <strong><?php echo $selected["name"]; ?></strong>
                    </div>

                    <div>
                        <span>Duration</span>
                        <strong><?php echo $selected["months"]; ?> month<?php if($selected["months"]>1) echo "s"; ?></strong>
                    </div>

                    <div>
                        <span>Amount</span>
                        <strong>৳<?php echo $selected["price"]; ?></strong>
                    </div>

                </div>

                <!-- How to pay -->
                <div class="pay-steps">

                    <h3><i class="fa-solid fa-circle-info"></i> How to pay</h3>

                    <ol>
                        <li>Open your bKash, Nagad or Rocket app.</li>
                        <li>Choose <strong>Send Money</strong> to <strong>01700-000000</strong> (PushtiGPT demo number).</li>
                        <li>Send exactly <strong>৳<?php echo $selected["price"]; ?></strong>.</li>
                        <li>Copy the <strong>Transaction ID</strong> from the message and enter it below.</li>
                    </ol>

                </div>

<?php

if($error!="")
{
    echo "<p class='form-error'><span style='color:red;'><i class='fa-solid fa-circle-exclamation'></i> ".$error."</span></p>";
}

?>

                <form action="subscribe.php" method="post">

                    <input type="hidden" name="plan" value="<?php echo $plan; ?>">

                    <div class="form-group">
                        <label for="method">Payment Method</label>

                        <select id="method" name="method">
                            <option value="">Select method</option>

<?php

foreach($method_list as $m)
{
    $sel="";

    if($method==$m)
    {
        $sel="selected";
    }

    echo "<option value='".$m."' ".$sel.">".$m."</option>";
}

?>

                        </select>
                    </div>

                    <div class="form-row">

                        <div class="form-group">
                            <label for="phone">Your Phone Number</label>
                            <input type="text" id="phone" name="phone" placeholder="01XXXXXXXXX"
                            value="<?php echo htmlspecialchars($phone); ?>">
                        </div>

                        <div class="form-group">
                            <label for="trx_id">Transaction ID</label>
                            <input type="text" id="trx_id" name="trx_id" placeholder="e.g. 9BX7KQ2M1A"
                            value="<?php echo htmlspecialchars($trx_id); ?>">
                        </div>

                    </div>

                    <button type="submit" class="recipe-submit">
                        <i class="fa-solid fa-paper-plane"></i>
                        Submit Payment
                    </button>

                </form>

                <p class="pay-note">
                    Admin will check your payment and turn on your plan. This is a student project, so no real money is taken.
                </p>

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
