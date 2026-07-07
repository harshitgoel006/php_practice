<?php

include "db.php";

$search = "";

if (isset($_GET["search"])) {
    $search = $_GET["search"];
}

if ($search == "") {
    $sql = "SELECT * FROM students";
} else {
    $sql = "SELECT * FROM students
            WHERE name LIKE '%$search%'";
}

$result = mysqli_query($conn, $sql);

?>

<!DOCTYPE html>
<html>

<head>
    <title>All Students</title>
</head>

<body>



    <h1>Student List</h1>

    <form method="GET">

        <input
            type="text"
            name="search"
            placeholder="Search Student...">

        <button type="submit">
            Search
        </button>

    </form>

    <br>

    <table border="1" cellpadding="10">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>College</th>
            <th>Action</th>
        </tr>



        <?php

        if (mysqli_num_rows($result) > 0) {

            while ($row = mysqli_fetch_assoc($result)) {

        ?>

                <tr>
                    <td><?php echo $row["id"]; ?></td>
                    <td><?php echo $row["name"]; ?></td>
                    <td><?php echo $row["age"]; ?></td>
                    <td><?php echo $row["college"]; ?></td>
                    <td>

                        <a href="edit-student.php?id=<?php echo $row['id']; ?>">
                            Edit
                        </a>

                        |

                        <a href="delete-student.php?id=<?php echo $row['id']; ?>">
                            Delete
                        </a>

                    </td>
                </tr>


            <?php

            }
        } else {
            ?>

            <tr>

                <td colspan="5">

                    No Student Found

                </td>

            </tr>

        <?php

        }

        ?>

    </table>

</body>

</html>