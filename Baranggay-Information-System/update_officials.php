<?php
include "dbconn.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Fetch the current official's data
    $query = "SELECT * FROM officials WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);

    if (!$row) {
        echo "No data found!";
        exit;
    }
}

// Handle form submission for updating data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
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
        // If no new file is uploaded, keep the old file
        $picture_path = $row['photo'];
    }

    // Update query
    $update_query = "UPDATE officials SET name = ?, age = ?, Birthday = ?, Team_start = ?, Team_end = ?, photo = ?, position = ? WHERE id = ?";
    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param($stmt, 'sssssssi', $name, $age, $birthday, $Team_start, $Team_end, $picture_path, $position, $id);

    if (mysqli_stmt_execute($stmt)) {
        header("Location: Add_officials.php");
    } else {
        echo "Error updating data!";
    }
}

?>
<?php include "includes/header.php"; ?>
<!-- HTML Form for Updating Data -->
<form method="POST" enctype="multipart/form-data">
    <label for="name">Name:</label>
    <input type="text" name="name" value="<?= $row['name'] ?>" required>

    <label for="age">Age:</label>
    <input type="number" name="age" value="<?= $row['age'] ?>" required>

    <label for="Birthday">Birthday:</label>
    <input type="date" name="Birthday" value="<?= $row['Birthday'] ?>" required>

    <label for="Team_start">Team Start:</label>
    <input type="date" name="Team_start" value="<?= $row['Team_start'] ?>" required>

    <label for="Team_end">Team End:</label>
    <input type="date" name="Team_end" value="<?= $row['Team_end'] ?>" required>

    <label for="position">Position:</label>
    <input type="text" name="position" value="<?= $row['position'] ?>" required>

    <label for="photo">Upload New Photo (Optional):</label>
    <input type="file" name="photo" accept="image/*">

    <button type="submit">Update</button>
</form>
<?php include "includes/footer.php"; ?>