<?php
include "includes/header.php";  // Ensure this file contains necessary headers and opens HTML
include "side_bar.php";  // Include the sidebar

// Database connection
include "dbconn.php";  // Make sure to have your dbconn.php file with proper connection details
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
        /* Custom spacing for rows */
        .spacing {
            margin-bottom: 5in; /* Space between top and bottom rows */
        }
    </style>
</head>
<body>
<div class="main-content">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <!-- Top Row: Manage Complaints and Manage Clearance -->
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title bg-info text-white">Manage Complaints</h5>
                        <p class="card-text">Manage and view the list of complaints in the system.</p>
                        <a href="manage_complaints.php" class="btn btn-primary">Click Here</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card" style="margin-left: 150px;"> <!-- Add left margin here -->
                    <div class="card-body">
                        <h5 class="card-title bg-info text-white">Manage Clearance</h5>
                        <p class="card-text">Search for specific residents based on various criteria.</p>
                        <a href="clearance.php" class="btn btn-primary">Click Here</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center spacing">
            <!-- Bottom Row: Manage Certificate and Manage Community Tax -->
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title bg-info text-white">Manage Certificate</h5>
                        <p class="card-text">Manage and view certificates for residents.</p>
                        <a href="certificates.php" class="btn btn-primary">Click Here</a>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-4">
                <div class="card" style="margin-left: 150px;">
                    <div class="card-body">
                        <h5 class="card-title bg-info text-white">Manage Community Tax</h5>
                        <p class="card-text">Manage and view community tax information.</p>
                        <a href="Resident_tax.php" class="btn btn-primary">Click Here</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
</body>
</html>
