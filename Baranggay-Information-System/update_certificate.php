<?php
include "includes/header.php";
include "dbconn.php";

// Check if the form is submitted
if (isset($_POST['update_certificate'])) {
    $id = $_POST['id'];
    $resident_name = $_POST['Resident_name'];
    $certificate_type = $_POST['Certificate_type'];
    $date_issued = $_POST['Date_issued'];
    $valid_until = $_POST['Valid_until'];

    // Prepare the update query
    $sql = "UPDATE certificates SET Resident_name = ?, Certificate_type = ?, Date_issued = ?, valid_until = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, 'ssssi', $resident_name, $certificate_type, $date_issued, $valid_until, $id);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Location: certificates.php");
        exit();
    } else {
        echo "Error updating certificate.";
    }
    
    // Close the statement and connection
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}

// Fetch the certificate data to populate the form
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM certificates WHERE id = $id";
    $query_run = mysqli_query($conn, $query);

    if (mysqli_num_rows($query_run) > 0) {
        $certificate = mysqli_fetch_assoc($query_run);
    } else {
        echo "Certificate not found!";
    }
}
?>

<a href="certificates.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-4">Back</a>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-info">
                    <h4 class="text-white">Edit Certificate</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="id" value="<?= $certificate['id'] ?>">
                        <div class="form-group mt-3">
                            <input type="text" class="form-control" name="Resident_name" value="<?= $certificate['Resident_name'] ?>" required>
                        </div>
                        <div class="form-group mt-3">
                            <input type="text" class="form-control" name="Certificate_type" value="<?= $certificate['Certificate_type'] ?>" required>
                        </div>
                        <div class="form-group mt-3">
                            <input type="date" class="form-control" name="Date_issued" value="<?= $certificate['Date_issued'] ?>" required>
                        </div>
                        <div class="form-group mt-3">
                            <input type="date" class="form-control" name="Valid_until" value="<?= $certificate['valid_until'] ?>" required>
                        </div>

                        <button type="submit" name="update_certificate" class="btn btn-primary mt-3">Update Certificate</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
