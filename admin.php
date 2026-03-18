<?php
session_start();

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

include "db.php";

/* DASHBOARD STATS */
$user_count    = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM users"));
$order_count   = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM orders"));

$revenue_query = mysqli_query($conn,"SELECT SUM(price) AS total FROM orders");
$revenue       = mysqli_fetch_assoc($revenue_query);
$total_revenue = $revenue['total'] ? $revenue['total'] : 0;

$message_count = mysqli_num_rows(mysqli_query($conn,"SELECT * FROM contact_messages"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cramp Crave — Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
  overflow-x: hidden;
}

/* Dot pattern background */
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
  box-shadow: 0 4px 16px rgba(200,16,46,0.35);
  font-size: 16px;
  color: white;
}

.header-title {
  font-family: 'Playfair Display', serif;
  font-size: 19px;
  font-weight: 600;
  color: var(--red-deep);
  letter-spacing: 0.3px;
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

.admin-pill {
  background: var(--red-light);
  color: var(--red-deep);
  font-size: 12px;
  font-weight: 600;
  padding: 6px 14px;
  border-radius: 999px;
  border: 1px solid var(--border);
  letter-spacing: 0.5px;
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

/* ── MAIN WRAPPER ──────────────────────────────── */
.main {
  position: relative;
  z-index: 1;
  max-width: 1300px;
  margin: 0 auto;
  padding: 2.5rem 2rem 4rem;
}

/* Page heading */
.page-heading {
  margin-bottom: 2.5rem;
}

.page-heading h2 {
  font-family: 'Playfair Display', serif;
  font-size: 32px;
  font-weight: 500;
  color: var(--red-deep);
  line-height: 1.2;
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

/* ── STAT CARDS ────────────────────────────────── */
.cards {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 1.5rem;
  margin-bottom: 2.5rem;
}

.card {
  background: var(--white);
  border-radius: var(--radius);
  padding: 2rem 1.8rem;
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
  position: relative;
  overflow: hidden;
  transition: var(--ease);
  animation: fadeUp 0.6s ease forwards;
  opacity: 0;
}

.card:nth-child(1) { animation-delay: 0.05s; }
.card:nth-child(2) { animation-delay: 0.12s; }
.card:nth-child(3) { animation-delay: 0.19s; }
.card:nth-child(4) { animation-delay: 0.26s; }

/* Blush top stripe */
.card::before {
  content: '';
  position: absolute;
  top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--red), var(--red-soft));
  transform: scaleX(0);
  transform-origin: left;
  transition: transform 0.4s ease;
  border-radius: 3px 3px 0 0;
}

/* Soft blush blob */
.card::after {
  content: '';
  position: absolute;
  bottom: -30px; right: -30px;
  width: 100px; height: 100px;
  border-radius: 50%;
  background: radial-gradient(circle, var(--red-blush) 0%, transparent 70%);
  opacity: 0.5;
  transition: opacity 0.4s;
}

.card:hover {
  transform: translateY(-8px);
  box-shadow: var(--shadow-lg);
  border-color: rgba(200,16,46,0.22);
}

.card:hover::before { transform: scaleX(1); }
.card:hover::after  { opacity: 1; }

.card-icon {
  font-size: 28px;
  margin-bottom: 0.8rem;
  display: block;
}

.card-label {
  font-size: 11px;
  font-weight: 700;
  color: var(--text-soft);
  letter-spacing: 2px;
  text-transform: uppercase;
  margin-bottom: 0.5rem;
}

.card-value {
  font-family: 'Playfair Display', serif;
  font-size: 36px;
  font-weight: 500;
  color: var(--red-deep);
  line-height: 1;
}

.card-value span {
  font-size: 18px;
  color: var(--text-soft);
  font-family: 'Nunito', sans-serif;
}

/* ── ACTION BUTTONS ────────────────────────────── */
.actions {
  display: flex;
  gap: 1rem;
  margin-bottom: 2.5rem;
  flex-wrap: wrap;
}

.action-btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 28px;
  border-radius: 999px;
  text-decoration: none;
  font-size: 12px;
  font-weight: 700;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  transition: var(--ease);
  position: relative;
  overflow: hidden;
}

.action-btn-primary {
  background: linear-gradient(135deg, var(--red), var(--red-soft));
  color: white;
  box-shadow: 0 8px 28px rgba(200,16,46,0.32);
}

.action-btn-outline {
  background: var(--white);
  color: var(--red);
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
}

.action-btn::before {
  content: '';
  position: absolute;
  top: 0; left: -100%;
  width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.22), transparent);
  transition: left 0.55s ease;
}

.action-btn-primary:hover { transform: translateY(-3px); box-shadow: 0 16px 45px rgba(200,16,46,0.45); }
.action-btn-outline:hover { transform: translateY(-3px); border-color: rgba(200,16,46,0.3); box-shadow: var(--shadow-lg); color: var(--red-deep); }
.action-btn:hover::before { left: 130%; }

/* ── TABLE SECTION ─────────────────────────────── */
.table-section {
  background: var(--white);
  border-radius: var(--radius);
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
  overflow: hidden;
  animation: fadeUp 0.6s 0.3s ease forwards;
  opacity: 0;
}

.table-header {
  padding: 1.8rem 2rem 1.2rem;
  border-bottom: 1.5px solid var(--border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  background: var(--off-white);
}

.table-header h3 {
  font-family: 'Playfair Display', serif;
  font-size: 22px;
  font-weight: 500;
  color: var(--red-deep);
}

.table-header h3::after {
  content: ' ✦';
  font-size: 13px;
  color: var(--red-soft);
  opacity: 0.55;
}

.table-badge {
  background: var(--red-light);
  color: var(--red-deep);
  font-size: 11px;
  font-weight: 700;
  padding: 5px 14px;
  border-radius: 999px;
  letter-spacing: 1px;
  border: 1px solid var(--border);
}

.table-wrap { overflow-x: auto; }

table {
  width: 100%;
  border-collapse: collapse;
}

thead tr {
  background: linear-gradient(135deg, var(--red-deep) 0%, var(--red) 100%);
}

thead th {
  padding: 14px 18px;
  color: rgba(255,255,255,0.9);
  font-size: 10px;
  font-weight: 700;
  letter-spacing: 2px;
  text-transform: uppercase;
  text-align: left;
  white-space: nowrap;
}

thead th:first-child { border-radius: 0; }

tbody tr {
  border-bottom: 1px solid rgba(200,16,46,0.07);
  transition: background 0.2s ease;
}

tbody tr:last-child { border-bottom: none; }

tbody tr:hover { background: var(--red-pale); }

tbody td {
  padding: 14px 18px;
  font-size: 14px;
  color: var(--text-mid);
  font-weight: 400;
  text-align: left;
  white-space: nowrap;
}

/* ID column */
tbody td:first-child {
  font-family: 'Playfair Display', serif;
  font-weight: 500;
  color: var(--red-soft);
  font-size: 15px;
}

/* Name column */
tbody td:nth-child(2) {
  font-weight: 600;
  color: var(--text-dark);
}

/* Price column */
tbody td:nth-child(4) {
  font-weight: 700;
  color: var(--red-deep);
}

/* Status badge */
.status-badge {
  display: inline-block;
  padding: 4px 12px;
  border-radius: 999px;
  font-size: 11px;
  font-weight: 700;
  letter-spacing: 0.5px;
}

.status-paid    { background: #e6f9f0; color: #1a7a4a; border: 1px solid rgba(26,122,74,0.2); }
.status-pending { background: #fff8e6; color: #8a6000; border: 1px solid rgba(138,96,0,0.2); }
.status-failed  { background: var(--red-light); color: var(--red-deep); border: 1px solid var(--border); }

/* Date column */
tbody td:last-child {
  font-size: 12px;
  color: var(--text-soft);
  font-weight: 300;
}

/* Empty state */
.empty-state {
  text-align: center;
  padding: 4rem 2rem;
  color: var(--text-soft);
}

.empty-state p { font-size: 15px; font-weight: 300; }

/* ── ANIMATIONS ────────────────────────────────── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ── RESPONSIVE ────────────────────────────────── */
@media (max-width: 900px) {
  .cards { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 600px) {
  .cards { grid-template-columns: 1fr 1fr; gap: 1rem; }
  .header { padding: 0 1rem; }
  .header-sub { display: none; }
  .main { padding: 1.5rem 1rem 3rem; }
  .admin-pill { display: none; }
}

</style>
</head>
<body>

<!-- ── HEADER ── -->
<div class="header">
  <div class="header-left">
    <div class="logo-badge">🌸</div>
    <div>
      <div class="header-title">Cramp Crave</div>
      <div class="header-sub">Admin Dashboard</div>
    </div>
  </div>
  <div class="header-right">
    <span class="admin-pill">👤 Administrator</span>
    <a href="logout.php" class="logout-btn">Logout</a>
  </div>
</div>

<!-- ── MAIN ── -->
<div class="main">

  <!-- Page Heading -->
  <div class="page-heading">
    <h2>Dashboard Overview</h2>
    <p>Welcome back! Here's what's happening with Cramp Crave today.</p>
  </div>

  <!-- STAT CARDS -->
  <div class="cards">

    <div class="card">
      <span class="card-icon">👥</span>
      <div class="card-label">Total Users</div>
      <div class="card-value"><?php echo $user_count; ?></div>
    </div>

    <div class="card">
      <span class="card-icon">📦</span>
      <div class="card-label">Total Orders</div>
      <div class="card-value"><?php echo $order_count; ?></div>
    </div>

    <div class="card">
      <span class="card-icon">💰</span>
      <div class="card-label">Total Revenue</div>
      <div class="card-value"><span>₹</span><?php echo number_format($total_revenue); ?></div>
    </div>

    <div class="card">
      <span class="card-icon">💬</span>
      <div class="card-label">Messages</div>
      <div class="card-value"><?php echo $message_count; ?></div>
    </div>

  </div>

  <!-- ACTION BUTTONS -->
  <div class="actions">
    <a href="admin_users.php" class="action-btn action-btn-primary">
      👥 &nbsp;View Users
    </a>
    <a href="admin_messages.php" class="action-btn action-btn-outline">
      💬 &nbsp;View Messages
    </a>
  </div>

  <!-- ORDERS TABLE -->
  <div class="table-section">

    <div class="table-header">
      <h3>Customer Orders</h3>
      <span class="table-badge"><?php echo $order_count; ?> Orders</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#ID</th>
            <th>Customer Name</th>
            <th>Package</th>
            <th>Price</th>
            <th>Payment Mode</th>
            <th>Status</th>
            <th>Date</th>
          </tr>
        </thead>
        <tbody>
          <?php
          $result = mysqli_query($conn,"SELECT * FROM orders ORDER BY order_date DESC");

          if(mysqli_num_rows($result) > 0):
            while($row = mysqli_fetch_assoc($result)):
              $status = strtolower($row['payment_status']);
              $badge_class = 'status-pending';
              if($status === 'paid' || $status === 'success') $badge_class = 'status-paid';
              elseif($status === 'failed' || $status === 'cancelled') $badge_class = 'status-failed';
          ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
            <td><?php echo htmlspecialchars($row['package_name']); ?></td>
            <td>₹<?php echo number_format($row['price']); ?></td>
            <td><?php echo htmlspecialchars($row['payment_mode']); ?></td>
            <td><span class="status-badge <?php echo $badge_class; ?>"><?php echo htmlspecialchars($row['payment_status']); ?></span></td>
            <td><?php echo date('d M Y', strtotime($row['order_date'])); ?></td>
          </tr>
          <?php endwhile; else: ?>
          <tr>
            <td colspan="7">
              <div class="empty-state">
                <p>🌸 No orders yet. They'll appear here once customers start ordering!</p>
              </div>
            </td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>
  <!-- end table-section -->

</div>
<!-- end main -->

</body>
</html>