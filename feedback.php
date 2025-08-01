<?php
session_start();

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Database connection
    require_once 'database/config.php';
    
    // Get and sanitize form data
    $feedback = trim($_POST['feedback']);
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;
    $submission_date = date('Y-m-d H:i:s');
    
    // Insert feedback into database
    try {
        $sql = "INSERT INTO feedback (user_id, message, submission_date) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$user_id, $feedback, $submission_date]);
        
        // Set success message in session
        $_SESSION['feedback_success'] = true;
        
        // Redirect to prevent form resubmission on refresh
        header("Location: " . $_SERVER['PHP_SELF']);
        exit();
    } catch (PDOException $e) {
        $error_message = "Error: " . $e->getMessage();
    }
}

// Include header after processing form to avoid "headers already sent" error
include_once 'includes/header.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Feedback / Health Question</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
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
    
    <?php 
    // Display success message if set in session
    if (isset($_SESSION['feedback_success']) && $_SESSION['feedback_success']): 
    ?>
      <div class="alert alert-success success-animation">
        Thank you for your feedback! We appreciate your input.
      </div>
      <?php 
      // Unset session variable to prevent message showing on refresh
      unset($_SESSION['feedback_success']); 
      ?>
    <?php endif; ?>
    
    <?php if (isset($error_message)): ?>
      <div class="alert alert-danger"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
      <div class="mb-3">
        <label for="feedback" class="form-label">Share your feedback or ask a legal question</label>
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
<?php include_once 'includes/footer.php'; ?>