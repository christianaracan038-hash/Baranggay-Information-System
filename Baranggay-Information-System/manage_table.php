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
    $firstname = $_POST['Firstname'];
    $lastname = $_POST['Lastname'];
    $nickname = $_POST['Nickname'];
    $gender = $_POST['Gender'];
    $birthday = $_POST['Birthday'];
    $placeofbirth = $_POST['PlaceofBirth'];
    $civil_status = $_POST['Civil_status'];
    $religion = $_POST['Religion'];
    $lotnumber = $_POST['Lotnumber'];
    $purok = $_POST['Purok'];
    $resident = $_POST['Resident_status'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $voters_status = isset($_POST['Voters_status']) ? $_POST['Voters_status'] : 'No';
    $disability_status = isset($_POST['Person_with_Disability']) ? $_POST['Person_with_Disability'] : 'No';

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
    $sql = "INSERT INTO information (Firstname, Lastname, Nickname, Gender, Birthday, PlaceofBirth, Civil_status, Religion, Lotnumber, Purok, Resident_status, email, phone_number, Voters_status, Person_with_Disability, photo) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);

    // Bind the parameters and execute the query
    mysqli_stmt_bind_param($stmt, 'sssssssssssssss', $firstname, $lastname, $nickname, $gender, $birthday, $placeofbirth, $civil_status, $religion, $lotnumber, $purok, $resident, $email, $phone_number, $voters_status, $disability_status, $picture_path);
    mysqli_stmt_execute($stmt);

    if (mysqli_stmt_affected_rows($stmt) > 0) {
        header("Loation: Manage.php");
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
                                    <th>Firstname</th>
                                    <th>Lastname</th>
                                    <th>Nickname</th>
                                    <th>Date of Birth</th>
                                    <th>status</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php
                                include "dbconn.php";
                                $select_query = "SELECT * FROM information";
                                $select_query_run = mysqli_query($conn, $select_query);

                                while ($row = mysqli_fetch_assoc($select_query_run)) {
                                    $id = $row['id'];
                                    $picture = $row['photo'];
                                    $name = $row['Firstname'];
                                    $middle = $row['Lastname'];
                                    $nickname = $row['Nickname'];
                                    $placeofbirth = $row['PlaceofBirth'];
                                    $resident = $row['Resident_status'];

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
                                    echo "<td>$placeofbirth</td>";
                                    echo "<td>$resident</td>";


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