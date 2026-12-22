<?php

// Bangladesh time for date() (meal log and subscription dates)
date_default_timezone_set("Asia/Dhaka");

$conn = mysqli_connect("localhost","root","","pushtigpt");

if(!$conn)
{
    die("Connection Failed");
}

?>
