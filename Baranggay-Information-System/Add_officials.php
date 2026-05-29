<?php
include "includes/header.php";
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Establish database connection
    $conn = mysqli_connect("localhost", "root", "", "Baranggay");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Get the form values, including checkboxes
    $name = $_POST['name'];
    $age = $_POST['age'];
    $position = $_POST['position'];
    $birthday = $_POST['Birthday'];
    $Team_start = $_POST['Team_start'];
    $Team_end = $_POST['Team_end'];

    // Handle file upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
        $picture = $_FILES['photo']['name'];
        $picture_tmp = $_FILES['photo']['tmp_name'];
        $picture_path = 'uploads/' . $picture;
        
        move_uploaded_file($picture_tmp, $picture_path);
    } else {
        $picture_path = null;
    }

    // Prepare the SQL query to insert data
    $sql = "INSERT INTO officials (name, age, Birthday, Team_start, Team_end, photo, position) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    // Bind the parameters and execute the query
    mysqli_stmt_bind_param($stmt, 'sssssss', $name, $age, $birthday, $Team_start, $Team_end, $picture_path, $position);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Loation: Add_officials.php");
    } else {
        echo "Error inserting data.";
    }

    // Close the connection
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}

?>



<a href="display_officials.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-4">Back</a>

<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- Add modal-lg for wider modal -->
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h1 class="modal-title fs-5 text-white" id="exampleModalLabel">Add New officials?</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="row">
                        <!-- First row with 3 input fields -->
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="name" placeholder="Enter Name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="number" class="form-control" name="age" placeholder="Enter Age" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <label for="">Birthday</label>
                                <input type="date" class="form-control" name="Birthday" placeholder="Enter Birthday" required>
                            </div>
                        </div>
                    </div> <!-- Close row -->

                    <div class="row">
                        <!-- Second row with 2 input fields -->
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <label for="">Team Started</label>
                                <input type="date" class="form-control" name="Team_start" placeholder="Enter Team Start" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <label for="">Team End</label>
                                <input type="date" class="form-control" name="Team_end" placeholder="Enter Team end" required>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <label for="photo" class="form-label">Upload Profile Picture</label>
                                <input type="file" class="form-control" name="photo" id="photo" accept="image/*" required>
                            </div>
                        </div>
                    </div> <!-- Close row -->

                    
                    <div class="row">
                        <!-- Second row with 3 input fields -->
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="position" placeholder="Enter Position" required>
                            </div>
                        </div>
                    </div> <!-- Close row -->

                    <div class="modal-footer mt-3">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" name="save_data" class="btn btn-primary">Save changes</button>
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
                    <h4 class="text-center" style="color: #fff;">CREATE READ UPDATE DELETE</h4>
                    <div class="alert alert-danger <?php if (empty($alertMessage))
                        echo 'd-none'; ?>">
                        <?php echo $alertMessage; ?>
                    </div>
                    <button type="button" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Add New Officials
                    </button>

                        <a href="search_officials.php" class="btn btn-info text-white">Search Offials</a>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>PHOTO</th>
                                    <th>name</th>
                                    <th>Position</th>
                                    <th>age</th>
                                    <th>Birthday</th>
                                    <th>Team Start</th>
                                    <th>Team End</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                include "dbconn.php";
                                $select_query = "SELECT * FROM officials";
                                $select_query_run = mysqli_query($conn, $select_query);

                                while ($row = mysqli_fetch_assoc($select_query_run)) {
                                    $id = $row['id'];
                                    $picture = $row['photo'];
                                    $name = $row['name'];
                                    $age = $row['age'];
                                    $position = $row['position'];
                                    $birthday = $row['Birthday'];
                                    $Team_start = $row['Team_start'];
                                    $Team_end = $row['Team_end'];

                                    echo "<tr>";

                                    // Picture before the Firstname
                                    if (!empty($picture)) {
                                        echo "<td><img src='$picture' alt='Profile Picture' style='width: 100px; height: auto;'></td>";
                                    } else {
                                        echo "<td>No Image</td>";
                                    }

                                    // Remaining data
                                    echo "<td>$name</td>";
                                    echo "<td>$age</td>";
                                    echo "<td>$position</td>";
                                    echo "<td>$birthday</td>";
                                    echo "<td>$Team_start</td>";
                                    echo "<td>$Team_end</td>";
                                    // Update and Delete buttons
                                    echo "<td><a href='update_officials.php?id=$id' class='btn btn-primary'>Update</a></td>";
                                    echo "<td><a href='delete_officials.php?id=$id' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this Officials?');\">Delete</a></td>";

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