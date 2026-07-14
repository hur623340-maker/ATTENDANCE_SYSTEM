<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "attendance_portal";

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

date_default_timezone_set("Asia/Karachi");

?>