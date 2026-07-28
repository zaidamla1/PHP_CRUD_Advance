<?php
require_once "../config/database.php";

$result = $conn->query("SELECT * FROM students ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h2>Students List</h2>
    <a href="add_student.php">Add Student</a>
    <br><br>


    <table border="1" cellpadding="10px">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Skills</th>
            <th>City</th>
            <th>DOB</th>
            <th>Action</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()) { ?>

            <tr>

                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['gender'] ?></td>
                <td><?= $row['skills'] ?></td>
                <td><?= $row['city'] ?></td>
                <td><?= $row['dob'] ?></td>
                <td>
                    <a href="edit_student.php">Edit</a>
                    |
                    <a href="delete_student.php?id=<?=$row['id']?>">Delete</a>
                </td>
            </tr>
        <?php } ?>

    </table>
</body>

</html>