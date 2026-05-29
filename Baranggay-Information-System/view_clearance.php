<?php
include "dbconn.php";

// Check if ID is set
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch the record
    $select_query = "SELECT * FROM clearances WHERE id = ?";
    $stmt = mysqli_prepare($conn, $select_query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        echo "<p><strong>Resident Name:</strong> " . htmlspecialchars($row['Resident_name']) . "</p>";
        echo "<p><strong>Clearance Type:</strong> " . htmlspecialchars($row['Clearance_type']) . "</p>";
        echo "<p><strong>Date Issued:</strong> " . htmlspecialchars($row['Date_issued']) . "</p>";
        echo "<p><strong>Status:</strong> " . htmlspecialchars($row['Status']) . "</p>";
    } else {
        echo "No details found.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>
