<?php include "includes/header.php"; ?>
<a href="display_officials.php" class="btn btn-success text-white position-absolute top-0 end-0 mt-2 me-4">Back</a>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="text-center" style="color: #fff;">CREATE READ UPDATE DELETE</h4>
                    <form method="GET" action="">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="Search by Name, Position, or Age" value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">
                            <button type="submit" class="btn btn-info">Search</button>
                        </div>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>PHOTO</th>
                                    <th>Name</th>
                                    <th>Position</th>
                                    <th>Age</th>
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

                                // Initialize the search query
                                $search_query = "";

                                // If search is set, filter results
                                if (isset($_GET['search']) && !empty($_GET['search'])) {
                                    $search = mysqli_real_escape_string($conn, $_GET['search']);
                                    $search_query = " WHERE name LIKE '%$search%' OR position LIKE '%$search%' OR age LIKE '%$search%'";
                                }

                                // Modify the SELECT query to include the search query
                                $select_query = "SELECT * FROM officials" . $search_query;
                                $select_query_run = mysqli_query($conn, $select_query);

                                if (mysqli_num_rows($select_query_run) > 0) {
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
                                        echo "<td>$position</td>";
                                        echo "<td>$age</td>";
                                        echo "<td>$birthday</td>";
                                        echo "<td>$Team_start</td>";
                                        echo "<td>$Team_end</td>";

                                        // Update and Delete buttons
                                        echo "<td><a href='update_officials.php?id=$id' class='btn btn-primary'>Update</a></td>";
                                        echo "<td><a href='delete_officials.php?id=$id' class='btn btn-danger'>Delete</a></td>";

                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='9' class='text-center'>No records found</td></tr>";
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
<?php include "includes/footer.php"; ?>