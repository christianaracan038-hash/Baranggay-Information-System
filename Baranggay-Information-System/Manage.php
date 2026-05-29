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
    $firstname = trim($_POST['Firstname']);
    $lastname = trim($_POST['Lastname']);
    $nickname = trim($_POST['Nickname']);
    $gender = trim($_POST['Gender']);
    $birthday = $_POST['Birthday'];
    $placeofbirth = trim($_POST['PlaceofBirth']);
    $civil_status = trim($_POST['Civil_status']);
    $religion = trim($_POST['Religion']);
    $lotnumber = trim($_POST['Lotnumber']);
    $purok = trim($_POST['Purok']);
    $resident = trim($_POST['Resident_status']);
    $email = trim($_POST['email']);
    $phone_number = trim($_POST['phone_number']);
    $voters_status = isset($_POST['Voters_status']) ? $_POST['Voters_status'] : 'No';
    $disability_status = isset($_POST['Person_with_Disability']) ? $_POST['Person_with_Disability'] : 'No';
    $occupation = trim($_POST['occupation']);
    $age = trim($_POST['age']);

    // Validate required fields
    $errors = [];
    if (empty($firstname) || !preg_match("/^[a-zA-Z ]*$/", $firstname)) {
        $errors[] = "First name is required and must only contain letters.";
    }
    if (empty($lastname) || !preg_match("/^[a-zA-Z ]*$/", $lastname)) {
        $errors[] = "Last name is required and must only contain letters.";
    }
    if (empty($nickname)) {
        $errors[] = "Nickname is required.";
    }
    if (empty($gender)) {
        $errors[] = "Gender is required.";
    }
    if (empty($birthday)) {
        $errors[] = "Birthday is required.";
    } elseif (!DateTime::createFromFormat('Y-m-d', $birthday)) {
        $errors[] = "Invalid birthday format.";
    }
    if (empty($placeofbirth)) {
        $errors[] = "Place of birth is required.";
    }
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required.";
    }
    if (empty($phone_number) || !preg_match("/^\d{11}$/", $phone_number)) {
        $errors[] = "Phone number is required and must be 11 digits.";
    }
    if (empty($occupation)) {
        $errors[] = "Occupation is required.";
    }

    // Handle file upload and validation
    $picture_path = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
        $picture = $_FILES['photo']['name'];
        $picture_tmp = $_FILES['photo']['tmp_name'];
        $picture_path = 'uploads/' . basename($picture);
        
        // Validate image file type
        $file_type = pathinfo($picture_path, PATHINFO_EXTENSION);
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (!in_array(strtolower($file_type), $allowed_types)) {
            $errors[] = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        } else {
            move_uploaded_file($picture_tmp, $picture_path);
        }
    }

    // If there are validation errors, display them
    if (!empty($errors)) {
        foreach ($errors as $error) {
            echo "<div class='alert alert-danger'>$error</div>";
        }
    } else {
        // Prepare the SQL query to insert data
        $sql = "INSERT INTO information (Firstname, Lastname, Nickname, Gender, Birthday, PlaceofBirth, Civil_status, Religion, Lotnumber, Purok, Resident_status, email, phone_number, Voters_status, Person_with_Disability, photo, occupation, age) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = mysqli_prepare($conn, $sql);

        // Bind the parameters and execute the query
        mysqli_stmt_bind_param($stmt, 'ssssssssssssssssss', $firstname, $lastname, $nickname, $gender, $birthday, $placeofbirth, $civil_status, $religion, $lotnumber, $purok, $resident, $email, $phone_number, $voters_status, $disability_status, $picture_path, $occupation, $age);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            header("Location: Manage.php");
            exit();
        } else {
            echo "Error inserting data.";
        }

        // Close the connection
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
}
?>



<a href="display_Resident.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-4">Back</a>


<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg"> <!-- Add modal-lg for wider modal -->
        <div class="modal-content">
            <div class="modal-header bg-info">
                <h1 class="modal-title fs-5 text-white" id="exampleModalLabel">Add New Resident</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="" enctype="multipart/form-data">
                    <div class="row">
                        <!-- First row with 5 input fields -->
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="Firstname" placeholder="Enter First Name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="Lastname" placeholder="Enter Last Name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="Nickname" placeholder="Enter Nickname" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="Gender">Gender</label>
                                <select class="form-control" name="Gender" id="Gender" required>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="date" class="form-control" name="Birthday" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Second row with 5 input fields -->
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="PlaceofBirth" placeholder="Enter Place of Birth" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <select class="form-control" name="Civil_status" required>
                                        <option value="" disabled selected>Select Civil Status</option>
                                        <option value="Single">Single</option>
                                        <option value="married">merried</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="Religion" placeholder="Enter Religion" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="Lotnumber" placeholder="Enter Lot Number" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="Purok" placeholder="Enter Purok" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- First Column (Resident Status and Email) -->
                        <div class="col-md-6">
                                <div class="form-group mt-3">
                                    <select class="form-control" name="Resident_status" required>
                                        <option value="" disabled selected>Select Resident Status</option>
                                        <option value="Temporary">Temporary</option>
                                        <option value="Permanent">Permanent</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group mt-3">
                                <input type="email" class="form-control" name="email" placeholder="Enter Email" required>
                            </div>
                        </div>
                        
                        <!-- Second Column (Phone Number and Profile Picture) -->
                        <div class="col-md-6">
                            <div class="form-group mt-3">
                                <input type="text" class="form-control" name="phone_number" placeholder="Enter Phone Number" required>
                            </div>
                            <div class="form-group mt-3">
                                <label for="profilePicture" class="form-label">Upload Profile Picture</label>
                                <input type="file" class="form-control" name="photo" id="photo" accept="image/*" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Checkboxes row -->
                        <div class="col-md-6">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="Voters_status" value="Yes" id="voterStatus">
                                <label class="form-check-label" for="voterStatus">
                                    Voter's Status
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="Person_with_Disability" value="Yes" id="disabilityStatus">
                                <label class="form-check-label" for="disabilityStatus">
                                    Person with Disability
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-3">
                               <input type="text" class="form-control" name="occupation" placeholder="Enter occupation" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-3">
                               <input type="number" class="form-control" name="age" placeholder="Enter Age" required>
                            </div>
                        </div>
                    </div>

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
                        Add New Resident
                    </button>
<!-- 
                        <a href="search_resident.php" class="btn btn-info text-white">Search Residents</a> -->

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
                                    <th>Gender</th>
                                    <th>Birthday</th>
                                    <th>placeofbirth</th>
                                    <th>Civilstatus</th>
                                    <th>Religion</th>
                                    <th>Lotnumber</th>
                                    <th>Purok</th>
                                    <th>Residentstatus</th>
                                    <th>Votersstatus</th>
                                    <th>PWD</th>
                                    <th>email</th>
                                    <th>Phonenumber</th>
                                    <th>Occupation</th>
                                    <th>Age</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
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
                                    $gender = $row['Gender'];
                                    $birthday = $row['Birthday'];
                                    $placeofbirth = $row['PlaceofBirth'];
                                    $civil_status = $row['Civil_status'];
                                    $religion = $row['Religion'];
                                    $lotnumber = $row['Lotnumber'];
                                    $purok = $row['Purok'];
                                    $resident = $row['Resident_status'];
                                    $voters_status = $row['Voters_status'];
                                    $personal = $row['Person_with_Disability'];
                                    $email = $row['email'];
                                    $phone_number = $row['phone_number'];
                                    $occupation = $row['occupation'];
                                    $age = $row['age'];
                                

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
                                    echo "<td>$gender</td>";
                                    echo "<td>$birthday</td>";
                                    echo "<td>$placeofbirth</td>";
                                    echo "<td>$civil_status</td>";
                                    echo "<td>$religion</td>";
                                    echo "<td>$lotnumber</td>";
                                    echo "<td>$purok</td>";
                                    echo "<td>$resident</td>";
                                    echo "<td>$voters_status</td>";
                                    echo "<td>$personal</td>";
                                    echo "<td>$email</td>";
                                    echo "<td>$phone_number</td>";
                                    echo "<td>$occupation</td>";
                                    echo "<td>$age</td>";

                                    // Update and Delete buttons
                                    echo "<td><a href='update.php?id=$id' class='btn btn-primary'>Update</a></td>";
                                    echo "<td><a href='delete.php?id=$id' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this resident?');\">Delete</a></td>";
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