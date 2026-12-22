<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Plans</title>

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
                    <i class="fa-solid fa-crown"></i>
                </div>

                <h1>Choose Your Plan</h1>
                <p>Meal Plan and Get Recipe are free. Premium unlocks Food Safety Checker and Meal Log.</p>

            </div>

<?php

if($warning!="")
{
    echo "<p class='form-error'><span style='color:red;'><i class='fa-solid fa-lock'></i> ".$warning."</span></p>";
}

if($message!="")
{
    echo "<p class='success-message'><i class='fa-solid fa-circle-check'></i> ".$message."</p>";
}

?>

            <!-- Current Plan -->
            <div class="current-plan">

<?php

if($plan_name=="Admin")
{
    echo "<p><i class='fa-solid fa-user-shield'></i> You are <strong>Admin</strong>. All features are open for you.</p>";
}
else if($is_premium)
{
    echo "<p><i class='fa-solid fa-crown'></i> Your plan: <strong>".$plan_name." Premium</strong></p>";
    echo "<p class='plan-date'>Active until ".date("d M Y",strtotime($end_date))."</p>";
}
else
{
    echo "<p><i class='fa-solid fa-user'></i> Your plan: <strong>Free</strong></p>";
    echo "<p class='plan-date'>Upgrade to use Food Safety Checker and Meal Log.</p>";
}

if($has_pending)
{
    echo "<p class='plan-pending'><i class='fa-solid fa-clock'></i> You have a payment waiting for admin approval.</p>";
}

?>

            </div>


            <!-- Plan Cards -->
            <div class="plan-grid">

                <div class="plan-box">
                    <h3>Free</h3>
                    <p class="plan-price">৳0</p>
                    <p class="plan-time">forever</p>

                    <ul class="plan-list">
                        <li><i class="fa-solid fa-check"></i> Daily Meal Plan</li>
                        <li><i class="fa-solid fa-check"></i> Get Recipe</li>
                        <li><i class="fa-solid fa-check"></i> Water and Meal Reminder</li>
                        <li class="plan-no"><i class="fa-solid fa-xmark"></i> Food Safety Checker</li>
                        <li class="plan-no"><i class="fa-solid fa-xmark"></i> Meal Log</li>
                    </ul>

                    <span class="plan-btn plan-btn-off">Included</span>
                </div>

<?php

foreach($plan_list as $key=>$plan)
{
    // price for one month
    $per_month=round($plan["price"]/$plan["months"]);

    $box_class="plan-box";

    if($key=="6months")
    {
        $box_class="plan-box plan-popular";
    }

    echo "<div class='".$box_class."'>";

    if($key=="6months")
    {
        echo "<span class='popular-tag'>Most Popular</span>";
    }

    echo "<h3>".$plan["name"]."</h3>";
    echo "<p class='plan-price'>৳".$plan["price"]."</p>";

    if($plan["months"]==1)
    {
        echo "<p class='plan-time'>for 1 month</p>";
    }
    else
    {
        echo "<p class='plan-time'>for ".$plan["months"]." months (৳".$per_month."/month)</p>";
    }

    echo "<ul class='plan-list'>";
    echo "<li><i class='fa-solid fa-check'></i> Everything in Free</li>";
    echo "<li><i class='fa-solid fa-check'></i> Food Safety Checker</li>";
    echo "<li><i class='fa-solid fa-check'></i> Meal Log</li>";
    echo "<li><i class='fa-solid fa-check'></i> 7 day calorie history</li>";
    echo "</ul>";

    if($has_pending)
    {
        echo "<span class='plan-btn plan-btn-off'>Waiting for approval</span>";
    }
    else if($plan_name=="Admin")
    {
        echo "<span class='plan-btn plan-btn-off'>Not needed</span>";
    }
    else
    {
        echo "<a href='subscribe.php?plan=".$key."' class='plan-btn'>Choose ".$plan["name"]."</a>";
    }

    echo "</div>";
}

?>

            </div>


            <!-- Payment History -->
            <h2 class="history-title">My Payments</h2>

            <div class="table-card">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Plan</th>
                            <th>Price</th>
                            <th>Method</th>
                            <th>Transaction ID</th>
                            <th>Status</th>
                            <th>Valid Till</th>
                        </tr>
                    </thead>

                    <tbody>

<?php

if($total_history==0)
{
    echo "<tr><td colspan='7' class='empty-row'>No payments yet.</td></tr>";
}

while($row=mysqli_fetch_assoc($history))
{
    echo "<tr>";

    echo "<td>".date("d M Y",strtotime($row["created_at"]))."</td>";
    echo "<td>".$plan_list[$row["plan"]]["name"]."</td>";
    echo "<td>৳".$row["price"]."</td>";
    echo "<td>".$row["method"]."</td>";
    echo "<td>".$row["trx_id"]."</td>";
    echo "<td><span class='sub-status sub-".$row["status"]."'>".ucfirst($row["status"])."</span></td>";

    if($row["end_date"]!="")
    {
        echo "<td>".date("d M Y",strtotime($row["end_date"]))."</td>";
    }
    else
    {
        echo "<td>-</td>";
    }

    echo "</tr>";
}

?>

                    </tbody>

                </table>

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
