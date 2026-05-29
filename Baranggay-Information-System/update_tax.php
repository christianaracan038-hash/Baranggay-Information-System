<?php
include "includes/header.php";
include "dbconn.php";

// Check if the form is submitted
if (isset($_POST['update_tax'])) {
    $id = $_POST['id'];
    $resident_name = $_POST['Resident_name'];
    $tax = $_POST['tax_year'];
    $amount = $_POST['amount'];
    $date = $_POST['Date_paid'];

    // Prepare the update query
    $sql = "UPDATE tax SET Resident_name = ?, tax_year = ?, amount = ?, Date_paid = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ssssi', $resident_name, $tax, $amount, $date, $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: Resident_tax.php");
        exit();
    } else {
        echo "Error updating taxs.";
    }
    
    // Close the statement and connection
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}

// Fetch the certificate data to populate the form
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM tax WHERE id = $id";
    $query_run = mysqli_query($conn, $query);

    if (mysqli_num_rows($query_run) > 0) {
        $certificate = mysqli_fetch_assoc($query_run);
    } else {
        echo "tax details not found!";
    }
}
?>

<a href="Resident_tax.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-4">Back</a>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info">
                    <h4 class="text-white">Edit Tax</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="id" value="<?= $certificate['id'] ?>">
                        <div class="form-group mt-3">
                            <input type="text" class="form-control" name="Resident_name" value="<?= $certificate['Resident_name'] ?>" required>
                        </div>
                        <div class="form-group mt-3">
                            <input type="text" class="form-control" name="tax_year" value="<?= $certificate['tax_year'] ?>" required>
                        </div>
                        <div class="form-group mt-3">
                            <input type="tex" class="form-control" name="amount" value="<?= $certificate['amount'] ?>" required>
                        </div>
                        <div class="form-group mt-3">
                            <input type="date" class="form-control" name="Date_paid" value="<?= $certificate['Date_paid'] ?>" required>
                        </div>

                        <button type="submit" name="update_tax" class="btn btn-primary mt-3">Update Certificate</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
