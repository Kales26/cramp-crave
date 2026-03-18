<?php
session_start();

if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit();
}

$username = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Packages — Cramp Crave</title>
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
  --off-white: #FFFAFB;
  --border:    rgba(200,16,46,0.13);
  --text-dark: #2E0A14;
  --text-mid:  #7A2030;
  --text-soft: #AA6070;
  --shadow:    0 8px 40px rgba(200,16,46,0.10);
  --shadow-lg: 0 24px 70px rgba(200,16,46,0.18);
  --radius:    24px;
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

/* Dot pattern */
body::before {
  content: '';
  position: fixed; inset: 0;
  background-image: radial-gradient(circle, rgba(200,16,46,0.055) 1.5px, transparent 1.5px);
  background-size: 24px 24px;
  pointer-events: none; z-index: 0;
}

/* Floating blobs */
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

.nav-right { display: flex; align-items: center; gap: 0.8rem; }

.user-pill {
  background: var(--red-light);
  color: var(--text-mid);
  font-size: 12px; font-weight: 600;
  padding: 6px 14px; border-radius: 999px;
  border: 1px solid var(--border);
}

.nav-link {
  display: inline-flex; align-items: center; gap: 5px;
  padding: 8px 18px; border-radius: 999px;
  text-decoration: none; font-size: 12px; font-weight: 700;
  letter-spacing: 1.5px; text-transform: uppercase;
  transition: var(--ease); position: relative; overflow: hidden;
}

.nav-link-outline {
  background: var(--white); color: var(--red);
  border: 1.5px solid var(--border); box-shadow: var(--shadow);
}

.nav-link-outline:hover {
  transform: translateY(-2px); color: var(--red-deep);
  border-color: rgba(200,16,46,0.28); box-shadow: var(--shadow-lg);
}

.nav-link-solid {
  background: linear-gradient(135deg, var(--red), var(--red-soft));
  color: white; border: none;
  box-shadow: 0 6px 20px rgba(200,16,46,0.3);
}

.nav-link-solid::before {
  content: '';
  position: absolute; top: 0; left: -100%; width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.25), transparent);
  transition: left 0.6s ease;
}

.nav-link-solid:hover { transform: translateY(-2px); box-shadow: 0 12px 35px rgba(200,16,46,0.45); }
.nav-link-solid:hover::before { left: 130%; }

/* ── MAIN ──────────────────────────────────────── */
.main {
  position: relative; z-index: 1;
  max-width: 1200px; margin: 0 auto;
  padding: 2.5rem 2rem 5rem;
}

/* ── PAGE HERO ─────────────────────────────────── */
.page-hero {
  text-align: center; margin-bottom: 3rem;
  animation: fadeUp 0.6s ease forwards; opacity: 0;
}

.page-hero-badge {
  display: inline-block;
  background: var(--red-light); color: var(--red-deep);
  font-size: 10px; font-weight: 700;
  padding: 5px 16px; border-radius: 999px;
  border: 1px solid var(--border);
  letter-spacing: 2.5px; text-transform: uppercase;
  margin-bottom: 1rem;
}

.page-hero h1 {
  font-family: 'Playfair Display', serif;
  font-size: clamp(30px, 4vw, 50px);
  font-weight: 500; color: var(--red-deep);
  line-height: 1.2; margin-bottom: 0.5rem;
}

.page-hero h1 span { font-style: italic; }

.page-hero h1::after {
  content: ' ✦'; font-size: 20px; color: var(--red-soft); opacity: 0.55;
}

.page-hero p {
  font-size: 16px; color: var(--text-soft);
  max-width: 600px; margin: 0 auto;
  font-weight: 300; line-height: 1.8;
  font-family: 'Playfair Display', serif; font-style: italic;
}

/* ── CATEGORY TABS ─────────────────────────────── */
.tab-bar {
  display: flex; justify-content: center;
  gap: 0.8rem; flex-wrap: wrap;
  margin-bottom: 3rem;
  animation: fadeUp 0.6s 0.1s ease forwards; opacity: 0;
}

.tab-btn {
  display: inline-flex; align-items: center; gap: 7px;
  padding: 11px 22px; border-radius: 999px;
  font-family: 'Nunito', sans-serif;
  font-size: 13px; font-weight: 700;
  letter-spacing: 0.5px;
  border: 1.5px solid var(--border);
  background: var(--white); color: var(--text-mid);
  cursor: pointer; transition: var(--ease);
  box-shadow: var(--shadow);
}

.tab-btn:hover {
  transform: translateY(-3px); color: var(--red);
  border-color: rgba(200,16,46,0.25); box-shadow: var(--shadow-lg);
}

.tab-btn.active {
  background: linear-gradient(135deg, var(--red), var(--red-soft));
  color: white; border-color: transparent;
  box-shadow: 0 10px 35px rgba(200,16,46,0.38);
  transform: translateY(-2px);
}

/* ── CATEGORY HEADER ───────────────────────────── */
.category-header {
  text-align: center; margin-bottom: 2.5rem;
  animation: fadeUp 0.5s ease forwards; opacity: 0;
}

.category-title {
  font-family: 'Playfair Display', serif;
  font-size: clamp(26px, 3.5vw, 40px);
  font-weight: 500; color: var(--red-deep);
  margin-bottom: 0.6rem;
}

.category-title::after {
  content: ' ✦'; font-size: 18px; color: var(--red-soft); opacity: 0.55;
}

.category-desc {
  font-size: 15px; color: var(--text-soft);
  max-width: 650px; margin: 0 auto;
  font-weight: 300; line-height: 1.8;
  font-family: 'Playfair Display', serif; font-style: italic;
}

/* ── PACK GRID ─────────────────────────────────── */
.pack-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 2rem;
}

.pack-card {
  background: var(--white);
  border-radius: var(--radius);
  border: 1.5px solid var(--border);
  box-shadow: var(--shadow);
  overflow: hidden;
  transition: var(--ease);
  position: relative;
  animation: fadeUp 0.6s ease forwards; opacity: 0;
  display: flex; flex-direction: column;
}

.pack-card:nth-child(1) { animation-delay: 0.05s; }
.pack-card:nth-child(2) { animation-delay: 0.15s; }
.pack-card:nth-child(3) { animation-delay: 0.25s; }

/* Red top stripe on hover */
.pack-card::before {
  content: '';
  position: absolute; top: 0; left: 0; right: 0;
  height: 3px;
  background: linear-gradient(90deg, var(--red-deep), var(--red-soft));
  transform: scaleX(0); transform-origin: left;
  transition: transform 0.4s ease; z-index: 2;
  border-radius: 3px 3px 0 0;
}

.pack-card:hover {
  transform: translateY(-10px);
  box-shadow: var(--shadow-lg);
  border-color: rgba(200,16,46,0.22);
}

.pack-card:hover::before { transform: scaleX(1); }

/* Pack image */
.pack-img-wrap {
  position: relative; overflow: hidden;
  height: 220px; background: var(--red-pale);
}

.pack-img-wrap img {
  width: 100%; height: 100%; object-fit: cover;
  transition: transform 0.6s ease;
  display: block;
}

.pack-card:hover .pack-img-wrap img { transform: scale(1.06); }

/* Pack tag overlay */
.pack-tag {
  position: absolute; top: 14px; left: 14px;
  background: rgba(255,255,255,0.92);
  color: var(--red-deep);
  font-size: 10px; font-weight: 700;
  padding: 4px 12px; border-radius: 999px;
  letter-spacing: 1.5px; text-transform: uppercase;
  border: 1px solid var(--border);
  backdrop-filter: blur(8px);
}

/* Card body */
.pack-card-body {
  padding: 1.8rem 1.8rem 1.4rem;
  flex: 1; display: flex; flex-direction: column;
}

.pack-name {
  font-family: 'Playfair Display', serif;
  font-size: 22px; font-weight: 500;
  color: var(--red-deep); margin-bottom: 0.5rem;
}

.pack-tagline {
  font-size: 13px; color: var(--text-soft);
  font-weight: 300; line-height: 1.6;
  font-family: 'Playfair Display', serif; font-style: italic;
  margin-bottom: 1.5rem; flex: 1;
}

/* View button */
.view-btn {
  display: flex; align-items: center; justify-content: center;
  gap: 8px; width: 100%; padding: 13px;
  background: linear-gradient(135deg, var(--red-deep) 0%, var(--red-soft) 100%);
  color: white; border: none; border-radius: 999px;
  font-family: 'Nunito', sans-serif;
  font-size: 12px; font-weight: 700;
  letter-spacing: 2px; text-transform: uppercase;
  text-decoration: none;
  box-shadow: 0 8px 28px rgba(200,16,46,0.32);
  transition: var(--ease);
  position: relative; overflow: hidden;
  cursor: pointer;
}

.view-btn::before {
  content: '';
  position: absolute; top: 0; left: -100%; width: 60%; height: 100%;
  background: linear-gradient(90deg, transparent, rgba(255,255,255,0.28), transparent);
  transition: left 0.6s ease;
}

.view-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 16px 45px rgba(200,16,46,0.48);
}

.view-btn:hover::before { left: 130%; }

/* ── ANIMATIONS ────────────────────────────────── */
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(20px); }
  to   { opacity: 1; transform: translateY(0); }
}

/* ── RESPONSIVE ────────────────────────────────── */
@media (max-width: 900px) {
  .pack-grid { grid-template-columns: 1fr 1fr; }
}

@media (max-width: 650px) {
  .navbar { padding: 0 1rem; }
  .nav-sub, .user-pill { display: none; }
  .main { padding: 1.5rem 1rem 4rem; }
  .pack-grid { grid-template-columns: 1fr; }
  .tab-bar { gap: 0.5rem; }
  .tab-btn { padding: 9px 16px; font-size: 12px; }
}

</style>
</head>
<body>

<!-- Blobs -->
<div class="blob blob-1"></div>
<div class="blob blob-2"></div>

<!-- NAVBAR -->
<nav class="navbar">
  <a href="index.php" class="nav-brand">
    <div class="nav-logo">🌸</div>
    <div>
      <div class="nav-title">Cramp Crave</div>
      <div class="nav-sub">Care Through Nutrition</div>
    </div>
  </a>
  <div class="nav-right">
    <span class="user-pill">👤 <?php echo htmlspecialchars($username); ?></span>
    <a href="order_history.php" class="nav-link nav-link-outline">📦 My Orders</a>
    <a href="logout.php" class="nav-link nav-link-solid">Logout</a>
  </div>
</nav>

<!-- MAIN -->
<div class="main">

  <!-- Page Hero -->
  <div class="page-hero">
    <div class="page-hero-badge">Curated For You</div>
    <h1>Choose Your <span>Care Pack</span></h1>
    <p>Thoughtfully crafted nutrition hampers designed around your unique menstrual wellness needs</p>
  </div>

  <!-- Category Tabs -->
  <div class="tab-bar" id="tabBar">
    <button class="tab-btn" data-type="pcod" onclick="switchTab('pcod')">🌸 PCOD Wellness</button>
    <button class="tab-btn" data-type="heavy" onclick="switchTab('heavy')">❤️ Heavy Flow</button>
    <button class="tab-btn" data-type="irregular" onclick="switchTab('irregular')">🌼 Irregular Cycles</button>
    <button class="tab-btn" data-type="normal" onclick="switchTab('normal')">🌿 Normal Wellness</button>
  </div>

  <!-- Category Header -->
  <div class="category-header" id="categoryHeader">
    <div class="category-title" id="categoryTitle"></div>
    <p class="category-desc" id="categoryDescription"></p>
  </div>

  <!-- Pack Grid -->
  <div class="pack-grid" id="packContent"></div>

</div>

<script>

const content = {
  pcod:{
    title:"PCOD Wellness",
    description:"Hormone-balancing and inflammation-reducing superfoods to support your PCOD journey — one nourishing bite at a time.",
    packs:[
      {name:"1 Day Pack", tag:"Starter", tagline:"A gentle daily hormone boost to ease symptoms.", image:"1 Day Pcod.jpg", link:"pack-details.html?type=pcod&pack=1day"},
      {name:"3 Day Pack", tag:"Popular", tagline:"Three days of balanced nutrition for deeper hormonal support.", image:"3 Day Pcod.jpg", link:"pack-details.html?type=pcod&pack=3day"},
      {name:"5 Day Pack", tag:"Complete", tagline:"A full cycle care box for comprehensive PCOD relief.", image:"5 Day Pcod.jpg", link:"pack-details.html?type=pcod&pack=5day"}
    ]
  },
  heavy:{
    title:"Heavy Flow Care",
    description:"Iron-rich, strength-restoring nutrition to help replenish and energise your body during intense cycles.",
    packs:[
      {name:"1 Day Pack", tag:"Starter", tagline:"Quick iron and energy boost for heavy flow days.", image:"1 Day HF.jpg", link:"pack-details.html?type=heavy&pack=1day"},
      {name:"3 Day Pack", tag:"Popular", tagline:"Three days of replenishing care for your heaviest days.", image:"3 Day HF.jpg", link:"pack-details.html?type=heavy&pack=3day"},
      {name:"5 Day Pack", tag:"Complete", tagline:"Full-cycle iron and vitality support from start to finish.", image:"5 Day HF.jpg", link:"pack-details.html?type=heavy&pack=5day"}
    ]
  },
  irregular:{
    title:"Irregular Cycle Support",
    description:"Crafted to gently promote hormonal balance and menstrual regularity through targeted, wholesome nutrition.",
    packs:[
      {name:"1 Day Pack", tag:"Starter", tagline:"Begin your path to cycle regularity with key nutrients.", image:"1 Day Ir.jpg", link:"pack-details.html?type=irregular&pack=1day"},
      {name:"3 Day Pack", tag:"Popular", tagline:"Three days of targeted regularity support.", image:"3 Day Ir.jpg", link:"pack-details.html?type=irregular&pack=3day"},
      {name:"5 Day Pack", tag:"Complete", tagline:"Comprehensive cycle-balancing nutrition for lasting results.", image:"5 Day Ir.jpg", link:"pack-details.html?type=irregular&pack=5day"}
    ]
  },
  normal:{
    title:"Normal Wellness",
    description:"Designed for everyday feminine health, preventive care, and sustained energy throughout your cycle.",
    packs:[
      {name:"1 Day Pack", tag:"Starter", tagline:"Everyday wellness essentials in one simple pack.", image:"1 Day NW.jpg", link:"pack-details.html?type=normal&pack=1day"},
      {name:"3 Day Pack", tag:"Popular", tagline:"Three days of nourishing preventive care.", image:"3 Day NW.jpg", link:"pack-details.html?type=normal&pack=3day"},
      {name:"5 Day Pack", tag:"Complete", tagline:"Full wellness support for every day of your cycle.", image:"5 Day NW.jpg", link:"pack-details.html?type=normal&pack=5day"}
    ]
  }
};

function switchTab(type) {
  /* Update active tab */
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.classList.toggle('active', btn.dataset.type === type);
  });

  const cat = content[type];

  /* Update header */
  document.getElementById('categoryTitle').textContent = cat.title;
  document.getElementById('categoryDescription').textContent = cat.description;

  /* Animate header */
  const header = document.getElementById('categoryHeader');
  header.style.opacity = 0;
  header.style.transform = 'translateY(16px)';
  setTimeout(() => {
    header.style.transition = 'opacity 0.45s ease, transform 0.45s ease';
    header.style.opacity = 1;
    header.style.transform = 'translateY(0)';
  }, 50);

  /* Render cards */
  const grid = document.getElementById('packContent');
  grid.innerHTML = '';

  cat.packs.forEach((pack, i) => {
    const card = document.createElement('div');
    card.className = 'pack-card';
    card.style.animationDelay = (0.05 + i * 0.1) + 's';

    card.innerHTML = `
      <div class="pack-img-wrap">
        <img src="${pack.image}" alt="${pack.name}" onerror="this.src='https://images.unsplash.com/photo-1490645935967-10de6ba17061?w=400&q=80'">
        <div class="pack-tag">${pack.tag}</div>
      </div>
      <div class="pack-card-body">
        <div class="pack-name">${pack.name}</div>
        <div class="pack-tagline">${pack.tagline}</div>
        <a href="${pack.link}" class="view-btn">View Details &nbsp;✦</a>
      </div>
    `;

    grid.appendChild(card);
  });

  /* Update URL without reload */
  history.replaceState(null, '', '?type=' + type);
}

/* Init from URL param */
const urlParams  = new URLSearchParams(window.location.search);
const initType   = urlParams.get('type') || 'pcod';
const validTypes = ['pcod','heavy','irregular','normal'];
switchTab(validTypes.includes(initType) ? initType : 'pcod');

</script>
</body>
</html>