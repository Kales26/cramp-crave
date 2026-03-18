<?php
session_start();
include "db.php";

if(isset($_SESSION['user']) && isset($_GET['package']) && isset($_GET['price']) && isset($_GET['payment_id'])){

    $name       = $_SESSION['user'];
    $package    = $_GET['package'];
    $price      = $_GET['price'];
    $payment_id = $_GET['payment_id'];
    $email      = isset($_SESSION['email']) ? $_SESSION['email'] : "customer@email.com";

    $sql = "INSERT INTO orders (customer_name,email,package_name,price,payment_mode,payment_status,razorpay_payment_id)
            VALUES ('$name','$email','$package','$price','Online','Paid','$payment_id')";

    mysqli_query($conn, $sql);
    $order_id = mysqli_insert_id($conn);

} else {
    echo "Invalid Payment Request";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment Successful — Cramp Crave</title>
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
  --green-mid: #2a9d6a;
  --green-border: rgba(26,122,74,0.2);
  --white:     #FFFFFF;
  --border:    rgba(200,16,46,0.14);
  --text-dark: #2E0A14;
  --text-soft: #AA6070;
  --text-mid:  #7A2030;
  --shadow:    0 24px 80px rgba(200,16,46,0.15);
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

/* Green glow blob */
.blob-3 {
  width: 300px; height: 300px; top: 30%; left: 50%;
  transform: translateX(-50%);
  background: radial-gradient(circle, rgba(26,122,74,0.06) 0%, transparent 70%);
  animation: floatBlob 8s ease-in-out infinite 1s;
}

@keyframes floatBlob {
  0%, 100% { transform: translate(0,0) scale(1); }
  50%       { transform: translate(-14px,14px) scale(1.05); }
}

/* ── CARD ──────────────────────────────────────── */
.card {
  position: relative; z-index: 1;
  background: var(--white);
  width: 100%; max-width: 500px;
  border-radius: 32px;
  padding: 3.5rem 3rem;
  box-shadow: var(--shadow);
  border: 1.5px solid var(--border);
  text-align: center;
  animation: slideUp 0.7s cubic-bezier(0.16,1,0.3,1) forwards;
  opacity: 0; transform: translateY(24px);
}

/* Green top accent */
.card::before {
  content: '';
  position: absolute; top: 0; left: 15%; right: 15%;
  height: 2.5px;
  background: linear-gradient(90deg, transparent, var(--green-mid), transparent);
  border-radius: 0 0 3px 3px;
}

@keyframes slideUp {
  to { opacity: 1; transform: translateY(0); }
}

/* ── SUCCESS ICON ──────────────────────────────── */
.success-wrap {
  position: relative;
  width: 100px; height: 100px;
  margin: 0 auto 2rem;
}

.success-ring {
  width: 100%; height: 100%;
  border-radius: 50%;
  background: var(--green-bg);
  border: 2px solid var(--green-border);
  display: flex; align-items: center; justify-content: center;
  font-size: 42px;
  animation: popIn 0.6s 0.3s cubic-bezier(0.16,1,0.3,1) both;
  position: relative; z-index: 1;
}

/* Confetti particles */
.confetti {
  position: absolute;
  width: 8px; height: 8px;
  border-radius: 50%;
  animation: confettiFly 1.2s ease-out forwards;
  opacity: 0;
}

.confetti:nth-child(1)  { background: var(--red);      top: 50%; left: 50%; animation-delay: 0.5s; --tx: -60px; --ty: -55px; }
.confetti:nth-child(2)  { background: var(--green-mid); top: 50%; left: 50%; animation-delay: 0.6s; --tx:  55px; --ty: -60px; }
.confetti:nth-child(3)  { background: var(--red-soft);  top: 50%; left: 50%; animation-delay: 0.7s; --tx: -50px; --ty:  55px; }
.confetti:nth-child(4)  { background: #f4c430;          top: 50%; left: 50%; animation-delay: 0.55s; --tx: 60px; --ty:  50px; }
.confetti:nth-child(5)  { background: var(--red-blush); top: 50%; left: 50%; animation-delay: 0.65s; --tx:  0px; --ty: -70px; width:6px; height:6px; }
.confetti:nth-child(6)  { background: var(--green);     top: 50%; left: 50%; animation-delay: 0.75s; --tx: 70px; --ty:   0px; width:6px; height:6px; }

@keyframes confettiFly {
  0%   { opacity: 1; transform: translate(0,0) scale(1) rotate(0deg); }
  100% { opacity: 0; transform: translate(var(--tx), var(--ty)) scale(0.3) rotate(270deg); }
}

/* Ripple rings */
.success-ring::before {
  content: '';
  position: absolute; inset: -10px;
  border-radius: 50%;
  border: 2px solid rgba(26,122,74,0.12);
  animation: ripple 2.2s ease-out infinite 1s;
}

.success-ring::after {
  content: '';
  position: absolute; inset: -20px;
  border-radius: 50%;
  border: 1.5px solid rgba(26,122,74,0.06);
  animation: ripple 2.2s ease-out infinite 1.4s;
}

@keyframes popIn {
  from { opacity: 0; transform: scale(0.4) rotate(-15deg); }
  to   { opacity: 1; transform: scale(1) rotate(0deg); }
}

@keyframes ripple {
  0%   { transform: scale(1); opacity: 1; }
  100% { transform: scale(1.6); opacity: 0; }
}

/* ── HEADING ───────────────────────────────────── */
.success-title {
  font-family: 'Playfair Display', serif;
  font-size: 30px; font-weight: 500;
  color: var(--green); margin-bottom: 0.3rem;
}

.success-title::after {
  content: ' ✦'; font-size: 16px; opacity: 0.45;
}

.success-sub {
  font-family: 'Playfair Display', serif;
  font-style: italic; font-size: 14px;
  color: var(--text-soft); margin-bottom: 2rem;
}

.divider {
  width: 50px; height: 1.5px;
  background: linear-gradient(90deg, var(--green), var(--green-mid));
  border-radius: 2px; opacity: 0.4;
  margin: 0 auto 2rem;
}

/* ── ORDER BOX ─────────────────────────────────── */
.order-box {
  background: var(--red-pale);
  border: 1.5px solid var(--border);
  border-radius: 20px;
  padding: 1.6rem 1.8rem;
  margin-bottom: 1.5rem;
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
  text-align: right; max-width: 60%;
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

.order-value.price {
  color: var(--red-deep); font-size: 17px;
  font-family: 'Playfair Display', serif;
}

.badge-paid {
  background: var(--green-bg); color: var(--green);
  border: 1px solid var(--green-border);
  padding: 3px 12px; border-radius: 999px;
  font-size: 11px; font-weight: 700;
}

.badge-online {
  background: var(--red-light); color: var(--red-deep);
  border: 1px solid var(--border);
  padding: 3px 12px; border-radius: 999px;
  font-size: 11px; font-weight: 700;
}

/* Payment ID */
.payment-id-row {
  background: var(--green-bg);
  border: 1px solid var(--green-border);
  border-radius: 12px;
  padding: 10px 14px;
  margin-bottom: 1.5rem;
  display: flex; align-items: center;
  justify-content: space-between; gap: 8px;
  flex-wrap: wrap;
}

.payment-id-label {
  font-size: 10px; font-weight: 700;
  color: var(--green); letter-spacing: 2px;
  text-transform: uppercase;
}

.payment-id-value {
  font-size: 12px; font-weight: 600;
  color: var(--green); word-break: break-all;
  font-family: monospace;
}

/* ── SUCCESS NOTE ──────────────────────────────── */
.success-note {
  display: flex; align-items: flex-start; gap: 10px;
  background: var(--green-bg);
  border: 1.5px solid var(--green-border);
  border-radius: 14px;
  padding: 13px 16px; margin-bottom: 2rem;
  text-align: left;
}

.success-note span:first-child { font-size: 18px; flex-shrink: 0; margin-top: 1px; }

.success-note p {
  font-size: 13px; color: var(--green);
  font-weight: 500; line-height: 1.6;
}

/* ── BUTTONS ───────────────────────────────────── */
.btn-group { display: flex; flex-direction: column; gap: 0.8rem; }

.btn-primary {
  display: flex; align-items: center; justify-content: center;
  gap: 8px; width: 100%; padding: 15px;
  background: linear-gradient(135deg, var(--red-deep) 0%, var(--red-soft) 100%);
  color: white; border: none; border-radius: 999px;
  font-family: 'Nunito', sans-serif;
  font-size: 12px; font-weight: 700;
  letter-spacing: 2.5px; text-transform: uppercase;
  text-decoration: none;
  box-shadow: 0 12px 38px rgba(200,16,46,0.38);
  transition: var(--ease);
  position: relative; overflow: hidden; cursor: pointer;
}

.btn-primary::before {
  content: '';
  position: absolute; top: 0; left: -100%;
  width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
  transition: left 0.6s ease;
}

.btn-primary:hover {
  transform: translateY(-3px);
  box-shadow: 0 20px 55px rgba(200,16,46,0.52);
}

.btn-primary:hover::before { left: 130%; }

.btn-secondary {
  display: flex; align-items: center; justify-content: center;
  gap: 8px; width: 100%; padding: 13px;
  background: var(--white); color: var(--red);
  border: 1.5px solid var(--border); border-radius: 999px;
  font-family: 'Nunito', sans-serif;
  font-size: 12px; font-weight: 700;
  letter-spacing: 2px; text-transform: uppercase;
  text-decoration: none; box-shadow: var(--shadow);
  transition: var(--ease);
}

.btn-secondary:hover {
  transform: translateY(-2px); color: var(--red-deep);
  border-color: rgba(200,16,46,0.28);
  box-shadow: 0 12px 40px rgba(200,16,46,0.15);
}

/* Order ID chip */
.order-id-chip {
  display: inline-block;
  background: var(--red-light); color: var(--red-deep);
  font-size: 12px; font-weight: 700;
  padding: 5px 16px; border-radius: 999px;
  border: 1px solid var(--border);
  margin-bottom: 1.8rem; letter-spacing: 0.5px;
}

</style>
</head>
<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>

<div class="card">

  <!-- Success Icon with confetti -->
  <div class="success-wrap">
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="confetti"></div>
    <div class="success-ring">✅</div>
  </div>

  <div class="success-title">Payment Successful!</div>
  <p class="success-sub">— your order is confirmed</p>

  <div class="divider"></div>

  <!-- Order ID -->
  <div class="order-id-chip">Order #<?php echo $order_id; ?></div>

  <!-- Order Summary -->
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
      <span class="order-label">💰 Amount Paid</span>
      <span class="order-value price">₹<?php echo number_format($price); ?></span>
    </div>

    <div class="order-row">
      <span class="order-label">💳 Payment Mode</span>
      <span class="badge-online">💳 Online</span>
    </div>

    <div class="order-row">
      <span class="order-label">📌 Status</span>
      <span class="badge-paid">✅ Paid</span>
    </div>
  </div>

  <!-- Payment ID -->
  <div class="payment-id-row">
    <span class="payment-id-label">Payment ID</span>
    <span class="payment-id-value"><?php echo htmlspecialchars($payment_id); ?></span>
  </div>

  <!-- Success note -->
  <div class="success-note">
    <span>🌸</span>
    <p>Thank you! Your Cramp Crave package is being prepared with care and will be delivered to you soon.</p>
  </div>

  <!-- Buttons -->
  <div class="btn-group">
    <a href="order_history.php" class="btn-primary">📦 &nbsp;View My Orders ✦</a>
    <a href="packages.php" class="btn-secondary">← Back to Packages</a>
  </div>

</div>

</body>
</html>