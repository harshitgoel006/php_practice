<?php

$host = "localhost";
$user = "root";
$password = "Zudo@123";
$database = "student_management";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Connection Failed!");
}

// echo "Database Connected Successfully!";

?>