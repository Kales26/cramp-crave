<?php
session_start();
include "db.php";

$error = "";

if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql    = "SELECT * FROM admin WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) > 0){

        $row = mysqli_fetch_assoc($result);

        if($password == $row['password']){
            $_SESSION['admin'] = $username;
            header("Location: admin.php");
            exit();
        } else {
            $error = "Incorrect password. Please try again.";
        }

    } else {
        $error = "No admin account found with that username.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cramp Crave — Admin Login</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>

/* ── RESET ─────────────────────────────────────── */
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
  --shadow:    0 24px 80px rgba(200,16,46,0.18);
  --ease:      0.42s cubic-bezier(0.16,1,0.3,1);
}

html, body {
  height: 100%;
  font-family: 'Nunito', sans-serif;
}

/* ── BACKGROUND ─────────────────────────────────── */
body {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background: linear-gradient(160deg, var(--red-pale) 0%, var(--white) 55%, var(--red-light) 100%);
  position: relative;
  overflow: hidden;
}

/* Dot pattern */
body::before {
  content: '';
  position: fixed;
  inset: 0;
  background-image: radial-gradient(circle, rgba(200,16,46,0.06) 1.5px, transparent 1.5px);
  background-size: 24px 24px;
  pointer-events: none;
  z-index: 0;
}

/* Floating blush blobs */
.blob {
  position: fixed;
  border-radius: 50%;
  pointer-events: none;
  z-index: 0;
}

.blob-1 {
  width: 480px; height: 480px;
  top: -140px; right: -140px;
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
  width: 220px; height: 220px;
  top: 50%; left: 5%;
  background: radial-gradient(circle, rgba(200,16,46,0.07) 0%, transparent 70%);
  animation: floatBlob 7s ease-in-out infinite 2s;
}

@keyframes floatBlob {
  0%, 100% { transform: translate(0,0) scale(1); }
  50%       { transform: translate(-16px,16px) scale(1.06); }
}

/* ── LOGIN CARD ─────────────────────────────────── */
.card {
  position: relative;
  z-index: 1;
  background: rgba(255,255,255,0.95);
  width: 100%;
  max-width: 420px;
  border-radius: 28px;
  padding: 3.5rem 3rem;
  box-shadow: var(--shadow);
  border: 1.5px solid var(--border);
  backdrop-filter: blur(20px);
  animation: slideUp 0.7s cubic-bezier(0.16,1,0.3,1) forwards;
  opacity: 0;
  transform: translateY(24px);
  text-align: center;
}

/* Red top accent line */
.card::before {
  content: '';
  position: absolute;
  top: 0; left: 15%; right: 15%;
  height: 2.5px;
  background: linear-gradient(90deg, transparent, var(--red), transparent);
  border-radius: 0 0 3px 3px;
}

@keyframes slideUp {
  to { opacity: 1; transform: translateY(0); }
}

/* ── LOGO AREA ──────────────────────────────────── */
.logo-wrap {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-bottom: 2rem;
}

.logo-badge {
  width: 64px; height: 64px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--red), var(--red-deep));
  display: flex; align-items: center; justify-content: center;
  font-size: 28px;
  box-shadow: 0 10px 35px rgba(200,16,46,0.38);
  margin-bottom: 1rem;
  animation: pulseBadge 3s ease-in-out infinite;
}

@keyframes pulseBadge {
  0%, 100% { box-shadow: 0 10px 35px rgba(200,16,46,0.38); }
  50%       { box-shadow: 0 14px 50px rgba(200,16,46,0.55); }
}

.brand-name {
  font-family: 'Playfair Display', serif;
  font-size: 22px;
  font-weight: 600;
  color: var(--red-deep);
  letter-spacing: 0.5px;
}

.brand-sub {
  font-size: 10px;
  color: var(--text-soft);
  letter-spacing: 2.5px;
  text-transform: uppercase;
  margin-top: 3px;
}

/* ── HEADING ────────────────────────────────────── */
.card h2 {
  font-family: 'Playfair Display', serif;
  font-size: 26px;
  font-weight: 500;
  color: var(--red-deep);
  margin-bottom: 0.3rem;
}

.card h2::after {
  content: ' ✦';
  font-size: 14px;
  color: var(--red-soft);
  opacity: 0.55;
}

.card-subtitle {
  font-size: 13px;
  color: var(--text-soft);
  font-weight: 300;
  margin-bottom: 2rem;
  font-style: italic;
  font-family: 'Playfair Display', serif;
}

/* ── DIVIDER ────────────────────────────────────── */
.divider {
  width: 50px;
  height: 1.5px;
  background: linear-gradient(90deg, var(--red), var(--red-soft));
  border-radius: 2px;
  margin: 0 auto 2rem;
  opacity: 0.5;
}

/* ── FORM ───────────────────────────────────────── */
.form-group {
  position: relative;
  margin-bottom: 1.2rem;
  text-align: left;
}

.form-group label {
  display: block;
  font-size: 11px;
  font-weight: 700;
  color: var(--text-soft);
  letter-spacing: 2px;
  text-transform: uppercase;
  margin-bottom: 7px;
  padding-left: 4px;
}

.form-group .input-wrap {
  position: relative;
}

.form-group .icon {
  position: absolute;
  left: 16px; top: 50%;
  transform: translateY(-50%);
  font-size: 16px;
  pointer-events: none;
  opacity: 0.5;
}

.form-group input {
  width: 100%;
  padding: 14px 18px 14px 44px;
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

.form-group input::placeholder { color: rgba(170,96,112,0.5); }

.form-group input:focus {
  border-color: var(--red);
  background: var(--white);
  box-shadow: 0 0 0 4px rgba(200,16,46,0.09);
}

/* ── SUBMIT BUTTON ──────────────────────────────── */
.submit-btn {
  width: 100%;
  padding: 15px;
  background: linear-gradient(135deg, var(--red-deep) 0%, var(--red-soft) 100%);
  color: white;
  border: none;
  border-radius: 999px;
  font-family: 'Nunito', sans-serif;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 2.5px;
  text-transform: uppercase;
  cursor: pointer;
  margin-top: 0.5rem;
  box-shadow: 0 12px 38px rgba(200,16,46,0.38);
  transition: var(--ease);
  position: relative;
  overflow: hidden;
}

/* Shimmer sweep */
.submit-btn::before {
  content: '';
  position: absolute;
  top: 0; left: -100%;
  width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
  transition: left 0.6s ease;
}

.submit-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 20px 55px rgba(200,16,46,0.52);
}

.submit-btn:hover::before { left: 130%; }
.submit-btn:active { transform: translateY(-1px); }

/* ── ERROR MESSAGE ──────────────────────────────── */
.error-msg {
  display: flex;
  align-items: center;
  gap: 8px;
  background: var(--red-light);
  border: 1.5px solid rgba(200,16,46,0.2);
  border-radius: 12px;
  padding: 12px 16px;
  margin-top: 1.2rem;
  font-size: 13px;
  color: var(--red-deep);
  font-weight: 500;
  text-align: left;
  animation: shakeIn 0.5s ease;
}

@keyframes shakeIn {
  0%   { transform: translateX(-6px); opacity: 0; }
  40%  { transform: translateX(5px); }
  70%  { transform: translateX(-3px); }
  100% { transform: translateX(0); opacity: 1; }
}

/* ── FOOTER NOTE ────────────────────────────────── */
.footer-note {
  margin-top: 2rem;
  font-size: 12px;
  color: var(--text-soft);
  font-weight: 300;
}

.footer-note a {
  color: var(--red);
  font-weight: 600;
  text-decoration: none;
  position: relative;
}

.footer-note a::after {
  content: '';
  position: absolute;
  bottom: -2px; left: 0;
  width: 0; height: 1.5px;
  background: var(--red);
  transition: width 0.3s ease;
}

.footer-note a:hover::after { width: 100%; }

</style>
</head>
<body>

<!-- Decorative blobs -->
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>
<div class="blob blob-3"></div>

<!-- Login Card -->
<div class="card">

  <!-- Logo -->
  <div class="logo-wrap">
    <div class="logo-badge">🌸</div>
    <div class="brand-name">Cramp Crave</div>
    <div class="brand-sub">Care Through Nutrition</div>
  </div>

  <h2>Admin Login</h2>
  <p class="card-subtitle">— sign in to your dashboard</p>
  <div class="divider"></div>

  <form method="POST" autocomplete="off">

    <!-- Username -->
    <div class="form-group">
      <label for="username">Username</label>
      <div class="input-wrap">
        <span class="icon">👤</span>
        <input
          type="text"
          id="username"
          name="username"
          placeholder="Enter your username"
          required
          value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>"
        >
      </div>
    </div>

    <!-- Password -->
    <div class="form-group">
      <label for="password">Password</label>
      <div class="input-wrap">
        <span class="icon">🔒</span>
        <input
          type="password"
          id="password"
          name="password"
          placeholder="Enter your password"
          required
        >
      </div>
    </div>

    <button type="submit" name="login" class="submit-btn">
      Sign In &nbsp;✦
    </button>

  </form>

  <!-- Error -->
  <?php if($error): ?>
  <div class="error-msg">
    <span>⚠️</span>
    <span><?php echo htmlspecialchars($error); ?></span>
  </div>
  <?php endif; ?>

  <p class="footer-note">
    <a href="../index.php">← Back to website</a>
  </p>

</div>

</body>
</html>