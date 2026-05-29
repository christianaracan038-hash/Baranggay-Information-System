<?php
include "includes/header.php";
include "dbconn.php";

// Initialize search variable
$search = "";

// Check if the search form has been submitted
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $search = mysqli_real_escape_string($conn, $search);  // Sanitize user input

    // SQL query with search filter
    $select_query = "SELECT * FROM certificates WHERE Resident_name LIKE '%$search%' OR Certificate_type LIKE '%$search%'";
} else {
    // Default SQL query to fetch all records
    $select_query = "SELECT * FROM certificates";
}

$select_query_run = mysqli_query($conn, $select_query);
?>

<a href="certificates.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-4">Back</a>

<!-- Modal for Adding New Certificate -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h1 class="modal-title fs-5 text-white" id="exampleModalLabel">Add New Certificate</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="add_certificate.php"> <!-- Assuming add_certificate.php handles the addition -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="Resident_name" placeholder="Enter Resident Name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="Certificate_type" placeholder="Enter Certificate Type" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="date" class="form-control" name="Date_issued" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="date" class="form-control" name="valid_until" placeholder="Valid Until" required>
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

<!-- Main Container -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-center" style="color: #fff;">Manage Certificates</h4>
                    
                    <!-- Search Form -->
                    <form class="d-flex mt-3" method="GET" action="">
                        <input class="form-control me-2" type="search" name="search" placeholder="Search by Resident Name or Certificate Type" aria-label="Search" value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                        <button class="btn btn-outline-info" type="submit">Search</button> <!-- Reset Button -->
                    </form>
                </div>
                
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Resident Name</th>
                                    <th>Certificate Type</th>
                                    <th>Date Issued</th>
                                    <th>Valid Until</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                // Check if there are any records returned
                                if (mysqli_num_rows($select_query_run) > 0) {
                                    while ($row = mysqli_fetch_assoc($select_query_run)) {
                                        $id = $row['id'];
                                        $resident_name = $row['Resident_name'];
                                        $certificate_type = $row['Certificate_type'];
                                        $date_issued = $row['Date_issued'];
                                        $valid_until = $row['valid_until'];

                                        echo "<tr>";
                                        echo "<td>$resident_name</td>";
                                        echo "<td>$certificate_type</td>";
                                        echo "<td>$date_issued</td>";
                                        echo "<td>$valid_until</td>";
                                        echo "<td><a href='update_certificate.php?id=$id' class='btn btn-primary'>Edit</a></td>";
                                        echo "<td><a href='delete_certificate.php?id=$id' class='btn btn-danger' onclick='return confirm(\"Are you sure you want to delete this record?\")'>Delete</a></td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='text-center'>No certificates found matching your search.</td></tr>";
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

<!-- JavaScript and Bootstrap Bundle -->
<script src="path/to/bootstrap.bundle.min.js"></script>
<script src="path/to/jquery.min.js"></script>

<?php include "includes/footer.php"; ?>
