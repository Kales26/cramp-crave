<?php
session_start();
include "db.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Payment — Cramp Crave</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400&family=Nunito:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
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
  --green-border: rgba(26,122,74,0.2);
  --blue:      #1a4a8a;
  --blue-bg:   #e6f0ff;
  --blue-border: rgba(26,74,138,0.2);
  --white:     #FFFFFF;
  --off-white: #FFFAFB;
  --border:    rgba(200,16,46,0.13);
  --text-dark: #2E0A14;
  --text-mid:  #7A2030;
  --text-soft: #AA6070;
  --shadow:    0 8px 40px rgba(200,16,46,0.10);
  --shadow-lg: 0 24px 70px rgba(200,16,46,0.16);
  --radius:    22px;
  --ease:      0.42s cubic-bezier(0.16,1,0.3,1);
}

html { scroll-behavior: smooth; }

body {
  font-family: 'Nunito', sans-serif;
  background: var(--red-pale);
  color: var(--text-dark);
  min-height: 100vh;
  overflow-x: hidden;
}

body::before {
  content: '';
  position: fixed; inset: 0;
  background-image: radial-gradient(circle, rgba(200,16,46,0.055) 1.5px, transparent 1.5px);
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

.nav-brand { display: flex; align-items: center; gap: 10px; text-decoration: none; }

.nav-logo {
  width: 36px; height: 36px; border-radius: 50%;
  background: linear-gradient(135deg, var(--red), var(--red-deep));
  display: flex; align-items: center; justify-content: center;
  font-size: 15px; box-shadow: 0 4px 14px rgba(200,16,46,0.32);
}

.nav-title {
  font-family: 'Playfair Display', serif;
  font-size: 18px; font-weight: 600; color: var(--red-deep);
}

.nav-sub {
  font-size: 9px; color: var(--text-soft);
  letter-spacing: 2.5px; text-transform: uppercase;
}

.back-nav-btn {
  display: inline-flex; align-items: center; gap: 6px;
  padding: 8px 20px; border-radius: 999px;
  background: var(--white); color: var(--red);
  border: 1.5px solid var(--border);
  text-decoration: none; font-size: 12px; font-weight: 700;
  letter-spacing: 1.5px; text-transform: uppercase;
  box-shadow: var(--shadow); transition: var(--ease); cursor: pointer;
}

.back-nav-btn:hover {
  transform: translateY(-2px); color: var(--red-deep);
  border-color: rgba(200,16,46,0.28); box-shadow: var(--shadow-lg);
}

/* ── MAIN ──────────────────────────────────────── */
.main {
  position: relative; z-index: 1;
  max-width: 900px; margin: 0 auto;
  padding: 2.5rem 2rem 5rem;
}

/* ── PAGE HEADING ──────────────────────────────── */
.page-heading {
  text-align: center; margin-bottom: 2.5rem;
  animation: fadeUp 0.5s ease forwards; opacity: 0;
}

.page-heading h2 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(26px, 4vw, 40px); font-weight: 500;
  color: var(--red-deep);
}

.page-heading h2::after {
  content: ' ✦'; font-size: 18px; color: var(--red-soft); opacity: 0.6;
}

.page-heading p {
  font-family: 'Playfair Display', serif; font-style: italic;
  font-size: 14px; color: var(--text-soft); margin-top: 0.4rem;
}

/* ── TWO-COLUMN LAYOUT ─────────────────────────── */
.layout {
  display: grid;
  grid-template-columns: 1fr 380px;
  gap: 2rem;
  align-items: start;
}

/* ── ORDER TABLE SECTION ───────────────────────── */
.table-section {
  background: var(--white);
  border-radius: var(--radius);
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
  overflow: hidden;
  animation: fadeUp 0.6s 0.1s ease forwards; opacity: 0;
}

.section-head {
  padding: 1.4rem 1.8rem;
  border-bottom: 1.5px solid var(--border);
  background: var(--off-white);
  display: flex; align-items: center; justify-content: space-between;
}

.section-head h3 {
  font-family: 'Playfair Display', serif;
  font-size: 20px; font-weight: 500; color: var(--red-deep);
}

.section-head h3::after {
  content: ' ✦'; font-size: 12px; color: var(--red-soft); opacity: 0.5;
}

.item-count-badge {
  background: var(--red-light); color: var(--red-deep);
  font-size: 11px; font-weight: 700;
  padding: 4px 12px; border-radius: 999px;
  border: 1px solid var(--border);
}

/* Table */
.table-wrap { overflow-x: auto; }

table { width: 100%; border-collapse: collapse; }

thead tr { background: linear-gradient(135deg, var(--red-deep), var(--red)); }

thead th {
  padding: 12px 16px;
  color: rgba(255,255,255,0.9);
  font-size: 10px; font-weight: 700;
  letter-spacing: 2px; text-transform: uppercase;
  text-align: left;
}

tbody tr {
  border-bottom: 1px solid rgba(200,16,46,0.07);
  transition: background 0.2s ease;
}

tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: var(--red-pale); }

tbody td {
  padding: 12px 16px;
  font-size: 13px; color: var(--text-mid);
  font-weight: 400; text-align: left;
}

tbody td:first-child { font-weight: 600; color: var(--text-dark); }

tbody td:last-child {
  font-weight: 700; color: var(--red-deep);
  font-size: 14px;
}

/* Empty row */
.empty-row td {
  text-align: center; padding: 3rem;
  color: var(--text-soft); font-style: italic;
}

/* ── PAYMENT SIDEBAR ───────────────────────────── */
.sidebar {
  display: flex; flex-direction: column; gap: 1.5rem;
  animation: fadeUp 0.6s 0.2s ease forwards; opacity: 0;
}

/* Total card */
.total-card {
  background: var(--white);
  border-radius: var(--radius);
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
  overflow: hidden;
}

.total-card-head {
  padding: 1.4rem 1.8rem;
  border-bottom: 1.5px solid var(--border);
  background: var(--off-white);
}

.total-card-head h3 {
  font-family: 'Playfair Display', serif;
  font-size: 20px; font-weight: 500; color: var(--red-deep);
}

.total-card-body { padding: 1.5rem 1.8rem; }

.total-row {
  display: flex; justify-content: space-between;
  align-items: center; padding: 8px 0;
  border-bottom: 1px solid rgba(200,16,46,0.07);
  font-size: 13px;
}

.total-row:last-of-type { border-bottom: none; }
.total-row span:first-child { color: var(--text-soft); font-weight: 400; }
.total-row span:last-child  { font-weight: 600; color: var(--text-dark); }

/* Grand total */
.grand-total {
  display: flex; justify-content: space-between; align-items: center;
  margin-top: 1rem; padding-top: 1rem;
  border-top: 2px solid var(--border);
}

.grand-total-label {
  font-size: 12px; font-weight: 700;
  color: var(--text-soft); letter-spacing: 2px; text-transform: uppercase;
}

.grand-total-value {
  font-family: 'Playfair Display', serif;
  font-size: 32px; font-weight: 500; color: var(--red-deep);
}

/* Free delivery badge */
.free-delivery {
  display: flex; align-items: center; gap: 8px;
  background: var(--green-bg); color: var(--green);
  border: 1px solid var(--green-border);
  border-radius: 10px; padding: 10px 14px;
  font-size: 12px; font-weight: 700; margin-top: 1rem;
}

/* Payment method card */
.pay-card {
  background: var(--white);
  border-radius: var(--radius);
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
  padding: 1.8rem;
}

.pay-card-title {
  font-family: 'Playfair Display', serif;
  font-size: 18px; font-weight: 500; color: var(--red-deep);
  margin-bottom: 1.2rem;
}

.pay-card-title::after {
  content: ' ✦'; font-size: 12px; color: var(--red-soft); opacity: 0.5;
}

/* Pay buttons */
.pay-btn {
  display: flex; align-items: center;
  width: 100%; padding: 14px 18px;
  border: none; border-radius: 16px;
  font-family: 'Nunito', sans-serif;
  font-size: 13px; font-weight: 700;
  cursor: pointer; margin-bottom: 0.9rem;
  transition: var(--ease);
  position: relative; overflow: hidden;
  text-align: left; gap: 14px;
}

.pay-btn:last-child { margin-bottom: 0; }

.pay-btn::before {
  content: '';
  position: absolute; top: 0; left: -100%;
  width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
  transition: left 0.6s ease;
}

.pay-btn:hover::before { left: 130%; }

/* Online button */
.pay-btn-online {
  background: linear-gradient(135deg, #1a7a4a, #2a9d6a);
  color: white;
  box-shadow: 0 8px 28px rgba(26,122,74,0.32);
}

.pay-btn-online:hover {
  transform: translateY(-3px);
  box-shadow: 0 16px 45px rgba(26,122,74,0.48);
}

/* Offline button */
.pay-btn-offline {
  background: linear-gradient(135deg, var(--blue), #2a5abd);
  color: white;
  box-shadow: 0 8px 28px rgba(26,74,138,0.3);
}

.pay-btn-offline:hover {
  transform: translateY(-3px);
  box-shadow: 0 16px 45px rgba(26,74,138,0.45);
}

.pay-btn-icon {
  width: 40px; height: 40px; border-radius: 12px;
  background: rgba(255,255,255,0.2);
  display: flex; align-items: center; justify-content: center;
  font-size: 18px; flex-shrink: 0;
}

.pay-btn-text {}

.pay-btn-title {
  font-size: 14px; font-weight: 700; line-height: 1.2;
  margin-bottom: 2px;
}

.pay-btn-sub {
  font-size: 11px; opacity: 0.8; font-weight: 400;
}

/* Security note */
.security-note {
  display: flex; align-items: center; gap: 7px;
  font-size: 11px; color: var(--text-soft);
  margin-top: 1rem; text-align: center;
  justify-content: center; font-weight: 400;
}

/* ── ANIMATIONS ────────────────────────────────── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ── RESPONSIVE ────────────────────────────────── */
@media (max-width: 800px) {
  .layout { grid-template-columns: 1fr; }
  .navbar { padding: 0 1rem; }
  .nav-sub { display: none; }
  .main { padding: 1.5rem 1rem 4rem; }
}

</style>
</head>
<body>

<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<!-- NAVBAR -->
<nav class="navbar">
  <a href="packages.php" class="nav-brand">
    <div class="nav-logo">🌸</div>
    <div>
      <div class="nav-title">Cramp Crave</div>
      <div class="nav-sub">Care Through Nutrition</div>
    </div>
  </a>
  <button class="back-nav-btn" onclick="javascript:history.back()">← Back</button>
</nav>

<!-- MAIN -->
<div class="main">

  <!-- Heading -->
  <div class="page-heading">
    <h2>Order Summary</h2>
    <p>— review your items and choose a payment method</p>
  </div>

  <div class="layout">

    <!-- LEFT: Order Table -->
    <div class="table-section">
      <div class="section-head">
        <h3>Your Items</h3>
        <span class="item-count-badge" id="itemCountBadge">0 items</span>
      </div>
      <div class="table-wrap">
        <table id="orderTable">
          <thead>
            <tr>
              <th>Product</th>
              <th>Qty</th>
              <th>Price</th>
            </tr>
          </thead>
          <tbody></tbody>
        </table>
      </div>
    </div>

    <!-- RIGHT: Sidebar -->
    <div class="sidebar">

      <!-- Total Card -->
      <div class="total-card">
        <div class="total-card-head">
          <h3>Price Details</h3>
        </div>
        <div class="total-card-body">
          <div class="total-row">
            <span>Subtotal</span>
            <span>₹<span id="subtotalVal">0</span></span>
          </div>
          <div class="total-row">
            <span>Delivery</span>
            <span style="color:var(--green);font-weight:700;">FREE</span>
          </div>
          <div class="grand-total">
            <div class="grand-total-label">Total</div>
            <div class="grand-total-value">₹<span id="totalAmount">0</span></div>
          </div>
          <div class="free-delivery">
            🚚 &nbsp;Free delivery on all packs!
          </div>
        </div>
      </div>

      <!-- Pay Card -->
      <div class="pay-card">
        <div class="pay-card-title">Choose Payment</div>

        <button class="pay-btn pay-btn-online" onclick="payNow()">
          <div class="pay-btn-icon">💳</div>
          <div class="pay-btn-text">
            <div class="pay-btn-title">Pay Online</div>
            <div class="pay-btn-sub">UPI · Cards · Netbanking via Razorpay</div>
          </div>
        </button>

        <button class="pay-btn pay-btn-offline" onclick="cashOrder()">
          <div class="pay-btn-icon">💵</div>
          <div class="pay-btn-text">
            <div class="pay-btn-title">Cash on Delivery</div>
            <div class="pay-btn-sub">Pay when your pack arrives</div>
          </div>
        </button>

        <div class="security-note">
          🔒 &nbsp;100% secure &amp; encrypted payments
        </div>
      </div>

    </div>
  </div>
</div>

<script>

/* ── LOAD CART ─────────────────────────────────── */
let items = JSON.parse(localStorage.getItem("selectedItems")) || [];

const tableBody = document.querySelector("#orderTable tbody");
let total = 0;

if(items.length > 0){
  items.forEach(item => {
    const name     = item[0];
    const quantity = item[1];
    const price    = parseInt(item[2]) || 0;

    const row = document.createElement("tr");
    row.innerHTML = `
      <td>${name}</td>
      <td>${quantity}</td>
      <td>₹${price}</td>
    `;
    tableBody.appendChild(row);
    total += price;
  });
} else {
  const row = document.createElement("tr");
  row.className = "empty-row";
  row.innerHTML = `<td colspan="3">🌸 Your cart is empty</td>`;
  tableBody.appendChild(row);
}

document.getElementById("totalAmount").innerText  = total;
document.getElementById("subtotalVal").innerText  = total;
document.getElementById("itemCountBadge").innerText = items.length + " item" + (items.length !== 1 ? "s" : "");

/* ── ONLINE PAYMENT ────────────────────────────── */
function payNow(){
  const totalAmount = parseInt(document.getElementById("totalAmount").innerText);

  if(totalAmount <= 0){
    alert("Your cart is empty!");
    return;
  }

  var options = {
    key: "rzp_test_RXBXoa1c1PHzR1",
    amount: totalAmount * 100,
    currency: "INR",
    name: "Cramp Crave",
    description: "Menstrual Care Nutrition Pack",
    handler: function(response){
      window.location.href =
        "payment_success.php?payment_id=" +
        response.razorpay_payment_id +
        "&price=" + totalAmount +
        "&package=Snack Pack";
    },
    theme: { color: "#C8102E" }
  };

  var rzp = new Razorpay(options);
  rzp.open();
}

/* ── OFFLINE ORDER ─────────────────────────────── */
function cashOrder(){
  const totalAmount = parseInt(document.getElementById("totalAmount").innerText);

  if(totalAmount <= 0){
    alert("Your cart is empty!");
    return;
  }

  window.location.href =
    "offline_order.php?price=" + totalAmount +
    "&package=Snack Pack";
}

</script>
</body>
</html>