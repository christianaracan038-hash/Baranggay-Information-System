<?php
include "dbconn.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare the delete query
    $delete_query = "DELETE FROM officials WHERE id = ?";
    $stmt = mysqli_prepare($conn, $delete_query);
    mysqli_stmt_bind_param($stmt, 'i', $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: Add_officials.php");
    } else {
        echo "Error deleting data!";
    }
}

?>
