<?php

// =========================================
// PushtiGPT: DATABASE SETUP (no .sql file needed)
// Open in browser: localhost/Food_app/setup.php
// It creates the database, tables and starting data.
// It never deletes anything, so it is safe to open again.
// =========================================

$conn = mysqli_connect("localhost","root","");

if(!$conn)
{
    die("Connection Failed. Start MySQL in XAMPP first.");
}

$done=array();

// 1. DATABASE
$sql="CREATE DATABASE IF NOT EXISTS pushtigpt";
mysqli_query($conn,$sql);

mysqli_select_db($conn,"pushtigpt");

$done[]="Database pushtigpt is ready";


// 2. TABLES (only made if they do not exist)
$sql="CREATE TABLE IF NOT EXISTS ingredients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL
)";
mysqli_query($conn,$sql);

$sql="CREATE TABLE IF NOT EXISTS recipes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    meal_type VARCHAR(20) NOT NULL,
    cook_time INT NOT NULL,
    calories INT NOT NULL,
    cost INT NOT NULL,
    allergens VARCHAR(100) DEFAULT '',
    avoid_for VARCHAR(100) DEFAULT '',
    description VARCHAR(255) NOT NULL,
    steps TEXT NOT NULL
)";
mysqli_query($conn,$sql);

// old database without avoid_for column: add it
$sql="ALTER TABLE recipes ADD COLUMN IF NOT EXISTS avoid_for VARCHAR(100) DEFAULT '' AFTER allergens";
mysqli_query($conn,$sql);

$sql="CREATE TABLE IF NOT EXISTS recipe_ingredients (
    recipe_id INT NOT NULL,
    ingredient_id INT NOT NULL,
    PRIMARY KEY (recipe_id, ingredient_id),
    FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
    FOREIGN KEY (ingredient_id) REFERENCES ingredients(id) ON DELETE CASCADE
)";
mysqli_query($conn,$sql);

$sql="CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    fullname VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(10) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
mysqli_query($conn,$sql);

$sql="CREATE TABLE IF NOT EXISTS subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    plan VARCHAR(20) NOT NULL,
    price INT NOT NULL,
    method VARCHAR(20) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    trx_id VARCHAR(30) NOT NULL UNIQUE,
    status VARCHAR(20) DEFAULT 'pending',
    start_date DATE DEFAULT NULL,
    end_date DATE DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
)";
mysqli_query($conn,$sql);

$sql="CREATE TABLE IF NOT EXISTS meal_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    recipe_id INT NOT NULL,
    meal_type VARCHAR(20) NOT NULL,
    servings INT DEFAULT 1,
    log_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE
)";
mysqli_query($conn,$sql);

$done[]="Tables are ready: ingredients, recipes, recipe_ingredients, users, subscriptions, meal_logs";


// 3. STARTING DATA (only added when the table is empty)

// ingredients
$sql="SELECT * FROM ingredients";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==0)
{
    $sql="INSERT INTO ingredients (id, name, category) VALUES
(1,  'Rice',               'Grains and Lentils'),
(2,  'Red Lentil (Masoor Dal)', 'Grains and Lentils'),
(3,  'Moong Dal',          'Grains and Lentils'),
(4,  'Flour (Atta)',       'Grains and Lentils'),
(5,  'Chickpea (Chola)',   'Grains and Lentils'),
(6,  'Egg',                'Protein'),
(7,  'Fish (Rui)',         'Protein'),
(8,  'Chicken',            'Protein'),
(9,  'Beef',               'Protein'),
(10, 'Shrimp (Chingri)',   'Protein'),
(11, 'Milk',               'Protein'),
(12, 'Potato',             'Vegetables'),
(13, 'Onion',              'Vegetables'),
(14, 'Garlic',             'Vegetables'),
(15, 'Green Chili',        'Vegetables'),
(16, 'Tomato',             'Vegetables'),
(17, 'Spinach (Shak)',     'Vegetables'),
(18, 'Eggplant (Begun)',   'Vegetables'),
(19, 'Pumpkin (Kumra)',    'Vegetables'),
(20, 'Cucumber',           'Vegetables')";
    mysqli_query($conn,$sql);

    $done[]="20 ingredients added";
}
else
{
    $done[]="Ingredients already exist, nothing changed";
}

// recipes
$sql="SELECT * FROM recipes";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==0)
{
    $sql="INSERT INTO recipes (id, name, meal_type, cook_time, calories, cost, allergens, description, steps) VALUES
(1, 'Masoor Dal', 'Lunch', 25, 150, 15, '',
 'Simple and light red lentil dal, perfect with rice.',
 'Wash the dal 2 to 3 times with clean water.\nBoil the dal with 3 cups of water, a little turmeric and salt for 15 minutes.\nHeat 1 spoon of oil and fry sliced onion and garlic until golden.\nAdd green chili, then pour the fried onion and garlic into the dal.\nCook for 2 more minutes and serve hot.'),

(2, 'Dim Bhuna (Egg Curry)', 'Lunch', 25, 220, 30, 'egg',
 'Boiled eggs cooked in a thick onion and tomato gravy.',
 'Boil the eggs for 10 minutes, peel them and make small cuts on each egg.\nLightly fry the eggs in oil with a little turmeric, then keep aside.\nFry sliced onion and garlic until soft.\nAdd chopped tomato, turmeric, chili powder and salt, and cook until it becomes a thick paste.\nAdd the eggs and half a cup of water, cook for 5 minutes and add green chili.'),

(3, 'Alu Bhorta (Mashed Potato)', 'Lunch', 20, 160, 10, '',
 'Classic Bangladeshi mashed potato with onion and chili.',
 'Boil the potatoes until soft, then peel them.\nFry a few dry or green chilies in a little mustard oil.\nMash the potatoes with salt, raw chopped onion and the fried chilies.\nAdd 1 spoon of mustard oil, mix well and shape into balls.'),

(4, 'Bhuna Khichuri', 'Dinner', 40, 380, 35, '',
 'A filling one-pot meal of rice and moong dal.',
 'Dry roast the moong dal in a pan for 3 to 4 minutes.\nWash the rice and the roasted dal together.\nFry sliced onion and garlic in oil until golden.\nAdd rice, dal, turmeric, salt and green chili, and fry for 2 minutes.\nAdd water (double the amount of rice and dal), cover and cook on low heat for 20 minutes.'),

(5, 'Dim Bhaji (Omelette)', 'Breakfast', 10, 180, 20, 'egg',
 'Quick Bangladeshi style omelette with onion and chili.',
 'Chop onion and green chili into small pieces.\nBeat 2 eggs with the onion, chili and a pinch of salt.\nHeat 1 spoon of oil in a pan.\nPour the egg mixture and cook both sides until golden.'),

(6, 'Shak Bhaji (Spinach Stir Fry)', 'Lunch', 15, 90, 15, '',
 'Iron rich spinach stir fried with garlic.',
 'Wash the spinach well and chop it.\nHeat 1 spoon of oil and fry chopped garlic and green chili.\nAdd the spinach and a pinch of salt.\nStir and cook on medium heat for 5 to 7 minutes until the water dries.'),

(7, 'Begun Bhaja (Fried Eggplant)', 'Lunch', 15, 140, 15, '',
 'Crispy fried eggplant slices.',
 'Cut the eggplant into round slices.\nRub the slices with turmeric, chili powder and salt.\nKeep them for 5 minutes.\nShallow fry in oil on both sides until soft and golden.'),

(8, 'Rui Macher Jhol (Fish Curry)', 'Dinner', 35, 260, 60, '',
 'Light fish curry with potato and tomato.',
 'Rub the fish pieces with turmeric and salt, then fry lightly and keep aside.\nFry sliced onion until soft.\nAdd potato pieces, chopped tomato, turmeric, cumin and chili powder.\nAdd 2 cups of water and cook until the potato is half done.\nAdd the fried fish and cook for 8 to 10 more minutes.'),

(9, 'Chicken Curry', 'Dinner', 45, 320, 70, '',
 'Homestyle chicken curry with potato.',
 'Wash the chicken pieces well.\nFry sliced onion and garlic until golden.\nAdd chopped tomato and spices, and cook until oil separates.\nAdd the chicken and potato, and cook for 10 minutes while stirring.\nAdd 1 cup of water, cover and cook for 25 minutes until the chicken is soft.'),

(10, 'Chola Bhuna (Chickpea Curry)', 'Snack', 30, 230, 20, '',
 'Spicy chickpea snack, great for the evening.',
 'Soak the chickpeas overnight, then boil until soft.\nFry chopped onion and green chili in oil.\nAdd chopped tomato, turmeric, chili powder and salt.\nAdd the boiled chickpeas and cook for 10 minutes until dry.'),

(11, 'Ruti (Flatbread)', 'Breakfast', 25, 160, 8, '',
 'Soft homemade flour flatbread (2 pieces).',
 'Mix flour with a pinch of salt and warm water to make a soft dough.\nCover and rest the dough for 10 minutes.\nMake small balls and roll them into thin circles.\nCook each ruti on a hot pan until brown spots appear on both sides.'),

(12, 'Plain Rice', 'Lunch', 20, 200, 12, '',
 'Steamed white rice (1 cup).',
 'Wash the rice 2 to 3 times.\nBoil water in a pot (about 5 cups of water for 1 cup of rice).\nAdd the rice and boil for 15 minutes until soft.\nDrain the extra water and keep covered for 5 minutes.'),

(13, 'Chingri Bhuna (Shrimp Curry)', 'Dinner', 30, 210, 80, 'shrimp',
 'Shrimp cooked in a spicy onion and tomato masala.',
 'Clean the shrimp and rub with turmeric and salt.\nFry sliced onion and garlic until golden.\nAdd chopped tomato and spices, and cook until thick.\nAdd the shrimp and cook for 8 to 10 minutes.'),

(14, 'Gorur Mangsho Bhuna (Beef Curry)', 'Dinner', 90, 400, 120, 'beef',
 'Slow cooked spicy beef curry.',
 'Wash the beef and mix with onion, garlic, spices, salt and oil.\nKeep for 30 minutes.\nCook on medium heat with the lid on for 40 minutes, stirring sometimes.\nAdd potato pieces and a little water, and cook until the beef is soft.'),

(15, 'Misti Kumra Bhaji (Pumpkin Stir Fry)', 'Lunch', 20, 110, 15, '',
 'Sweet and soft pumpkin cooked with onion.',
 'Peel and cut the pumpkin into small cubes.\nFry sliced onion and green chili in oil.\nAdd the pumpkin, turmeric and salt.\nCover and cook on low heat for 10 minutes until soft.'),

(16, 'Payesh (Rice Pudding)', 'Snack', 40, 250, 30, 'milk',
 'Traditional sweet rice pudding.',
 'Wash a small amount of rice and keep aside.\nBoil 1 litre of milk on medium heat.\nAdd the rice and cook while stirring for 25 minutes.\nAdd sugar and cook for 5 more minutes until thick.'),

(17, 'Shosha Salad (Cucumber Salad)', 'Snack', 5, 40, 10, '',
 'Fresh and light cucumber salad.',
 'Wash and slice the cucumber, tomato and onion.\nChop the green chili.\nMix everything with a pinch of salt and a few drops of lemon juice.')";
    mysqli_query($conn,$sql);

    $done[]="17 recipes added";
}
else
{
    $done[]="Recipes already exist, nothing changed";
}

// health conditions for recipes
mysqli_query($conn,"UPDATE recipes SET avoid_for='diabetes' WHERE id=3");
mysqli_query($conn,"UPDATE recipes SET avoid_for='gastric' WHERE id=7");
mysqli_query($conn,"UPDATE recipes SET avoid_for='gastric' WHERE id=10");
mysqli_query($conn,"UPDATE recipes SET avoid_for='gastric' WHERE id=13");
mysqli_query($conn,"UPDATE recipes SET avoid_for='gastric,high-bp' WHERE id=14");
mysqli_query($conn,"UPDATE recipes SET avoid_for='diabetes' WHERE id=16");

// which ingredient is used in which recipe
$sql="SELECT * FROM recipe_ingredients";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==0)
{
    $sql="INSERT INTO recipe_ingredients (recipe_id, ingredient_id) VALUES
(1, 2), (1, 13), (1, 14), (1, 15),
(2, 6), (2, 13), (2, 14), (2, 15), (2, 16),
(3, 12), (3, 13), (3, 15),
(4, 1), (4, 3), (4, 13), (4, 14), (4, 15),
(5, 6), (5, 13), (5, 15),
(6, 17), (6, 14), (6, 15),
(7, 18),
(8, 7), (8, 12), (8, 13), (8, 16),
(9, 8), (9, 12), (9, 13), (9, 14), (9, 16),
(10, 5), (10, 13), (10, 15), (10, 16),
(11, 4),
(12, 1),
(13, 10), (13, 13), (13, 14), (13, 16),
(14, 9), (14, 12), (14, 13), (14, 14),
(15, 19), (15, 13), (15, 15),
(16, 1), (16, 11),
(17, 20), (17, 16), (17, 13), (17, 15)";
    mysqli_query($conn,$sql);

    $done[]="Recipe ingredients added";
}

// admin account
$sql="SELECT * FROM users WHERE email='admin@pushtigpt.com'";
$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==0)
{
    $password=password_hash("admin123",PASSWORD_DEFAULT);

    $sql="INSERT INTO users (fullname, email, password, role) VALUES ('Admin','admin@pushtigpt.com','$password','admin')";
    mysqli_query($conn,$sql);

    $done[]="Admin account added (admin@pushtigpt.com / admin123)";
}
else
{
    $done[]="Admin account already exists";
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PushtiGPT - Setup</title>

    <link rel="icon" type="image/png" href="images/logo.png">
    <link rel="stylesheet" href="css/recipe.css">
    <link rel="stylesheet" href="css/admin.css">

</head>

<body>

    <section class="recipe-section">

        <div class="recipe-container">

            <div class="page-heading">
                <h1>Database Setup</h1>
                <p>PushtiGPT database is ready to use.</p>
            </div>

            <div class="recipe-card">

<?php

foreach($done as $d)
{
    echo "<p class='success-message'>".$d."</p>";
}

?>

                <a href="index.php" class="add-btn">Open PushtiGPT</a>

            </div>

        </div>

    </section>

</body>
</html>
