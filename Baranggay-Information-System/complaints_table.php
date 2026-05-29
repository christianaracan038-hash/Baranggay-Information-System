<?php
include "includes/header.php";

// Establish database connection
$conn = mysqli_connect("localhost", "root", "", "Baranggay");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>

<div class="container mt-5">
    <h2 class="text-center">List of Complaints</h2>
    <a href="view_reports.php" class="btn btn-success text-white mb-3">Back</a>

    <!-- Complaints Table -->
    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>Resident Name</th>
                <th>Complaint Type</th>
                <th>Description</th>
                <th>Date Failed</th>
                <th>Status</th>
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
                            <form method='POST' action='update_complaint.php'>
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
                echo "<tr><td colspan='6' class='text-center'>No complaints found</td></tr>";
            }

            // Close the connection
            mysqli_close($conn);
            ?>
        </tbody>
    </table>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<?php include "includes/footer.php"; ?>
