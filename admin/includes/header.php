<?php
if (session_status() == PHP_SESSION_NONE) session_start();
include("db.php");

// Optional: protect admin-only pages
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Health Assistance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body style="background-color: #fdeaff;">

<nav class="navbar navbar-light bg-light px-4 d-flex justify-content-between">
    <div class="d-flex align-items-center">
        <span class="navbar-brand mb-0 h1">Health Assistance Admin</span>
        <ul class="nav ms-3">
            <li class="nav-item"><a class="nav-link" href="dashboard.php">Dashboard</a></li>
            <li class="nav-item"><a class="nav-link" href="appointments.php">Appointments</a></li>
            <li class="nav-item"><a class="nav-link" href="users.php">Users</a></li>
            <li class="nav-item"><a class="nav-link" href="feedback.php">Feedback</a></li>
        </ul>
    </div>
    <div>
        <span class="me-3">Hi, <?= htmlspecialchars($_SESSION['admin_username'] ?? 'admin') ?></span>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container mt-5">
