<?php

include "db.php";

$name = $_POST["name"];
$age = $_POST["age"];
$college = $_POST["college"];

$sql = "INSERT INTO students(name, age, college)
        VALUES('$name', '$age', '$college')";

if (mysqli_query($conn, $sql)) {
    header("Location: students.php");
    exit();
} else {
    echo "Error";
}
