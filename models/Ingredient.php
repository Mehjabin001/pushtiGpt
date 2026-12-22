<?php

require_once __DIR__ . "/db.php";

class Ingredient
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function countAll()
    {
        $sql = "SELECT COUNT(*) AS total FROM ingredients";

        $result = mysqli_query($this->conn, $sql);

        $row = mysqli_fetch_assoc($result);

        return $row["total"];
    }

    public function getAll()
    {
        $sql = "SELECT * FROM ingredients ORDER BY category, name";

        return mysqli_query($this->conn, $sql);
    }
}

?>
