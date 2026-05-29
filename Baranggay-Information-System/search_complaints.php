<?php
// Include your header
include "includes/header.php";

// Database connection
$conn = mysqli_connect("localhost", "root", "", "Baranggay");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Initialize the search term
$search_term = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

// Prepare SQL statement for searching complaints
$search_query = "SELECT * FROM complaints WHERE complaint_type LIKE '%$search_term%' OR Description LIKE '%$search_term%'";

// Execute the query
$search_result = mysqli_query($conn, $search_query);
?>

<!-- Search Form -->
<div class="container mt-3 position-relative">
    <h2 class="text-center">List of Complaints</h2>
    <a href="manage_complaints.php" class="btn btn-info text-white position-absolute top-0 end-0 mt-2 me-2">Back</a>

    <form method="GET" action="" class="mt-3">
        <div class="container mt-3">
            <input type="text" class="form-control" id="searchInput" name="search" value="<?php echo htmlspecialchars($search_term); ?>" placeholder="Search by Complaint Type or Description">
            <button type="submit" class="btn btn-primary mt-3">Search</button>
        </div>
    </form>
</div>

<!-- Complaints Data Table -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-info">
                    <h4 class="text-center">COMPLAINTS LIST</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Complaint Type</th>
                                    <th>Description</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Details</th> <!-- New View column -->
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                if ($search_result && mysqli_num_rows($search_result) > 0) {
                                    while ($row = mysqli_fetch_assoc($search_result)) {
                                        echo "<tr>";
                                        echo "<td>" . htmlspecialchars($row['Resident_name']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['complaint_type']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['Description']) . "</td>";
                                        echo "<td>" . htmlspecialchars($row['Date_failed']) . "</td>";
                                        echo "<td><button type='button' class='btn btn-info' data-bs-toggle='modal' data-bs-target='#viewComplaintModal" . $row['id'] . "'>View</button></td>"; // View button
                                        echo "</tr>";

                                        // Add Modal for each complaint
                                        echo "
                                        <div class='modal fade' id='viewComplaintModal" . $row['id'] . "' tabindex='-1' aria-labelledby='viewComplaintModalLabel' aria-hidden='true'>
                                          <div class='modal-dialog modal-lg'>
                                            <div class='modal-content'>
                                              <div class='modal-header'>
                                                <h5 class='modal-title' id='viewComplaintModalLabel'>Complaint Details</h5>
                                                <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                                              </div>
                                              <div class='modal-body'>
                                                <p><strong>Complaint Type:</strong> " . htmlspecialchars($row['Resident_name']) . "</p>
                                                <p><strong>Complaint Type:</strong> " . htmlspecialchars($row['complaint_type']) . "</p>
                                                <p><strong>Description:</strong> " . htmlspecialchars($row['Description']) . "</p>
                                                <p><strong>Date:</strong> " . htmlspecialchars($row['Date_failed']) . "</p>
                                              </div>
                                              <div class='modal-footer'>
                                                <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>
                                              </div>
                                            </div>
                                          </div>
                                        </div>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6'>No records found</td></tr>";
                                }

                                // Close the database connection
                                mysqli_close($conn);
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS and dependencies -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php include "includes/footer.php"; ?>
