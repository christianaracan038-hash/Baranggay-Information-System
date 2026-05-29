<?php
include "includes/header.php";  // Ensure this file contains necessary headers and opens HTML
include "side_bar.php";  // Include the sidebar

// Database connection
include "dbconn.php"; 

// Connect to the database
include "dbconn.php";

// Function to count total rows or based on conditions
function countResidents($conn, $condition = "") {
    $query = "SELECT COUNT(*) as total_information FROM information";
    
    // If there’s a condition, append it
    if (!empty($condition)) {
        $query .= " WHERE $condition";
    }
    
    // Execute the query
    $result = mysqli_query($conn, $query);
    
    // Fetch the result
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['total_information'];
    } else {
        return 0; // Return 0 if no results
    }
}

$total_residents = countResidents($conn);


function countComplaints($conn, $condition = "") {
    $query = "SELECT COUNT(*) as total_complaints FROM complaints";
    
    // If there’s a condition, append it
    if (!empty($condition)) {
        $query .= " WHERE $condition";
    }
    
    // Execute the query
    $result = mysqli_query($conn, $query);
    
    // Fetch the result
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['total_complaints'];
    } else {
        return 0; // Return 0 if no results
    }
}

$total_complaints = countComplaints($conn);

function countOfficals($conn, $condition = "") {
    $query = "SELECT COUNT(*) as total_officials FROM officials";
    
    // If there’s a condition, append it
    if (!empty($condition)) {
        $query .= " WHERE $condition";
    }
    
    // Execute the query
    $result = mysqli_query($conn, $query);
    
    // Fetch the result
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['total_officials'];
    } else {
        return 0; // Return 0 if no results
    }
}
$total_officals = countOfficals($conn);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Manage Residents</title>
    
    <link rel="stylesheet" href="css/dashboard.css">
    
    <style>
         /* Adjust card width */
         .card {
            width: 20rem;
            transition: transform 0.3s ease-in-out;
        }
        /* Hover and click animation */
        .card:hover {
            transform: scale(1.05);
        }
        .card:active {
            transform: scale(1.1);
        }
         h1 {
            font-size: 2.5rem; /* Increase font size */
            font-weight: bold; /* Make it bold */
            color: #007bff; /* Bootstrap primary color */
            text-align: center; /* Center the text */
            margin-bottom: 20px; /* Space below the header */
        }
        .header-container {
            margin-bottom: 40px; /* Additional space below the header section */
        }
        /* Custom spacing for rows */

    </style>
    
</head>
<body>
<div class="main-content">
    <div class="container mt-5">
       <h1>REPORTS OVERVIEW</h1>
       <br>
        <div class="row justify-content-center">
            <!-- Card for Managing Complaints -->
            <div class="col-md-3 mb-4">
                <div class="card" style="margin-right: 150px;">
                    <div class="card-body text-center">
                        <h5 class="card-title bg-info text-white">Total Residents</h5>
                        <p class="card-text">Manage and view the list of Residents in the system.</p>
                        <p class="card-text"><?php echo $total_residents; ?></p>
                        <a href="manage_table.php" class="btn btn-primary">Click Here</a>
                    </div>
                </div>
            </div>

            <!-- Card for Managing Clearance -->
            <div class="col-md-3 mb-4">
                <div class="card" style="margin-left: 30px;">
                    <div class="card-body text-center">
                        <h5 class="card-title bg-info text-white">Total Complaints</h5>
                        <p class="card-text">Manage and view the list of complaints in the system..</p>
                        <p class="card-text"><?php echo $total_complaints; ?></p>
                        <a href="Complaints_table.php" class="btn btn-primary">Click Here</a>
                    </div>
                </div>
            </div>

            <!-- Card for Managing Certificate -->
            <div class="col-md-3 mb-4">
                <div class="card" style="margin-left: 70px;">
                    <div class="card-body text-center">
                        <h5 class="card-title bg-info text-white">Manage Officials</h5>
                        <p class="card-text">Manage and view Officials for residents.</p>
                        <p class="card-text"><?php echo $total_officals; ?></p>
                        <a href="view_officials.php" class="btn btn-primary">Click Here</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



<?php include "includes/footer.php"; ?>