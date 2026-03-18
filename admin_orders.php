<?php
session_start();
include "db.php";

if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}

/*
  JOIN orders with users table to get phone number.
  Uses LEFT JOIN so orders without a matching user still show.
*/
$sql    = "SELECT o.*, u.phone
           FROM orders o
           LEFT JOIN users u ON o.customer_name = u.name
           ORDER BY o.id DESC";
$result = mysqli_query($conn, $sql);
$total  = mysqli_num_rows($result);

/* Revenue */
$rev_q   = mysqli_query($conn,"SELECT SUM(price) AS total FROM orders");
$rev_row = mysqli_fetch_assoc($rev_q);
$revenue = $rev_row['total'] ? $rev_row['total'] : 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Cramp Crave — Customer Orders</title>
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
  content: ''; position: fixed; inset: 0;
  background-image: radial-gradient(circle, rgba(200,16,46,0.055) 1.5px, transparent 1.5px);
  background-size: 24px 24px; pointer-events: none; z-index: 0;
}

/* ── HEADER ── */
.header {
  position: sticky; top: 0; z-index: 100;
  display: flex; justify-content: space-between; align-items: center;
  padding: 0 2.5rem; height: 68px;
  background: rgba(255,255,255,0.92); backdrop-filter: blur(18px);
  border-bottom: 1.5px solid var(--border);
  box-shadow: 0 2px 20px rgba(200,16,46,0.08);
}

.header::after {
  content: ''; position: absolute; bottom: 0; left: 5%; right: 5%;
  height: 1.5px;
  background: linear-gradient(90deg, transparent, var(--red), transparent);
  opacity: 0.3;
}

.header-left { display: flex; align-items: center; gap: 12px; }

.logo-badge {
  width: 38px; height: 38px; border-radius: 50%;
  background: linear-gradient(135deg, var(--red), var(--red-deep));
  display: flex; align-items: center; justify-content: center;
  font-size: 16px; box-shadow: 0 4px 16px rgba(200,16,46,0.35);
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
  content: ''; position: absolute; top: 0; left: -100%; width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
  transition: left 0.6s ease;
}

.logout-btn:hover { transform: translateY(-2px); box-shadow: 0 12px 35px rgba(200,16,46,0.45); }
.logout-btn:hover::before { left: 130%; }

/* ── MAIN ── */
.main {
  position: relative; z-index: 1;
  max-width: 1400px; margin: 0 auto;
  padding: 2.5rem 2rem 4rem;
}

/* ── FLASH MESSAGES ── */
.flash {
  padding: 13px 22px; border-radius: 14px;
  font-size: 13px; font-weight: 700;
  margin-bottom: 1.5rem;
  display: flex; align-items: center; gap: 8px;
  animation: fadeUp 0.5s ease forwards;
}

.flash-success {
  background: var(--green-bg); color: var(--green);
  border: 1.5px solid rgba(26,122,74,0.2);
}

.flash-delete {
  background: var(--red-light); color: var(--red-deep);
  border: 1.5px solid var(--border);
}

/* ── PAGE TOP ── */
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

.page-heading h2::after { content: ' ✦'; font-size: 18px; color: var(--red-soft); opacity: 0.6; }
.page-heading p { font-size: 14px; color: var(--text-soft); margin-top: 4px; font-weight: 300; }

.back-btn {
  display: inline-flex; align-items: center; gap: 7px;
  padding: 11px 24px; background: var(--white); color: var(--red);
  border: 1.5px solid var(--border); border-radius: 999px;
  text-decoration: none; font-size: 12px; font-weight: 700;
  letter-spacing: 1.5px; text-transform: uppercase;
  box-shadow: var(--shadow); transition: var(--ease); white-space: nowrap;
}

.back-btn:hover {
  transform: translateY(-2px); border-color: rgba(200,16,46,0.28);
  box-shadow: var(--shadow-lg); color: var(--red-deep);
}

/* ── STAT CHIPS ── */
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

/* ── TABLE SECTION ── */
.table-section {
  background: var(--white); border-radius: var(--radius);
  border: 1.5px solid var(--border); box-shadow: var(--shadow);
  overflow: hidden;
  animation: fadeUp 0.6s 0.2s ease forwards; opacity: 0;
}

.table-header {
  padding: 1.6rem 2rem 1.2rem; border-bottom: 1.5px solid var(--border);
  background: var(--off-white);
  display: flex; align-items: center; justify-content: space-between;
}

.table-header h3 {
  font-family: 'Playfair Display', serif;
  font-size: 22px; font-weight: 500; color: var(--red-deep);
}

.table-header h3::after { content: ' ✦'; font-size: 13px; color: var(--red-soft); opacity: 0.55; }

.table-count {
  background: var(--red-light); color: var(--red-deep);
  font-size: 11px; font-weight: 700; padding: 5px 14px;
  border-radius: 999px; letter-spacing: 1px; border: 1px solid var(--border);
}

.table-wrap { overflow-x: auto; }

table { width: 100%; border-collapse: collapse; }

thead tr { background: linear-gradient(135deg, var(--red-deep) 0%, var(--red) 100%); }

thead th {
  padding: 14px 16px; color: rgba(255,255,255,0.9);
  font-size: 10px; font-weight: 700;
  letter-spacing: 2px; text-transform: uppercase;
  text-align: left; white-space: nowrap;
}

tbody tr { border-bottom: 1px solid rgba(200,16,46,0.07); transition: background 0.2s ease; }
tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: var(--red-pale); }

tbody td {
  padding: 14px 16px; font-size: 13px; color: var(--text-mid);
  font-weight: 400; text-align: left; white-space: nowrap; vertical-align: middle;
}

tbody td:first-child {
  font-family: 'Playfair Display', serif;
  font-size: 15px; font-weight: 500; color: var(--red-soft);
}

tbody td:nth-child(2) { font-weight: 700; color: var(--text-dark); }

.price-cell { font-weight: 700; color: var(--red-deep); font-size: 14px; }

/* phone column */
.phone-cell {
  font-size: 13px; color: var(--text-mid); font-weight: 500;
}

.phone-na {
  font-size: 11px; color: var(--text-soft);
  font-style: italic; font-weight: 300;
}

/* ── STATUS BADGE ── */
.status-badge {
  display: inline-block; padding: 4px 12px; border-radius: 999px;
  font-size: 11px; font-weight: 700; letter-spacing: 0.5px; white-space: nowrap;
}

.status-paid      { background: var(--green-bg);  color: var(--green);  border: 1px solid rgba(26,122,74,0.2); }
.status-pending   { background: var(--yellow-bg); color: var(--yellow); border: 1px solid rgba(138,96,0,0.2); }
.status-delivered { background: var(--blue-bg);   color: var(--blue);   border: 1px solid rgba(26,74,138,0.2); }
.status-failed    { background: var(--red-light);  color: var(--red-deep); border: 1px solid var(--border); }

/* ── STATUS FORM ── */
.status-form { display: flex; align-items: center; gap: 8px; }

.status-form select {
  padding: 7px 28px 7px 12px;
  border: 1.5px solid var(--red-blush); border-radius: 10px;
  font-size: 12px; font-family: 'Nunito', sans-serif; font-weight: 600;
  color: var(--text-dark); background: var(--red-pale);
  cursor: pointer; transition: all 0.3s ease; outline: none;
  appearance: none; -webkit-appearance: none;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='6' viewBox='0 0 10 6'%3E%3Cpath d='M1 1l4 4 4-4' stroke='%23C8102E' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
  background-repeat: no-repeat; background-position: right 10px center;
}

.status-form select:focus {
  border-color: var(--red); background-color: var(--white);
  box-shadow: 0 0 0 3px rgba(200,16,46,0.09);
}

.update-btn {
  padding: 7px 16px;
  background: linear-gradient(135deg, var(--red-deep), var(--red-soft));
  color: white; border: none; border-radius: 999px;
  font-size: 11px; font-weight: 700; letter-spacing: 1px;
  cursor: pointer; font-family: 'Nunito', sans-serif; white-space: nowrap;
  transition: var(--ease); box-shadow: 0 4px 14px rgba(200,16,46,0.3);
}

.update-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(200,16,46,0.45); }

/* ── DELETE BUTTON ── */
.delete-btn {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 7px 14px; background: var(--red-light); color: var(--red-deep);
  border: 1.5px solid rgba(200,16,46,0.2); border-radius: 999px;
  font-size: 11px; font-weight: 700; text-decoration: none;
  letter-spacing: 0.5px; transition: var(--ease); white-space: nowrap;
}

.delete-btn:hover {
  background: var(--red); color: white; border-color: transparent;
  transform: translateY(-2px); box-shadow: 0 8px 24px rgba(200,16,46,0.4);
}

/* ── EMPTY STATE ── */
.empty-state { text-align: center; padding: 5rem 2rem; }
.empty-icon { font-size: 52px; margin-bottom: 1rem; display: block; }
.empty-state h3 {
  font-family: 'Playfair Display', serif;
  font-size: 22px; color: var(--red-deep); font-weight: 500; margin-bottom: 0.5rem;
}
.empty-state p { font-size: 14px; color: var(--text-soft); font-weight: 300; }

/* ── ANIMATIONS ── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ── RESPONSIVE ── */
@media (max-width: 700px) {
  .header { padding: 0 1rem; }
  .header-sub { display: none; }
  .main { padding: 1.5rem 1rem 3rem; }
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

  <!-- Flash messages -->
  <?php if(isset($_GET['deleted'])): ?>
  <div class="flash flash-delete">🗑️ &nbsp;Order deleted successfully</div>
  <?php endif; ?>
  <?php if(isset($_GET['updated'])): ?>
  <div class="flash flash-success">✅ &nbsp;Order status updated successfully</div>
  <?php endif; ?>

  <!-- Page Top -->
  <div class="page-top">
    <div class="page-heading">
      <h2>Customer Orders</h2>
      <p>Manage, update and track all customer orders</p>
    </div>
    <a href="admin.php" class="back-btn">← Back to Dashboard</a>
  </div>

  <!-- Stat Strip -->
  <div class="stat-strip">
    <div class="stat-chip"><span>📦</span><span>Total Orders: <strong><?php echo $total; ?></strong></span></div>
    <div class="stat-chip"><span>💰</span><span>Total Revenue: <strong>₹<?php echo number_format($revenue); ?></strong></span></div>
    <?php
      $paid_count = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM orders WHERE payment_status='Paid'"));
      $pend_count = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM orders WHERE payment_status='Pending'"));
      $delv_count = mysqli_num_rows(mysqli_query($conn,"SELECT id FROM orders WHERE payment_status='Delivered'"));
    ?>
    <div class="stat-chip"><span>✅</span><span>Paid: <strong><?php echo $paid_count; ?></strong></span></div>
    <div class="stat-chip"><span>⏳</span><span>Pending: <strong><?php echo $pend_count; ?></strong></span></div>
    <div class="stat-chip"><span>🚚</span><span>Delivered: <strong><?php echo $delv_count; ?></strong></span></div>
  </div>

  <!-- Table -->
  <div class="table-section">

    <div class="table-header">
      <h3>All Orders</h3>
      <span class="table-count"><?php echo $total; ?> Records</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>#ID</th>
            <th>Customer</th>
            <th>📱 Phone</th>
            <th>Email</th>
            <th>Package</th>
            <th>Price</th>
            <th>Payment</th>
            <th>Status</th>
            <th>Date</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>

        <?php if($total > 0):
          while($row = mysqli_fetch_assoc($result)):
            $status = $row['payment_status'];
            $badge  = 'status-pending';
            if($status === 'Paid')          $badge = 'status-paid';
            elseif($status === 'Delivered') $badge = 'status-delivered';
            elseif($status === 'Failed')    $badge = 'status-failed';

            /* Phone: from JOIN, fallback to dash if not found */
            $phone = (!empty($row['phone'])) ? $row['phone'] : null;
        ?>
          <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
            <td class="phone-cell">
              <?php if($phone): ?>
                📱 <?php echo htmlspecialchars($phone); ?>
              <?php else: ?>
                <span class="phone-na">— N/A</span>
              <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($row['email']); ?></td>
            <td><?php echo htmlspecialchars($row['package_name']); ?></td>
            <td class="price-cell">₹<?php echo number_format($row['price']); ?></td>
            <td><?php echo htmlspecialchars($row['payment_mode']); ?></td>

            <!-- Status Update -->
            <td>
              <form class="status-form" method="POST" action="update_status.php">
                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                <select name="status">
                  <option value="Pending"   <?php echo $status==="Pending"   ? "selected":""; ?>>⏳ Pending</option>
                  <option value="Paid"      <?php echo $status==="Paid"      ? "selected":""; ?>>✅ Paid</option>
                  <option value="Delivered" <?php echo $status==="Delivered" ? "selected":""; ?>>🚚 Delivered</option>
                  <option value="Failed"    <?php echo $status==="Failed"    ? "selected":""; ?>>❌ Failed</option>
                </select>
                <button type="submit" class="update-btn">Update</button>
              </form>
            </td>

            <td><?php echo date('d M Y', strtotime($row['order_date'])); ?></td>

            <!-- Delete -->
            <td>
              <a
                href="delete_order.php?id=<?php echo $row['id']; ?>"
                class="delete-btn"
                onclick="return confirm('Are you sure you want to delete this order?')"
              >🗑 Delete</a>
            </td>
          </tr>
        <?php endwhile; else: ?>
          <tr>
            <td colspan="10">
              <div class="empty-state">
                <span class="empty-icon">🌸</span>
                <h3>No Orders Yet</h3>
                <p>Customer orders will appear here once they start purchasing.</p>
              </div>
            </td>
          </tr>
        <?php endif; ?>

        </tbody>
      </table>
    </div>

  </div><!-- end table-section -->

</div><!-- end main -->

</body>
</html>