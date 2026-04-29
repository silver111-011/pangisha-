<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Pangisha – Pata Nyumba Yako Tanzania</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="index.html" class="logo"><span class="logo-mark">P</span><span class="logo-text">Pangisha</span></a>
    <div class="nav-links"><a href="listings.html">Vyumba</a><a href="#how">Jinsi Inavyofanya Kazi</a></div>
    <div class="nav-actions">
      <a href="login.html" class="btn-ghost">Ingia</a>
      <a href="register.html" class="btn-primary-sm">Jiandikishe</a>
    </div>
  </div>
</nav>

<section class="hero">
  <div class="hero-bg"><div class="hero-blob blob1"></div><div class="hero-blob blob2"></div></div>
  <div class="hero-content">
    <div class="hero-badge"><span class="badge-dot"></span>Imara · Salama · Tanzania</div>
    <h1 class="hero-title">Pata Nyumba Yako<br><span class="title-accent">Haraka &amp; Salama</span></h1>
    <p class="hero-sub">Platform ya kwanza Tanzania yenye verification ya NIDA, mkataba wa digital, na malipo kupitia M-Pesa. Panga au pangisha bila wasiwasi.</p>
    <div class="hero-search">
      <div class="search-box">
        <span class="search-icon">📍</span>
        <input type="text" placeholder="Tafuta mji, mtaa..." id="heroSearch">
        <select id="heroType"><option value="">Aina yote</option><option>Chumba kimoja</option><option>Nyumba nzima</option><option>Bedsitter</option><option>Hostel</option></select>
        <button class="btn-search" onclick="goSearch()">Tafuta</button>
      </div>
    </div>
    <div class="hero-tags">
      <button class="tag" onclick="goCity('Dar es Salaam')">Dar es Salaam</button>
      <button class="tag" onclick="goCity('Dodoma')">Dodoma</button>
      <button class="tag" onclick="goCity('Mwanza')">Mwanza</button>
      <button class="tag" onclick="goCity('Arusha')">Arusha</button>
    </div>
  </div>
  <div class="hero-visual">
    <div class="hero-card floating">
      <div class="hcard-img">
        <div class="hcard-badge">✓ Verified</div>
        <div class="prop-emoji">🏘️</div>
      </div>
      <div class="hcard-body">
        <div class="hcard-price">TZS 350,000<span>/mwezi</span></div>
        <div class="hcard-name">Nyumba ya Kisasa – Mbezi</div>
        <div class="hcard-meta"><span>🛏 3 vyumba</span><span>⭐ 4.9</span></div>
      </div>
    </div>
    <div class="hero-stats">
      <div class="stat-pill"><strong>2,400+</strong><span>Nyumba</span></div>
      <div class="stat-pill"><strong>98%</strong><span>Kuaminika</span></div>
      <div class="stat-pill"><strong>15+</strong><span>Mikoa</span></div>
    </div>
  </div>
</section>

<section class="how-section" id="how">
  <div class="container">
    <div class="section-header"><div class="section-tag">Jinsi Inavyofanya Kazi</div><h2>Hatua 4 tu kupanga nyumba</h2></div>
    <div class="steps-grid">
      <div class="step-card"><div class="step-num">01</div><div class="step-icon">🔍</div><h3>Tafuta</h3><p>Tafuta nyumba kwa mji, bei, au aina. Ona picha na ramani kamili.</p></div>
      <div class="step-card"><div class="step-num">02</div><div class="step-icon">✅</div><h3>Thibitisha</h3><p>Angalia badge ya mpangishaji – NIDA, simu, na hati za nyumba zimethibitishwa.</p></div>
      <div class="step-card"><div class="step-num">03</div><div class="step-icon">📝</div><h3>Wasiliana</h3><p>Tuma ombi moja kwa bonyeza. Mpangishaji atajibu ndani ya masaa 24.</p></div>
      <div class="step-card"><div class="step-num">04</div><div class="step-icon">📱</div><h3>Lipa M-Pesa</h3><p>Kodi salama kupitia M-Pesa. Risiti na mkataba wa digital mara moja.</p></div>
    </div>
  </div>
</section>

<section class="listings-section">
  <div class="container">
    <div class="section-header"><div class="section-tag">Mapendekeza</div><h2>Nyumba Zilizothibitishwa</h2><a href="listings.html" class="view-all">Ona zote →</a></div>
    <div class="listings-grid" id="featuredListings"></div>
  </div>
</section>

<section class="trust-section">
  <div class="container">
    <div class="trust-grid">
      <div class="trust-text">
        <div class="section-tag">Usalama Wetu</div>
        <h2>Kwa nini uchague Pangisha?</h2>
        <div class="trust-items">
          <div class="trust-item"><div class="trust-icon">🪪</div><div><strong>Uthibitisho wa NIDA</strong><p>Kila mpangishaji anakaguliwa kwa NIDA.</p></div></div>
          <div class="trust-item"><div class="trust-icon">🏠</div><div><strong>Hati za Nyumba</strong><p>TANESCO, hati ya maji, au barua ya serikali ya mtaa.</p></div></div>
          <div class="trust-item"><div class="trust-icon">📱</div><div><strong>Malipo Salama M-Pesa</strong><p>Hakuna pesa mkononi. Risiti moja kwa moja.</p></div></div>
          <div class="trust-item"><div class="trust-icon">⭐</div><div><strong>Rating ya Kweli</strong><p>Historia ya mpangishaji kutoka kwa wapangaji wa zamani.</p></div></div>
        </div>
      </div>
      <div class="trust-visual">
        <div class="trust-card">
          <div class="tc-header"><div class="tc-avatar">MA</div><div><div class="tc-name">Mama Asha</div><div class="tc-loc">📍 Kinondoni, Dar es Salaam</div></div><div class="tc-badge">Trusted ✓</div></div>
          <div class="tc-checks">
            <div class="tc-check">✓ Simu Imethibitishwa</div>
            <div class="tc-check">✓ NIDA Imethibitishwa</div>
            <div class="tc-check">✓ Hati za Nyumba</div>
            <div class="tc-check">✓ Eneo kwenye Ramani</div>
          </div>
          <div class="tc-rating"><span>⭐⭐⭐⭐⭐</span><span class="rnum">4.9</span><span class="rcount">(47 maoni)</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="cta-section">
  <div class="container">
    <div class="cta-box">
      <h2>Una nyumba ya kupangisha?</h2>
      <p>Jiandikishe leo, ongeza nyumba yako, na upate wapangaji waaminifu. Bure kuanza.</p>
      <div class="cta-btns">
        <a href="register.html?role=landlord" class="btn-primary">Anza Kupangisha →</a>
        <a href="register.html?role=agent" class="btn-ghost-white">Jiandikishe kama Dalali</a>
      </div>
    </div>
  </div>
</section>

<footer class="footer">
  <div class="container">
    <div class="footer-grid">
      <div><div class="logo"><span class="logo-mark">P</span><span class="logo-text">Pangisha</span></div><p>Platform ya kwanza Tanzania ya kupanga nyumba kwa usalama na uwazi.</p></div>
      <div><strong>Viungo</strong><a href="listings.html">Vyumba</a><a href="register.html">Jiandikishe</a><a href="login.html">Ingia</a></div>
      <div><strong>Msaada</strong><a href="#">Maswali</a><a href="#">Wasiliana nasi</a><a href="#">Sheria</a></div>
    </div>
    <div class="footer-bottom">© 2025 Pangisha Tanzania. Haki zote zimehifadhiwa.</div>
  </div>
</footer>
<script src="app.js"></script>
<script>renderFeaturedListings();function goSearch(){window.location.href='listings.html?q='+encodeURIComponent(document.getElementById('heroSearch').value);}function goCity(c){window.location.href='listings.html?q='+encodeURIComponent(c);}</script>
</body>
</html>
