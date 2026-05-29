<?php
include "includes/header.php";  // Ensure this file contains necessary headers and opens HTML
// include "side_bar.php";  // Include the sidebar
include "dbconn.php";  // Make sure to have your dbconn.php file with proper connection details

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

// Count total residents
$total_residents = countResidents($conn);

// Count total males
$total_male = countResidents($conn, "gender = 'Male'");

// Count total females
$total_female = countResidents($conn, "gender = 'Female'");

// Count children under 18 (assuming you have a birthdate field)
$current_year = date("Y");
$children_under_18 = countResidents($conn, "YEAR(birthday) > " . ($current_year - 18));

// Count PWD (Person with Disability) where 'Yes' means PWD
$total_pwd = countResidents($conn, "Person_with_Disability = 'Yes'");

// Count senior citizens (assuming age is derived from birthday)
$total_senior = countResidents($conn, "YEAR(birthday) <= " . ($current_year - 60));

// Count voters where 'Yes' means they are voters
$total_voters = countResidents($conn, "Voters_status = 'Yes'");

$total_senior = countResidents($conn, "age >= '60'");

// Select query to fetch officials' data
$select_query = "SELECT * FROM officials";
$select_query_run = mysqli_query($conn, $select_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/dashboard.css">
    <style>
        /* CSS for fixed sidebar and dashboard */
        .officials {
            position: fixed;
            top: 0;
            right: 0;
            height: 100vh;
            width: 300px; /* Adjust width as needed */
            background: #f8f9fa; /* Background color */
            overflow-y: auto; /* Allows scrolling if officials content exceeds viewport height */
        }
    </style>
</head>
<body>
<div class="sidebar">
    <?php include 'side_bar.php'; ?>
</div>

<div class="content">
    <!-- Welcome Dashboard Card -->
    <div class="card mb-4">
        <div class="card-body">
            <h1 class="card-title">Welcome Admin!</h1>
            <p class="card-text">Barangay Information System!</p>
        </div>
    </div>

    <!-- Total Residents and Other Stats -->
    <div class="row mb-5">
        <!-- Total Residents Card -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Total Residents</h5>
                    <p class="card-text"><?php echo $total_residents; ?></p>
                </div>
            </div>
        </div>

        <!-- Male Residents Card -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Male</h5>
                    <p class="card-text"><?php echo $total_male; ?></p>
                </div>
            </div>
        </div>

        <!-- Female Residents Card -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h6 class="card-title">Female</h6>
                    <p class="card-text"><?php echo $total_female; ?></p>
                </div>
            </div>
        </div>

        <!-- Children Under 18 Card -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Children under 18</h5>
                    <p class="card-text"><?php echo $children_under_18; ?></p>
                </div>
            </div>
        </div>

        <!-- PWD Card -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">PWD</h5>
                    <p class="card-text"><?php echo $total_pwd; ?></p>
                </div>
            </div>
        </div>

        <!-- Senior Citizens Card -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Senior</h5>
                    <p class="card-text"><?php echo $total_senior; ?></p>
                </div>
            </div>
        </div>

        <!-- Voters Card -->
        <div class="col-md-4 mb-4">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Voters</h5>
                    <p class="card-text"><?php echo $total_voters; ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Officials Display on the Right Side -->
<div class="officials p-4">
    <h3 class="mb-4"> Officials</h3>
    <!-- Officials List -->
    <div class="d-flex flex-column">
        <?php
        // Check if data is available
        if (mysqli_num_rows($select_query_run) > 0) {
            // Generate cards for each official
            while ($row = mysqli_fetch_assoc($select_query_run)) {
                $id = $row['id'];
                $picture = $row['photo'];  // Assuming 'photo' is the column for the image URL/path
                $name = $row['name'];
                $position = $row['position'];
        ?>
        <div class="card mb-3">
            <img src="<?php echo $picture ? $picture : 'path/to/default-image.jpg'; ?>" alt="Profile Picture" class="card-img-top" style="width: 100%; height: 150px; object-fit: cover;">
            <div class="card-body">
                <h5 class="card-title"><?php echo $name; ?></h5>
                <p class="card-text"><?php echo $position; ?></p>
                <!-- View Button to Trigger Modal -->
                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#viewOfficialModal<?php echo $id; ?>">View</button>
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
                        <p><strong>Position:</strong> <?php echo $position; ?></p>
                        <!-- Add other details if available -->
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

<!-- Bootstrap JS (for modal functionality) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>

<?php include "includes/footer.php"; ?>  <!-- Ensure this file closes HTML and includes necessary footers -->
</body>
</html>
