<?php
session_start();
include("includes/header.php");
include("includes/db.php");

// 🔐 Require login like appointment.php
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Please log in or register to submit feedback.'); window.location.href='login.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// 📨 Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $feedback = trim($_POST['feedback']);
    $submission_date = date('Y-m-d H:i:s');

    if (!empty($feedback)) {
        // 🔍 Get user's name and email from users table
        $stmt = $conn->prepare("SELECT username, email FROM users WHERE id = ?");
        $stmt->bind_param("i", $user_id);
        $stmt->execute();
        $userResult = $stmt->get_result();

        if ($userResult->num_rows === 1) {
            $user = $userResult->fetch_assoc();
            $username = $user['username'];
            $email = $user['email'];

            // 💾 Insert feedback with user_id, username, email
            $sql = "INSERT INTO feedback (user_id, username, email, message, submission_date) VALUES (?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("issss", $user_id, $username, $email, $feedback, $submission_date);

            if ($stmt->execute()) {
                $_SESSION['feedback_success'] = true;
                header("Location: feedback.php");
                exit();
            } else {
                $error_message = "Error submitting feedback. Please try again.";
            }
        } else {
            $error_message = "User not found.";
        }
    } else {
        $error_message = "Feedback cannot be empty.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Feedback / Health Question</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #ffe6ee;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .feedback-container {
      max-width: 700px;
      margin: 60px auto;
      background-color: white;
      border-radius: 12px;
      padding: 30px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
    }
    .form-label {
      font-weight: 600;
      color: #055e68;
    }
    .btn-submit {
      background-color: #198754;
      color: white;
      border-radius: 6px;
      padding: 8px 25px;
    }
    .btn-submit:hover {
      background-color: #157347;
    }
    .section-title {
      font-weight: bold;
      color: #055e68;
      text-align: center;
      margin-bottom: 25px;
    }
    .alert {
      margin-bottom: 20px;
    }
    .success-animation {
      animation: fadeIn 0.5s, fadeOut 0.5s 2.5s;
      animation-fill-mode: forwards;
    }
    @keyframes fadeIn {
      from { opacity: 0; }
      to { opacity: 1; }
    }
    @keyframes fadeOut {
      from { opacity: 1; }
      to { opacity: 0; }
    }
  </style>
</head>
<body>
  <div class="container feedback-container">
    <h4 class="section-title">Feedback / Health Question</h4>

    <?php if (isset($_SESSION['feedback_success'])): ?>
      <div class="alert alert-success success-animation">
        Thank you for your feedback! We appreciate your input.
      </div>
      <?php unset($_SESSION['feedback_success']); ?>
    <?php endif; ?>

    <?php if (isset($error_message)): ?>
      <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>

    <form method="post" action="feedback.php">
      <div class="mb-3">
        <label for="feedback" class="form-label">Share your feedback or ask a Health question</label>
        <textarea class="form-control" id="feedback" name="feedback" rows="5" placeholder="Write your message here..." required></textarea>
      </div>
      <div class="text-center">
        <button type="submit" class="btn btn-submit">Submit</button>
      </div>
    </form>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include("includes/footer.php"); ?>
