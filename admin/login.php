<?php
session_start();
include 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM admins WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $_SESSION['admin'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background-color: #ffe6f0;
        }
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            padding: 30px;
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        /* Custom pink theme */
        .bg-pink { background-color: #c2185b !important; }
        .text-pink { color: #c2185b !important; }
        .btn-pink {
            background-color: #c2185b;
            color: white;
            font-weight: bold;
            border: none;
        }
        .btn-pink:hover {
            background-color: #a3154a;
        }

        /* Placeholder text in black */
        .form-control::placeholder {
            color: #000000;
        }
    </style>
</head>
<body>

<div class="login-container">
    <h4 class="text-center text-pink mb-4">🔐 Admin Login</h4>
    <?php if (isset($error)) echo "<div class='alert alert-danger text-center'>$error</div>"; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label text-pink">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Enter username" required>
        </div>
        <div class="mb-3">
            <label class="form-label text-pink">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
        </div>
        <button class="btn btn-pink w-100">Login</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
</body>
</html>
