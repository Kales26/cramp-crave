<?php
include "db.php";

$status  = "";
$message_text = "";

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $name    = htmlspecialchars(trim($_POST['name']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    $sql = "INSERT INTO contact_messages(name,email,message)
            VALUES('$name','$email','$message')";

    if(mysqli_query($conn, $sql)){
        $status = "success";
    } else {
        $status = "error";
        $message_text = mysqli_error($conn);
    }

} else {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $status === "success" ? "Message Sent" : "Something Went Wrong"; ?> — Cramp Crave</title>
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

/* Top accent line — green for success, red for error */
.card.success::before {
  content: '';
  position: absolute; top: 0; left: 15%; right: 15%;
  height: 2.5px;
  background: linear-gradient(90deg, transparent, var(--green-mid), transparent);
  border-radius: 0 0 3px 3px;
}

.card.error::before {
  content: '';
  position: absolute; top: 0; left: 15%; right: 15%;
  height: 2.5px;
  background: linear-gradient(90deg, transparent, var(--red), transparent);
  border-radius: 0 0 3px 3px;
}

@keyframes slideUp {
  to { opacity: 1; transform: translateY(0); }
}

/* ── ICON ──────────────────────────────────────── */
.icon-wrap {
  position: relative;
  width: 96px; height: 96px;
  margin: 0 auto 2rem;
}

.icon-ring {
  width: 100%; height: 100%; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 42px;
  animation: popIn 0.6s 0.3s cubic-bezier(0.16,1,0.3,1) both;
  position: relative; z-index: 1;
}

.icon-ring.success {
  background: var(--green-bg);
  border: 2px solid var(--green-border);
}

.icon-ring.error {
  background: var(--red-light);
  border: 2px solid var(--border);
}

/* Ripple rings — success */
.icon-ring.success::before {
  content: '';
  position: absolute; inset: -10px; border-radius: 50%;
  border: 2px solid rgba(26,122,74,0.12);
  animation: ripple 2.2s ease-out infinite 1s;
}

.icon-ring.success::after {
  content: '';
  position: absolute; inset: -20px; border-radius: 50%;
  border: 1.5px solid rgba(26,122,74,0.06);
  animation: ripple 2.2s ease-out infinite 1.4s;
}

/* Ripple rings — error */
.icon-ring.error::before {
  content: '';
  position: absolute; inset: -10px; border-radius: 50%;
  border: 2px solid rgba(200,16,46,0.1);
  animation: ripple 2.2s ease-out infinite 1s;
}

.icon-ring.error::after {
  content: '';
  position: absolute; inset: -20px; border-radius: 50%;
  border: 1.5px solid rgba(200,16,46,0.05);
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
.main-title {
  font-family: 'Playfair Display', serif;
  font-size: 28px; font-weight: 500;
  margin-bottom: 0.3rem;
}

.main-title.success { color: var(--green); }
.main-title.error   { color: var(--red-deep); }

.main-title::after {
  content: ' ✦'; font-size: 16px; opacity: 0.4;
}

.main-sub {
  font-family: 'Playfair Display', serif;
  font-style: italic; font-size: 14px;
  color: var(--text-soft); margin-bottom: 2rem;
}

.divider {
  width: 50px; height: 1.5px; border-radius: 2px;
  opacity: 0.4; margin: 0 auto 2rem;
}

.divider.success { background: linear-gradient(90deg, var(--green), var(--green-mid)); }
.divider.error   { background: linear-gradient(90deg, var(--red), var(--red-soft)); }

/* ── INFO BOX (success) ────────────────────────── */
.info-box {
  border-radius: 18px; padding: 1.4rem 1.6rem;
  margin-bottom: 1.6rem; text-align: left;
}

.info-box.success {
  background: var(--green-bg);
  border: 1.5px solid var(--green-border);
}

.info-box.error {
  background: var(--red-light);
  border: 1.5px solid var(--border);
}

.info-box-row {
  display: flex; align-items: flex-start; gap: 10px;
}

.info-box-row span:first-child { font-size: 18px; flex-shrink: 0; margin-top: 2px; }

.info-box-row p {
  font-size: 13px; font-weight: 500; line-height: 1.7;
}

.info-box.success .info-box-row p { color: var(--green); }
.info-box.error   .info-box-row p { color: var(--red-deep); }

/* ── SENDER CHIP ───────────────────────────────── */
.sender-chip {
  display: inline-flex; align-items: center; gap: 8px;
  background: var(--red-light); color: var(--text-mid);
  font-size: 12px; font-weight: 700;
  padding: 7px 18px; border-radius: 999px;
  border: 1px solid var(--border);
  margin-bottom: 1.8rem;
}

/* ── ERROR DETAIL ──────────────────────────────── */
.error-detail {
  background: #fff5f5; color: #c0392b;
  border: 1px solid rgba(192,57,43,0.2);
  border-radius: 10px; padding: 10px 14px;
  font-size: 12px; font-family: monospace;
  text-align: left; margin-bottom: 1.5rem;
  word-break: break-all;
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
  position: absolute; top: 0; left: -100%; width: 60%; height: 100%;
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

</style>
</head>
<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<div class="card <?php echo $status; ?>">

  <?php if($status === "success"): ?>

    <!-- ── SUCCESS STATE ── -->
    <div class="icon-wrap">
      <div class="icon-ring success">💌</div>
    </div>

    <div class="main-title success">Message Sent!</div>
    <p class="main-sub">— we'll get back to you soon</p>

    <div class="divider success"></div>

    <?php if(isset($_POST['name'])): ?>
    <div class="sender-chip">
      👤 &nbsp;<?php echo htmlspecialchars($_POST['name']); ?>
    </div>
    <?php endif; ?>

    <div class="info-box success">
      <div class="info-box-row">
        <span>🌸</span>
        <p>Thank you for reaching out! Your message has been received and our team will respond to you shortly.</p>
      </div>
    </div>

    <div class="btn-group">
      <a href="index.php" class="btn-primary">← Back to Home ✦</a>
      <a href="packages.php" class="btn-secondary">Browse Packages</a>
    </div>

  <?php else: ?>

    <!-- ── ERROR STATE ── -->
    <div class="icon-wrap">
      <div class="icon-ring error">⚠️</div>
    </div>

    <div class="main-title error">Something Went Wrong</div>
    <p class="main-sub">— your message could not be sent</p>

    <div class="divider error"></div>

    <div class="info-box error">
      <div class="info-box-row">
        <span>❌</span>
        <p>We encountered an issue saving your message. Please try again or contact us directly.</p>
      </div>
    </div>

    <?php if($message_text): ?>
    <div class="error-detail"><?php echo htmlspecialchars($message_text); ?></div>
    <?php endif; ?>

    <div class="btn-group">
      <a href="javascript:history.back()" class="btn-primary">← Try Again ✦</a>
      <a href="index.php" class="btn-secondary">Back to Home</a>
    </div>

  <?php endif; ?>

</div>

</body>
</html>