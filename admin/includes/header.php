<?php
$currentPage = basename($_SERVER['PHP_SELF']); // e.g., 'users.php'
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .bg-pink { background-color: #c2185b !important; }
        .text-pink { color: #c2185b !important; }
        .btn-pink { background-color: #c2185b; color: white; }
        .btn-pink:hover { background-color: #a3154a; }

        .navbar-custom {
            background-color: #ffe6f0 !important;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            z-index: 1030; /* Ensure it stays above other content */
        }
        .navbar-custom .navbar-brand {
            color: #c2185b !important;
            font-weight: 600;
        }
        .navbar-custom .nav-link {
            color: #333 !important;
            font-weight: 500;
        }
        .navbar-custom .nav-link:hover {
            color: #c2185b !important;
        }
        .navbar-custom .nav-link.active {
            color: #c2185b !important;
            font-weight: bold;
            font-size: 1.06em;
            position: relative;
            transition: all 0.3s ease;
        }
        
    </style>
</head>
<body>

<!-- ✅ Sticky navbar -->
<nav class="navbar navbar-expand-lg navbar-custom sticky-top px-5">
    <div class="container-fluid">
        <a class="navbar-brand" href="dashboard.php">Admin Panel</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage === 'dashboard.php') ? 'active' : '' ?>" href="dashboard.php">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage === 'appointments.php') ? 'active' : '' ?>" href="appointments.php">Appointments</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage === 'users.php') ? 'active' : '' ?>" href="users.php">Users</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPage === 'feedback.php') ? 'active' : '' ?>" href="feedback.php">Feedback</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="http://localhost/webProject/health_assistant/">Logout</a>

                </li>
            </ul>
        </div>
    </div>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
