<?php
include "dbconn.php";

// Check if 'id' is provided in the query string
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Prepare and execute the delete query
    $delete_query = "DELETE FROM information WHERE id = ?";
    $stmt = mysqli_prepare($conn, $delete_query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    $delete_query_run = mysqli_stmt_execute($stmt);

    if ($delete_query_run) {
        // Redirect to the Manage page with a success message
        header("Location: Manage.php?message=Record deleted successfully");
        exit;
    } else {
        echo "Deletion failed: " . mysqli_error($conn);
    }
} else {
    // Handle case where 'id' is not provided
    echo "No ID provided.";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Confirmation</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>
<body>
    <div class="container mt-4">
        <h2>Record Deleted</h2>
        <p>The record has been deleted successfully.</p>
        <a href="Manage.php" class="btn btn-primary">Back to Manage</a>
    </div>
</body>
</html>
