<?php
include "includes/header.php";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Establish database connection
    $conn = mysqli_connect("localhost", "root", "", "Baranggay");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Get the form values and ensure they are not null or empty
    $resident_name = isset($_POST['Resident_name']) ? $_POST['Resident_name'] : null;
    $tax = isset($_POST['tax_year']) ? $_POST['tax_year'] : null;
    $amount = isset($_POST['amount']) ? $_POST['amount'] : null;
    $date = isset($_POST['Date_paid']) ? $_POST['Date_paid'] : null;

    // Basic validation to check for missing fields
    if ($resident_name && $tax && $amount && $date) {
        // Prepare the SQL query to insert data
        $sql = "INSERT INTO tax (Resident_name, tax_year, amount, Date_paid) VALUES (?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        // Bind the parameters and execute the query
        mysqli_stmt_bind_param($stmt, 'ssss', $resident_name, $tax, $amount, $date);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            header("Location: Resident_tax.php"); // Redirect to refresh the page
            exit();
        } else {
            echo "Error inserting data.";
        }

        // Close the prepared statement
        mysqli_stmt_close($stmt);
    } else {
        echo "Please fill in all the fields.";
    }

    // Close the database connection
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
                                <input type="text" class="form-control" name="tax_year" placeholder="Enter Tax Year" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-4">
                    
                                <input type="number" class="form-control" name="amount" placeholder="Enter Amount" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <label for="">Date_paid</label>
                                <input type="date" class="form-control" name="Date_paid" required>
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
                        Add New Tax
                    </button>
                    <a href="search_tax.php" class="btn btn-info text-white">Search Tax</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Resident Name</th>
                                    <th>Tax Year</th>
                                    <th>Amount</th>
                                    <th>Date Paid</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                include "dbconn.php";
                                $select_query = "SELECT * FROM tax";
                                $select_query_run = mysqli_query($conn, $select_query);

                                while ($row = mysqli_fetch_assoc($select_query_run)) {
                                    $id = $row['id'];
                                    $resident_name = $row['Resident_name'];
                                    $tax = $row['tax_year'];
                                    $amount = $row['amount'];
                                    $date =  $row['Date_paid'];

                                    echo "<tr>";
                                    echo "<td>$resident_name</td>";
                                    echo "<td>$tax</td>";
                                    echo "<td>$amount</td>";
                                    echo "<td>$date</td>";
                                    echo "<td><a href='update_tax.php?id=$id' class='btn btn-primary'>Update</a></td>";
                                    echo "<td><a href='delete_tax.php?id=$id' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this Tax?');\">Delete</a></td>";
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
