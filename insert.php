<?php

include "db_conn.php";

if (isset($_POST['submit'])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $specialization = $_POST['specialization'];
    $years = $_POST['years_experience'];
    $language = $_POST['preferred_language'];

    $sql = "INSERT INTO angrydoc (first_name, last_name, email, specialization, years_experience, preferred_language)
            VALUES ('$first_name', '$last_name', '$email', '$specialization', '$years', '$language')";

    if (mysqli_query($conn, $sql)) {
        echo "<h3>New record created successfully!</h3>";
        echo "<a href='index.php'>Register another person</a> | ";
        echo "<a href='view.php'>View List</a>";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}
?>