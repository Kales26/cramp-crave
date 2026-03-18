<?php
session_start();
include "db.php";

if(isset($_SESSION['user']) && isset($_GET['price']) && isset($_GET['package'])){

    $name    = $_SESSION['user'];
    $price   = $_GET['price'];
    $package = $_GET['package'];
    $email   = isset($_SESSION['email']) ? $_SESSION['email'] : "customer@email.com";

    $sql = "INSERT INTO orders
    (customer_name,email,package_name,price,payment_mode,payment_status)
    VALUES
    ('$name','$email','$package','$price','Offline','Pending')";

    mysqli_query($conn, $sql);
    $order_id = mysqli_insert_id($conn);

} else {
    echo "Invalid Order Request";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Order Placed — Cramp Crave</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>

/* ── RESET & VARIABLES ─────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --red:       #C8102E;
  --red-deep:  #96001A;
  --red-soft:  #E03050;
  --red-pale:  #FFF2F4;
  --red-light: #FDEAED;
  --red-blush: #FAD7DC;
  --green:     #1a7a4a;
  --green-bg:  #e6f9f0;
  --green-border: rgba(26,122,74,0.2);
  --white:     #FFFFFF;
  --border:    rgba(200,16,46,0.14);
  --text-dark: #2E0A14;
  --text-soft: #AA6070;
  --text-mid:  #7A2030;
  --shadow:    0 24px 80px rgba(200,16,46,0.18);
  --ease:      0.42s cubic-bezier(0.16,1,0.3,1);
}

html, body { height: 100%; }

body {
  font-family: 'Nunito', sans-serif;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background: linear-gradient(160deg, var(--red-pale) 0%, var(--white) 55%, var(--red-light) 100%);
  position: relative;
  overflow: hidden;
  padding: 2rem;
}

/* Dot pattern */
body::before {
  content: '';
  position: fixed; inset: 0;
  background-image: radial-gradient(circle, rgba(200,16,46,0.06) 1.5px, transparent 1.5px);
  background-size: 24px 24px;
  pointer-events: none; z-index: 0;
}

/* Floating blobs */
.blob { position: fixed; border-radius: 50%; pointer-events: none; z-index: 0; }

.blob-1 {
  width: 480px; height: 480px; top: -140px; right: -140px;
  background: radial-gradient(circle, var(--red-blush) 0%, transparent 68%);
  animation: floatBlob 9s ease-in-out infinite;
}

.blob-2 {
  width: 360px; height: 360px; bottom: -110px; left: -110px;
  background: radial-gradient(circle, var(--red-light) 0%, transparent 70%);
  animation: floatBlob 11s ease-in-out infinite reverse;
}

@keyframes floatBlob {
  0%, 100% { transform: translate(0,0) scale(1); }
  50%       { transform: translate(-16px,16px) scale(1.06); }
}

/* ── CARD ──────────────────────────────────────── */
.card {
  position: relative; z-index: 1;
  background: var(--white);
  width: 100%; max-width: 480px;
  border-radius: 32px;
  padding: 3.5rem 3rem;
  box-shadow: var(--shadow);
  border: 1.5px solid var(--border);
  text-align: center;
  animation: slideUp 0.7s cubic-bezier(0.16,1,0.3,1) forwards;
  opacity: 0; transform: translateY(24px);
}

/* Red top accent */
.card::before {
  content: '';
  position: absolute; top: 0; left: 15%; right: 15%;
  height: 2.5px;
  background: linear-gradient(90deg, transparent, var(--red), transparent);
  border-radius: 0 0 3px 3px;
}

@keyframes slideUp {
  to { opacity: 1; transform: translateY(0); }
}

/* ── SUCCESS ICON ──────────────────────────────── */
.success-ring {
  width: 90px; height: 90px;
  border-radius: 50%;
  background: var(--green-bg);
  border: 2px solid var(--green-border);
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 1.8rem;
  font-size: 38px;
  animation: popIn 0.6s 0.3s cubic-bezier(0.16,1,0.3,1) both;
  position: relative;
}

/* Ripple ring */
.success-ring::before {
  content: '';
  position: absolute; inset: -8px;
  border-radius: 50%;
  border: 2px solid rgba(26,122,74,0.15);
  animation: ripple 2s ease-out infinite 0.8s;
}

.success-ring::after {
  content: '';
  position: absolute; inset: -16px;
  border-radius: 50%;
  border: 1.5px solid rgba(26,122,74,0.08);
  animation: ripple 2s ease-out infinite 1.2s;
}

@keyframes popIn {
  from { opacity: 0; transform: scale(0.5); }
  to   { opacity: 1; transform: scale(1); }
}

@keyframes ripple {
  0%   { transform: scale(1); opacity: 1; }
  100% { transform: scale(1.5); opacity: 0; }
}

/* ── HEADING ───────────────────────────────────── */
.success-title {
  font-family: 'Playfair Display', serif;
  font-size: 28px; font-weight: 500;
  color: var(--green);
  margin-bottom: 0.4rem;
  line-height: 1.2;
}

.success-title::after {
  content: ' ✦';
  font-size: 16px; opacity: 0.5;
}

.success-sub {
  font-family: 'Playfair Display', serif;
  font-style: italic;
  font-size: 14px; color: var(--text-soft);
  margin-bottom: 2rem;
}

/* ── DIVIDER ───────────────────────────────────── */
.divider {
  width: 50px; height: 1.5px;
  background: linear-gradient(90deg, var(--red), var(--red-soft));
  border-radius: 2px; opacity: 0.4;
  margin: 0 auto 2rem;
}

/* ── ORDER DETAILS ─────────────────────────────── */
.order-box {
  background: var(--red-pale);
  border: 1.5px solid var(--border);
  border-radius: 20px;
  padding: 1.6rem 1.8rem;
  margin-bottom: 1.8rem;
  text-align: left;
}

.order-box-title {
  font-size: 10px; font-weight: 700;
  color: var(--text-soft); letter-spacing: 2px;
  text-transform: uppercase; margin-bottom: 1.2rem;
  display: flex; align-items: center; gap: 7px;
}

.order-row {
  display: flex; align-items: center;
  justify-content: space-between;
  padding: 10px 0;
  border-bottom: 1px solid rgba(200,16,46,0.08);
}

.order-row:last-child { border-bottom: none; padding-bottom: 0; }
.order-row:first-of-type { padding-top: 0; }

.order-label {
  font-size: 12px; color: var(--text-soft); font-weight: 500;
  display: flex; align-items: center; gap: 7px;
}

.order-value {
  font-size: 13px; font-weight: 700; color: var(--text-dark);
  text-align: right;
}

.order-value.price {
  color: var(--red-deep); font-size: 16px;
  font-family: 'Playfair Display', serif;
}

/* Status badge */
.badge-pending {
  background: #fff8e6; color: #8a6000;
  border: 1px solid rgba(138,96,0,0.2);
  padding: 3px 12px; border-radius: 999px;
  font-size: 11px; font-weight: 700;
}

/* Order ID badge */
.order-id-chip {
  display: inline-block;
  background: var(--red-light);
  color: var(--red-deep);
  font-size: 12px; font-weight: 700;
  padding: 5px 16px; border-radius: 999px;
  border: 1px solid var(--border);
  margin-bottom: 1.8rem;
  letter-spacing: 0.5px;
}

/* ── INFO NOTE ─────────────────────────────────── */
.info-note {
  display: flex; align-items: flex-start; gap: 10px;
  background: var(--green-bg);
  border: 1.5px solid var(--green-border);
  border-radius: 14px;
  padding: 13px 16px; margin-bottom: 2rem;
  text-align: left;
}

.info-note span:first-child { font-size: 18px; flex-shrink: 0; margin-top: 1px; }

.info-note p {
  font-size: 13px; color: var(--green);
  font-weight: 500; line-height: 1.6;
}

/* ── BUTTON ────────────────────────────────────── */
.back-btn {
  display: block; width: 100%;
  padding: 15px;
  background: linear-gradient(135deg, var(--red-deep) 0%, var(--red-soft) 100%);
  color: white; border: none;
  border-radius: 999px; text-decoration: none;
  font-family: 'Nunito', sans-serif;
  font-size: 12px; font-weight: 700;
  letter-spacing: 2.5px; text-transform: uppercase;
  box-shadow: 0 12px 38px rgba(200,16,46,0.38);
  transition: var(--ease);
  position: relative; overflow: hidden;
}

.back-btn::before {
  content: '';
  position: absolute; top: 0; left: -100%;
  width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
  transition: left 0.6s ease;
}

.back-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 20px 55px rgba(200,16,46,0.52);
}

.back-btn:hover::before { left: 130%; }

/* Footer note */
.footer-note {
  margin-top: 1.5rem;
  font-size: 12px; color: var(--text-soft); font-weight: 300;
}

.footer-note a {
  color: var(--red); font-weight: 700; text-decoration: none;
  position: relative;
}

.footer-note a::after {
  content: '';
  position: absolute; bottom: -2px; left: 0;
  width: 0; height: 1.5px;
  background: var(--red); transition: width 0.3s ease;
}

.footer-note a:hover::after { width: 100%; }

</style>
</head>
<body>

<!-- Blobs -->
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<!-- Card -->
<div class="card">

  <!-- Success icon -->
  <div class="success-ring">🎉</div>

  <h2 class="success-title">Order Placed!</h2>
  <p class="success-sub">— your package is on its way</p>

  <div class="divider"></div>

  <!-- Order ID -->
  <div class="order-id-chip">Order #<?php echo $order_id; ?></div>

  <!-- Order Details -->
  <div class="order-box">
    <div class="order-box-title">📋 &nbsp;Order Summary</div>

    <div class="order-row">
      <span class="order-label">👤 Customer</span>
      <span class="order-value"><?php echo htmlspecialchars($name); ?></span>
    </div>

    <div class="order-row">
      <span class="order-label">📦 Package</span>
      <span class="order-value"><?php echo htmlspecialchars($package); ?></span>
    </div>

    <div class="order-row">
      <span class="order-label">💰 Amount</span>
      <span class="order-value price">₹<?php echo number_format($price); ?></span>
    </div>

    <div class="order-row">
      <span class="order-label">🚚 Payment Mode</span>
      <span class="order-value">Cash on Delivery</span>
    </div>

    <div class="order-row">
      <span class="order-label">📌 Status</span>
      <span class="badge-pending">⏳ Pending</span>
    </div>

  </div>

  <!-- Info note -->
  <div class="info-note">
    <span>✅</span>
    <p>Your order has been received! Our team will confirm and deliver your Cramp Crave package shortly.</p>
  </div>

  <!-- CTA -->
  <a href="packages.php" class="back-btn">← Back to Packages</a>

  <p class="footer-note">
    Need help? <a href="index.php#contact">Contact us</a>
  </p>

</div>

</body>
</html>