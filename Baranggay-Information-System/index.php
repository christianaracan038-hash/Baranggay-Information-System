<!DOCTYPE html>
<html lang="en">
<head>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <style>
    .login-form {
      max-width: 400px;
      max-height: 300px;
      margin: 0 auto;
      padding: 20px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
  </style>
</head>
<body>
  <div class="container mt-5">
    <div class="login-form">
      <h2 class="text-center">Login</h2>
      <form method="POST" action="">
        <div class="mb-3">
          <input type="text" class="form-control" placeholder="Username" required id="username" name="username">
        </div>
        <div class="mb-3">
          <input type="password" class="form-control" placeholder="Password" required id="password" name="password">
        </div>
        <div class="mb-3 form-check">
          <input type="checkbox" class="form-check-input" id="rememberMe">
          <label class="form-check-label" for="rememberMe">Remember me</label>
        </div>
        <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
        <p class="mt-3 text-center">Don't have an account? <a href="#">Register</a></p>
      </form>
    </div>
  </div>
</body>
</html>

<?php
session_start(); // Start the session
include "dbconn.php";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Secure the query to prevent SQL injection
    $username = mysqli_real_escape_string($conn, $username);
    $password = mysqli_real_escape_string($conn, $password);

    // Select the user with matching username and password
    $select_query = "SELECT * FROM admins WHERE username = '$username' AND password = '$password'";
    $select_query_run = mysqli_query($conn, $select_query);

    if (mysqli_num_rows($select_query_run) > 0) {
        // Store user information in session
        $_SESSION['username'] = $username;
        
        // Redirect to admin page
        header("location:dashboard.php");
        exit(); // Ensure the script stops executing after redirection
    } else {
        // Store error message in session
        $_SESSION['errorMessage'] = "Invalid credentials";
        header("location:login.php"); // Redirect back to login page to show the error message
        exit();
    }
}
?>
