<?php
// ================================================
// Modernized index.php with Fixed Navbar, Smooth Scroll, and Scroll-to-Top Button
// ================================================

// Capture the output of the old file (ensure index_x.php is in the same directory)
ob_start();
@include __DIR__ . '/index_x.php';
$legacy_content = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CreditPay - Pay Bills Now, Pay Later</title>

  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    /* General layout */
    body {
      background-color: #f8f9fa;
      font-family: 'Poppins', sans-serif;
      color: #333;
      margin-top: 56px; /* Adjust for fixed navbar height */
    }
    header {
      background: linear-gradient(90deg, #007bff 0%, #00bfff 100%);
      color: white;
      padding: 4rem 1rem;
      text-align: center;
    }
    header h1 {
      font-size: 2.5rem;
      font-weight: 700;
    }
    header p {
      font-size: 1.1rem;
      margin-top: 1rem;
    }
    .btn-main {
      background-color: #0069d9;
      color: #fff;
      border-radius: 30px;
      padding: 10px 25px;
      transition: all 0.3s;
    }
    .btn-main:hover {
      background-color: #004b9a;
    }
    .features {
      padding: 3rem 1rem;
    }
    .features .icon {
      font-size: 2.5rem;
      color: #007bff;
    }
    footer {
      background: #fff;
      border-top: 1px solid #eaeaea;
      text-align: center;
      padding: 2rem 1rem;
      margin-top: 3rem;
      color: #666;
    }
    .legacy-section {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.05);
      padding: 2rem;
      margin: 2rem auto;
      width: 95%;
      max-width: 1100px;
    }
    /* Navbar Styles */
    .navbar {
      transition: background 0.3s ease;
    }
    .navbar.scrolled {
      background-color: #007bff;
    }
    /* Scroll-to-Top Button */
    #scrollTopBtn {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background-color: #007bff;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 50%;
      font-size: 18px;
      display: none;
      cursor: pointer;
    }
    #scrollTopBtn:hover {
      background-color: #0056b3;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light fixed-top" id="myNavbar">
    <div class="container">
      <a class="navbar-brand" href="#home">MyCashLine</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#How">How it Works</a></li>
          <li class="nav-item"><a class="nav-link" href="#faq">F.A.Q.</a></li>
          <li class="nav-item"><a class="nav-link" href="#policies">Policies</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          <li class="nav-item"><a class="nav-link" href="a_pre_register1.php">Register</a></li>
          <a style="color:#FFFF66;font-weight:bold" href="#"onclick=window.location.href="a_login1new.php">Login</a>
          <li class="nav-item"><a class="nav-link" href="javascript:void(0);" onclick="window.location.href='a_login1new.php'" style="color:#FFFF66;font-weight:bold">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <header>
    <h1>Welcome to MyCashLine</h1>
    <p>Pay your bills, cable, and utilities on credit — repay later with ease.</p>
    <a href="#get-started" class="btn btn-main mt-3">Get Started</a>
  </header>

  <!-- Features Section -->
  <section class="features text-center container">
    <div class="row g-4">
      <div class="col-md-4">
        <i class="bi bi-lightning-charge icon"></i>
        <h5 class="mt-3">Instant Bill Payments</h5>
        <p>We pay your bills immediately so you never get disconnected or delayed.</p>
      </div>
      <div class="col-md-4">
        <i class="bi bi-wallet2 icon"></i>
        <h5 class="mt-3">Flexible Repayment</h5>
        <p>Settle your payments conveniently later — with low interest rates.</p>
      </div>
      <div class="col-md-4">
        <i class="bi bi-shield-check icon"></i>
        <h5 class="mt-3">Safe & Secure</h5>
        <p>Your data and transactions are encrypted and secure with us.</p>
      </div>
    </div>
  </section>

  <!-- Original Legacy Content -->
  <section class="legacy-section">
    <!-- The original PHP site content is displayed here -->
    <?php echo $legacy_content; ?>
  </section>

  <!-- Call to Action -->
  <section id="get-started" class="text-center my-5">
    <h2>Ready to Simplify Your Payments?</h2>
    <p class="text-muted">Join thousands who already enjoy seamless bill payments with CreditPay.</p>
    <a href="#signup" class="btn btn-main mt-3">Sign Up Now</a>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; <?php echo date('Y'); ?> MyCashLine. All Rights Reserved.</p>
  </footer>

  <!-- Scroll-to-Top Button -->
  <button id="scrollTopBtn" onclick="scrollToTop()">↑</button>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- Scroll Behavior and Navbar Scroll Effect -->
  <script>
    // Scroll effect for Navbar background change on scroll
    window.onscroll = function() {scrollFunction();};
    function scrollFunction() {
      var navbar = document.getElementById("myNavbar");
      if (document.body.scrollTop > 50 || document.documentElement.scrollTop > 50) {
        navbar.classList.add("scrolled");
      } else {
        navbar.classList.remove("scrolled");
      }
      // Show Scroll-to-Top button
      var scrollTopBtn = document.getElementById("scrollTopBtn");
      if (document.body.scrollTop > 200 || document.documentElement.scrollTop > 200) {
        scrollTopBtn.style.display = "block";
      } else {
        scrollTopBtn.style.display = "none";
      }
    }

    // Scroll to top function
    function scrollToTop() {
      document.body.scrollTop = 0;
      document.documentElement.scrollTop = 0;
    }
  </script>
</body>
</html>
