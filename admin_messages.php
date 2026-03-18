<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

include "db.php";

$query  = "SELECT * FROM contact_messages ORDER BY date DESC";
$result = mysqli_query($conn, $query);
$total  = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cramp Crave — Customer Messages</title>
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
  --off-white: #FFFAFB;
  --border:    rgba(200,16,46,0.13);
  --text-dark: #2E0A14;
  --text-mid:  #7A2030;
  --text-soft: #AA6070;
  --shadow:    0 8px 40px rgba(200,16,46,0.10);
  --shadow-lg: 0 20px 60px rgba(200,16,46,0.16);
  --radius:    20px;
  --ease:      0.4s cubic-bezier(0.16,1,0.3,1);
}

html { scroll-behavior: smooth; }

body {
  font-family: 'Nunito', sans-serif;
  background: var(--red-pale);
  color: var(--text-dark);
  min-height: 100vh;
}

/* Dot pattern */
body::before {
  content: '';
  position: fixed;
  inset: 0;
  background-image: radial-gradient(circle, rgba(200,16,46,0.055) 1.5px, transparent 1.5px);
  background-size: 24px 24px;
  pointer-events: none;
  z-index: 0;
}

/* ── HEADER ────────────────────────────────────── */
.header {
  position: sticky;
  top: 0;
  z-index: 100;
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 0 2.5rem;
  height: 68px;
  background: rgba(255,255,255,0.92);
  backdrop-filter: blur(18px);
  border-bottom: 1.5px solid var(--border);
  box-shadow: 0 2px 20px rgba(200,16,46,0.08);
}

.header::after {
  content: '';
  position: absolute;
  bottom: 0; left: 5%; right: 5%;
  height: 1.5px;
  background: linear-gradient(90deg, transparent, var(--red), transparent);
  opacity: 0.3;
}

.header-left {
  display: flex;
  align-items: center;
  gap: 12px;
}

.logo-badge {
  width: 38px; height: 38px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--red), var(--red-deep));
  display: flex; align-items: center; justify-content: center;
  font-size: 16px;
  box-shadow: 0 4px 16px rgba(200,16,46,0.35);
}

.header-title {
  font-family: 'Playfair Display', serif;
  font-size: 19px;
  font-weight: 600;
  color: var(--red-deep);
}

.header-sub {
  font-size: 10px;
  color: var(--text-soft);
  letter-spacing: 2px;
  text-transform: uppercase;
  margin-top: 1px;
}

.header-right {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.logout-btn {
  background: linear-gradient(135deg, var(--red), var(--red-soft));
  color: white;
  padding: 8px 22px;
  border-radius: 999px;
  text-decoration: none;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  box-shadow: 0 6px 20px rgba(200,16,46,0.3);
  transition: var(--ease);
  position: relative;
  overflow: hidden;
}

.logout-btn::before {
  content: '';
  position: absolute;
  top: 0; left: -100%;
  width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
  transition: left 0.6s ease;
}

.logout-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 35px rgba(200,16,46,0.45); }
.logout-btn:hover::before { left: 130%; }

/* ── MAIN ──────────────────────────────────────── */
.main {
  position: relative;
  z-index: 1;
  max-width: 1300px;
  margin: 0 auto;
  padding: 2.5rem 2rem 4rem;
}

/* ── PAGE HEADING ──────────────────────────────── */
.page-top {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 1.5rem;
  margin-bottom: 2.5rem;
  animation: fadeUp 0.5s ease forwards;
  opacity: 0;
}

.page-heading h2 {
  font-family: 'Playfair Display', serif;
  font-size: 32px;
  font-weight: 500;
  color: var(--red-deep);
}

.page-heading h2::after {
  content: ' ✦';
  font-size: 18px;
  color: var(--red-soft);
  opacity: 0.6;
}

.page-heading p {
  font-size: 14px;
  color: var(--text-soft);
  margin-top: 4px;
  font-weight: 300;
}

.back-btn {
  display: inline-flex;
  align-items: center;
  gap: 7px;
  padding: 11px 24px;
  background: var(--white);
  color: var(--red);
  border: 1.5px solid var(--border);
  border-radius: 999px;
  text-decoration: none;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  box-shadow: var(--shadow);
  transition: var(--ease);
  white-space: nowrap;
}

.back-btn:hover {
  transform: translateY(-2px);
  border-color: rgba(200,16,46,0.28);
  box-shadow: var(--shadow-lg);
  color: var(--red-deep);
}

/* ── STAT STRIP ────────────────────────────────── */
.stat-strip {
  display: flex;
  gap: 1.2rem;
  margin-bottom: 2rem;
  flex-wrap: wrap;
  animation: fadeUp 0.5s 0.1s ease forwards;
  opacity: 0;
}

.stat-chip {
  background: var(--white);
  border: 1.5px solid var(--border);
  border-radius: 999px;
  padding: 10px 22px;
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 13px;
  font-weight: 600;
  color: var(--text-mid);
  box-shadow: var(--shadow);
}

.stat-chip span:first-child { font-size: 16px; }
.stat-chip strong { color: var(--red-deep); font-size: 15px; }

/* ── MESSAGE CARDS GRID ────────────────────────── */
.messages-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
  gap: 1.5rem;
}

.msg-card {
  background: var(--white);
  border-radius: var(--radius);
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
  overflow: hidden;
  transition: var(--ease);
  animation: fadeUp 0.6s ease forwards;
  opacity: 0;
  display: flex;
  flex-direction: column;
}

.msg-card:nth-child(1)  { animation-delay: 0.05s; }
.msg-card:nth-child(2)  { animation-delay: 0.10s; }
.msg-card:nth-child(3)  { animation-delay: 0.15s; }
.msg-card:nth-child(4)  { animation-delay: 0.20s; }
.msg-card:nth-child(5)  { animation-delay: 0.25s; }
.msg-card:nth-child(6)  { animation-delay: 0.30s; }
.msg-card:nth-child(7)  { animation-delay: 0.35s; }
.msg-card:nth-child(8)  { animation-delay: 0.40s; }

/* Red top stripe on hover */
.msg-card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--red-deep), var(--red-soft));
  transform: scaleX(0);
  transition: transform 0.4s ease;
  border-radius: 3px 3px 0 0;
}

.msg-card { position: relative; }

.msg-card:hover {
  transform: translateY(-8px);
  box-shadow: var(--shadow-lg);
  border-color: rgba(200,16,46,0.22);
}

.msg-card:hover::before { transform: scaleX(1); }

/* Card header */
.msg-card-head {
  padding: 1.4rem 1.6rem 1rem;
  border-bottom: 1px solid rgba(200,16,46,0.08);
  background: var(--off-white);
  display: flex;
  align-items: center;
  gap: 12px;
}

.msg-avatar {
  width: 44px; height: 44px;
  border-radius: 50%;
  background: linear-gradient(135deg, var(--red-light), var(--red-blush));
  display: flex; align-items: center; justify-content: center;
  font-family: 'Playfair Display', serif;
  font-size: 18px;
  font-weight: 600;
  color: var(--red-deep);
  flex-shrink: 0;
  border: 2px solid rgba(200,16,46,0.15);
}

.msg-identity { flex: 1; min-width: 0; }

.msg-name {
  font-size: 15px;
  font-weight: 700;
  color: var(--text-dark);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.msg-email {
  font-size: 12px;
  color: var(--text-soft);
  font-weight: 400;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  margin-top: 2px;
}

.msg-id-badge {
  background: var(--red-light);
  color: var(--red-deep);
  font-size: 10px;
  font-weight: 700;
  padding: 3px 10px;
  border-radius: 999px;
  border: 1px solid var(--border);
  flex-shrink: 0;
}

/* Card body */
.msg-card-body {
  padding: 1.3rem 1.6rem;
  flex: 1;
}

.msg-label {
  font-size: 10px;
  font-weight: 700;
  color: var(--text-soft);
  letter-spacing: 2px;
  text-transform: uppercase;
  margin-bottom: 8px;
}

.msg-text {
  font-size: 14px;
  color: var(--text-mid);
  line-height: 1.75;
  font-weight: 400;
}

/* Card footer */
.msg-card-foot {
  padding: 0.9rem 1.6rem;
  border-top: 1px solid rgba(200,16,46,0.07);
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.msg-date {
  font-size: 11px;
  color: var(--text-soft);
  font-weight: 300;
  display: flex;
  align-items: center;
  gap: 5px;
}

.msg-dot {
  width: 6px; height: 6px;
  border-radius: 50%;
  background: var(--red-soft);
  opacity: 0.5;
}

/* ── EMPTY STATE ───────────────────────────────── */
.empty-state {
  text-align: center;
  padding: 5rem 2rem;
  background: var(--white);
  border-radius: var(--radius);
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
  animation: fadeUp 0.6s ease forwards;
  opacity: 0;
}

.empty-icon { font-size: 52px; margin-bottom: 1.2rem; display: block; }

.empty-state h3 {
  font-family: 'Playfair Display', serif;
  font-size: 24px;
  color: var(--red-deep);
  font-weight: 500;
  margin-bottom: 0.5rem;
}

.empty-state p {
  font-size: 15px;
  color: var(--text-soft);
  font-weight: 300;
}

/* ── ANIMATIONS ────────────────────────────────── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ── RESPONSIVE ────────────────────────────────── */
@media (max-width: 700px) {
  .header { padding: 0 1rem; }
  .header-sub { display: none; }
  .main { padding: 1.5rem 1rem 3rem; }
  .messages-grid { grid-template-columns: 1fr; }
  .page-top { flex-direction: column; align-items: flex-start; }
}

</style>
</head>
<body>

<!-- HEADER -->
<div class="header">
  <div class="header-left">
    <div class="logo-badge">🌸</div>
    <div>
      <div class="header-title">Cramp Crave</div>
      <div class="header-sub">Admin Panel</div>
    </div>
  </div>
  <div class="header-right">
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>
</div>

<!-- MAIN -->
<div class="main">

  <!-- Top Row -->
  <div class="page-top">
    <div class="page-heading">
      <h2>Customer Messages</h2>
      <p>All messages sent through the contact form</p>
    </div>
    <a href="admin.php" class="back-btn">← Back to Dashboard</a>
  </div>

  <!-- Stat Strip -->
  <div class="stat-strip">
    <div class="stat-chip">
      <span>💬</span>
      <span>Total Messages: <strong><?php echo $total; ?></strong></span>
    </div>
    <?php if($total > 0): ?>
    <div class="stat-chip">
      <span>📅</span>
      <span>Latest: <strong><?php
        $latest = mysqli_fetch_assoc(mysqli_query($conn,"SELECT date FROM contact_messages ORDER BY date DESC LIMIT 1"));
        echo date('d M Y', strtotime($latest['date']));
        mysqli_data_seek($result, 0);
      ?></strong></span>
    </div>
    <?php endif; ?>
  </div>

  <!-- Messages -->
  <?php if($total > 0): ?>
  <div class="messages-grid">

    <?php while($row = mysqli_fetch_assoc($result)): 
      $initial = strtoupper(substr($row['name'], 0, 1));
    ?>

    <div class="msg-card">

      <!-- Card Head -->
      <div class="msg-card-head">
        <div class="msg-avatar"><?php echo htmlspecialchars($initial); ?></div>
        <div class="msg-identity">
          <div class="msg-name"><?php echo htmlspecialchars($row['name']); ?></div>
          <div class="msg-email">✉️ <?php echo htmlspecialchars($row['email']); ?></div>
        </div>
        <div class="msg-id-badge">#<?php echo $row['id']; ?></div>
      </div>

      <!-- Card Body -->
      <div class="msg-card-body">
        <div class="msg-label">Message</div>
        <div class="msg-text"><?php echo nl2br(htmlspecialchars($row['message'])); ?></div>
      </div>

      <!-- Card Footer -->
      <div class="msg-card-foot">
        <div class="msg-date">
          <div class="msg-dot"></div>
          📅 <?php echo date('d M Y, h:i A', strtotime($row['date'])); ?>
        </div>
      </div>

    </div>

    <?php endwhile; ?>

  </div>

  <?php else: ?>

  <!-- Empty State -->
  <div class="empty-state">
    <span class="empty-icon">🌸</span>
    <h3>No Messages Yet</h3>
    <p>Customer messages will appear here once they reach out through the contact form.</p>
  </div>

  <?php endif; ?>

</div><!-- end main -->

</body>
</html>