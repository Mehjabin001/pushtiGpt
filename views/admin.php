<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Admin Panel</title>

    <link rel="icon" type="image/png" href="../images/logo.png">
    <link rel="stylesheet" href="../css/recipe.css">
    <link rel="stylesheet" href="../css/admin.css">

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
                    <h1>Admin Panel</h1>
                    <p>Manage all recipes. Total: <strong><?php echo $total; ?></strong> recipes</p>
                </div>

                <a href="recipe_form.php" class="add-btn">
                    <i class="fa-solid fa-plus"></i>
                    Add New Recipe
                </a>

            </div>

<?php

if($message!="")
{
    echo "<p class='success-message'>";
    echo "<i class='fa-solid fa-circle-check'></i> ";
    echo $message;
    echo "</p>";
}

?>

            <!-- Recipe Table -->
            <div class="table-card">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Recipe Name</th>
                            <th>Meal</th>
                            <th>Time</th>
                            <th>Calories</th>
                            <th>Cost</th>
                            <th>Ingredients</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

<?php

if($total==0)
{
    echo "<tr><td colspan='8' class='empty-row'>No recipes yet. Click \"Add New Recipe\".</td></tr>";
}

while($row=mysqli_fetch_assoc($result))
{
    echo "<tr>";

    echo "<td>".$row["id"]."</td>";
    echo "<td class='name-cell'><a href='recipe.php?id=".$row["id"]."'>".$row["name"]."</a></td>";
    echo "<td>".$row["meal_type"]."</td>";
    echo "<td>".$row["cook_time"]." min</td>";
    echo "<td>".$row["calories"]." kcal</td>";
    echo "<td>৳".$row["cost"]."</td>";
    echo "<td>".$row["total_ingredients"]."</td>";

    echo "<td class='action-cell'>";

    // edit button
    echo "<a href='recipe_form.php?id=".$row["id"]."' class='edit-btn'>";
    echo "<i class='fa-solid fa-pen'></i> Edit";
    echo "</a>";

    // delete button
    echo "<form action='delete_recipe.php' method='post' class='delete-form' onsubmit=\"return confirm('Delete this recipe?');\">";
    echo "<input type='hidden' name='id' value='".$row["id"]."'>";
    echo "<button type='submit' class='delete-btn'><i class='fa-solid fa-trash'></i> Delete</button>";
    echo "</form>";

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
