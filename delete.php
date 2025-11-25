<?php
include "db_conn.php";


if (isset($_GET['id'])) {
    $id = $_GET['id'];


    $sql = "DELETE FROM angrydoc WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result) {

        header("Location: view.php");
    } else {
        echo "Failed: " . mysqli_error($conn);
    }
}
?>