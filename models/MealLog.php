<?php

require_once __DIR__ . "/db.php";

class MealLog
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function insert($user_id, $recipe_id, $meal_type, $servings, $log_date)
    {
        $user_id = mysqli_real_escape_string($this->conn, $user_id);
        $recipe_id = mysqli_real_escape_string($this->conn, $recipe_id);
        $meal_type = mysqli_real_escape_string($this->conn, $meal_type);
        $servings = mysqli_real_escape_string($this->conn, $servings);
        $log_date = mysqli_real_escape_string($this->conn, $log_date);

        $sql = "INSERT INTO meal_logs (user_id, recipe_id, meal_type, servings, log_date)
                VALUES ('$user_id', '$recipe_id', '$meal_type', '$servings', '$log_date')";

        return mysqli_query($this->conn, $sql);
    }

    // foods eaten on one date
    public function getByDate($user_id, $log_date)
    {
        $user_id = mysqli_real_escape_string($this->conn, $user_id);
        $log_date = mysqli_real_escape_string($this->conn, $log_date);

        $sql = "SELECT m.id, m.meal_type, m.servings, r.name, r.calories, r.cost
                FROM meal_logs m
                JOIN recipes r ON r.id=m.recipe_id
                WHERE m.user_id='$user_id' AND m.log_date='$log_date'
                ORDER BY FIELD(m.meal_type,'Breakfast','Lunch','Snack','Dinner'), m.id";

        return mysqli_query($this->conn, $sql);
    }

    // calories and cost of each day since $week_start
    public function getWeek($user_id, $week_start)
    {
        $user_id = mysqli_real_escape_string($this->conn, $user_id);

        $sql = "SELECT m.log_date, SUM(r.calories*m.servings) AS kcal, SUM(r.cost*m.servings) AS cost, COUNT(*) AS items
                FROM meal_logs m
                JOIN recipes r ON r.id=m.recipe_id
                WHERE m.user_id='$user_id' AND m.log_date>='$week_start'
                GROUP BY m.log_date
                ORDER BY m.log_date DESC";

        return mysqli_query($this->conn, $sql);
    }

    // user_id check: nobody can delete another user's log
    public function delete($id, $user_id)
    {
        $id = mysqli_real_escape_string($this->conn, $id);
        $user_id = mysqli_real_escape_string($this->conn, $user_id);

        $sql = "DELETE FROM meal_logs WHERE id='$id' AND user_id='$user_id'";

        return mysqli_query($this->conn, $sql);
    }
}

?>
