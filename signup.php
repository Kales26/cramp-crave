<?php
session_start();
include "db.php";

$error = "";

if(isset($_POST['name'], $_POST['email'], $_POST['phone'], $_POST['password'])){

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO users(name,email,phone,password)
            VALUES('$name','$email','$phone','$hashed_password')";

    if(mysqli_query($conn, $sql)){
        $_SESSION['user']  = $name;
        $_SESSION['email'] = $email;
        header("Location: packages.php");
        exit();
    } else {
        $error = mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account — Cramp Crave</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
  --white:     #FFFFFF;
  --border:    rgba(200,16,46,0.14);
  --text-dark: #2E0A14;
  --text-mid:  #7A2030;
  --text-soft: #AA6070;
  --shadow:    0 30px 90px rgba(200,16,46,0.18);
  --ease:      0.42s cubic-bezier(0.16,1,0.3,1);
}

html, body { height: 100%; }

body {
  font-family: 'Nunito', sans-serif;
  display: flex; align-items: center; justify-content: center;
  min-height: 100vh;
  background: linear-gradient(160deg, var(--red-pale) 0%, var(--white) 55%, var(--red-light) 100%);
  position: relative; overflow: hidden;
  padding: 2rem;
}

/* Dot pattern */
body::before {
  content: '';
  position: fixed; inset: 0;
  background-image: radial-gradient(circle, rgba(200,16,46,0.055) 1.5px, transparent 1.5px);
  background-size: 24px 24px;
  pointer-events: none; z-index: 0;
}

.blob { position: fixed; border-radius: 50%; pointer-events: none; z-index: 0; }

.blob-1 {
  width: 500px; height: 500px; top: -160px; right: -160px;
  background: radial-gradient(circle, var(--red-blush) 0%, transparent 68%);
  animation: floatBlob 9s ease-in-out infinite;
}

.blob-2 {
  width: 380px; height: 380px; bottom: -120px; left: -120px;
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
  display: grid;
  grid-template-columns: 1fr 1fr;
  width: 100%; max-width: 900px;
  min-height: 620px;
  border-radius: 32px;
  overflow: hidden;
  box-shadow: var(--shadow);
  border: 1.5px solid var(--border);
  animation: slideUp 0.7s cubic-bezier(0.16,1,0.3,1) forwards;
  opacity: 0; transform: translateY(24px);
}

@keyframes slideUp {
  to { opacity: 1; transform: translateY(0); }
}

/* ── LEFT PANEL ────────────────────────────────── */
.left-panel {
  background: linear-gradient(160deg, var(--red-deep) 0%, var(--red) 50%, var(--red-soft) 100%);
  padding: 3.5rem 3rem;
  display: flex; flex-direction: column;
  justify-content: center; align-items: flex-start;
  position: relative; overflow: hidden;
}

/* Decorative circles */
.left-panel::before {
  content: '';
  position: absolute; top: -80px; right: -80px;
  width: 240px; height: 240px; border-radius: 50%;
  border: 1.5px solid rgba(255,255,255,0.12);
}

.left-panel::after {
  content: '';
  position: absolute; bottom: -60px; left: -60px;
  width: 200px; height: 200px; border-radius: 50%;
  border: 1.5px solid rgba(255,255,255,0.08);
}

/* Dot pattern overlay on left */
.left-dots {
  position: absolute; inset: 0;
  background-image: radial-gradient(circle, rgba(255,255,255,0.07) 1.5px, transparent 1.5px);
  background-size: 22px 22px;
  pointer-events: none;
}

.left-logo {
  width: 54px; height: 54px; border-radius: 50%;
  background: rgba(255,255,255,0.15);
  border: 1.5px solid rgba(255,255,255,0.25);
  display: flex; align-items: center; justify-content: center;
  font-size: 24px; margin-bottom: 2rem;
  backdrop-filter: blur(8px);
  animation: pulse 3s ease-in-out infinite;
  position: relative; z-index: 1;
}

@keyframes pulse {
  0%, 100% { box-shadow: 0 0 0 0 rgba(255,255,255,0.18); }
  50%       { box-shadow: 0 0 0 14px rgba(255,255,255,0); }
}

.left-brand {
  font-family: 'Playfair Display', serif;
  font-size: 28px; font-weight: 600;
  color: white; line-height: 1.2; margin-bottom: 0.5rem;
  position: relative; z-index: 1;
}

.left-tagline {
  font-family: 'Playfair Display', serif;
  font-style: italic; font-size: 15px;
  color: rgba(255,255,255,0.75);
  margin-bottom: 2.5rem;
  position: relative; z-index: 1;
}

.left-features {
  display: flex; flex-direction: column; gap: 1rem;
  position: relative; z-index: 1;
  margin-bottom: 2.5rem;
}

.left-feature {
  display: flex; align-items: center; gap: 12px;
  font-size: 13px; color: rgba(255,255,255,0.88); font-weight: 500;
}

.left-feature-icon {
  width: 32px; height: 32px; border-radius: 10px;
  background: rgba(255,255,255,0.14);
  display: flex; align-items: center; justify-content: center;
  font-size: 14px; flex-shrink: 0;
}

.left-quote {
  font-family: 'Playfair Display', serif;
  font-style: italic; font-size: 13px;
  color: rgba(255,255,255,0.6);
  border-left: 2px solid rgba(255,255,255,0.25);
  padding-left: 14px; line-height: 1.7;
  position: relative; z-index: 1;
}

/* Dots row */
.dot-row {
  display: flex; gap: 7px; margin-top: 2rem;
  position: relative; z-index: 1;
}

.dot {
  width: 7px; height: 7px; border-radius: 50%;
  background: rgba(255,255,255,0.3);
}

.dot.active { background: white; width: 22px; border-radius: 4px; }

/* ── RIGHT PANEL ───────────────────────────────── */
.right-panel {
  background: var(--white);
  padding: 3.5rem 3rem;
  display: flex; flex-direction: column;
  justify-content: center;
}

.form-heading {
  font-family: 'Playfair Display', serif;
  font-size: 28px; font-weight: 500;
  color: var(--red-deep); margin-bottom: 0.4rem;
}

.form-heading::after {
  content: ' ✦'; font-size: 16px; color: var(--red-soft); opacity: 0.5;
}

.form-subheading {
  font-family: 'Playfair Display', serif;
  font-style: italic; font-size: 14px;
  color: var(--text-soft); margin-bottom: 0.8rem;
}

/* Divider */
.form-divider {
  display: flex; align-items: center; gap: 12px;
  margin-bottom: 1.8rem;
}

.form-divider-line {
  flex: 1; height: 1px; background: var(--border);
}

.form-divider span {
  font-size: 11px; color: var(--text-soft);
  letter-spacing: 2px; text-transform: uppercase; font-weight: 700;
}

/* Error */
.error-alert {
  display: flex; align-items: flex-start; gap: 10px;
  background: var(--red-light);
  border: 1.5px solid var(--border);
  border-radius: 14px; padding: 12px 16px;
  margin-bottom: 1.4rem;
  animation: shake 0.5s ease;
}

@keyframes shake {
  0%, 100% { transform: translateX(0); }
  20%, 60% { transform: translateX(-6px); }
  40%, 80% { transform: translateX(6px); }
}

.error-alert span:first-child { font-size: 16px; flex-shrink: 0; margin-top: 1px; }
.error-alert p { font-size: 13px; color: var(--red-deep); font-weight: 600; line-height: 1.5; }

/* Form fields */
.field { margin-bottom: 1rem; position: relative; }

.field label {
  display: block;
  font-size: 10px; font-weight: 700;
  color: var(--text-soft); letter-spacing: 2px;
  text-transform: uppercase; margin-bottom: 6px;
  padding-left: 2px;
}

.field-wrap {
  position: relative; display: flex; align-items: center;
}

.field-icon {
  position: absolute; left: 14px;
  font-size: 15px; pointer-events: none; z-index: 1;
  color: var(--text-soft);
}

.field input {
  width: 100%;
  padding: 12px 14px 12px 40px;
  background: var(--red-pale);
  border: 1.5px solid rgba(200,16,46,0.12);
  border-radius: 14px;
  font-family: 'Nunito', sans-serif;
  font-size: 14px; color: var(--text-dark);
  outline: none; transition: var(--ease);
}

.field input::placeholder { color: var(--text-soft); font-weight: 300; }

.field input:focus {
  background: var(--white);
  border-color: var(--red);
  box-shadow: 0 0 0 4px rgba(200,16,46,0.08);
}

/* 2-column row */
.field-row {
  display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;
}

/* Submit button */
.submit-btn {
  width: 100%; padding: 15px;
  background: linear-gradient(135deg, var(--red-deep) 0%, var(--red-soft) 100%);
  color: white; border: none; border-radius: 999px;
  font-family: 'Nunito', sans-serif;
  font-size: 12px; font-weight: 700;
  letter-spacing: 2.5px; text-transform: uppercase;
  cursor: pointer; margin-top: 0.5rem;
  box-shadow: 0 12px 38px rgba(200,16,46,0.38);
  transition: var(--ease);
  position: relative; overflow: hidden;
}

.submit-btn::before {
  content: '';
  position: absolute; top: 0; left: -100%; width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
  transition: left 0.6s ease;
}

.submit-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 20px 55px rgba(200,16,46,0.52);
}

.submit-btn:hover::before { left: 130%; }

/* Login link */
.login-link {
  text-align: center; margin-top: 1.4rem;
  font-size: 13px; color: var(--text-soft); font-weight: 400;
}

.login-link a {
  color: var(--red); font-weight: 700; text-decoration: none;
  position: relative;
}

.login-link a::after {
  content: '';
  position: absolute; bottom: -2px; left: 0;
  width: 0; height: 1.5px; background: var(--red);
  transition: width 0.3s ease;
}

.login-link a:hover::after { width: 100%; }

/* ── RESPONSIVE ────────────────────────────────── */
@media (max-width: 700px) {
  body { padding: 1rem; }
  .card { grid-template-columns: 1fr; min-height: unset; border-radius: 26px; }
  .left-panel { padding: 2.5rem 2rem; }
  .left-features, .left-quote, .dot-row { display: none; }
  .left-panel { min-height: 180px; justify-content: flex-start; }
  .right-panel { padding: 2rem 1.8rem; }
  .field-row { grid-template-columns: 1fr; }
}

</style>
</head>
<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<div class="card">

  <!-- LEFT PANEL -->
  <div class="left-panel">
    <div class="left-dots"></div>

    <div class="left-logo">🌸</div>

    <div class="left-brand">Cramp Crave</div>
    <div class="left-tagline">Care Through Nutrition</div>

    <div class="left-features">
      <div class="left-feature">
        <div class="left-feature-icon">🌿</div>
        <span>Curated menstrual wellness packs</span>
      </div>
      <div class="left-feature">
        <div class="left-feature-icon">💌</div>
        <span>Personalised to your cycle needs</span>
      </div>
      <div class="left-feature">
        <div class="left-feature-icon">🚚</div>
        <span>Free delivery on all orders</span>
      </div>
      <div class="left-feature">
        <div class="left-feature-icon">🔒</div>
        <span>Secure & private ordering</span>
      </div>
    </div>

    <div class="left-quote">
      "Nourishing your body is<br>the kindest form of self-care."
    </div>

    <div class="dot-row">
      <div class="dot"></div>
      <div class="dot active"></div>
      <div class="dot"></div>
    </div>
  </div>

  <!-- RIGHT PANEL -->
  <div class="right-panel">

    <div class="form-heading">Create Account</div>
    <div class="form-subheading">— join the Cramp Crave family</div>

    <div class="form-divider">
      <div class="form-divider-line"></div>
      <span>Register</span>
      <div class="form-divider-line"></div>
    </div>

    <?php if($error): ?>
    <div class="error-alert">
      <span>⚠️</span>
      <p><?php echo htmlspecialchars($error); ?></p>
    </div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">

      <div class="field-row">
        <div class="field">
          <label>Full Name</label>
          <div class="field-wrap">
            <span class="field-icon">👤</span>
            <input type="text" name="name" placeholder="Your name" required
              value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>">
          </div>
        </div>

        <div class="field">
          <label>Mobile Number</label>
          <div class="field-wrap">
            <span class="field-icon">📱</span>
            <input type="text" name="phone" placeholder="10-digit number" required
              value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
          </div>
        </div>
      </div>

      <div class="field">
        <label>Email Address</label>
        <div class="field-wrap">
          <span class="field-icon">✉️</span>
          <input type="email" name="email" placeholder="you@example.com" required
            value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </div>
      </div>

      <div class="field">
        <label>Password</label>
        <div class="field-wrap">
          <span class="field-icon">🔒</span>
          <input type="password" name="password" placeholder="Create a strong password" required>
        </div>
      </div>

      <button type="submit" class="submit-btn">Create My Account ✦</button>

    </form>

    <p class="login-link">
      Already have an account? <a href="login.php">Sign In</a>
    </p>

  </div>

</div>

</body>
</html>