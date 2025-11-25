<?php
include "db_conn.php";
$sql = "SELECT * FROM angrydoc";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Professionals</title>
    <style>
        table { border-collapse: collapse; width: 100%; }
        th, td { text-align: left; padding: 8px; border-bottom: 1px solid #ddd; }
        th { background-color: #f2f2f2; }
        .btn-danger { color: red; text-decoration: none; }
        .btn-primary { color: blue; text-decoration: none; }
    </style>
</head>
<body>

    <h2>Registered Professionals</h2>
    <a href="index.php">Add New User</a><br><br>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Email</th>
                <th>Specialization</th>
                <th>Action</th> </tr>
        </thead>
        <tbody>
            <?php 
            if (mysqli_num_rows($result) > 0) {
                while($row = mysqli_fetch_assoc($result)) { 
            ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['first_name']; ?></td>
                    <td><?php echo $row['last_name']; ?></td>
                    <td><?php echo $row['email']; ?></td>
                    <td><?php echo $row['specialization']; ?></td>
                    <td>
                        <a href="update.php?id=<?php echo $row['id']; ?>" class="btn-primary">Edit</a>
                        &nbsp;
                        <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn-danger">Delete</a>
                    </td>
                </tr>
            <?php 
                }
            } else {
                echo "<tr><td colspan='6'>No users found</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>