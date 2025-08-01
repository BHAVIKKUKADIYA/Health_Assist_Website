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
    <img src="https://tse1.mm.bing.net/th/id/OIP.WM8q11KHkwVt1ZBDxG5kdgHaEo?pid=Api&P=0&h=180" alt="">
    <div class="card-content">
      <h2>Bot . . . Service</h2>
      <p>Comprehensive health checkup packages with expert consultation and follow-up.</p>
      <a href="#">Find out more <span class="material-symbols-outlined">arrow_right_alt</span></a>
    </div>
  </div>
  <div class="card">
    <img src="https://tse4.mm.bing.net/th/id/OIP.cZRlb7e4jYTnhkl37nTszwHaHa?pid=Api&P=0&h=180" alt="">
    <div class="card-content">
      <h2>24*7 Service</h2>
      <p>Comprehensive health checkup packages with expert consultation and follow-up.</p>
      <a href="#">Find out more <span class="material-symbols-outlined">arrow_right_alt</span></a>
    </div>
  </div>
  <div class="card">
    <img src="https://tse3.mm.bing.net/th/id/OIP.0KdIlZ8iVKydGIE5Ngp9VQHaNK?pid=Api&P=0&h=180" alt="">
    <div class="card-content">
      <h2>Health Checkup</h2>
      <p>Comprehensive health checkup packages with expert consultation and follow-up.</p>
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
          <p class="card-text">Book consultations with verified doctors anytime, anywhere.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-4">
          <h5 class="card-title text-primary">Symptom Checker</h5>
          <p class="card-text">Get quick insights based on symptoms before you visit a doctor.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-4">
          <h5 class="card-title text-primary">Daily Health Tips</h5>
          <p class="card-text">Stay updated with tips on fitness, diet, and mental well-being.</p>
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




<?php include 'includes/footer.php'; ?>
