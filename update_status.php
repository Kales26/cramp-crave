<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

$id     = $_POST['id']     ?? '';
$status = $_POST['status'] ?? '';

$sql = "UPDATE orders SET payment_status='$status' WHERE id='$id'";

if(mysqli_query($conn, $sql)){
    /* Success — redirect back with a flash param */
    header("Location: admin_orders.php?updated=1");
    exit();
}

/* Only reaches here on DB error */
$error_msg = mysqli_error($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Failed — Cramp Crave Admin</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>

*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --red:       #C8102E;
  --red-deep:  #96001A;
  --red-soft:  #E03050;
  --red-pale:  #FFF2F4;
  --red-light: #FDEAED;
  --red-blush: #FAD7DC;
  --white:     #FFFFFF;
  --border:    rgba(200,16,46,0.14);
  --text-dark: #2E0A14;
  --text-soft: #AA6070;
  --shadow:    0 28px 90px rgba(200,16,46,0.16);
  --ease:      0.42s cubic-bezier(0.16,1,0.3,1);
}

html, body { height: 100%; }

body {
  font-family: 'Nunito', sans-serif;
  display: flex; justify-content: center; align-items: center;
  min-height: 100vh;
  background: linear-gradient(160deg, var(--red-pale) 0%, var(--white) 55%, var(--red-light) 100%);
  position: relative; overflow: hidden; padding: 2rem;
}

body::before {
  content: ''; position: fixed; inset: 0;
  background-image: radial-gradient(circle, rgba(200,16,46,0.06) 1.5px, transparent 1.5px);
  background-size: 24px 24px; pointer-events: none; z-index: 0;
}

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
  50%       { transform: translate(-14px,14px) scale(1.05); }
}

/* ── CARD ──────────────────────────────────────── */
.card {
  position: relative; z-index: 1;
  background: var(--white); width: 100%; max-width: 480px;
  border-radius: 32px; padding: 3.5rem 3rem;
  box-shadow: var(--shadow); border: 1.5px solid var(--border);
  text-align: center;
  animation: slideUp 0.7s cubic-bezier(0.16,1,0.3,1) forwards;
  opacity: 0; transform: translateY(24px);
}

/* Red top accent */
.card::before {
  content: ''; position: absolute; top: 0; left: 15%; right: 15%;
  height: 2.5px;
  background: linear-gradient(90deg, transparent, var(--red), transparent);
  border-radius: 0 0 3px 3px;
}

@keyframes slideUp { to { opacity: 1; transform: translateY(0); } }

/* ── ICON ──────────────────────────────────────── */
.icon-ring {
  width: 90px; height: 90px; border-radius: 50%;
  background: var(--red-light); border: 2px solid var(--border);
  display: flex; align-items: center; justify-content: center;
  font-size: 38px; margin: 0 auto 2rem;
  animation: popIn 0.55s 0.3s cubic-bezier(0.16,1,0.3,1) both;
  position: relative;
}

.icon-ring::before {
  content: ''; position: absolute; inset: -10px; border-radius: 50%;
  border: 2px solid rgba(200,16,46,0.1);
  animation: ripple 2.2s ease-out infinite 1s;
}

@keyframes popIn {
  from { opacity: 0; transform: scale(0.4) rotate(-15deg); }
  to   { opacity: 1; transform: scale(1) rotate(0deg); }
}

@keyframes ripple {
  0%   { transform: scale(1); opacity: 1; }
  100% { transform: scale(1.6); opacity: 0; }
}

/* ── TEXT ──────────────────────────────────────── */
.error-title {
  font-family: 'Playfair Display', serif;
  font-size: 28px; font-weight: 500; color: var(--red-deep);
  margin-bottom: 0.3rem;
}

.error-title::after { content: ' ✦'; font-size: 15px; opacity: 0.4; }

.error-sub {
  font-family: 'Playfair Display', serif; font-style: italic;
  font-size: 14px; color: var(--text-soft); margin-bottom: 2rem;
}

.divider {
  width: 50px; height: 1.5px; border-radius: 2px; opacity: 0.4;
  background: linear-gradient(90deg, var(--red), var(--red-soft));
  margin: 0 auto 2rem;
}

/* Order info chips */
.info-chips {
  display: flex; justify-content: center; gap: 0.8rem;
  flex-wrap: wrap; margin-bottom: 1.8rem;
}

.chip {
  background: var(--red-pale); color: var(--red-deep);
  border: 1px solid var(--border); border-radius: 999px;
  padding: 6px 16px; font-size: 12px; font-weight: 700;
  display: flex; align-items: center; gap: 6px;
}

/* Error detail box */
.error-detail {
  background: #fff5f5; color: #c0392b;
  border: 1px solid rgba(192,57,43,0.18);
  border-radius: 12px; padding: 12px 16px;
  font-size: 12px; font-family: monospace;
  text-align: left; margin-bottom: 1.8rem;
  word-break: break-all; line-height: 1.6;
}

.error-detail-label {
  font-size: 9px; font-weight: 700; letter-spacing: 2px;
  text-transform: uppercase; color: #c0392b; opacity: 0.7;
  margin-bottom: 4px; font-family: 'Nunito', sans-serif;
}

/* Info note */
.info-note {
  display: flex; align-items: flex-start; gap: 10px;
  background: var(--red-light); border: 1.5px solid var(--border);
  border-radius: 14px; padding: 13px 16px; margin-bottom: 2rem; text-align: left;
}

.info-note span:first-child { font-size: 16px; flex-shrink: 0; margin-top: 2px; }
.info-note p { font-size: 13px; color: var(--red-deep); font-weight: 500; line-height: 1.6; }

/* Buttons */
.btn-group { display: flex; flex-direction: column; gap: 0.85rem; }

.btn-primary {
  display: flex; align-items: center; justify-content: center; gap: 8px;
  width: 100%; padding: 15px;
  background: linear-gradient(135deg, var(--red-deep) 0%, var(--red-soft) 100%);
  color: white; border: none; border-radius: 999px;
  font-family: 'Nunito', sans-serif; font-size: 12px; font-weight: 700;
  letter-spacing: 2.5px; text-transform: uppercase; text-decoration: none;
  box-shadow: 0 12px 38px rgba(200,16,46,0.38); transition: var(--ease);
  position: relative; overflow: hidden; cursor: pointer;
}

.btn-primary::before {
  content: ''; position: absolute; top: 0; left: -100%; width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
  transition: left 0.6s ease;
}

.btn-primary:hover { transform: translateY(-3px); box-shadow: 0 20px 55px rgba(200,16,46,0.52); }
.btn-primary:hover::before { left: 130%; }

.btn-secondary {
  display: flex; align-items: center; justify-content: center; gap: 8px;
  width: 100%; padding: 13px;
  background: var(--white); color: var(--red);
  border: 1.5px solid var(--border); border-radius: 999px;
  font-family: 'Nunito', sans-serif; font-size: 12px; font-weight: 700;
  letter-spacing: 2px; text-transform: uppercase; text-decoration: none;
  transition: var(--ease);
}

.btn-secondary:hover {
  transform: translateY(-2px); color: var(--red-deep);
  border-color: rgba(200,16,46,0.28);
}

</style>
</head>
<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<div class="card">

  <div class="icon-ring">⚠️</div>

  <div class="error-title">Update Failed</div>
  <p class="error-sub">— the order status could not be changed</p>

  <div class="divider"></div>

  <!-- Show what was being updated -->
  <div class="info-chips">
    <div class="chip">🔖 Order #<?php echo htmlspecialchars($id); ?></div>
    <div class="chip">📌 → <?php echo htmlspecialchars($status); ?></div>
  </div>

  <!-- DB error detail -->
  <?php if($error_msg): ?>
  <div class="error-detail">
    <div class="error-detail-label">Database Error</div>
    <?php echo htmlspecialchars($error_msg); ?>
  </div>
  <?php endif; ?>

  <!-- Info note -->
  <div class="info-note">
    <span>ℹ️</span>
    <p>This may be a temporary database issue. Please try again or contact your developer if the problem persists.</p>
  </div>

  <!-- Buttons -->
  <div class="btn-group">
    <a href="admin_orders.php" class="btn-primary">← Back to Orders ✦</a>
    <a href="admin_dashboard.php" class="btn-secondary">Go to Dashboard</a>
  </div>

</div>

</body>
</html>