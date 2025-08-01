<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Health Assistance</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;700&display=swap" rel="stylesheet" />

  <!-- Custom Style -->
  <link rel="stylesheet" href="css/style.css">

  <style>
    body {
      font-family: 'Nunito', sans-serif;
      background-color: #fff0f5;
    }

    .btn-custom {
      background-color: #d63384;
      color: #fff;
      font-weight: 600;
      border-radius: 25px;
      padding: 10px 25px;
      box-shadow: 0 4px 8px rgba(214, 51, 132, 0.3);
      transition: all 0.3s ease;
    }

    .btn-custom:hover {
      background-color: #c2185b;
      transform: scale(1.05);
    }

    .nav-link.active {
      font-weight: bold;
      color: #d63384 !important;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top shadow-sm bg-light">
  <div class="container">
    <a class="navbar-brand" href="index.php">
      <img src="images/logo.png" alt="Logo" width="35" class="me-2"> HealthAssist
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link <?php if ($current_page == 'index.php') echo 'active'; ?>" href="index.php">Home</a>
        </li>
         <li class="nav-item">
    <a class="nav-link <?php if ($current_page == 'appointment.php') echo 'active'; ?>" href="appointment.php">Appointment</a>
  </li>
        <li class="nav-item">
          <a class="nav-link <?php if ($current_page == 'service.php' || $current_page == 'service.html') echo 'active'; ?>" href="service.php">Services</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if ($current_page == 'about.php' || $current_page == 'about.html') echo 'active'; ?>" href="about.php">About</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if ($current_page == 'contact.php') echo 'active'; ?>" href="contact.php">Contact</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if ($current_page == 'login.php') echo 'active'; ?>" href="login.php">Login</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?php if ($current_page == 'signup.php') echo 'active'; ?>" href="signup.php">Sign Up</a>
        </li>
      </ul>
    </div>
  </div>
</nav>
