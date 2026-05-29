<?php
include "includes/header.php";

// Establish database connection
$conn = mysqli_connect("localhost", "root", "", "Baranggay");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Function to validate date (only allow 2024 or later)
function validate_date($date_failed) {
    // Convert the input date into a DateTime object
    $input_date = new DateTime($date_failed);
    // Create a DateTime object for January 1, 2024
    $min_date = new DateTime('2024-01-01');

    // Return true if the input date is on or after January 1, 2024
    return $input_date >= $min_date;
}

// Check if form is submitted for adding data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_data'])) {
    // Get the form values
    $resident_name = $_POST['Resident_name'];
    $complaint_type = $_POST['Complaint_type'];
    $description = $_POST['Description'];
    $date_failed = $_POST['Date_Failed'];
    $status = $_POST['Status'];

    // Validate the date
    if (!validate_date($date_failed)) {
        echo "<div class='alert alert-danger mt-3'>Error: The date must be 2024 or later.</div>";
    } else {
        // Prepare the SQL query to insert data
        $sql = "INSERT INTO complaints (Resident_name, Complaint_type, Description, Date_Failed, Status) VALUES (?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        // Bind the parameters and execute the query
        mysqli_stmt_bind_param($stmt, 'sssss', $resident_name, $complaint_type, $description, $date_failed, $status);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo "<div class='alert alert-success mt-3'>Complaint added successfully.</div>";
            header("Location: manage_complaints.php");
            exit();
        } else {
            echo "<div class='alert alert-danger mt-3'>Error inserting data.</div>";
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    }
}

// Check if form is submitted for updating data
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_data'])) {
    // Get the form values
    $id = $_POST['id'];
    $resident_name = $_POST['Resident_name'];
    $complaint_type = $_POST['Complaint_type'];
    $description = $_POST['Description'];
    $date_failed = $_POST['Date_Failed'];
    $status = $_POST['Status'];

    // Validate the date
    if (!validate_date($date_failed)) {
        echo "<div class='alert alert-danger mt-3'>Error: The date must be 2024 or later.</div>";
    } else {
        // Prepare the SQL query to update data
        $sql = "UPDATE complaints SET Resident_name = ?, Complaint_type = ?, Description = ?, Date_Failed = ?, Status = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);

        // Bind the parameters and execute the query
        mysqli_stmt_bind_param($stmt, 'sssssi', $resident_name, $complaint_type, $description, $date_failed, $status, $id);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            echo "<div class='alert alert-success mt-3'>Complaint updated successfully.</div>";
            header("Location: manage_complaints.php");
            exit();
        } else {
            echo "<div class='alert alert-danger mt-3'>Error updating data.</div>";
        
        }

        // Close the statement
        mysqli_stmt_close($stmt);
    }
}
?>

<!-- Table to Display Complaints with Modal Buttons -->
<div class="container mt-5 position-relative">
    <h2 class="text-center">List of Complaints</h2>
    <a href="display_complaints.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-2">Back</a>
    <button type="button" class="btn btn-info  text-white position-relative mb-2" data-bs-toggle="modal" data-bs-target="#exampleModal">
        Add Complaint
    </button>
    <a href="search_complaints.php" class="btn btn-info text-white mb-2">Search Complaint</a>
    <!-- Add Complaint Button in the Table -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Resident Name</th>
                <th>Complaint Type</th>
                <th>Description</th>
                <th>Date Failed</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Fetch complaints from the database
            $sql = "SELECT id, Resident_name, Complaint_type, Description, Date_Failed, Status FROM complaints";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['Resident_name']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Complaint_type']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Description']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Date_Failed']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['Status']) . "</td>";
                    echo "<td>";
                    // Add View and Edit buttons with links to the view and edit pages
                    echo "<a href='#' class='btn btn-info btn-sm' data-bs-toggle='modal' data-bs-target='#viewModal" . $row['id'] . "'>View</a> ";
                    echo "<a href='#' class='btn btn-primary btn-sm' data-bs-toggle='modal' data-bs-target='#editModal" . $row['id'] . "'>Edit</a>";
                    echo "</td>";
                    echo "</tr>";

                    // View Modal
                    echo "
                    <div class='modal fade' id='viewModal" . $row['id'] . "' tabindex='-1' aria-labelledby='viewModalLabel" . $row['id'] . "' aria-hidden='true'>
                      <div class='modal-dialog modal-dialog-centered modal-lg'>
                        <div class='modal-content'>
                          <div class='modal-header bg-info'>
                            <h1 class='modal-title fs-5 text-white' id='viewModalLabel" . $row['id'] . "'>Complaint Details</h1>
                            <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                          </div>
                          <div class='modal-body'>
                            <p><strong>Resident Name:</strong> " . htmlspecialchars($row['Resident_name']) . "</p>
                            <p><strong>Complaint Type:</strong> " . htmlspecialchars($row['Complaint_type']) . "</p>
                            <p><strong>Description:</strong> " . htmlspecialchars($row['Description']) . "</p>
                            <p><strong>Date Failed:</strong> " . htmlspecialchars($row['Date_Failed']) . "</p>
                            <p><strong>Status:</strong> " . htmlspecialchars($row['Status']) . "</p>
                          </div>
                          <div class='modal-footer'>
                            <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>
                          </div>
                        </div>
                      </div>
                    </div>";

                    // Edit Modal
                    echo "
                    <div class='modal fade' id='editModal" . $row['id'] . "' tabindex='-1' aria-labelledby='editModalLabel" . $row['id'] . "' aria-hidden='true'>
                      <div class='modal-dialog modal-dialog-centered modal-lg'>
                        <div class='modal-content'>
                          <div class='modal-header bg-primary'>
                            <h1 class='modal-title fs-5 text-white' id='editModalLabel" . $row['id'] . "'>Edit Complaint</h1>
                            <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                          </div>
                          <div class='modal-body'>
                            <form method='POST' action=''>
                                <input type='hidden' name='id' value='" . $row['id'] . "'>
                                <div class='row'>
                                    <div class='col-md-6'>
                                        <div class='form-group mt-3'>
                                            <input type='text' class='form-control' name='Resident_name' value='" . htmlspecialchars($row['Resident_name']) . "' required>
                                        </div>
                                    </div>
                                    <div class='col-md-6'>
                                        <div class='form-group mt-3'>
                                            <input type='text' class='form-control' name='Complaint_type' value='" . htmlspecialchars($row['Complaint_type']) . "' required>
                                        </div>
                                    </div>
                                    <div class='col-md-12'>
                                        <div class='form-group mt-3'>
                                            <textarea class='form-control' name='Description' required>" . htmlspecialchars($row['Description']) . "</textarea>
                                        </div>
                                    </div>
                                    <div class='col-md-6'>
                                        <div class='form-group mt-3'>
                                            <input type='date' class='form-control' name='Date_Failed' value='" . htmlspecialchars($row['Date_Failed']) . "' required>
                                        </div>
                                    </div>
                                    <div class='col-md-6'>
                                        <div class='form-group mt-3'>
                                            <select class='form-control' name='Status' required>
                                                <option value='Pending'" . ($row['Status'] == 'Pending' ? ' selected' : '') . ">Pending</option>
                                                <option value='Resolved'" . ($row['Status'] == 'Resolved' ? ' selected' : '') . ">Resolved</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div class='modal-footer mt-3'>
                                    <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>
                                    <button type='submit' name='update_data' class='btn btn-primary'>Update Complaint</button>
                                </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>";
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>No complaints found</td></tr>";
            }

            // Close the connection
            mysqli_close($conn);
            ?>
        </tbody>
    </table>
</div>

<!-- Modal for Adding Complaints -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h1 class="modal-title fs-5 text-white" id="exampleModalLabel">Add New Complaint</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="">
                    <div class="row">
                        <!-- Form fields -->
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="Resident_name" placeholder="Enter Resident Name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="Complaint_type" placeholder="Enter Complaint Type" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group mt-3">
                                <textarea class="form-control" name="Description" placeholder="Enter Description" required></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="date" class="form-control" name="Date_Failed" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <select class="form-control" name="Status" required>
                                    <option value="Pending">Pending</option>
                                    <option value="Resolved">Resolved</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer mt-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="save_data" class="btn btn-primary">Save Complaint</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<?php include "includes/footer.php"; ?>
