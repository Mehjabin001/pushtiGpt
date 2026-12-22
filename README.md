# PushtiGPT

**A health-aware, budget-friendly meal planner for Bangladeshi students.**

PushtiGPT builds a daily meal plan from your body data, your daily budget (in Taka) and your allergies or health conditions. It also suggests recipes from the ingredients you already have, checks whether a food is safe for you, and keeps a daily meal log.

> Web Technologies course project, American International University-Bangladesh (AIUB).
> Plain **HTML, CSS, PHP and MySQL** in **MVC** structure. No frameworks, no AI/ML: every result comes from simple, explainable rules.

---

## Screenshots

| Home | Dashboard |
|---|---|
| ![Home](docs/screenshots/home.png) | ![Dashboard](docs/screenshots/dashboard.png) |

| Meal Plan form | Meal Plan result |
|---|---|
| ![Meal Plan form](docs/screenshots/meal-plan-form.png) | ![Meal Plan](docs/screenshots/meal-plan.png) |

| Get Recipe | Matching recipes |
|---|---|
| ![Get Recipe](docs/screenshots/recipes.png) | ![Recipes found](docs/screenshots/recipes-results.png) |

| Recipe details | Reminders |
|---|---|
| ![Recipe](docs/screenshots/recipe.png) | ![Reminders](docs/screenshots/reminders.png) |

| Plans (premium lock) |
|---|
| ![Plans](docs/screenshots/plans.png) |

---

## Features

| Feature | Access | What it does |
|---|---|---|
| **Meal Plan** | Free | Calculates BMI, BMR and daily calories, then splits calories and budget into Breakfast, Lunch, Snack and Dinner |
| **Get Recipe** | Free | Tick the ingredients you have; see matching recipes, what is missing, and which are ready to cook |
| **Food Safety Checker** | Premium | Check foods against allergies and health conditions, with safer "Try instead" options |
| **Meal Log** | Premium | Record what you ate; see daily calories, cost and a 7-day summary |
| **Reminders** | Free | Water and meal reminders on the dashboard (browser `localStorage`) |
| **Subscriptions** | Users | Choose a plan, submit a bKash / Nagad / Rocket transaction ID, admin approves |
| **Admin panel** | Admin | Add, edit and delete recipes; approve or reject payments; see income |

Supported allergies: egg, milk, shrimp, peanut, beef.
Supported conditions: diabetes, gastric, high blood pressure, anemia.

### Plans

| Plan | Price |
|---|---|
| Free | ৳0 |
| Monthly | ৳99 |
| 6 Months | ৳499 |
| Yearly | ৳899 |

---

## How the meal plan works

1. **BMI** = weight (kg) / height (m)²
2. **BMR** (Mifflin-St Jeor) = 10 × weight + 6.25 × height − 5 × age, then +5 (male), −161 (female) or −78 (other)
3. **Daily calories** = BMR × activity factor (1.2 / 1.375 / 1.55 / 1.725), never below 1200 kcal
4. Recipes unsafe for the selected allergies or conditions are removed in SQL (`NOT FIND_IN_SET`)
5. Remaining recipes are sorted by **calories per Taka**
6. Calories and budget are split 20% / 35% / 10% / 35% across Breakfast / Lunch / Snack / Dinner; money left over from one meal is carried to the next

---

## Architecture (MVC)

```
PushtiGPT/
├── index.php            redirects to controllers/home.php
├── setup.php            creates the database, tables and sample data
├── controllers/         request handling, validation, redirects
├── models/              database access (SQL), one class per area
├── views/               HTML pages
├── css/                 stylesheets
├── js/script.js         dashboard reminders
└── images/              logo and recipe photos
```

| Layer | Folder | Role |
|---|---|---|
| Model | `models/` | `User`, `Recipe`, `Ingredient`, `Subscription`, `MealLog` classes using `mysqli` |
| View | `views/` | HTML with small PHP `echo` parts |
| Controller | `controllers/` | Reads `$_GET` / `$_POST`, checks the session, calls Models, then `require`s the View |

Always open pages through `controllers/xxx.php`. Each Controller ends with `require` of its View, so the View sees the Controller's variables.

**Session and cookies**

- Session: `$_SESSION["id" / "fullname" / "email" / "role"]`
- Cookies (set in `controllers/login.php`): `remember_email` and `username`, 30 days

**Security basics**

- Passwords stored with `password_hash` and checked with `password_verify`
- Input escaped with `mysqli_real_escape_string` in the Models
- Role checks: pages require login; admin pages require `role = admin`
- Whitelists for allergies, conditions, meal types and plans
- Delete and approve actions accept POST only

---

## Database

```mermaid
erDiagram
    users ||--o{ subscriptions : "buys"
    users ||--o{ meal_logs : "writes"
    recipes ||--o{ meal_logs : "logged in"
    recipes ||--o{ recipe_ingredients : "uses"
    ingredients ||--o{ recipe_ingredients : "used in"

    users {
        int id PK
        string fullname
        string email
        string password
        string role
    }
    ingredients {
        int id PK
        string name
        string category
    }
    recipes {
        int id PK
        string name
        string meal_type
        int cook_time
        int calories
        int cost
        string allergens
        string avoid_for
        text steps
    }
    recipe_ingredients {
        int recipe_id PK
        int ingredient_id PK
    }
    subscriptions {
        int id PK
        int user_id FK
        string plan
        int price
        string method
        string trx_id
        string status
        date start_date
        date end_date
    }
    meal_logs {
        int id PK
        int user_id FK
        int recipe_id FK
        string meal_type
        int servings
        date log_date
    }
```

Six tables are created by `setup.php`, which also inserts 20 ingredients, 17 recipes and one admin account. Calories and costs of the sample recipes are approximate values.

---

## Run locally (XAMPP)

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy the project folder into `C:\xampp\htdocs\` (for example `C:\xampp\htdocs\Food_app_MVC`).
3. Open `http://localhost/Food_app_MVC/setup.php` once. It creates the `pushtigpt` database, the tables and the sample data.
4. Open `http://localhost/Food_app_MVC/` to use the app.

Database settings are in `models/db.php` (default XAMPP: host `localhost`, user `root`, empty password).

**Demo admin account**

| Email | Password |
|---|---|
| `admin@pushtigpt.com` | `admin123` |

Change this password before any real use.

---

## Tech stack

PHP (`mysqli`), MySQL / MariaDB, HTML5, CSS3, JavaScript (reminders only), Font Awesome icons (CDN, internet needed for icons).

## Known limitations

- No real payment gateway: the admin checks each transaction ID by hand.
- Reminders run only while the dashboard is open.
- Recipe calories and costs are estimates.

## Team

Add member names and student IDs here.

| Name | ID | Main part |
|---|---|---|
| | | |
