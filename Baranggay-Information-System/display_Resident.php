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
    </style>
</head>
<body>
    <div class="main-content">
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-12">
                    <div class="row">
                        <!-- Card for Managing Residents -->
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title bg-info text-white p-2">Add Residents</h5>
                                    <p class="card-text">Manage and view the list of residents in the system.</p>
                                    <a href="manage.php" class="btn btn-primary">Click Here</a>
                                </div>
                            </div>
                        </div>

                        <!-- Card for Searching Residents -->
                        <div class="col-md-6 mb-4">
                            <div class="card">
                                <div class="card-body">
                                    <h5 class="card-title bg-info text-white p-2">Search Residents</h5>
                                    <p class="card-text">Search for specific residents based on various criteria.</p>
                                    <a href="search_resident.php" class="btn btn-primary">Click Here</a>
                                </div>
                            </div>
                        </div>
                    </div> <!-- End row -->
                </div>
            </div>
        </div>
    </div>

<?php include "includes/footer.php"; ?>
</body>
</html>
