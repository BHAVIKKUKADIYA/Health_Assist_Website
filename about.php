<?php include("includes/header.php"); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us | Health Assistance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <style>
    body {
      background-color: #ffe6f0;
      font-family: 'Nunito', sans-serif;
    }

    .about-header {
      text-align: center;
      padding: 60px 20px 30px;
      background-color: #fce4ec;
    }

    .about-header img {
      max-width: 250px;
      border-radius: 10px;
      margin-bottom: 20px;
    }

    .about-content {
      padding: 30px;
      background-color: #fff;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
      margin-bottom: 60px;
    }

    .about-section {
      margin-bottom: 30px;
    }

    h2 {
      color: #c2185b;
      font-weight: bold;
      margin-bottom: 15px;
    }

    p {
      font-size: 18px;
      line-height: 1.7;
    }
  </style>
</head>
<body>

<div class="container about-header">
  <img src="https://cdn-icons-png.flaticon.com/512/3208/3208707.png" alt="Health Assistance Logo">
  <h1 class="fw-bold text-secondary">About Health Assistance</h1>
  <p class="lead">Redefining care through digital technology and 24×7 medical support.</p>
</div>

<div class="container about-content">
  <div class="about-section">
    <h2>Who We Are</h2>
    <p>
      Health Assistance is a digital healthcare platform launched in <strong>2023</strong>, focused on providing quality health services across India. 
      Our platform connects users with doctors, medicine delivery, AI chatbots, and lab test services — all from your mobile or desktop.
    </p>
  </div>

  <div class="about-section">
    <h2>What We Offer</h2>
    <p>
      We provide 24×7 service for online doctor consultations, home sample collections, chatbot health assistants, and more.
      Our AI-powered bot gives symptom-based recommendations and guides patients to the right care path.
    </p>
  </div>

  <div class="about-section">
    <h2>Our Vision</h2>
    <p>
      We aim to create a world where everyone has quick, safe, and easy access to healthcare — no matter the location or time.
    </p>
  </div>

  <div class="about-section">
    <h2>Emergency Support</h2>
    <p>
      In emergencies, our platform can help you connect instantly with a healthcare provider. Call our emergency number at <strong>+91-9876543210</strong> 
      or use our app’s emergency feature for fast support.
    </p>
  </div>

  <div class="about-section">
    <h2>Contact Us</h2>
    <p>
      Need help or have questions? Visit our <a href="contact.php">Contact Page</a> to reach out to our support team.
    </p>
  </div>
</div>

<?php include("includes/footer.php"); ?>
</body>
</html>
