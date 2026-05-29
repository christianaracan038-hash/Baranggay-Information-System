<?php
include "includes/header.php";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Establish database connection
    $conn = mysqli_connect("localhost", "root", "", "Baranggay");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Get the form values
    $resident_name = $_POST['Resident_name'];
    $certificate_type = $_POST['Certificate_type'];
    $date_issued = $_POST['Date_issued'];
    $valid_until = $_POST['Valid_until'];

    // Prepare the SQL query to insert data
    $sql = "INSERT INTO certificates (Resident_name, Certificate_type, Date_issued, valid_until) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    // Bind the parameters and execute the query
    mysqli_stmt_bind_param($stmt, 'ssss', $resident_name, $certificate_type, $date_issued, $valid_until);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: certificates.php"); // Refresh the page to show new entry
        exit();
    } else {
        echo "Error inserting data.";
    }

    // Close the connection
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>

<a href="display_complaints.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-4">Back</a>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h1 class="modal-title fs-5 text-white" id="exampleModalLabel">Add New Certificate</h1>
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
                                <input type="text" class="form-control" name="Certificate_type" placeholder="Enter Certificate Type" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-4">
                                <label for="">Date_issued</label>
                                <input type="date" class="form-control" name="Date_issued" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <label for="">Valid_until</label>
                                <input type="date" class="form-control" name="Valid_until" required>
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
                    <h4 class="text-center" style="color: #fff;">Manage Certificates</h4>
                    <button type="button" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Add New Certificate
                    </button>
                    <a href="search_certificates.php" class="btn btn-info text-white">Search Certificate</a>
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
                                include "dbconn.php";
                                $select_query = "SELECT * FROM certificates";
                                $select_query_run = mysqli_query($conn, $select_query);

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
                                    echo "<td><a href='update_certificate.php?id=$id' class='btn btn-primary'>Update</a></td>";
                                    echo "<td><a href='delete_certificate.php?id=$id' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this certificates?');\">Delete</a></td>";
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
