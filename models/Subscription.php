<?php

require_once __DIR__ . "/db.php";

class Subscription
{
    private $conn;

    // all plans: months and price (Tk)
    public $plans = array(
        "monthly" => array("name" => "Monthly", "months" => 1, "price" => 99),
        "6months" => array("name" => "6 Months", "months" => 6, "price" => 499),
        "yearly" => array("name" => "Yearly", "months" => 12, "price" => 899)
    );

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // is the user premium? gives is_premium, plan_name, end_date
    public function getStatus($user_id, $role)
    {
        $status = array("is_premium" => false, "plan_name" => "Free", "end_date" => "");

        // admin can use every feature
        if ($role == "admin") {
            $status["is_premium"] = true;
            $status["plan_name"] = "Admin";
            return $status;
        }

        $user_id = mysqli_real_escape_string($this->conn, $user_id);
        $today = date("Y-m-d");

        // active plan that has not ended yet
        $sql = "SELECT * FROM subscriptions
                WHERE user_id='$user_id' AND status='active' AND end_date>='$today'
                ORDER BY end_date DESC LIMIT 1";

        $result = mysqli_query($this->conn, $sql);

        if (mysqli_num_rows($result) == 1) {

            $row = mysqli_fetch_assoc($result);

            $status["is_premium"] = true;
            $status["plan_name"] = $this->plans[$row["plan"]]["name"];
            $status["end_date"] = $row["end_date"];
        }

        return $status;
    }

    // all requests of one user
    public function getHistory($user_id)
    {
        $user_id = mysqli_real_escape_string($this->conn, $user_id);

        $sql = "SELECT * FROM subscriptions WHERE user_id='$user_id' ORDER BY id DESC";

        return mysqli_query($this->conn, $sql);
    }

    // is a request of this user waiting for admin?
    public function hasPending($user_id)
    {
        $user_id = mysqli_real_escape_string($this->conn, $user_id);

        $sql = "SELECT * FROM subscriptions WHERE user_id='$user_id' AND status='pending'";

        $result = mysqli_query($this->conn, $sql);

        return mysqli_num_rows($result) > 0;
    }

    public function trxExists($trx_id)
    {
        $trx_id = mysqli_real_escape_string($this->conn, $trx_id);

        $sql = "SELECT * FROM subscriptions WHERE trx_id='$trx_id'";

        $result = mysqli_query($this->conn, $sql);

        return mysqli_num_rows($result) > 0;
    }

    public function insert($user_id, $plan, $method, $phone, $trx_id)
    {
        $user_id = mysqli_real_escape_string($this->conn, $user_id);
        $plan = mysqli_real_escape_string($this->conn, $plan);
        $method = mysqli_real_escape_string($this->conn, $method);
        $phone = mysqli_real_escape_string($this->conn, $phone);
        $trx_id = mysqli_real_escape_string($this->conn, $trx_id);

        $price = $this->plans[$plan]["price"];

        $sql = "INSERT INTO subscriptions (user_id, plan, price, method, phone, trx_id, status)
                VALUES ('$user_id', '$plan', '$price', '$method', '$phone', '$trx_id', 'pending')";

        return mysqli_query($this->conn, $sql);
    }

    // all requests with the user name, pending first (admin)
    public function getAllWithUsers()
    {
        $sql = "SELECT s.*, u.fullname, u.email
                FROM subscriptions s
                JOIN users u ON u.id=s.user_id
                ORDER BY CASE WHEN s.status='pending' THEN 0 ELSE 1 END, s.id DESC";

        return mysqli_query($this->conn, $sql);
    }

    public function countPending()
    {
        $sql = "SELECT COUNT(*) AS total FROM subscriptions WHERE status='pending'";

        $result = mysqli_query($this->conn, $sql);

        $row = mysqli_fetch_assoc($result);

        return $row["total"];
    }

    public function countActive()
    {
        $today = date("Y-m-d");

        $sql = "SELECT COUNT(*) AS total FROM subscriptions WHERE status='active' AND end_date>='$today'";

        $result = mysqli_query($this->conn, $sql);

        $row = mysqli_fetch_assoc($result);

        return $row["total"];
    }

    public function totalIncome()
    {
        $sql = "SELECT SUM(price) AS total FROM subscriptions WHERE status='active'";

        $result = mysqli_query($this->conn, $sql);

        $row = mysqli_fetch_assoc($result);

        if ($row["total"] == "") {
            return 0;
        }

        return $row["total"];
    }

    public function findPending($id)
    {
        $id = mysqli_real_escape_string($this->conn, $id);

        $sql = "SELECT * FROM subscriptions WHERE id='$id' AND status='pending'";

        $result = mysqli_query($this->conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            return mysqli_fetch_assoc($result);
        }

        return null;
    }

    // turn on the plan: start today, or the day after the current plan ends
    public function approve($row)
    {
        $id = $row["id"];
        $user_id = $row["user_id"];
        $months = $this->plans[$row["plan"]]["months"];

        $start_date = date("Y-m-d");

        $sql = "SELECT end_date FROM subscriptions
                WHERE user_id='$user_id' AND status='active' AND end_date>='$start_date'
                ORDER BY end_date DESC LIMIT 1";

        $result = mysqli_query($this->conn, $sql);

        if (mysqli_num_rows($result) == 1) {
            $old = mysqli_fetch_assoc($result);
            $start_date = date("Y-m-d", strtotime($old["end_date"] . " +1 day"));
        }

        // end date = start date + plan months
        $end_date = date("Y-m-d", strtotime($start_date . " +" . $months . " month"));

        $sql = "UPDATE subscriptions SET status='active', start_date='$start_date', end_date='$end_date' WHERE id='$id'";

        return mysqli_query($this->conn, $sql);
    }

    public function reject($id)
    {
        $id = mysqli_real_escape_string($this->conn, $id);

        $sql = "UPDATE subscriptions SET status='rejected' WHERE id='$id'";

        return mysqli_query($this->conn, $sql);
    }
}

?>
