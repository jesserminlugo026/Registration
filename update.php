<?php
include "db_conn.php";
$id = $_GET['id'];


if (isset($_POST['submit'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $specialization = $_POST['specialization'];
    $years = $_POST['years_experience'];
    $language = $_POST['preferred_language'];

    $sql = "UPDATE angrydoc SET 
            first_name='$first_name', 
            last_name='$last_name', 
            email='$email', 
            specialization='$specialization',
            years_experience='$years',
            preferred_language='$language' 
            WHERE id=$id";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: view.php"); 
    } else {
        echo "Failed: " . mysqli_error($conn);
    }
}


$sql = "SELECT * FROM angrydoc WHERE id = $id LIMIT 1";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Professional</title>
</head>
<body>
    <h2>Edit User Information</h2>
    
    <form action="" method="post">
        <label>First Name:</label><br>
        <input type="text" name="first_name" value="<?php echo $row['first_name'] ?>"><br><br>

        <label>Last Name:</label><br>
        <input type="text" name="last_name" value="<?php echo $row['last_name'] ?>"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?php echo $row['email'] ?>"><br><br>

        <label>Specialization:</label><br>
        <input type="text" name="specialization" value="<?php echo $row['specialization'] ?>"><br><br>

        <label>Years of Experience:</label><br>
        <input type="number" name="years_experience" value="<?php echo $row['years_experience'] ?>"><br><br>

        <label>Preferred Language:</label><br>
        <input type="text" name="preferred_language" value="<?php echo $row['preferred_language'] ?>"><br><br>

        <button type="submit" name="submit">Update</button>
        <a href="view.php">Cancel</a>
    </form>
</body>
</html>