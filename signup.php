<?php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email already exists
    $check = "SELECT * FROM users WHERE email = '$email'";
    $exists = mysqli_query($conn, $check);

    if (mysqli_num_rows($exists) > 0) {
        echo "<script>
            alert('Email already registered');
            window.location.href = 'signup.php';
        </script>";
        exit();
    }

    // Insert into database
    $insert = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    if (mysqli_query($conn, $insert)) {
        echo "<script>
            alert('Signup successful! Redirecting to home...');
            window.location.href = 'index.php';
        </script>";
        exit();
    } else {
        echo "<script>
            alert('Error during signup.');
            window.location.href = 'signup.php';
        </script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Signup</title>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <style>
    body {
      background-color: #ffe6f0;
    }
    .container {
      max-width: 500px;
      background: white;
      padding: 30px;
      margin-top: 80px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="text-center mb-4">Signup</h2>
    <form method="POST" action="">
      <div class="mb-3">
        <label>Username:</label>
        <input type="text" name="username" class="form-control" required />
      </div>
      <div class="mb-3">
        <label>Email:</label>
        <input type="email" name="email" class="form-control" required />
      </div>
      <div class="mb-3">
        <label>Password:</label>
        <input type="password" name="password" class="form-control" required />
      </div>
      <!-- <button type="submit" class="btn btn-primary w-100">Signup</button> -->
      <button type="submit" class="btn btn-success w-100">Signup</button>

    </form>
  </div>
</body>
</html>
