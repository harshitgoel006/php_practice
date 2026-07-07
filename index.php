<?php

include "db.php";

$sql = "SELECT COUNT(*) AS total FROM students";

$result = mysqli_query($conn, $sql);

$row = mysqli_fetch_assoc($result);

$totalStudents = $row["total"];

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Management System</title>

    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <div class="container">

        <header>

            <h1>🎓 Student Management System</h1>

            <p>
                Manage student records using PHP & MySQL
            </p>

        </header>

        <section class="dashboard">

            <div class="card stats">

                <h3>Total Students</h3>

                <h2><?php echo $totalStudents; ?></h2>

            </div>

            <a href="add-student.php" class="card action">

                <h3>➕ Add Student</h3>

                <p>Create a new student record</p>

            </a>

            <a href="students.php" class="card action full">

                <h3>📋 View Students</h3>

                <p>Browse, edit and delete student records</p>

            </a>

        </section>

    </div>

</body>

</html>