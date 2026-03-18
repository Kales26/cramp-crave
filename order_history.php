<?php
session_start();
include "db.php";

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$name   = $_SESSION['user'];
$sql    = "SELECT * FROM orders WHERE customer_name='$name' ORDER BY order_date DESC";
$result = mysqli_query($conn, $sql);
$total  = mysqli_num_rows($result);

/* Total spent */
$spent_q   = mysqli_query($conn,"SELECT SUM(price) AS total FROM orders WHERE customer_name='$name'");
$spent_row = mysqli_fetch_assoc($spent_q);
$total_spent = $spent_row['total'] ? $spent_row['total'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Orders — Cramp Crave</title>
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
  --green:     #1a7a4a;
  --green-bg:  #e6f9f0;
  --yellow:    #8a6000;
  --yellow-bg: #fff8e6;
  --blue:      #1a4a8a;
  --blue-bg:   #e6f0ff;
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

/* ── NAVBAR ────────────────────────────────────── */
.navbar {
  position: sticky; top: 0; z-index: 100;
  display: flex; justify-content: space-between; align-items: center;
  padding: 0 5%; height: 66px;
  background: rgba(255,255,255,0.92);
  backdrop-filter: blur(18px);
  border-bottom: 1.5px solid var(--border);
  box-shadow: 0 2px 20px rgba(200,16,46,0.07);
}

.navbar::after {
  content: '';
  position: absolute; bottom: 0; left: 5%; right: 5%;
  height: 1.5px;
  background: linear-gradient(90deg, transparent, var(--red), transparent);
  opacity: 0.3;
}

.nav-brand {
  display: flex; align-items: center; gap: 10px;
  text-decoration: none;
}

.nav-logo {
  width: 36px; height: 36px; border-radius: 50%;
  background: linear-gradient(135deg, var(--red), var(--red-deep));
  display: flex; align-items: center; justify-content: center;
  font-size: 15px;
  box-shadow: 0 4px 14px rgba(200,16,46,0.32);
}

.nav-title {
  font-family: 'Playfair Display', serif;
  font-size: 18px; font-weight: 600;
  color: var(--red-deep);
}

.nav-sub {
  font-size: 9px; color: var(--text-soft);
  letter-spacing: 2.5px; text-transform: uppercase;
}

.nav-right { display: flex; align-items: center; gap: 1rem; }

.user-pill {
  background: var(--red-light);
  color: var(--text-mid);
  font-size: 12px; font-weight: 600;
  padding: 6px 16px; border-radius: 999px;
  border: 1px solid var(--border);
}

.back-nav-btn {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 8px 20px;
  background: linear-gradient(135deg, var(--red), var(--red-soft));
  color: white; border-radius: 999px;
  text-decoration: none; font-size: 12px; font-weight: 700;
  letter-spacing: 1.5px; text-transform: uppercase;
  box-shadow: 0 6px 20px rgba(200,16,46,0.3);
  transition: var(--ease); position: relative; overflow: hidden;
}

.back-nav-btn::before {
  content: '';
  position: absolute; top: 0; left: -100%; width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
  transition: left 0.6s ease;
}

.back-nav-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 35px rgba(200,16,46,0.45); }
.back-nav-btn:hover::before { left: 130%; }

/* ── MAIN ──────────────────────────────────────── */
.main {
  position: relative; z-index: 1;
  max-width: 1000px; margin: 0 auto;
  padding: 2.5rem 2rem 4rem;
}

/* ── PAGE HEADING ──────────────────────────────── */
.page-heading {
  margin-bottom: 2rem;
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
  font-family: 'Playfair Display', serif; font-style: italic;
}

/* ── STAT CARDS ────────────────────────────────── */
.stat-row {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1.2rem; margin-bottom: 2rem;
  animation: fadeUp 0.5s 0.1s ease forwards; opacity: 0;
}

.stat-card {
  background: var(--white);
  border: 1.5px solid var(--border);
  border-radius: 18px;
  padding: 1.5rem 1.6rem;
  box-shadow: var(--shadow);
  display: flex; align-items: center; gap: 14px;
  transition: var(--ease);
}

.stat-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-lg); }

.stat-icon {
  width: 46px; height: 46px; border-radius: 14px;
  background: var(--red-light);
  display: flex; align-items: center; justify-content: center;
  font-size: 20px; flex-shrink: 0;
  border: 1px solid var(--border);
}

.stat-label {
  font-size: 10px; font-weight: 700;
  color: var(--text-soft); letter-spacing: 2px;
  text-transform: uppercase; margin-bottom: 3px;
}

.stat-value {
  font-family: 'Playfair Display', serif;
  font-size: 22px; font-weight: 500; color: var(--red-deep);
}

/* ── ORDER CARDS ───────────────────────────────── */
.orders-list {
  display: flex; flex-direction: column; gap: 1.2rem;
}

.order-card {
  background: var(--white);
  border-radius: var(--radius);
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
  overflow: hidden;
  transition: var(--ease);
  animation: fadeUp 0.6s ease forwards; opacity: 0;
  position: relative;
}

.order-card:nth-child(1) { animation-delay: 0.05s; }
.order-card:nth-child(2) { animation-delay: 0.12s; }
.order-card:nth-child(3) { animation-delay: 0.19s; }
.order-card:nth-child(4) { animation-delay: 0.26s; }
.order-card:nth-child(5) { animation-delay: 0.33s; }
.order-card:nth-child(6) { animation-delay: 0.40s; }

/* Left red accent bar */
.order-card::before {
  content: '';
  position: absolute; top: 0; left: 0; bottom: 0;
  width: 4px;
  background: linear-gradient(180deg, var(--red), var(--red-soft));
  border-radius: 4px 0 0 4px;
  transform: scaleY(0); transform-origin: top;
  transition: transform 0.4s ease;
}

.order-card:hover {
  transform: translateY(-4px);
  box-shadow: var(--shadow-lg);
  border-color: rgba(200,16,46,0.22);
}

.order-card:hover::before { transform: scaleY(1); }

.order-card-inner {
  display: grid;
  grid-template-columns: auto 1fr auto auto;
  align-items: center;
  gap: 1.5rem;
  padding: 1.4rem 1.8rem;
}

/* Order number bubble */
.order-num {
  width: 48px; height: 48px; border-radius: 50%;
  background: linear-gradient(135deg, var(--red-light), var(--red-blush));
  border: 1.5px solid var(--border);
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}

.order-num span {
  font-family: 'Playfair Display', serif;
  font-size: 15px; font-weight: 600;
  color: var(--red-deep);
}

/* Order info */
.order-info { min-width: 0; }

.order-package {
  font-size: 16px; font-weight: 700;
  color: var(--text-dark);
  white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
  margin-bottom: 4px;
}

.order-meta {
  font-size: 12px; color: var(--text-soft);
  display: flex; align-items: center; gap: 10px; flex-wrap: wrap;
}

.order-meta span { display: flex; align-items: center; gap: 4px; }

/* Price */
.order-price {
  font-family: 'Playfair Display', serif;
  font-size: 22px; font-weight: 500;
  color: var(--red-deep); white-space: nowrap;
  flex-shrink: 0;
}

/* Status */
.order-status { flex-shrink: 0; }

.status-badge {
  display: inline-block; padding: 5px 14px;
  border-radius: 999px; font-size: 11px; font-weight: 700;
  letter-spacing: 0.5px; white-space: nowrap;
}

.status-paid      { background: var(--green-bg);  color: var(--green);  border: 1px solid rgba(26,122,74,0.2); }
.status-pending   { background: var(--yellow-bg); color: var(--yellow); border: 1px solid rgba(138,96,0,0.2); }
.status-delivered { background: var(--blue-bg);   color: var(--blue);   border: 1px solid rgba(26,74,138,0.2); }
.status-failed    { background: var(--red-light);  color: var(--red-deep); border: 1px solid var(--border); }

/* ── EMPTY STATE ───────────────────────────────── */
.empty-state {
  background: var(--white);
  border-radius: var(--radius);
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
  padding: 5rem 2rem; text-align: center;
  animation: fadeUp 0.6s ease forwards; opacity: 0;
}

.empty-icon { font-size: 54px; display: block; margin-bottom: 1.2rem; }

.empty-state h3 {
  font-family: 'Playfair Display', serif;
  font-size: 24px; color: var(--red-deep);
  font-weight: 500; margin-bottom: 0.5rem;
}

.empty-state p {
  font-size: 15px; color: var(--text-soft);
  font-weight: 300; margin-bottom: 2rem;
}

.shop-btn {
  display: inline-block; padding: 14px 36px;
  background: linear-gradient(135deg, var(--red-deep), var(--red-soft));
  color: white; border-radius: 999px; text-decoration: none;
  font-size: 12px; font-weight: 700;
  letter-spacing: 2px; text-transform: uppercase;
  box-shadow: 0 10px 35px rgba(200,16,46,0.35);
  transition: var(--ease);
}

.shop-btn:hover {
  transform: translateY(-3px);
  box-shadow: 0 18px 50px rgba(200,16,46,0.5);
}

/* ── ANIMATIONS ────────────────────────────────── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ── RESPONSIVE ────────────────────────────────── */
@media (max-width: 700px) {
  .navbar { padding: 0 1rem; }
  .nav-sub, .user-pill { display: none; }
  .main { padding: 1.5rem 1rem 3rem; }
  .stat-row { grid-template-columns: 1fr 1fr; }
  .stat-row .stat-card:last-child { grid-column: 1 / -1; }

  .order-card-inner {
    grid-template-columns: auto 1fr;
    gap: 1rem;
  }
  .order-price { grid-column: 2; grid-row: 2; }
  .order-status { grid-column: 1 / -1; }
}

</style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
  <a href="index.php" class="nav-brand">
    <div class="nav-logo">🌸</div>
    <div>
      <div class="nav-title">Cramp Crave</div>
      <div class="nav-sub">My Account</div>
    </div>
  </a>
  <div class="nav-right">
    <span class="user-pill">👤 <?php echo htmlspecialchars($name); ?></span>
    <a href="packages.php" class="back-nav-btn">← Packages</a>
  </div>
</nav>

<!-- MAIN -->
<div class="main">

  <!-- Heading -->
  <div class="page-heading">
    <h2>My Orders</h2>
    <p>— your complete order history with Cramp Crave</p>
  </div>

  <!-- Stat Cards -->
  <div class="stat-row">
    <div class="stat-card">
      <div class="stat-icon">📦</div>
      <div>
        <div class="stat-label">Total Orders</div>
        <div class="stat-value"><?php echo $total; ?></div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">💰</div>
      <div>
        <div class="stat-label">Total Spent</div>
        <div class="stat-value">₹<?php echo number_format($total_spent); ?></div>
      </div>
    </div>
    <div class="stat-card">
      <div class="stat-icon">🌸</div>
      <div>
        <div class="stat-label">Member</div>
        <div class="stat-value" style="font-size:16px;margin-top:2px;"><?php echo htmlspecialchars($name); ?></div>
      </div>
    </div>
  </div>

  <!-- Orders -->
  <?php if($total > 0): ?>
  <div class="orders-list">

    <?php while($row = mysqli_fetch_assoc($result)):
      $status = $row['payment_status'];
      $badge  = 'status-pending';
      $emoji  = '⏳';
      if($status === 'Paid')      { $badge = 'status-paid';      $emoji = '✅'; }
      elseif($status === 'Delivered') { $badge = 'status-delivered'; $emoji = '🚚'; }
      elseif($status === 'Failed')    { $badge = 'status-failed';    $emoji = '❌'; }
    ?>

    <div class="order-card">
      <div class="order-card-inner">

        <!-- Order number -->
        <div class="order-num">
          <span>#<?php echo $row['id']; ?></span>
        </div>

        <!-- Info -->
        <div class="order-info">
          <div class="order-package"><?php echo htmlspecialchars($row['package_name']); ?></div>
          <div class="order-meta">
            <span>🚚 <?php echo htmlspecialchars($row['payment_mode'] ?? 'N/A'); ?></span>
            <span>📅 <?php echo date('d M Y', strtotime($row['order_date'])); ?></span>
          </div>
        </div>

        <!-- Price -->
        <div class="order-price">₹<?php echo number_format($row['price']); ?></div>

        <!-- Status -->
        <div class="order-status">
          <span class="status-badge <?php echo $badge; ?>">
            <?php echo $emoji . ' ' . htmlspecialchars($status); ?>
          </span>
        </div>

      </div>
    </div>

    <?php endwhile; ?>

  </div>

  <?php else: ?>

  <!-- Empty -->
  <div class="empty-state">
    <span class="empty-icon">🛍️</span>
    <h3>No Orders Yet</h3>
    <p>You haven't placed any orders yet. Explore our care packages!</p>
    <a href="packages.php" class="shop-btn">Browse Packages ✦</a>
  </div>

  <?php endif; ?>

</div>

</body>
</html>