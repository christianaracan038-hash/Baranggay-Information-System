<?php
include "includes/header.php";

// Function to validate date (only allow 2024 or later)
function validate_date($date_issued) {
    // Convert the input date into a DateTime object
    $input_date = new DateTime($date_issued);
    // Create a DateTime object for January 1, 2024
    $min_date = new DateTime('2024-01-01');

    // Return true if the input date is on or after January 1, 2024
    return $input_date >= $min_date;
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Establish database connection
    $conn = mysqli_connect("localhost", "root", "", "Baranggay");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Get the form values
    $resident_name = $_POST['Resident_name'];
    $clearance_type = $_POST['Clearance_type'];
    $date_issued = $_POST['Date_issued'];
    $status = $_POST['Status'];

    // Validate the date
    if (!validate_date($date_issued)) {
        echo "<div class='alert alert-danger mt-3'>Error: The date must be 2024 or later.</div>";
    } else {
        // Prepare the SQL query to insert data
        $sql = "INSERT INTO clearance (Resident_name, Clearance_type, Date_issued, Status) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        // Bind the parameters and execute the query
        mysqli_stmt_bind_param($stmt, 'ssss', $resident_name, $clearance_type, $date_issued, $status);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            header("Location: clearance.php"); // Refresh the page to show new entry
            exit();
        } else {
            echo "Error inserting data.";
        }

        // Close the statement and connection
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
}
?>


<a href="display_complaints.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-4">Back</a>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h1 class="modal-title fs-5 text-white" id="exampleModalLabel">Add New Clearance</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="Resident_name" placeholder="Enter Resident Name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="Clearance_type" placeholder="Enter Clearance Type" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="date" class="form-control" name="Date_issued" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                               <select class='form-control' name='Status' required>
                                         <option value='Pending'>Pending</option>
                                        <option value='Resolved'>Resolved</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer mt-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-center" style="color: #fff;">Manage Clearances</h4>
                    <button type="button" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Add New Clearance
                    </button>
                    <a href="search_clearance.php" class="btn btn-info text-white">Search Clearance</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Resident Name</th>
                                    <th>Clearance Type</th>
                                    <th>Date Issued</th>
                                    <th>Status</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                include "dbconn.php";
                                $select_query = "SELECT * FROM clearance";
                                $select_query_run = mysqli_query($conn, $select_query);

                                while ($row = mysqli_fetch_assoc($select_query_run)) {
                                    $id = $row['id'];
                                    $resident_name = $row['Resident_name'];
                                    $clearance_type = $row['Clearance_type'];
                                    $date_issued = $row['Date_issued'];
                                    $status = $row['Status'];

                                    echo "<tr>";
                                    echo "<td>$resident_name</td>";
                                    echo "<td>$clearance_type</td>";
                                    echo "<td>$date_issued</td>";
                                    echo "<td>$status</td>";
                                    echo "<td><a href='update_clearance.php?id=$id' class='btn btn-primary'>Update</a></td>";
                                    echo "<td><a href='delete_clearance.php?id=$id' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this clearance?');\">Delete</a></td>";
                                    echo "</tr>";
                                }
                            ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="path/to/bootstrap.bundle.min.js"></script>
<script src="path/to/jquery.min.js"></script>

<?php include "includes/footer.php"; ?>
