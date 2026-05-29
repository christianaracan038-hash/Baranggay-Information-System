<?php
include "includes/header.php";
include "dbconn.php"; // Ensure the database connection is included

// Fetch search results if the form is submitted
$search_query = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $search_term = $_POST['search_term'];
    $search_query = "SELECT * FROM information WHERE Firstname LIKE ? OR Lastname LIKE ? OR Nickname LIKE ?";
    $stmt = mysqli_prepare($conn, $search_query);
    $search_term_wildcard = "%$search_term%";
    mysqli_stmt_bind_param($stmt, 'sss', $search_term_wildcard, $search_term_wildcard, $search_term_wildcard);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
} else {
    $result = mysqli_query($conn, "SELECT * FROM information");
}

?>
<a href="display_Resident.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-4">Back</a>
<!-- Search Form -->
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-center" style="color: #fff;">Search Residents</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="">
                        <div class="input-group mb-3">
                            <input type="text" class="form-control" name="search_term" placeholder="Enter name to search" required>
                            <button class="btn btn-primary" type="submit">Search</button>
                        </div>
                    </form>
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>PHOTO</th>
                                    <th>Firstname</th>
                                    <th>Lastname</th>
                                    <th>Nickname</th>
                                    <th>View</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                while ($row = mysqli_fetch_assoc($result)) {
                                    $id = $row['id'];
                                    $picture = $row['photo'];
                                    $name = $row['Firstname'];
                                    $middle = $row['Lastname'];
                                    $nickname = $row['Nickname'];

                                    echo "<tr>";

                                    // Picture before the Firstname
                                    if (!empty($picture)) {
                                        echo "<td><img src='$picture' alt='Profile Picture' style='width: 100px; height: auto;'></td>";
                                    } else {
                                        echo "<td>No Image</td>";
                                    }

                                    // Remaining data
                                    echo "<td>$name</td>";
                                    echo "<td>$middle</td>";
                                    echo "<td>$nickname</td>";

                                    // View button
                                    echo "<td><button class='btn btn-info' data-bs-toggle='modal' data-bs-target='#viewModal$id'>View</button></td>";

                                    echo "</tr>";

                                    // Modal for each row
                                    echo "
                                    <div class='modal fade' id='viewModal$id' tabindex='-1' aria-labelledby='viewModalLabel$id' aria-hidden='true'>
                                        <div class='modal-dialog modal-lg'>
                                            <div class='modal-content'>
                                                <div class='modal-header bg-info'>
                                                    <h1 class='modal-title fs-5 text-white' id='viewModalLabel$id'>Resident Details</h1>
                                                    <button type='button' class='btn-close' data-bs-dismiss='modal' aria-label='Close'></button>
                                                </div>
                                                <div class='modal-body'>
                                                    <div class='row'>
                                                        <div class='col-md-4'>
                                                            <img src='{$row['photo']}' alt='Profile Picture' class='img-fluid'>
                                                        </div>
                                                        <div class='col-md-8'>
                                                            <p><strong>Firstname:</strong> {$row['Firstname']}</p>
                                                            <p><strong>Lastname:</strong> {$row['Lastname']}</p>
                                                            <p><strong>Nickname:</strong> {$row['Nickname']}</p>
                                                            <p><strong>Gender:</strong> {$row['Gender']}</p>
                                                            <p><strong>Birthday:</strong> {$row['Birthday']}</p>
                                                            <p><strong>Place of Birth:</strong> {$row['PlaceofBirth']}</p>
                                                            <p><strong>Civil Status:</strong> {$row['Civil_status']}</p>
                                                            <p><strong>Religion:</strong> {$row['Religion']}</p>
                                                            <p><strong>Lot Number:</strong> {$row['Lotnumber']}</p>
                                                            <p><strong>Purok:</strong> {$row['Purok']}</p>
                                                            <p><strong>Resident Status:</strong> {$row['Resident_status']}</p>
                                                            <p><strong>Voter's Status:</strong> {$row['Voters_status']}</p>
                                                            <p><strong>Person with Disability:</strong> {$row['Person_with_Disability']}</p>
                                                            <p><strong>Email:</strong> {$row['email']}</p>
                                                            <p><strong>Phone Number:</strong> {$row['phone_number']}</p>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class='modal-footer'>
                                                    <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    ";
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
