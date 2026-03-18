<?php
session_start();
include "db.php";

$error = "";

if(isset($_GET['type'])){
    $_SESSION['selected_type'] = $_GET['type'];
}

if(isset($_POST['name']) && isset($_POST['password'])){
    $name     = $_POST['name'];
    $password = $_POST['password'];

    $sql    = "SELECT * FROM users WHERE name='$name'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);

        if(password_verify($password, $row['password'])){
            $_SESSION['user'] = $row['name'];

            if(isset($_SESSION['selected_type'])){
                $type = $_SESSION['selected_type'];
                header("Location: packages.php?type=" . $type);
            } else {
                header("Location: packages.php");
            }
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }
    } else {
        $error = "No account found with that name.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Cramp Crave</title>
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

/* Floating blush blobs */
.blob {
  position: fixed; border-radius: 50%;
  pointer-events: none; z-index: 0;
}

.blob-1 {
  width: 500px; height: 500px;
  top: -150px; right: -150px;
  background: radial-gradient(circle, var(--red-blush) 0%, transparent 68%);
  animation: floatBlob 9s ease-in-out infinite;
}

.blob-2 {
  width: 380px; height: 380px;
  bottom: -120px; left: -120px;
  background: radial-gradient(circle, var(--red-light) 0%, transparent 70%);
  animation: floatBlob 11s ease-in-out infinite reverse;
}

.blob-3 {
  width: 200px; height: 200px;
  top: 60%; left: 3%;
  background: radial-gradient(circle, rgba(200,16,46,0.07) 0%, transparent 70%);
  animation: floatBlob 7s ease-in-out infinite 1.5s;
}

@keyframes floatBlob {
  0%, 100% { transform: translate(0,0) scale(1); }
  50%       { transform: translate(-16px,16px) scale(1.06); }
}

/* ── SPLIT LAYOUT ──────────────────────────────── */
.wrapper {
  position: relative; z-index: 1;
  display: grid;
  grid-template-columns: 1fr 1fr;
  width: 100%;
  max-width: 860px;
  min-height: 520px;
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

/* ── LEFT PANEL — Brand side ───────────────────── */
.panel-left {
  background: linear-gradient(160deg, var(--red-deep) 0%, var(--red) 60%, var(--red-soft) 100%);
  padding: 3.5rem 3rem;
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: flex-start;
  position: relative;
  overflow: hidden;
}

/* Decorative circles */
.panel-left::before {
  content: '';
  position: absolute; top: -80px; right: -80px;
  width: 280px; height: 280px; border-radius: 50%;
  background: rgba(255,255,255,0.06);
  border: 1px solid rgba(255,255,255,0.1);
}

.panel-left::after {
  content: '';
  position: absolute; bottom: -60px; left: -60px;
  width: 220px; height: 220px; border-radius: 50%;
  background: rgba(255,255,255,0.04);
  border: 1px solid rgba(255,255,255,0.08);
}

.brand-logo {
  width: 60px; height: 60px; border-radius: 50%;
  background: rgba(255,255,255,0.15);
  border: 2px solid rgba(255,255,255,0.3);
  display: flex; align-items: center; justify-content: center;
  font-size: 26px; margin-bottom: 2rem;
  backdrop-filter: blur(10px);
  animation: pulseBadge 3s ease-in-out infinite;
}

@keyframes pulseBadge {
  0%, 100% { box-shadow: 0 0 0 0 rgba(255,255,255,0.15); }
  50%       { box-shadow: 0 0 0 10px rgba(255,255,255,0); }
}

.brand-name {
  font-family: 'Playfair Display', serif;
  font-size: 28px; font-weight: 600;
  color: #fff; letter-spacing: 0.5px;
  margin-bottom: 0.4rem;
  position: relative; z-index: 1;
}

.brand-tagline {
  font-size: 11px; color: rgba(255,255,255,0.65);
  letter-spacing: 2.5px; text-transform: uppercase;
  margin-bottom: 2.5rem;
  position: relative; z-index: 1;
}

.brand-desc {
  font-size: 15px; color: rgba(255,255,255,0.75);
  line-height: 1.85; font-weight: 300;
  max-width: 280px;
  position: relative; z-index: 1;
  font-family: 'Playfair Display', serif;
  font-style: italic;
}

.brand-desc::before {
  content: '"';
  font-size: 40px; color: rgba(255,255,255,0.2);
  font-family: 'Playfair Display', serif;
  display: block; margin-bottom: -8px; line-height: 1;
}

/* Divider dots */
.brand-dots {
  display: flex; gap: 6px; margin-top: 2.5rem;
  position: relative; z-index: 1;
}

.brand-dots span {
  width: 6px; height: 6px; border-radius: 50%;
  background: rgba(255,255,255,0.3);
}

.brand-dots span:first-child {
  background: rgba(255,255,255,0.8);
  width: 20px; border-radius: 3px;
}

/* ── RIGHT PANEL — Form side ───────────────────── */
.panel-right {
  background: var(--white);
  padding: 3.5rem 3rem;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.form-heading {
  margin-bottom: 0.3rem;
  font-family: 'Playfair Display', serif;
  font-size: 26px; font-weight: 500;
  color: var(--red-deep);
}

.form-heading::after {
  content: ' ✦';
  font-size: 14px; color: var(--red-soft); opacity: 0.55;
}

.form-subhead {
  font-family: 'Playfair Display', serif;
  font-style: italic;
  font-size: 13px; color: var(--text-soft);
  margin-bottom: 2rem; font-weight: 400;
}

.divider {
  width: 44px; height: 2px;
  background: linear-gradient(90deg, var(--red), var(--red-soft));
  border-radius: 2px; opacity: 0.5;
  margin-bottom: 2rem;
}

/* Form groups */
.form-group {
  margin-bottom: 1.2rem; text-align: left;
}

.form-group label {
  display: block;
  font-size: 10px; font-weight: 700;
  color: var(--text-soft);
  letter-spacing: 2px; text-transform: uppercase;
  margin-bottom: 7px; padding-left: 4px;
}

.input-wrap { position: relative; }

.input-icon {
  position: absolute; left: 15px; top: 50%;
  transform: translateY(-50%);
  font-size: 15px; opacity: 0.45;
  pointer-events: none;
}

.form-group input {
  width: 100%;
  padding: 13px 18px 13px 42px;
  border: 1.5px solid var(--red-blush);
  border-radius: 14px;
  font-size: 15px;
  font-family: 'Nunito', sans-serif;
  background: var(--red-pale);
  color: var(--text-dark);
  font-weight: 400;
  transition: all 0.3s ease;
  outline: none;
}

.form-group input::placeholder { color: rgba(170,96,112,0.45); }

.form-group input:focus {
  border-color: var(--red);
  background: var(--white);
  box-shadow: 0 0 0 4px rgba(200,16,46,0.09);
}

/* Submit btn */
.submit-btn {
  width: 100%; padding: 14px;
  background: linear-gradient(135deg, var(--red-deep) 0%, var(--red-soft) 100%);
  color: white; border: none;
  border-radius: 999px;
  font-family: 'Nunito', sans-serif;
  font-size: 12px; font-weight: 700;
  letter-spacing: 2.5px; text-transform: uppercase;
  cursor: pointer; margin-top: 0.4rem;
  box-shadow: 0 10px 35px rgba(200,16,46,0.38);
  transition: var(--ease);
  position: relative; overflow: hidden;
}

.submit-btn::before {
  content: '';
  position: absolute; top: 0; left: -100%;
  width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
  transition: left 0.6s ease;
}

.submit-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 18px 50px rgba(200,16,46,0.52);
}

.submit-btn:hover::before { left: 130%; }
.submit-btn:active { transform: translateY(-1px); }

/* Error */
.error-msg {
  display: flex; align-items: center; gap: 8px;
  background: var(--red-light);
  border: 1.5px solid rgba(200,16,46,0.2);
  border-radius: 12px;
  padding: 11px 15px; margin-top: 1rem;
  font-size: 13px; color: var(--red-deep); font-weight: 500;
  animation: shakeIn 0.5s ease;
}

@keyframes shakeIn {
  0%   { transform: translateX(-6px); opacity: 0; }
  40%  { transform: translateX(5px); }
  70%  { transform: translateX(-3px); }
  100% { transform: translateX(0); opacity: 1; }
}

/* Register link */
.register-link {
  margin-top: 1.5rem; text-align: center;
  font-size: 13px; color: var(--text-soft); font-weight: 400;
}

.register-link a {
  color: var(--red); font-weight: 700;
  text-decoration: none; position: relative;
  transition: color 0.3s;
}

.register-link a::after {
  content: '';
  position: absolute; bottom: -2px; left: 0;
  width: 0; height: 1.5px;
  background: var(--red); transition: width 0.3s ease;
}

.register-link a:hover { color: var(--red-deep); }
.register-link a:hover::after { width: 100%; }

/* ── RESPONSIVE ────────────────────────────────── */
@media (max-width: 680px) {
  .wrapper { grid-template-columns: 1fr; max-width: 420px; }
  .panel-left { display: none; }
  .panel-right { padding: 3rem 2.2rem; border-radius: 32px; }
}

</style>
</head>
<body>

<!-- Blobs -->
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>

<!-- Split Card -->
<div class="wrapper">

  <!-- LEFT — Brand Panel -->
  <div class="panel-left">
    <div class="brand-logo">🌸</div>
    <div class="brand-name">Cramp Crave</div>
    <div class="brand-tagline">Care Through Nutrition</div>
    <p class="brand-desc">Thoughtfully curated menstrual care food hampers designed for PCOD, irregular cycles, and heavy flow.</p>
    <div class="brand-dots">
      <span></span><span></span><span></span>
    </div>
  </div>

  <!-- RIGHT — Form Panel -->
  <div class="panel-right">

    <div class="form-heading">Welcome Back</div>
    <div class="form-subhead">— sign in to your account</div>
    <div class="divider"></div>

    <form method="POST" autocomplete="off">

      <div class="form-group">
        <label for="name">Full Name</label>
        <div class="input-wrap">
          <span class="input-icon">👤</span>
          <input
            type="text" id="name" name="name"
            placeholder="Enter your full name" required
            value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
          >
        </div>
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <div class="input-wrap">
          <span class="input-icon">🔒</span>
          <input
            type="password" id="password" name="password"
            placeholder="Enter your password" required
          >
        </div>
      </div>

      <button type="submit" class="submit-btn">Sign In ✦</button>

    </form>

    <?php if($error != ""): ?>
    <div class="error-msg">
      <span>⚠️</span>
      <span><?php echo htmlspecialchars($error); ?></span>
    </div>
    <?php endif; ?>

    <p class="register-link">
      Don't have an account? <a href="signup.php">Register here</a>
    </p>

  </div>

</div>

</body>
</html>