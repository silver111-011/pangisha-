// ===== PANGISHA APP.JS =====

// MOCK DATA
const PROPERTIES = [
  {id:1,title:'Nyumba ya Kisasa na Bustani',location:'Mbezi Beach, Dar es Salaam',city:'Dar es Salaam',price:450000,type:'Nyumba nzima',rooms:3,status:'trusted',rating:4.9,reviews:32,emoji:'🏡',landlord:{name:'Mama Asha',initials:'MA',verified:['simu','nida','hati','ramani']},amenities:['Maji ya bomba','UMEME','Parking','Bustani','Security','Wifi'],desc:'Nyumba nzuri sana yenye bustani kubwa katika eneo la amani. Karibu na bahari, shule, na duka kubwa. Imara sana.',bg:'linear-gradient(135deg,#e8f5ee,#b8e0c9)'},
  {id:2,title:'Bedsitter ya Uptown – Karibu CBD',location:'Sinza, Dar es Salaam',city:'Dar es Salaam',price:180000,type:'Bedsitter',rooms:1,status:'verified',rating:4.5,reviews:18,emoji:'🏢',landlord:{name:'Mzee Juma',initials:'MJ',verified:['simu','nida','hati']},amenities:['Maji ya bomba','UMEME','Usalama 24hr'],desc:'Bedsitter nzuri kwa wanafunzi na wafanyakazi. Karibu sana na vituo vya daladala.',bg:'linear-gradient(135deg,#e8f0fb,#b8cef0)'},
  {id:3,title:'Chumba Kimoja Kilichopambwa',location:'Mwananyamala, Dar es Salaam',city:'Dar es Salaam',price:120000,type:'Chumba kimoja',rooms:1,status:'phone',rating:4.1,reviews:7,emoji:'🏘️',landlord:{name:'Dalali Rama',initials:'DR',verified:['simu']},amenities:['Maji ya bomba','UMEME'],desc:'Chumba kizuri na bei nafuu. Karibu na stendi na masoko.',bg:'linear-gradient(135deg,#fdf3e3,#f5d5a0)'},
  {id:4,title:'Apartment ya Kisasa – Mlimani City',location:'Ubungo, Dar es Salaam',city:'Dar es Salaam',price:650000,type:'Nyumba nzima',rooms:4,status:'trusted',rating:4.8,reviews:45,emoji:'🏙️',landlord:{name:'ABC Apartments',initials:'AA',verified:['simu','nida','hati','ramani']},amenities:['Maji ya bomba','UMEME','Parking','Lift','Gym','Pool','Security','Wifi'],desc:'Apartment ya hali ya juu katikati ya jiji. Vifaa vyote vya kisasa. Iko katika jengo zuri sana.',bg:'linear-gradient(135deg,#f0e8fb,#d4b8f0)'},
  {id:5,title:'Nyumba ya Familia – Dodoma City',location:'Dodoma Mjini, Dodoma',city:'Dodoma',price:280000,type:'Nyumba nzima',rooms:3,status:'verified',rating:4.6,reviews:21,emoji:'🏠',landlord:{name:'Bwana Hassan',initials:'BH',verified:['simu','nida','hati']},amenities:['Maji ya bomba','UMEME','Bustani','Parking'],desc:'Nyumba kubwa na nzuri kwa familia. Eneo la utulivu karibu na ofisi za serikali.',bg:'linear-gradient(135deg,#e8f5ee,#c8e8d8)'},
  {id:6,title:'Hostel ya Wanafunzi – Udsm',location:'Mlimani, Dar es Salaam',city:'Dar es Salaam',price:80000,type:'Hostel',rooms:1,status:'verified',rating:4.3,reviews:156,emoji:'🏫',landlord:{name:'Mlimani Hostels',initials:'MH',verified:['simu','nida','hati','ramani']},amenities:['Maji ya bomba','UMEME','Wifi','Chakula'],desc:'Hostel ya bei nafuu karibu na chuo kikuu. Mazingira mazuri ya masomo.',bg:'linear-gradient(135deg,#fdf3e3,#f0d4b0)'},
];

const STATUS_LABELS = {
  trusted: {label:'Trusted ✓', class:'badge-trusted'},
  verified: {label:'ID Verified', class:'badge-verified'},
  phone: {label:'Phone Verified', class:'badge-phone'},
};

const VERIFICATION_LABELS = {
  simu: 'Simu Imethibitishwa',
  nida: 'NIDA Imethibitishwa',
  hati: 'Hati za Nyumba',
  ramani: 'Eneo kwenye Ramani',
};

// RENDER HELPERS
function statusBadge(status) {
  const s = STATUS_LABELS[status] || STATUS_LABELS.phone;
  return `<span class="lcard-img__status status-badge ${s.class}">${s.label}</span>`;
}

function verifiedBadge(verified) {
  const all = ['simu','nida','hati','ramani'];
  return all.map(v => `<div class="tc-check" style="${verified.includes(v)?'color:var(--green)':'color:var(--gray-light)'}">${verified.includes(v)?'✓':'○'} ${VERIFICATION_LABELS[v]}</div>`).join('');
}

function stars(rating) {
  const full = Math.floor(rating);
  const half = rating % 1 >= 0.5 ? 1 : 0;
  return '⭐'.repeat(full) + (half?'✨':'');
}

function formatPrice(p) {
  return 'TZS ' + p.toLocaleString();
}

// LISTING CARD
function listingCard(p) {
  const s = STATUS_LABELS[p.status];
  return `
  <div class="listing-card" onclick="window.location.href='property.html?id=${p.id}'">
    <div class="lcard-img" style="background:${p.bg}">
      <span class="status-badge ${s.class}" style="position:absolute;top:12px;left:12px;padding:4px 10px;border-radius:100px;font-size:11px;font-weight:700">${s.label}</span>
      <button class="lcard-fav" onclick="event.stopPropagation();this.textContent=this.textContent==='🤍'?'❤️':'🤍'">🤍</button>
      <span style="font-size:80px">${p.emoji}</span>
    </div>
    <div class="lcard-body">
      <div class="lcard-location">📍 ${p.location}</div>
      <div class="lcard-title">${p.title}</div>
      <div class="lcard-price">${formatPrice(p.price)}<span>/mwezi</span></div>
      <div class="lcard-meta">
        <span>🛏 ${p.rooms} chumba</span>
        <span>🏷️ ${p.type}</span>
        <span class="lcard-rating">⭐ ${p.rating} (${p.reviews})</span>
      </div>
    </div>
  </div>`;
}

function renderFeaturedListings() {
  const el = document.getElementById('featuredListings');
  if (!el) return;
  el.innerHTML = PROPERTIES.slice(0,3).map(listingCard).join('');
}

function renderAllListings(filter='', type='', sort='') {
  const el = document.getElementById('allListings');
  if (!el) return;
  let list = [...PROPERTIES];
  if (filter) list = list.filter(p => p.title.toLowerCase().includes(filter.toLowerCase()) || p.location.toLowerCase().includes(filter.toLowerCase()) || p.city.toLowerCase().includes(filter.toLowerCase()));
  if (type) list = list.filter(p => p.type === type);
  if (sort === 'price_asc') list.sort((a,b) => a.price - b.price);
  if (sort === 'price_desc') list.sort((a,b) => b.price - a.price);
  if (sort === 'rating') list.sort((a,b) => b.rating - a.rating);
  const countEl = document.getElementById('resultCount');
  if (countEl) countEl.textContent = list.length + ' nyumba zimepatikana';
  el.innerHTML = list.length ? list.map(listingCard).join('') : '<div style="grid-column:1/-1;text-align:center;padding:60px;color:var(--gray)"><div style="font-size:48px;margin-bottom:16px">🔍</div><p>Hakuna nyumba zinazolingana na utafutaji wako.</p></div>';
}

// OTP HANDLING
function setupOTP() {
  const boxes = document.querySelectorAll('.otp-box');
  boxes.forEach((box, i) => {
    box.addEventListener('input', () => {
      if (box.value && i < boxes.length - 1) boxes[i+1].focus();
    });
    box.addEventListener('keydown', e => {
      if (e.key === 'Backspace' && !box.value && i > 0) boxes[i-1].focus();
    });
  });
}

// FILE UPLOAD PREVIEW
function setupFilePreview(inputId, previewId) {
  const input = document.getElementById(inputId);
  const preview = document.getElementById(previewId);
  if (!input || !preview) return;
  input.addEventListener('change', () => {
    preview.innerHTML = '';
    [...input.files].forEach(file => {
      const reader = new FileReader();
      reader.onload = e => {
        const img = document.createElement('img');
        img.src = e.target.result;
        img.className = 'preview-img';
        preview.appendChild(img);
      };
      reader.readAsDataURL(file);
    });
  });
}

// WIZARD
function showStep(step) {
  document.querySelectorAll('.wizard-panel').forEach((p,i) => {
    p.style.display = i === step ? 'block' : 'none';
  });
  document.querySelectorAll('.wstep').forEach((s,i) => {
    s.classList.toggle('active', i === step);
    s.classList.toggle('done', i < step);
  });
}

// LOCAL STORAGE AUTH MOCK
function getUser() {
  try { return JSON.parse(localStorage.getItem('pangisha_user')||'null'); } catch { return null; }
}
function setUser(user) { localStorage.setItem('pangisha_user', JSON.stringify(user)); }
function logout() { localStorage.removeItem('pangisha_user'); window.location.href='index.html'; }

// TOAST
function showToast(msg, type='success') {
  const t = document.createElement('div');
  t.className = `alert alert-${type}`;
  t.style.cssText = 'position:fixed;top:80px;right:24px;z-index:9999;min-width:280px;animation:slideIn .3s ease';
  t.textContent = msg;
  document.body.appendChild(t);
  setTimeout(() => t.remove(), 3500);
}

// INIT NAV
document.addEventListener('DOMContentLoaded', () => {
  const user = getUser();
  if (user) {
    const actions = document.querySelector('.nav-actions');
    if (actions) {
      actions.innerHTML = `
        <a href="dashboard.html" class="btn-ghost">Dashibodi</a>
        <button onclick="logout()" class="btn-primary-sm" style="background:transparent;color:var(--gray);border:1.5px solid var(--border);cursor:pointer;font-family:var(--font)">Toka</button>`;
    }
  }
  // Sticky nav shadow
  window.addEventListener('scroll', () => {
    document.getElementById('navbar')?.classList.toggle('scrolled', window.scrollY > 10);
  });
});
