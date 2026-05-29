<?php
include "includes/header.php";
include "dbconn.php";

// Check if an ID is set in the URL for viewing details
$view_id = isset($_GET['view_id']) ? intval($_GET['view_id']) : 0;

// Fetch details if an ID is provided
$details = [];
if ($view_id) {
    $select_query = "SELECT * FROM clearance WHERE id = ?";
    $stmt = mysqli_prepare($conn, $select_query);
    mysqli_stmt_bind_param($stmt, 'i', $view_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $details = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}

// Handle Print Action
if (isset($_GET['print_id'])) {
    $print_id = intval($_GET['print_id']);
    header("Content-type: application/pdf");
    header("Content-Disposition: attachment; filename=clearance_$print_id.pdf");
    echo "<html><body>";
    // Fetch data for printing
    $select_query = "SELECT * FROM clearance WHERE id = ?";
    $stmt = mysqli_prepare($conn, $select_query);
    mysqli_stmt_bind_param($stmt, 'i', $print_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $print_data = mysqli_fetch_assoc($result);

    if ($print_data) {
        echo "<h1>Clearance Details</h1>";
        echo "<p><strong>Resident Name:</strong> " . htmlspecialchars($print_data['Resident_name']) . "</p>";
        echo "<p><strong>Clearance Type:</strong> " . htmlspecialchars($print_data['Clearance_type']) . "</p>";
        echo "<p><strong>Date Issued:</strong> " . htmlspecialchars($print_data['Date_issued']) . "</p>";
        echo "<p><strong>Status:</strong> " . htmlspecialchars($print_data['Status']) . "</p>";
    }
    echo "</body></html>";
    exit();
}

mysqli_close($conn);
?>

<!-- Modal for Viewing Details -->
<?php if ($view_id && $details): ?>
<div class="modal fade show" id="viewModal" tabindex="-1" aria-labelledby="viewModalLabel" aria-hidden="true" style="display: block; padding-right: 17px;">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h1 class="modal-title fs-5 text-white" id="viewModalLabel">Clearance Details</h1>
                <a href="add_clearance.php" class="btn-close" aria-label="Close"></a>
            </div>
            <div class="modal-body">
                <p><strong>Resident Name:</strong> <?php echo htmlspecialchars($details['Resident_name']); ?></p>
                <p><strong>Clearance Type:</strong> <?php echo htmlspecialchars($details['Clearance_type']); ?></p>
                <p><strong>Date Issued:</strong> <?php echo htmlspecialchars($details['Date_issued']); ?></p>
                <p><strong>Status:</strong> <?php echo htmlspecialchars($details['Status']); ?></p>
            </div>
            <div class="modal-footer">
                <a href="edit_clearance.php?id=<?php echo $view_id; ?>" class="btn btn-warning">Edit</a>
                <a href="add_clearance.php?print_id=<?php echo $view_id; ?>" class="btn btn-success">Print</a>
                <a href="add_clearance.php" class="btn btn-secondary">Close</a>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<a href="clearance.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-4">Back</a>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-center" style="color: #fff;">Manage Clearances</h4>
                </div>
                <div class="card-body">
                    <!-- Search Form -->
                    <form method="GET" action="" class="mb-3">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" placeholder="Search by Resident Name" value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                            <button class="btn btn-primary" type="submit">Search</button>
                        </div>

                    </form>

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>Resident Name</th>
                                    <th>Clearance Type</th>
                                    <th>Date Issued</th>
                                    <th>Status</th>
                                    <th>Edit</th>
                                    <th>Print</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                // Reconnect to the database
                                include "dbconn.php";

                                // Prepare the search query
                                $search = isset($_GET['search']) ? $_GET['search'] : '';
                                $search_query = "%$search%";
                                $select_query = "SELECT * FROM clearance WHERE Resident_name LIKE ?";
                                $stmt = mysqli_prepare($conn, $select_query);
                                mysqli_stmt_bind_param($stmt, 's', $search_query);
                                mysqli_stmt_execute($stmt);
                                $result = mysqli_stmt_get_result($stmt);

                                while ($row = mysqli_fetch_assoc($result)) {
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
                                    echo "<td><a href='update_clearance.php?id=$id' class='btn btn-warning'>Edit</a></td>";
                                    echo "<td><a href='add_clearance.php?print_id=$id' class='btn btn-success'>Print</a></td>";
                                    echo "</tr>";
                                }

                                mysqli_stmt_close($stmt);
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

<?php include "includes/footer.php"; ?>
