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



<a href="view_reports.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-4">Back</a>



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