<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Vyumba – Pangisha</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="index.html" class="logo"><span class="logo-mark">P</span><span class="logo-text">Pangisha</span></a>
    <div class="nav-links"><a href="listings.html" style="color:var(--green)">Vyumba</a></div>
    <div class="nav-actions">
      <a href="login.html" class="btn-ghost">Ingia</a>
      <a href="register.html" class="btn-primary-sm">Jiandikishe</a>
    </div>
  </div>
</nav>

<div class="container listings-page">
  <div class="lp-header">
    <div>
      <h1>Tafuta Nyumba</h1>
      <p id="resultCount" style="color:var(--gray);margin-top:4px;font-size:14px">6 nyumba zimepatikana</p>
    </div>
  </div>

  <div class="filter-bar">
    <div class="search-bar-lp">
      <input type="text" id="searchInput" placeholder="Tafuta mji, mtaa...">
      <button onclick="doSearch()">Tafuta</button>
    </div>
    <select class="filter-select" id="typeFilter" onchange="doSearch()">
      <option value="">Aina yote</option>
      <option>Chumba kimoja</option>
      <option>Bedsitter</option>
      <option>Nyumba nzima</option>
      <option>Hostel</option>
    </select>
    <select class="filter-select" id="sortFilter" onchange="doSearch()">
      <option value="">Panga kwa...</option>
      <option value="price_asc">Bei: Chini kwenda Juu</option>
      <option value="price_desc">Bei: Juu kwenda Chini</option>
      <option value="rating">Rating: Bora Zaidi</option>
    </select>
    <button class="filter-btn active" id="fAll" onclick="setStatusFilter('')">Zote</button>
    <button class="filter-btn" id="fTrusted" onclick="setStatusFilter('trusted')">✓ Trusted</button>
    <button class="filter-btn" id="fVerified" onclick="setStatusFilter('verified')">ID Verified</button>
  </div>

  <div class="listings-grid" id="allListings"></div>
</div>

<footer class="footer">
  <div class="container">
    <div class="footer-bottom">© 2025 Pangisha Tanzania. Haki zote zimehifadhiwa.</div>
  </div>
</footer>

<script src="app.js"></script>
<script>
  let statusFilter = '';
  const params = new URLSearchParams(location.search);
  document.getElementById('searchInput').value = params.get('q')||'';
  document.getElementById('typeFilter').value = params.get('type')||'';

  function doSearch() {
    const q = document.getElementById('searchInput').value;
    const type = document.getElementById('typeFilter').value;
    const sort = document.getElementById('sortFilter').value;
    renderAllListings(q, type, sort, statusFilter);
  }
  function setStatusFilter(s) {
    statusFilter = s;
    ['fAll','fTrusted','fVerified'].forEach(id => document.getElementById(id).classList.remove('active'));
    if(s==='') document.getElementById('fAll').classList.add('active');
    if(s==='trusted') document.getElementById('fTrusted').classList.add('active');
    if(s==='verified') document.getElementById('fVerified').classList.add('active');
    doSearch();
  }
  // Override renderAllListings to support status filter
  const _orig = renderAllListings;
  window.renderAllListings = function(f,t,s,sf) {
    const el = document.getElementById('allListings');
    if(!el) return;
    let list = [...PROPERTIES];
    if(f) list = list.filter(p=>p.title.toLowerCase().includes(f.toLowerCase())||p.location.toLowerCase().includes(f.toLowerCase())||p.city.toLowerCase().includes(f.toLowerCase()));
    if(t) list = list.filter(p=>p.type===t);
    if(sf) list = list.filter(p=>p.status===sf);
    if(s==='price_asc') list.sort((a,b)=>a.price-b.price);
    if(s==='price_desc') list.sort((a,b)=>b.price-a.price);
    if(s==='rating') list.sort((a,b)=>b.rating-a.rating);
    const countEl = document.getElementById('resultCount');
    if(countEl) countEl.textContent=list.length+' nyumba zimepatikana';
    el.innerHTML = list.length ? list.map(listingCard).join('') : '<div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--gray)"><div style="font-size:48px;margin-bottom:16px">🔍</div><p>Hakuna nyumba zinazolingana.</p></div>';
  };
  doSearch();
  document.getElementById('searchInput').addEventListener('keyup', e => { if(e.key==='Enter') doSearch(); });
</script>
</body>
</html>
