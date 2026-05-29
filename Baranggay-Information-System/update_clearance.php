<?php
// Include header and DB connection
include "includes/header.php";
include "dbconn.php";

// Function to validate date (only allow 2024 or later)
function validate_date($date_issued) {
    // Convert the input date into a DateTime object
    $input_date = new DateTime($date_issued);
    // Create a DateTime object for January 1, 2024
    $min_date = new DateTime('2024-01-01');

    // Return true if the input date is on or after January 1, 2024
    return $input_date >= $min_date;
}

// Check if ID is set
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch the existing data
    $select_query = "SELECT * FROM clearance WHERE id = ?";
    $stmt = mysqli_prepare($conn, $select_query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Get updated values
        $resident_name = $_POST['Resident_name'];
        $clearance_type = $_POST['Clearance_type'];
        $date_issued = $_POST['Date_issued'];
        $status = $_POST['Status'];

        // Validate the date
        if (!validate_date($date_issued)) {
            echo "<div class='alert alert-danger mt-3'>Error: The date must be 2024 or later.</div>";
        } else {
            // Update the data
            $update_query = "UPDATE clearance SET Resident_name = ?, Clearance_type = ?, Date_issued = ?, Status = ? WHERE id = ?";
            $stmt = mysqli_prepare($conn, $update_query);
            mysqli_stmt_bind_param($stmt, 'ssssi', $resident_name, $clearance_type, $date_issued, $status, $id);
            mysqli_stmt_execute($stmt);

            if (mysqli_stmt_affected_rows($stmt) > 0) {
                header("Location: clearance.php");
                exit();
            } else {
                echo "Error updating data.";
            }
        }
    }
}
?>


<!-- HTML form for updating clearance -->
<a href="clearance.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-2">Back</a>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-center">Update Clearance</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="form-group mt-3">
                            <input type="text" class="form-control" name="Resident_name" value="<?php echo $row['Resident_name']; ?>" required>
                        </div>
                        <div class="form-group mt-3">
                            <input type="text" class="form-control" name="Clearance_type" value="<?php echo $row['Clearance_type']; ?>" required>
                        </div>
                        <div class="form-group mt-3">
                            <input type="date" class="form-control" name="Date_issued" value="<?php echo $row['Date_issued']; ?>" required>
                        </div>
                        <div class="form-group mt-3">
                            <label for="Status">Status</label>
                            <select class="form-control" name="Status" id="Status" required>
                                <option value="Resolve" <?php echo ($row['Status'] == 'Resolve') ? 'selected' : ''; ?>>Resolve</option>
                                <option value="Pending" <?php echo ($row['Status'] == 'Pending') ? 'selected' : ''; ?>>Pending</option>
                            </select>
                        </div>
                        <div class="modal-footer mt-3">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
