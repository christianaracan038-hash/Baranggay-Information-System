<?php
include "includes/header.php";

// Check if the 'id' parameter is provided in the URL
if (isset($_GET['id'])) {
    // Establish database connection
    $conn = mysqli_connect("localhost", "root", "", "Baranggay");

    if (!$conn) {
        die("Connection failed: " . mysqli_connect_error());
    }

    // Retrieve the data of the resident based on the provided ID
    $id = $_GET['id'];
    $select_query = "SELECT * FROM information WHERE id = ?";
    $stmt = mysqli_prepare($conn, $select_query);
    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $resident = mysqli_fetch_assoc($result);

    // Close the statement
    mysqli_stmt_close($stmt);

    // Check if form is submitted for updating the resident's data
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
        $resident_status = $_POST['Resident_status'];
        $email = $_POST['email'];
        $phone_number = $_POST['phone_number'];
        $voters_status = isset($_POST['Voters_status']) ? $_POST['Voters_status'] : 'No';
        $disability_status = isset($_POST['Person_with_Disability']) ? $_POST['Person_with_Disability'] : 'No';
        $occupation = $_POST['occupation'];
        $age = $_POST['age'];

        // Handle file upload
        if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
            $picture = $_FILES['photo']['name'];
            $picture_tmp = $_FILES['photo']['tmp_name'];
            $picture_path = 'uploads/' . $picture;
            move_uploaded_file($picture_tmp, $picture_path);
        } else {
            $picture_path = $resident['photo']; // Keep the existing photo if no new file is uploaded
        }

        // Prepare the SQL query to update data
        $update_query = "UPDATE information SET Firstname = ?, Lastname = ?, Nickname = ?, Gender = ?, Birthday = ?, PlaceofBirth = ?, Civil_status = ?, Religion = ?, Lotnumber = ?, Purok = ?, Resident_status = ?, email = ?, phone_number = ?, Voters_status = ?, Person_with_Disability = ?, photo = ?, occupation = ?, age = ? WHERE id = ?";
        $stmt = mysqli_prepare($conn, $update_query);

        mysqli_stmt_bind_param($stmt, 'sssssssssssssssssii', $firstname, $lastname, $nickname, $gender, $birthday, $placeofbirth, $civil_status, $religion, $lotnumber, $purok, $resident_status, $email, $phone_number, $voters_status, $disability_status, $picture_path, $occupation, $age, $id);
        mysqli_stmt_execute($stmt);

        if (mysqli_stmt_affected_rows($stmt) > 0) {
            header("location: Manage.php"); // Redirect to Manage.php after successful update
        } else {
            echo "Error updating data.";
        }

        // Close the statement and connection
        mysqli_stmt_close($stmt);
        mysqli_close($conn);
    }
} else {
    echo "No ID provided.";
}
?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h4>Update Resident Data</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="" enctype="multipart/form-data">
                        <div class="row">
                            <!-- Firstname and Lastname -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="Firstname" value="<?php echo $resident['Firstname']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="Lastname" value="<?php echo $resident['Lastname']; ?>" required>
                                </div>
                            </div>
                            
                            <!-- Nickname and Gender -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="Nickname" value="<?php echo $resident['Nickname']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="Gender">Gender</label>
                                    <select class="form-control" name="Gender" id="Gender" required>
                                        <option value="Male" <?php echo ($resident['Gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                                        <option value="Female" <?php echo ($resident['Gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Birthday and Place of Birth -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="date" class="form-control" name="Birthday" value="<?php echo $resident['Birthday']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="PlaceofBirth" value="<?php echo $resident['PlaceofBirth']; ?>" required>
                                </div>
                            </div>
                            
                            <!-- Civil Status and Religion -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="Civil_status" value="<?php echo $resident['Civil_status']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="Religion" value="<?php echo $resident['Religion']; ?>" required>
                                </div>
                            </div>
                            
                            <!-- Lotnumber and Purok -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="Lotnumber" value="<?php echo $resident['Lotnumber']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="Purok" value="<?php echo $resident['Purok']; ?>" required>
                                </div>
                            </div>
                            
                            <!-- Resident Status, Email, and Phone Number -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="Resident_status" value="<?php echo $resident['Resident_status']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="email" class="form-control" name="email" value="<?php echo $resident['email']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="tel" class="form-control" name="phone_number" value="<?php echo $resident['phone_number']; ?>" required>
                                </div>
                            </div>
                            
                            <!-- Voter's Status and Disability Status -->
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="Voters_status" value="Yes" <?php echo ($resident['Voters_status'] == 'Yes') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="voterStatus">Voter's Status</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="Person_with_Disability" value="Yes" <?php echo ($resident['Person_with_Disability'] == 'Yes') ? 'checked' : ''; ?>>
                                    <label class="form-check-label" for="disabilityStatus">Person with Disability</label>
                                </div>
                            </div>
                            
                            <!-- Occupation and Age -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="text" class="form-control" name="occupation" value="<?php echo $resident['occupation']; ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="number" class="form-control" name="age" value="<?php echo $resident['age']; ?>" required min="0">
                                </div>
                            </div>

                            <!-- Photo Upload -->
                            <div class="col-md-6">
                              <div class="form-group">
                                    <label for="photo">Upload New Profile Picture (optional)</label>
                                    <input type="file" class="form-control" name="photo" id="photo" accept="image/*">
                                </div>
                                <?php if ($resident['photo']) : ?>
                                    <img src="<?php echo $resident['photo']; ?>" alt="Profile Picture" style="width: 100px; height: auto;">
                                <?php endif; ?>
                              </div>
                            </div>
                            
                            <div class="col-md-12">
                                <button type="submit" class="btn btn-primary">Update Resident</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
