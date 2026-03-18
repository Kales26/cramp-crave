<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

include "db.php";

$result = mysqli_query($conn,"SELECT * FROM users ORDER BY id DESC");
$total  = mysqli_num_rows($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cramp Crave — Registered Users</title>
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

body::before {
  content: '';
  position: fixed; inset: 0;
  background-image: radial-gradient(circle, rgba(200,16,46,0.055) 1.5px, transparent 1.5px);
  background-size: 24px 24px;
  pointer-events: none; z-index: 0;
}

/* ── HEADER ────────────────────────────────────── */
.header {
  position: sticky; top: 0; z-index: 100;
  display: flex; justify-content: space-between; align-items: center;
  padding: 0 2.5rem; height: 68px;
  background: rgba(255,255,255,0.92);
  backdrop-filter: blur(18px);
  border-bottom: 1.5px solid var(--border);
  box-shadow: 0 2px 20px rgba(200,16,46,0.08);
}

.header::after {
  content: '';
  position: absolute; bottom: 0; left: 5%; right: 5%;
  height: 1.5px;
  background: linear-gradient(90deg, transparent, var(--red), transparent);
  opacity: 0.3;
}

.header-left { display: flex; align-items: center; gap: 12px; }

.logo-badge {
  width: 38px; height: 38px; border-radius: 50%;
  background: linear-gradient(135deg, var(--red), var(--red-deep));
  display: flex; align-items: center; justify-content: center;
  font-size: 16px;
  box-shadow: 0 4px 16px rgba(200,16,46,0.35);
}

.header-title {
  font-family: 'Playfair Display', serif;
  font-size: 19px; font-weight: 600; color: var(--red-deep);
}

.header-sub {
  font-size: 10px; color: var(--text-soft);
  letter-spacing: 2px; text-transform: uppercase; margin-top: 1px;
}

.header-right { display: flex; align-items: center; gap: 1rem; }

.logout-btn {
  background: linear-gradient(135deg, var(--red), var(--red-soft));
  color: white; padding: 8px 22px; border-radius: 999px;
  text-decoration: none; font-size: 12px; font-weight: 700;
  letter-spacing: 1.5px; text-transform: uppercase;
  box-shadow: 0 6px 20px rgba(200,16,46,0.3);
  transition: var(--ease); position: relative; overflow: hidden;
}

.logout-btn::before {
  content: '';
  position: absolute; top: 0; left: -100%; width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
  transition: left 0.6s ease;
}

.logout-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 35px rgba(200,16,46,0.45); }
.logout-btn:hover::before { left: 130%; }

/* ── MAIN ──────────────────────────────────────── */
.main {
  position: relative; z-index: 1;
  max-width: 1200px; margin: 0 auto;
  padding: 2.5rem 2rem 4rem;
}

/* ── PAGE TOP ──────────────────────────────────── */
.page-top {
  display: flex; align-items: flex-end;
  justify-content: space-between; flex-wrap: wrap;
  gap: 1.5rem; margin-bottom: 2rem;
  animation: fadeUp 0.5s ease forwards; opacity: 0;
}

.page-heading h2 {
  font-family: 'Playfair Display', serif;
  font-size: 32px; font-weight: 500; color: var(--red-deep);
}

.page-heading h2::after {
  content: ' ✦'; font-size: 18px; color: var(--red-soft); opacity: 0.6;
}

.page-heading p {
  font-size: 14px; color: var(--text-soft);
  margin-top: 4px; font-weight: 300;
}

.back-btn {
  display: inline-flex; align-items: center; gap: 7px;
  padding: 11px 24px;
  background: var(--white); color: var(--red);
  border: 1.5px solid var(--border); border-radius: 999px;
  text-decoration: none; font-size: 12px; font-weight: 700;
  letter-spacing: 1.5px; text-transform: uppercase;
  box-shadow: var(--shadow); transition: var(--ease); white-space: nowrap;
}

.back-btn:hover {
  transform: translateY(-2px);
  border-color: rgba(200,16,46,0.28);
  box-shadow: var(--shadow-lg); color: var(--red-deep);
}

/* ── STAT STRIP ────────────────────────────────── */
.stat-strip {
  display: flex; gap: 1rem; flex-wrap: wrap;
  margin-bottom: 2rem;
  animation: fadeUp 0.5s 0.1s ease forwards; opacity: 0;
}

.stat-chip {
  background: var(--white); border: 1.5px solid var(--border);
  border-radius: 999px; padding: 10px 22px;
  display: flex; align-items: center; gap: 8px;
  font-size: 13px; font-weight: 600; color: var(--text-mid);
  box-shadow: var(--shadow);
}

.stat-chip span:first-child { font-size: 16px; }
.stat-chip strong { color: var(--red-deep); font-size: 15px; }

/* ── USER CARDS GRID ───────────────────────────── */
.users-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 1.5rem;
}

.user-card {
  background: var(--white);
  border-radius: var(--radius);
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
  overflow: hidden;
  transition: var(--ease);
  animation: fadeUp 0.6s ease forwards;
  opacity: 0;
  position: relative;
}

.user-card:nth-child(1)  { animation-delay: 0.05s; }
.user-card:nth-child(2)  { animation-delay: 0.10s; }
.user-card:nth-child(3)  { animation-delay: 0.15s; }
.user-card:nth-child(4)  { animation-delay: 0.20s; }
.user-card:nth-child(5)  { animation-delay: 0.25s; }
.user-card:nth-child(6)  { animation-delay: 0.30s; }
.user-card:nth-child(7)  { animation-delay: 0.35s; }
.user-card:nth-child(8)  { animation-delay: 0.40s; }
.user-card:nth-child(9)  { animation-delay: 0.45s; }
.user-card:nth-child(10) { animation-delay: 0.50s; }

/* Hover red top stripe */
.user-card::before {
  content: '';
  position: absolute; top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--red-deep), var(--red-soft));
  transform: scaleX(0); transform-origin: left;
  transition: transform 0.4s ease;
  border-radius: 3px 3px 0 0;
}

.user-card:hover {
  transform: translateY(-8px);
  box-shadow: var(--shadow-lg);
  border-color: rgba(200,16,46,0.22);
}

.user-card:hover::before { transform: scaleX(1); }

/* Card top — avatar band */
.user-card-top {
  background: linear-gradient(135deg, var(--red-light) 0%, var(--red-pale) 100%);
  padding: 1.8rem 1.6rem 1.2rem;
  display: flex; align-items: center; gap: 14px;
  border-bottom: 1px solid rgba(200,16,46,0.08);
}

.user-avatar {
  width: 52px; height: 52px; border-radius: 50%;
  background: linear-gradient(135deg, var(--red), var(--red-deep));
  display: flex; align-items: center; justify-content: center;
  font-family: 'Playfair Display', serif;
  font-size: 22px; font-weight: 600; color: white;
  flex-shrink: 0;
  box-shadow: 0 6px 20px rgba(200,16,46,0.35);
}

.user-identity { flex: 1; min-width: 0; }

.user-name {
  font-size: 15px; font-weight: 700;
  color: var(--text-dark);
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

.user-id-badge {
  display: inline-block;
  background: var(--white);
  color: var(--red-deep);
  font-size: 10px; font-weight: 700;
  padding: 3px 10px; border-radius: 999px;
  border: 1px solid var(--border);
  margin-top: 4px; letter-spacing: 0.5px;
}

/* Card body — info rows */
.user-card-body { padding: 1.2rem 1.6rem 1.4rem; }

.info-row {
  display: flex; align-items: flex-start;
  gap: 10px; margin-bottom: 0.9rem;
}

.info-row:last-child { margin-bottom: 0; }

.info-icon {
  font-size: 15px; margin-top: 1px; flex-shrink: 0; opacity: 0.7;
}

.info-content { flex: 1; min-width: 0; }

.info-label {
  font-size: 9px; font-weight: 700;
  color: var(--text-soft); letter-spacing: 2px;
  text-transform: uppercase; margin-bottom: 2px;
}

.info-value {
  font-size: 13px; font-weight: 500;
  color: var(--text-mid);
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

/* ── EMPTY STATE ───────────────────────────────── */
.empty-state {
  text-align: center; padding: 5rem 2rem;
  background: var(--white);
  border-radius: var(--radius);
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
  animation: fadeUp 0.6s ease forwards; opacity: 0;
  grid-column: 1 / -1;
}

.empty-icon { font-size: 52px; margin-bottom: 1rem; display: block; }

.empty-state h3 {
  font-family: 'Playfair Display', serif;
  font-size: 22px; color: var(--red-deep);
  font-weight: 500; margin-bottom: 0.5rem;
}

.empty-state p { font-size: 14px; color: var(--text-soft); font-weight: 300; }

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
  .page-top { flex-direction: column; align-items: flex-start; }
  .users-grid { grid-template-columns: 1fr; }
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

  <!-- Page Top -->
  <div class="page-top">
    <div class="page-heading">
      <h2>Registered Users</h2>
      <p>All customers who have signed up on Cramp Crave</p>
    </div>
    <a href="admin.php" class="back-btn">← Back to Dashboard</a>
  </div>

  <!-- Stat Strip -->
  <div class="stat-strip">
    <div class="stat-chip">
      <span>👥</span>
      <span>Total Users: <strong><?php echo $total; ?></strong></span>
    </div>
  </div>

  <!-- User Cards -->
  <div class="users-grid">

    <?php if($total > 0):
      while($row = mysqli_fetch_assoc($result)):
        $initial = strtoupper(substr($row['name'], 0, 1));
    ?>

    <div class="user-card">

      <!-- Card Top -->
      <div class="user-card-top">
        <div class="user-avatar"><?php echo htmlspecialchars($initial); ?></div>
        <div class="user-identity">
          <div class="user-name"><?php echo htmlspecialchars($row['name']); ?></div>
          <span class="user-id-badge">#<?php echo $row['id']; ?></span>
        </div>
      </div>

      <!-- Card Body -->
      <div class="user-card-body">

        <div class="info-row">
          <span class="info-icon">✉️</span>
          <div class="info-content">
            <div class="info-label">Email</div>
            <div class="info-value"><?php echo htmlspecialchars($row['email']); ?></div>
          </div>
        </div>

        <div class="info-row">
          <span class="info-icon">📱</span>
          <div class="info-content">
            <div class="info-label">Phone</div>
            <div class="info-value"><?php echo htmlspecialchars($row['phone']); ?></div>
          </div>
        </div>

      </div>

    </div>

    <?php endwhile; else: ?>

    <div class="empty-state">
      <span class="empty-icon">🌸</span>
      <h3>No Users Yet</h3>
      <p>Registered users will appear here once customers sign up.</p>
    </div>

    <?php endif; ?>

  </div><!-- end users-grid -->

</div><!-- end main -->

</body>
</html>