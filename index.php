<?php
// Optional: for future MySQL connection
// include 'includes/db.php';
include 'includes/header.php';
?>
<!-- Hero -->
<section class="hero">
  <div class="container">
    <h1>Welcome to Health Assistance</h1>
    <p>Trusted, Fast & Accessible Healthcare Solutions</p>
    <a href="service.php" class="btn btn-custom mt-3">Explore Our Services</a>
  </div>
</section>

<!-- Services -->
<section class="services custom-card-style">
  <div class="card">
    <img src="images/img-1_service.jpeg" alt="">
    <div class="card-content">
      <h2>Bot . . . Service</h2>
      <p>AI-powered health assistant for instant symptom analysis, appointment booking, and smart recommendations.</p>
      <a href="#">Find out more <span class="material-symbols-outlined">arrow_right_alt</span></a>
    </div>
  </div>
  <div class="card">
    <img src="images/img-2_service.jpeg" alt="">
    <div class="card-content">
      <h2>24*7 Service</h2>
      <p>Round-the-clock access to medical support, emergency guidance, and live chat with healthcare professionals.</p>
      <a href="#">Find out more <span class="material-symbols-outlined">arrow_right_alt</span></a>
    </div>
  </div>
  <div class="card">
    <img src="images/img-3_service.jpeg" alt="">
    <div class="card-content">
      <h2>Health Checkup</h2>
      <p>Tailored diagnostic packages including lab tests, vitals monitoring, and expert follow-up consultations.</p>
      <a href="#">Find out more <span class="material-symbols-outlined">arrow_right_alt</span></a>
    </div>
  </div>
</section>


<!-- Features -->
<section class="py-5">
  <div class="container text-center">
    <h2 class="section-title">What We Offer</h2>
    <p class="mb-5">Making healthcare more accessible for everyone</p>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card p-4">
          <h5 class="card-title text-primary">Appointment Booking</h5>
          <p class="card-text">Schedule appointments with certified doctors at your convenience, from any device.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-4">
          <h5 class="card-title text-primary">Contact Us</h5>
          <p class="card-text">Reach out for support, inquiries, or personalized health guidance anytime.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-4">
          <h5 class="card-title text-primary">Your Feedback</h5>
          <p class="card-text">Share your experience to help us improve and deliver better care for all users.</p>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- Call to Action -->
<section class="text-center py-5" style="background-color: var(--soft-pink);">
  <div class="container">
    <h3 class="mb-3">Start Your Health Journey Today</h3>
    <a href="signup.php" class="btn btn-custom btn-lg">Create Your Free Account</a>
  </div>
</section>
<section class="text-center py-5" style="background-color: var(--soft-pink);">
  <div class="container">
    <h3 class="mb-3">Give your Valuable Feedback</h3>
    <a href="feedback.php" class="btn btn-custom btn-lg">Feedback US</a>
  </div>
</section>




<?php include 'includes/footer.php'; ?>
