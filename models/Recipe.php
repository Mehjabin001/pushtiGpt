<?php

require_once __DIR__ . "/db.php";

class Recipe
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function countAll()
    {
        $sql = "SELECT COUNT(*) AS total FROM recipes";

        $result = mysqli_query($this->conn, $sql);

        $row = mysqli_fetch_assoc($result);

        return $row["total"];
    }

    // all recipes with their number of ingredients (admin table)
    public function getAllWithCount()
    {
        $sql = "SELECT r.id, r.name, r.meal_type, r.cook_time, r.calories, r.cost,
                COUNT(ri.ingredient_id) AS total_ingredients
                FROM recipes r
                LEFT JOIN recipe_ingredients ri ON r.id=ri.recipe_id
                GROUP BY r.id
                ORDER BY r.id DESC";

        return mysqli_query($this->conn, $sql);
    }

    // id and name of every recipe (meal log select box)
    public function getNames()
    {
        $sql = "SELECT id, name, meal_type, calories FROM recipes ORDER BY name";

        return mysqli_query($this->conn, $sql);
    }

    public function findById($id)
    {
        $id = mysqli_real_escape_string($this->conn, $id);

        $sql = "SELECT * FROM recipes WHERE id='$id'";

        $result = mysqli_query($this->conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            return mysqli_fetch_assoc($result);
        }

        return null;
    }

    // ingredients of one recipe: id and name
    public function getIngredients($id)
    {
        $id = mysqli_real_escape_string($this->conn, $id);

        $sql = "SELECT i.id, i.name
                FROM recipe_ingredients ri
                JOIN ingredients i ON i.id=ri.ingredient_id
                WHERE ri.recipe_id='$id'
                ORDER BY i.name";

        return mysqli_query($this->conn, $sql);
    }

    // ingredient ids of one recipe (edit form checkboxes)
    public function getIngredientIds($id)
    {
        $id = mysqli_real_escape_string($this->conn, $id);

        $sql = "SELECT ingredient_id FROM recipe_ingredients WHERE recipe_id='$id'";

        $result = mysqli_query($this->conn, $sql);

        $ids = array();

        while ($row = mysqli_fetch_assoc($result)) {
            $ids[] = $row["ingredient_id"];
        }

        return $ids;
    }

    // SQL part that hides recipes not safe for the selected allergies and conditions
    private function safeFilter($conditions, $allergy_list, $health_list)
    {
        $filter = "";

        foreach ($conditions as $c) {

            if (isset($allergy_list[$c])) {
                $filter = $filter . " AND NOT FIND_IN_SET('$c',allergens)";
            }

            if (isset($health_list[$c])) {
                $filter = $filter . " AND NOT FIND_IN_SET('$c',avoid_for)";
            }
        }

        return $filter;
    }

    // all safe recipes as an array (meal plan)
    public function getSafe($conditions, $allergy_list, $health_list)
    {
        $filter = $this->safeFilter($conditions, $allergy_list, $health_list);

        $sql = "SELECT * FROM recipes WHERE cost>0 $filter";

        $result = mysqli_query($this->conn, $sql);

        $list = array();

        while ($row = mysqli_fetch_assoc($result)) {
            $list[] = $row;
        }

        return $list;
    }

    // up to 3 safe recipes of the same meal type (food safety "Try instead")
    public function getSafeOptions($meal_type, $not_id, $conditions, $allergy_list, $health_list)
    {
        $meal_type = mysqli_real_escape_string($this->conn, $meal_type);
        $not_id = mysqli_real_escape_string($this->conn, $not_id);

        $filter = $this->safeFilter($conditions, $allergy_list, $health_list);

        $sql = "SELECT id, name FROM recipes
                WHERE meal_type='$meal_type' AND id!='$not_id' $filter
                ORDER BY calories/cost DESC LIMIT 3";

        $result = mysqli_query($this->conn, $sql);

        $list = array();

        while ($row = mysqli_fetch_assoc($result)) {
            $list[] = $row;
        }

        return $list;
    }

    // search by name (empty name = all recipes)
    public function searchByName($name)
    {
        $name = mysqli_real_escape_string($this->conn, $name);

        $sql = "SELECT * FROM recipes WHERE name LIKE '%$name%' ORDER BY name";

        return mysqli_query($this->conn, $sql);
    }

    // recipes that use the ticked ingredients, ready ones first
    public function findByIngredients($have, $allergy, $allergy_list)
    {
        $safe_ids = array();

        foreach ($have as $id) {
            $safe_ids[] = mysqli_real_escape_string($this->conn, $id);
        }

        $have_list = "'" . implode("','", $safe_ids) . "'";

        // hide recipes that contain the user's allergy
        $allergy_sql = "";

        foreach ($allergy as $a) {
            if (in_array($a, $allergy_list)) {
                $allergy_sql = $allergy_sql . " AND NOT FIND_IN_SET('$a',r.allergens)";
            }
        }

        // total   = ingredients the recipe needs
        // matched = ingredients the user has
        // missing = names of ingredients the user does not have
        $sql = "SELECT r.*,
                COUNT(ri.ingredient_id) AS total,
                SUM(CASE WHEN ri.ingredient_id IN ($have_list) THEN 1 ELSE 0 END) AS matched,
                GROUP_CONCAT(CASE WHEN ri.ingredient_id NOT IN ($have_list) THEN i.name END SEPARATOR ', ') AS missing
                FROM recipes r
                JOIN recipe_ingredients ri ON r.id=ri.recipe_id
                JOIN ingredients i ON i.id=ri.ingredient_id
                WHERE 1=1 $allergy_sql
                GROUP BY r.id
                HAVING matched>0
                ORDER BY COUNT(ri.ingredient_id)-SUM(CASE WHEN ri.ingredient_id IN ($have_list) THEN 1 ELSE 0 END) ASC,
                matched DESC, r.name ASC";

        return mysqli_query($this->conn, $sql);
    }

    public function insert($name, $meal_type, $cook_time, $calories, $cost, $allergens, $avoid_for, $description, $steps)
    {
        $name = mysqli_real_escape_string($this->conn, $name);
        $meal_type = mysqli_real_escape_string($this->conn, $meal_type);
        $cook_time = mysqli_real_escape_string($this->conn, $cook_time);
        $calories = mysqli_real_escape_string($this->conn, $calories);
        $cost = mysqli_real_escape_string($this->conn, $cost);
        $description = mysqli_real_escape_string($this->conn, $description);
        $steps = mysqli_real_escape_string($this->conn, $steps);

        $sql = "INSERT INTO recipes (name, meal_type, cook_time, calories, cost, allergens, avoid_for, description, steps)
                VALUES ('$name', '$meal_type', '$cook_time', '$calories', '$cost', '$allergens', '$avoid_for', '$description', '$steps')";

        mysqli_query($this->conn, $sql);

        // id of the new recipe
        return mysqli_insert_id($this->conn);
    }

    public function update($id, $name, $meal_type, $cook_time, $calories, $cost, $allergens, $avoid_for, $description, $steps)
    {
        $id = mysqli_real_escape_string($this->conn, $id);
        $name = mysqli_real_escape_string($this->conn, $name);
        $meal_type = mysqli_real_escape_string($this->conn, $meal_type);
        $cook_time = mysqli_real_escape_string($this->conn, $cook_time);
        $calories = mysqli_real_escape_string($this->conn, $calories);
        $cost = mysqli_real_escape_string($this->conn, $cost);
        $description = mysqli_real_escape_string($this->conn, $description);
        $steps = mysqli_real_escape_string($this->conn, $steps);

        $sql = "UPDATE recipes SET
                name='$name',
                meal_type='$meal_type',
                cook_time='$cook_time',
                calories='$calories',
                cost='$cost',
                allergens='$allergens',
                avoid_for='$avoid_for',
                description='$description',
                steps='$steps'
                WHERE id='$id'";

        return mysqli_query($this->conn, $sql);
    }

    // replace the ingredients of one recipe
    public function setIngredients($id, $ingredients)
    {
        $id = mysqli_real_escape_string($this->conn, $id);

        $sql = "DELETE FROM recipe_ingredients WHERE recipe_id='$id'";

        mysqli_query($this->conn, $sql);

        foreach ($ingredients as $ing) {

            $ing = mysqli_real_escape_string($this->conn, $ing);

            $sql = "INSERT INTO recipe_ingredients (recipe_id, ingredient_id) VALUES ('$id', '$ing')";

            mysqli_query($this->conn, $sql);
        }
    }

    // its ingredients and meal logs are deleted too (ON DELETE CASCADE)
    public function delete($id)
    {
        $id = mysqli_real_escape_string($this->conn, $id);

        $sql = "DELETE FROM recipes WHERE id='$id'";

        return mysqli_query($this->conn, $sql);
    }
}

?>
