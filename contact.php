<?php include 'includes/db.php'; ?>
<?php include 'includes/header.php'; ?>

<!-- Contact Header -->
<section class="py-5 text-center" style="background-color: #fce4ecff;">
  <div class="container">
    <h1 class="display-5 fw-bold" style="color: #d63384;">Contact Us</h1>
    <p class="lead">We'd love to hear from you! Please fill out the form and we’ll get back to you shortly.</p>
  </div>
</section>x

<!-- Contact Form -->
<section class="py-5">
  <div class="container">
    <div class="row g-4">
      <!-- Contact Info -->
      <div class="col-md-5">
        <h4 class="mb-3" style="color: #d63384;">Our Office</h4>
        <p><strong>Address:</strong> Bhalka, Gir Somnath, Gujarat</p>
        <p><strong>Phone:</strong> +91-9876543210</p>
        <p><strong>Email:</strong> kukadiyabhavik07@gmail.com</p>
        <p><strong>Hours:</strong><br> Mon - Fri: 9am - 6pm<br> Sat: 9am - 1pm<br> Sun: Closed</p>
      </div>

      <!-- Form -->
      <div class="col-md-7">
        <form action="contact_submit.php" method="POST">
          <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Your Email</label>
            <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="tel" name="phone" class="form-control" placeholder="+91 12345 67890">
          </div>
          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="4" placeholder="Type your message here..." required></textarea>
          </div>
          <button type="submit" class="btn btn-custom px-4">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
