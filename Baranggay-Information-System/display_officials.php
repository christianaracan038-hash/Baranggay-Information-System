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
    <title>Manage Officials</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
     
</head>
<body>

<!-- Content -->
<div class="content">
<h3 class="">Manage Officials</h3>
<p>This is where you can manage officials information</p>
<a href="Add_officials.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-4">Add Officials</a>
    <div class="container mt-5">
        <div class="row">
            <?php
            // Select query to fetch officials' data
            $select_query = "SELECT * FROM officials";
            $select_query_run = mysqli_query($conn, $select_query);

            // Check if data is available
            if (mysqli_num_rows($select_query_run) > 0) {
                // Generate cards for each official
                while ($row = mysqli_fetch_assoc($select_query_run)) {
                    $id = $row['id'];
                    $picture = $row['photo'];  // Assuming 'photo' is the column for the image URL/path
                    $name = $row['name'];
                    $age = $row['age'];
                    $position = $row['position'];
                    $birthday = $row['Birthday'];
                    $team_start = $row['Team_start'];
                    $team_end = $row['Team_end'];
            ?>
                <div class="col-md-4">
                    <div class="card text-center mb-4 p-5">
                        <!-- Official's Profile Picture -->
                        <img src="<?php echo $picture ? $picture : 'path/to/default-image.jpg'; ?>" alt="Profile Picture" class="card-img-top" style="width: 100%; height: 300px; object-fit: cover;">
                        
                        <div class="card-body">
                            <h5 class="card-title"><?php echo $name; ?></h5>
                            <p class="card-text"><?php echo $position; ?></p>
                            <!-- View Button to Trigger Modal -->
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewOfficialModal<?php echo $id; ?>">View</button>
                        </div>
                    </div>
                </div>

                <!-- Modal for Viewing Official's Details -->
                <div class="modal fade" id="viewOfficialModal<?php echo $id; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="exampleModalLabel">Official Details</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Display Official's Details -->
                                <img src="<?php echo $picture ? $picture : 'path/to/default-image.jpg'; ?>" alt="Profile Picture" class="img-fluid mb-3" style="width: 100%; height: auto;">
                                <p><strong>Name:</strong> <?php echo $name; ?></p>
                                <p><strong>Age:</strong> <?php echo $age; ?></p>
                                <p><strong>Position:</strong> <?php echo $position; ?></p>
                                <p><strong>Birthday:</strong> <?php echo $birthday; ?></p>
                                <p><strong>Team Start:</strong> <?php echo $team_start; ?></p>
                                <p><strong>Team End:</strong> <?php echo $team_end; ?></p>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php
                }
            } else {
                echo "<p>No officials found.</p>";
            }
            ?>
        </div>
    </div>
</div>

<!-- Bootstrap JS (for modal functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
