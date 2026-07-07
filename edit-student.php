<?php

include "db.php";

$id = $_GET["id"];

$sql = "SELECT * FROM students WHERE id = $id";

$result = mysqli_query($conn, $sql);

$student = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $age = $_POST["age"];
    $college = $_POST["college"];

    $sql = "UPDATE students
            SET
                name='$name',
                age='$age',
                college='$college'
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        header("Location: students.php");
        exit();
    } else {
        echo "Error Updating Student!";
    }
}

?>

<h1>Edit Student</h1>

<form method="POST">

    <label>Name</label><br>
    <input
        type="text"
        name="name"
        value="<?php echo $student['name']; ?>"
    ><br><br>

    <label>Age</label><br>
    <input
        type="number"
        name="age"
        value="<?php echo $student['age']; ?>"
    ><br><br>

    <label>College</label><br>
    <input
        type="text"
        name="college"
        value="<?php echo $student['college']; ?>"
    ><br><br>

    <button type="submit">Update Student</button>

</form>