<?php
include "dbconn.php";

// Check if ID is set
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete the record
    $delete_query = "DELETE FROM clearance WHERE id = ?";
    $stmt = mysqli_prepare($conn, $delete_query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: clearance.php");
        exit();
    } else {
        echo "Error deleting record.";
    }
}
?>
