<?php

require_once __DIR__ . "/db.php";

class User
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function emailExists($email)
    {
        $email = mysqli_real_escape_string($this->conn, $email);

        $sql = "SELECT * FROM users WHERE email='$email'";

        $result = mysqli_query($this->conn, $sql);

        return mysqli_num_rows($result) > 0;
    }

    public function register($fullname, $email, $password)
    {
        $fullname = mysqli_real_escape_string($this->conn, $fullname);
        $email = mysqli_real_escape_string($this->conn, $email);

        // save the password as a hash, never as plain text
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users (fullname, email, password, role)
                VALUES ('$fullname', '$email', '$hash', 'user')";

        return mysqli_query($this->conn, $sql);
    }

    public function login($email, $password)
    {
        $email = mysqli_real_escape_string($this->conn, $email);

        $sql = "SELECT * FROM users WHERE email='$email'";

        $result = mysqli_query($this->conn, $sql);

        if (mysqli_num_rows($result) == 1) {

            $row = mysqli_fetch_assoc($result);

            // compare the typed password with the saved hash
            if (password_verify($password, $row["password"])) {
                return $row;
            }
        }

        return null;
    }
}

?>
