<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Subscriptions</title>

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
            <div class="admin-top">

                <div>
                    <h1>Subscription Requests</h1>
                    <p>Check the Transaction ID, then approve or reject. Total: <strong><?php echo $total; ?></strong></p>
                </div>

            </div>

<?php

if($message!="")
{
    echo "<p class='success-message'><i class='fa-solid fa-circle-check'></i> ".$message."</p>";
}

?>

            <!-- Small Info Boxes -->
            <div class="sub-stats">

                <div class="sub-stat">
                    <span>Waiting</span>
                    <strong><?php echo $total_pending; ?></strong>
                </div>

                <div class="sub-stat">
                    <span>Active Members</span>
                    <strong><?php echo $total_active; ?></strong>
                </div>

                <div class="sub-stat">
                    <span>Total Income</span>
                    <strong>৳<?php echo $total_income; ?></strong>
                </div>

            </div>

            <!-- Request Table -->
            <div class="table-card">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Plan</th>
                            <th>Price</th>
                            <th>Payment</th>
                            <th>Transaction ID</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

<?php

if($total==0)
{
    echo "<tr><td colspan='7' class='empty-row'>No subscription requests yet.</td></tr>";
}

while($row=mysqli_fetch_assoc($result))
{
    echo "<tr>";

    echo "<td class='name-cell'><strong>".htmlspecialchars($row["fullname"])."</strong><br><span class='small-email'>".htmlspecialchars($row["email"])."</span></td>";
    echo "<td>".$plan_list[$row["plan"]]["name"]."</td>";
    echo "<td>৳".$row["price"]."</td>";
    echo "<td>".$row["method"]."<br><span class='small-email'>".$row["phone"]."</span></td>";
    echo "<td>".$row["trx_id"]."</td>";

    echo "<td><span class='sub-status sub-".$row["status"]."'>".ucfirst($row["status"])."</span>";

    if($row["status"]=="active")
    {
        echo "<br><span class='small-email'>till ".date("d M Y",strtotime($row["end_date"]))."</span>";
    }

    echo "</td>";

    echo "<td class='action-cell'>";

    if($row["status"]=="pending")
    {
        // approve button
        echo "<form action='update_subscription.php' method='post' class='delete-form'>";
        echo "<input type='hidden' name='id' value='".$row["id"]."'>";
        echo "<input type='hidden' name='action' value='approve'>";
        echo "<button type='submit' class='edit-btn approve-btn'><i class='fa-solid fa-check'></i> Approve</button>";
        echo "</form>";

        // reject button
        echo "<form action='update_subscription.php' method='post' class='delete-form' onsubmit=\"return confirm('Reject this payment?');\">";
        echo "<input type='hidden' name='id' value='".$row["id"]."'>";
        echo "<input type='hidden' name='action' value='reject'>";
        echo "<button type='submit' class='delete-btn'><i class='fa-solid fa-xmark'></i> Reject</button>";
        echo "</form>";
    }
    else
    {
        echo "-";
    }

    echo "</td>";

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
