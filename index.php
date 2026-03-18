<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Cramp Crave</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="style.css?v=3">
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

<!-- ============================
     HEADER
============================ -->
<header class="top-header">

  <div class="logo-area">
    <div class="logo-box"><img src="Logo.jpg" alt="Logo"></div>
    <div class="brand-text">
      <h1>CRAMP CRAVE</h1>
      <p>Care Through Nutrition</p>
    </div>
  </div>

  <nav class="nav-links">
    <a href="index.php">Home</a>
    <a href="#packages-section">Packages</a>
    <a href="#whyus-section">Why Us</a>

    <?php if(isset($_SESSION['user'])): ?>

      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="signup.php">Signup</a>
      <a href="login.php">Login</a>
    <?php endif; ?>

    <a href="#contact">Contact</a>

    <?php if(!isset($_SESSION['user'])): ?>
  <a href="admin_login.php" class="nav-admin">⚙ Admin</a>
<?php endif; ?>
  </nav>

</header>

<!-- ============================
     HERO SECTION
============================ -->
<section class="hero">

  <div class="hero-left">
    <h2>Comfort Starts With the Right Nutrition</h2>
    <p>
      Thoughtfully curated menstrual care food hampers designed for PCOD,
      irregular cycles, and heavy flow.
    </p>

    <?php if(isset($_SESSION['user'])): ?>
      <a href="packages.php" class="explore-btn"><span>Explore Packages</span></a>
    <?php else: ?>
      <a href="login.php" class="explore-btn"><span>Explore Packages</span></a>
    <?php endif; ?>
  </div>

  <div class="hero-right">
    <img src="Hamper Box.jpg" alt="Hamper Gift Box">
  </div>

</section>

<!-- ============================
     SERVICES SECTION
============================ -->
<section id="packages-section" class="services-section">

  <h2 class="services-title">Our Wellness Services</h2>
  <p class="services-subtitle">
    Specialized nutrition plans designed for every cycle and lifestyle.
  </p>

  <div class="services-grid">

    <?php if(isset($_SESSION['user'])): ?>
      <a href="packages.php?type=pcod" class="service-card">
    <?php else: ?>
      <a href="login.php" class="service-card">
    <?php endif; ?>
      <h3>PCOD Care</h3>
      <p>Hormone-balancing foods and anti-inflammatory nutrition.</p>
      <span>Explore Packages →</span>
    </a>

    <?php if(isset($_SESSION['user'])): ?>
      <a href="packages.php?type=irregular" class="service-card">
    <?php else: ?>
      <a href="login.php" class="service-card">
    <?php endif; ?>
      <h3>Irregular Cycle</h3>
      <p>Natural foods to regulate cycles and improve energy.</p>
      <span>Explore Packages →</span>
    </a>

    <?php if(isset($_SESSION['user'])): ?>
      <a href="packages.php?type=heavy" class="service-card">
    <?php else: ?>
      <a href="login.php" class="service-card">
    <?php endif; ?>
      <h3>Heavy Flow</h3>
      <p>Iron-rich meals and hydration boosters.</p>
      <span>Explore Packages →</span>
    </a>

    <?php if(isset($_SESSION['user'])): ?>
      <a href="packages.php?type=normal" class="service-card">
    <?php else: ?>
      <a href="login.php" class="service-card">
    <?php endif; ?>
      <h3>Normal Wellness</h3>
      <p>Daily balanced nutrition for healthy living.</p>
      <span>Explore Packages →</span>
    </a>

  </div>

</section>

<!-- ============================
     WHY CHOOSE US SECTION
============================ -->
<section id="whyus-section" class="why-us-section">

  <h2 class="why-title">Why Choose Cramp Crave?</h2>
  <p class="why-subtitle">
    Designed for women's wellness, built with trust and nutrition science.
  </p>

  <div class="why-grid">

    <div class="why-card">
      <h3>Nutrition Focused</h3>
      <p>Curated meals supporting PCOD, heavy flow & cycle balance.</p>
    </div>

    <div class="why-card">
      <h3>Fresh Ingredients</h3>
      <p>Premium quality food packed hygienically for safety.</p>
    </div>

    <div class="why-card">
      <h3>Privacy Protected</h3>
      <p>Your health details and data are encrypted and confidential.</p>
    </div>

    <div class="why-card">
      <h3>Doctor Guided</h3>
      <p>Plans inspired by nutritionists and wellness experts.</p>
    </div>

  </div>

  <!-- PROCESS SECTION -->
  <div class="why-process">
    <h3 class="process-heading">How It Works</h3>
    <div class="process-grid">

      <div class="process-box">
        <span>01</span>
        <h4>Select Category</h4>
        <p>PCOD, Heavy Flow or Cycle Balance.</p>
      </div>

      <div class="process-box">
        <span>02</span>
        <h4>Choose Pack</h4>
        <p>1 Day / 3 Day / 5 Day nutrition hampers.</p>
      </div>

      <div class="process-box">
        <span>03</span>
        <h4>Secure Payment</h4>
        <p>Checkout safely with Razorpay.</p>
      </div>

      <div class="process-box">
        <span>04</span>
        <h4>Delivered Home</h4>
        <p>Your hamper reaches your doorstep fresh.</p>
      </div>

    </div>
  </div>

</section>

<!-- ============================
     CONTACT SECTION
============================ -->
<section class="contact-section" id="contact">

  <h2 class="contact-title">Contact Us</h2>
  <p class="contact-subtitle">
    We'd love to hear from you — share your feedback or queries.
  </p>

  <div class="contact-wrapper">

    <div class="contact-info">
      <h3>Get in Touch</h3>
      <p>📧 claraaliceb10@gmail.com</p>
      <p>📱 +91 7603839278</p>
      <p>📍 Tamil Nadu, India</p>
    </div>

    <form class="contact-form" action="save_messages.php" method="POST">
      <input type="text"  name="name"    placeholder="Your Name"    required>
      <input type="email" name="email"   placeholder="Your Email"   required>
      <textarea           name="message" placeholder="Your Message" rows="5" required></textarea>
      <button type="submit">Send Message</button>
    </form>

  </div>

</section>

<!-- ============================
     FOOTER
============================ -->
<footer>
  © 2026 <strong>Cramp Crave</strong>. All Rights Reserved.
</footer>

</body>
</html>