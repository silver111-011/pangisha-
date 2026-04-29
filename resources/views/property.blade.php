<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Maelezo ya Nyumba – Pangisha</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="index.html" class="logo"><span class="logo-mark">P</span><span class="logo-text">Pangisha</span></a>
    <div class="nav-actions">
      <a href="login.html" class="btn-ghost">Ingia</a>
      <a href="register.html" class="btn-primary-sm">Jiandikishe</a>
    </div>
  </div>
</nav>

<div class="container property-page" id="propContent"></div>

<!-- BOOKING MODAL -->
<div class="modal-overlay" id="bookModal" style="display:none">
  <div class="modal">
    <button class="modal-close" onclick="closeModal()">✕</button>
    <div class="modal-title">Tuma Ombi la Kupanga</div>
    <p style="color:var(--gray);font-size:14px;margin-bottom:24px">Jaza taarifa zako ili mpangishaji akuwasiliane nawe.</p>
    <div class="form-group">
      <label class="form-label">Jina Lako Kamili <span>*</span></label>
      <input class="form-control" placeholder="Jina la kwanza na la ukoo" id="bookName">
    </div>
    <div class="form-group">
      <label class="form-label">Namba ya Simu <span>*</span></label>
      <input class="form-control" placeholder="0712 345 678" id="bookPhone">
    </div>
    <div class="form-group">
      <label class="form-label">Tarehe ya Kuanza Kupanga</label>
      <input class="form-control" type="date" id="bookDate">
    </div>
    <div class="form-group">
      <label class="form-label">Ujumbe kwa Mpangishaji</label>
      <textarea class="form-control" rows="3" placeholder="Niambie zaidi kuhusu mahitaji yako..." id="bookMsg"></textarea>
    </div>
    <button class="btn-full" onclick="submitBooking()">Tuma Ombi →</button>
  </div>
</div>

<div class="modal-overlay" id="successModal" style="display:none">
  <div class="modal" style="text-align:center">
    <div style="font-size:60px;margin-bottom:16px">✅</div>
    <div class="modal-title">Ombi Limetumwa!</div>
    <p style="color:var(--gray);margin-bottom:24px">Mpangishaji atakupigia simu ndani ya masaa 24. Angalia ujumbe wako wa SMS pia.</p>
    <button class="btn-full" onclick="window.location.href='listings.html'">Rudi Kutafuta Nyumba</button>
  </div>
</div>

<footer class="footer" style="margin-top:60px">
  <div class="container">
    <div class="footer-bottom">© 2025 Pangisha Tanzania.</div>
  </div>
</footer>

<script src="app.js"></script>
<script>
const params = new URLSearchParams(location.search);
const id = parseInt(params.get('id')||'1');
const prop = PROPERTIES.find(p=>p.id===id) || PROPERTIES[0];
const s = STATUS_LABELS[prop.status];

document.title = prop.title + ' – Pangisha';
document.getElementById('propContent').innerHTML = `
  <div style="margin-bottom:20px"><a href="listings.html" style="color:var(--green);font-size:14px">← Rudi kwa Orodha</a></div>
  <div class="prop-gallery" style="background:${prop.bg}">
    <div class="gallery-badges">
      <span class="status-badge ${s.class}" style="padding:6px 14px;border-radius:100px;font-size:12px;font-weight:700">${s.label}</span>
    </div>
    <span style="font-size:120px">${prop.emoji}</span>
  </div>
  <div class="prop-layout">
    <div>
      <div style="color:var(--gray);font-size:13px;margin-bottom:8px">📍 ${prop.location}</div>
      <h1 class="prop-title">${prop.title}</h1>
      <div class="prop-price-row">
        <div class="prop-price">${formatPrice(prop.price)}<span>/mwezi</span></div>
        <div class="prop-features">
          <span class="prop-feat">🛏 ${prop.rooms} chumba</span>
          <span class="prop-feat">🏷️ ${prop.type}</span>
          <span class="prop-feat">⭐ ${prop.rating} (${prop.reviews} maoni)</span>
        </div>
      </div>
      <div class="prop-section">
        <h3>Maelezo</h3>
        <p style="color:var(--gray);line-height:1.8;margin-bottom:28px">${prop.desc}</p>
        <h3>Vifaa na Huduma</h3>
        <div class="prop-amenities">${prop.amenities.map(a=>`<span class="amenity">${a}</span>`).join('')}</div>
      </div>
      <div class="prop-section">
        <h3>Eneo kwenye Ramani</h3>
        <div class="map-placeholder">
          <span class="map-center-pin">📍</span>
          <div class="map-label">📍 ${prop.location}</div>
          <div style="position:absolute;inset:0;background:repeating-linear-gradient(0deg,transparent,transparent 40px,rgba(26,122,74,0.05) 40px,rgba(26,122,74,0.05) 41px),repeating-linear-gradient(90deg,transparent,transparent 40px,rgba(26,122,74,0.05) 40px,rgba(26,122,74,0.05) 41px)"></div>
        </div>
      </div>
      <div class="prop-section" style="margin-top:28px">
        <h3>Maoni ya Wapangaji (${prop.reviews})</h3>
        ${[
          {name:'Fatuma A.',rating:5,text:'Nyumba nzuri sana! Mpangishaji ni mtu wa amani na mwenye moyo.',date:'Januari 2025'},
          {name:'Joseph M.',rating:4,text:'Maji na umeme vizuri. Eneo salama. Nitapendekeza kwa marafiki.',date:'Desemba 2024'},
          {name:'Salma H.',rating:5,text:'Nimepanga miaka 2 hapa. Hakuna tatizo lolote. Mpangishaji anasikiliza.',date:'Novemba 2024'},
        ].map(r=>`
          <div style="padding:20px 0;border-bottom:1px solid var(--border)">
            <div style="display:flex;align-items:center;gap:12px;margin-bottom:8px">
              <div style="width:36px;height:36px;background:var(--green);color:white;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:13px">${r.name[0]}</div>
              <div>
                <div style="font-weight:600;font-size:14px">${r.name}</div>
                <div style="font-size:12px;color:var(--gray)">${r.date}</div>
              </div>
              <div style="margin-left:auto;font-size:14px">${'⭐'.repeat(r.rating)}</div>
            </div>
            <p style="color:var(--gray);font-size:14px">${r.text}</p>
          </div>`).join('')}
      </div>
    </div>
    <div>
      <div class="sidebar-card">
        <div class="landlord-mini">
          <div class="lm-avatar">${prop.landlord.initials}</div>
          <div>
            <div class="lm-name">${prop.landlord.name}</div>
            <span class="lm-badge">${s.label}</span>
          </div>
        </div>
        <div class="verification-list">
          ${prop.landlord.verified.map(v=>`<div class="vcheck">✓ ${VERIFICATION_LABELS[v]}</div>`).join('')}
          ${['simu','nida','hati','ramani'].filter(v=>!prop.landlord.verified.includes(v)).map(v=>`<div style="color:var(--gray-light);font-size:13px">○ ${VERIFICATION_LABELS[v]}</div>`).join('')}
        </div>
        <div class="rating-row">
          <span>${'⭐'.repeat(Math.floor(prop.rating))}</span>
          <span style="font-weight:800">${prop.rating}</span>
          <span style="color:var(--gray);font-size:13px">(${prop.reviews} maoni)</span>
        </div>
        <button class="btn-contact" onclick="openModal()">📝 Tuma Ombi la Kupanga</button>
        <button class="btn-whatsapp" onclick="openWhatsApp()">💬 Wasiliana WhatsApp</button>
        <div style="text-align:center;margin-top:12px;font-size:12px;color:var(--gray)">🔒 Taarifa zako zinasalimishwa</div>
      </div>
    </div>
  </div>`;

function openModal() { document.getElementById('bookModal').style.display='flex'; }
function closeModal() { document.getElementById('bookModal').style.display='none'; }
function openWhatsApp() { window.open('https://wa.me/255700000000?text=Habari! Ninapenda kujua zaidi kuhusu nyumba: '+encodeURIComponent(prop.title)); }
function submitBooking() {
  const name = document.getElementById('bookName').value;
  const phone = document.getElementById('bookPhone').value;
  if(!name||!phone) { showToast('Jaza jina na namba ya simu','error'); return; }
  document.getElementById('bookModal').style.display='none';
  document.getElementById('successModal').style.display='flex';
}
window.openModal = openModal;
window.closeModal = closeModal;
window.openWhatsApp = openWhatsApp;
window.submitBooking = submitBooking;
</script>
</body>
</html>
