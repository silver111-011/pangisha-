<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashibodi – Pangisha</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="dash-page">
  <!-- SIDEBAR -->
  <aside class="sidebar-nav">
    <div class="sn-logo">
      <span class="logo-mark">P</span>
      <span class="logo-text" style="color:white;font-weight:700">Pangisha</span>
    </div>
    <div class="sn-section">Mwanzo</div>
    <div class="sn-link active" onclick="showPanel('overview')"><span class="sn-icon">📊</span>Muhtasari</div>
    <div class="sn-link" onclick="showPanel('listings')"><span class="sn-icon">🏠</span>Nyumba Zangu <span class="sn-badge" id="listCount">3</span></div>
    <div class="sn-link" onclick="showPanel('requests')"><span class="sn-icon">📋</span>Maombi <span class="sn-badge" id="reqCount">5</span></div>
    <div class="sn-section">Fedha</div>
    <div class="sn-link" onclick="showPanel('payments')"><span class="sn-icon">💰</span>Malipo</div>
    <div class="sn-link" onclick="showPanel('commission')" id="commLink"><span class="sn-icon">🤝</span>Commission</div>
    <div class="sn-section">Akaunti</div>
    <div class="sn-link" onclick="showPanel('verify')"><span class="sn-icon">✅</span>Uthibitisho</div>
    <div class="sn-link" onclick="showPanel('profile')"><span class="sn-icon">👤</span>Wasifu</div>
    <div class="sn-link" onclick="window.location.href='index.html'"><span class="sn-icon">🌐</span>Tovuti</div>
    <div class="sn-link" onclick="logout()" style="margin-top:auto;color:rgba(255,100,100,0.8)"><span class="sn-icon">🚪</span>Toka</div>
  </aside>

  <!-- MAIN CONTENT -->
  <main class="dash-main">
    <!-- Welcome Toast -->
    <div id="welcomeBanner" style="display:none;background:linear-gradient(135deg,var(--green),var(--green-light));color:white;border-radius:14px;padding:20px 24px;margin-bottom:24px;display:flex;align-items:center;gap:16px">
      <span style="font-size:28px">🎉</span>
      <div><strong>Karibu Pangisha!</strong><p style="opacity:0.9;font-size:14px;margin-top:2px">Akaunti yako imefunguliwa. Kamilisha uthibitisho ili upate badge ya Trusted.</p></div>
      <button onclick="this.parentElement.style.display='none'" style="margin-left:auto;background:rgba(255,255,255,0.2);border:none;color:white;width:28px;height:28px;border-radius:50%;cursor:pointer;font-size:16px">✕</button>
    </div>

    <!-- OVERVIEW PANEL -->
    <div id="panel-overview">
      <div class="dash-header">
        <h1 id="dashGreet">Habari, Mama Asha 👋</h1>
        <p id="dashRole" style="color:var(--gray)">Mpangishaji · Kinondoni, Dar es Salaam</p>
      </div>
      <div class="stats-row">
        <div class="stat-card"><div class="sc-icon">🏠</div><div class="sc-value">3</div><div class="sc-label">Nyumba Zangu</div><div class="sc-trend">↑ 1 mpya mwezi huu</div></div>
        <div class="stat-card"><div class="sc-icon">👥</div><div class="sc-value">8</div><div class="sc-label">Wapangaji Sasa</div><div class="sc-trend">↑ Wote wanalipia</div></div>
        <div class="stat-card"><div class="sc-icon">💰</div><div class="sc-value">2.8M</div><div class="sc-label">Mapato (TZS)</div><div class="sc-trend">↑ Mwezi huu</div></div>
        <div class="stat-card"><div class="sc-icon">⭐</div><div class="sc-value">4.9</div><div class="sc-label">Rating Yangu</div><div class="sc-trend">Bora zaidi mtaani</div></div>
      </div>
      <div class="dash-grid">
        <div>
          <div class="dash-panel">
            <div class="panel-header" style="display:flex;margin-bottom:20px">
              <div class="panel-title">Nyumba Zangu</div>
              <div class="panel-action" onclick="showPanel('listings')">Ona Zote →</div>
            </div>
            <table class="listing-table">
              <thead><tr><th></th><th>Nyumba</th><th>Wapangaji</th><th>Bei</th><th>Hali</th></tr></thead>
              <tbody id="miniListings"></tbody>
            </table>
          </div>
          <div class="dash-panel" style="margin-top:24px">
            <div class="panel-header" style="display:flex;margin-bottom:20px">
              <div class="panel-title">Malipo ya Hivi Karibuni</div>
              <div class="panel-action">Ona Yote →</div>
            </div>
            <div id="recentPayments"></div>
          </div>
        </div>
        <div>
          <div class="dash-panel">
            <div class="panel-title" style="margin-bottom:16px">Maombi Mapya</div>
            <div class="notif-list" id="reqList"></div>
          </div>
          <div class="dash-panel" style="margin-top:24px">
            <div class="panel-title" style="margin-bottom:16px">Uthibitisho Wako</div>
            <div id="verifyStatus"></div>
            <button class="btn-full" style="margin-top:16px" onclick="showPanel('verify')">Kamilisha Uthibitisho →</button>
          </div>
        </div>
      </div>
    </div>

    <!-- LISTINGS PANEL -->
    <div id="panel-listings" style="display:none">
      <div class="dash-header" style="display:flex;align-items:center">
        <div><h1>Nyumba Zangu</h1><p style="color:var(--gray)">Simamia na ongeza nyumba zako</p></div>
        <button class="btn-primary-sm" style="margin-left:auto;font-size:14px" onclick="showAddProp()">+ Ongeza Nyumba</button>
      </div>
      <div class="dash-panel">
        <table class="listing-table" style="width:100%">
          <thead><tr><th></th><th>Nyumba</th><th>Eneo</th><th>Bei/Mwezi</th><th>Hali</th><th>Wapangaji</th><th>Vitendo</th></tr></thead>
          <tbody id="allListingsTable"></tbody>
        </table>
      </div>
      <!-- ADD PROPERTY FORM -->
      <div id="addPropForm" style="display:none;margin-top:24px">
        <div class="dash-panel">
          <h3 style="font-weight:700;font-size:18px;margin-bottom:20px">Ongeza Nyumba Mpya</h3>
          <div class="form-row">
            <div class="form-group"><label class="form-label">Jina la Nyumba <span>*</span></label><input class="form-control" placeholder="Mfano: Nyumba ya Mbezi" id="newTitle"></div>
            <div class="form-group"><label class="form-label">Aina <span>*</span></label>
              <select class="form-control" id="newType"><option>Chumba kimoja</option><option>Bedsitter</option><option>Nyumba nzima</option><option>Hostel</option></select>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group"><label class="form-label">Mkoa <span>*</span></label>
              <select class="form-control" id="newRegion"><option>Dar es Salaam</option><option>Dodoma</option><option>Mwanza</option><option>Arusha</option></select>
            </div>
            <div class="form-group"><label class="form-label">Mtaa</label><input class="form-control" placeholder="Mfano: Mbezi Beach" id="newArea"></div>
          </div>
          <div class="form-row">
            <div class="form-group"><label class="form-label">Bei (TZS/mwezi) <span>*</span></label><input class="form-control" type="number" placeholder="350000" id="newPrice"></div>
            <div class="form-group"><label class="form-label">Idadi ya Vyumba</label><input class="form-control" type="number" placeholder="2" id="newRooms" value="1"></div>
          </div>
          <div class="form-group"><label class="form-label">Maelezo</label><textarea class="form-control" rows="3" placeholder="Eleza nyumba yako..." id="newDesc"></textarea></div>
          <div class="form-group">
            <label class="form-label">Picha za Nyumba</label>
            <div class="upload-area" onclick="document.getElementById('newImgs').click()">
              <input type="file" id="newImgs" accept="image/*" multiple style="display:none" onchange="showPreview('newImgs','newImgPrev',true)">
              <div class="upload-icon">📸</div><div class="upload-label">Pakia picha za nyumba</div>
              <div class="upload-sub">Angalau picha 3</div>
            </div>
            <div class="upload-preview" id="newImgPrev"></div>
          </div>
          <div style="display:flex;gap:12px">
            <button class="btn-outline" style="flex:1" onclick="hideAddProp()">Ghairi</button>
            <button class="btn-full" style="flex:2" onclick="saveProperty()">Hifadhi Nyumba →</button>
          </div>
        </div>
      </div>
    </div>

    <!-- REQUESTS PANEL -->
    <div id="panel-requests" style="display:none">
      <div class="dash-header"><h1>Maombi ya Kupanga</h1><p style="color:var(--gray)">Maombi kutoka kwa wapangaji wanaotaka nyumba zako</p></div>
      <div class="dash-panel">
        <div id="requestsList"></div>
      </div>
    </div>

    <!-- PAYMENTS PANEL -->
    <div id="panel-payments" style="display:none">
      <div class="dash-header"><h1>Malipo</h1><p style="color:var(--gray)">Historia ya malipo yote</p></div>
      <div class="stats-row" style="grid-template-columns:repeat(3,1fr)">
        <div class="stat-card"><div class="sc-icon">✅</div><div class="sc-value">TZS 8.4M</div><div class="sc-label">Yaliyolipwa</div></div>
        <div class="stat-card"><div class="sc-icon">⏳</div><div class="sc-value">TZS 1.2M</div><div class="sc-label">Yanayosubiri</div></div>
        <div class="stat-card"><div class="sc-icon">🤝</div><div class="sc-value">TZS 420K</div><div class="sc-label">Commission Zilizolipwa</div></div>
      </div>
      <div class="dash-panel"><div id="paymentsList"></div></div>
    </div>

    <!-- VERIFY PANEL -->
    <div id="panel-verify" style="display:none">
      <div class="dash-header"><h1>Uthibitisho Wako</h1><p style="color:var(--gray)">Kamilisha uthibitisho ili upate badge ya Trusted Landlord</p></div>
      <div class="status-grid">
        <div class="status-item"><span class="si-icon">📱</span><div><div style="font-weight:600;font-size:14px">Simu</div><div class="si-label">Namba ya simu</div><div class="si-status si-done">✓ Imethibitishwa</div></div></div>
        <div class="status-item"><span class="si-icon">📧</span><div><div style="font-weight:600;font-size:14px">Barua Pepe</div><div class="si-label">Email address</div><div class="si-status si-pending" id="emailVerSt">⏳ Bonyeza kuthibitisha</div></div></div>
        <div class="status-item"><span class="si-icon">🪪</span><div><div style="font-weight:600;font-size:14px">NIDA</div><div class="si-label">Utambulisho wa Taifa</div><div class="si-status si-done">✓ Imethibitishwa</div></div></div>
        <div class="status-item"><span class="si-icon">🏠</span><div><div style="font-weight:600;font-size:14px">Hati za Nyumba</div><div class="si-label">Thibitisho la umiliki</div><div class="si-status si-pending" id="propVerSt">⏳ Inapitiwa</div></div></div>
        <div class="status-item"><span class="si-icon">📍</span><div><div style="font-weight:600;font-size:14px">Ramani</div><div class="si-label">Eneo la nyumba</div><div class="si-status si-done">✓ Imewekwa</div></div></div>
        <div class="status-item"><span class="si-icon">⭐</span><div><div style="font-weight:600;font-size:14px">Rating</div><div class="si-label">Maoni ya wapangaji</div><div class="si-status si-none" id="ratingSt">— Bado hujapata</div></div></div>
      </div>
      <div class="dash-panel">
        <h3 style="font-weight:700;margin-bottom:16px">Hatua Zinazobaki</h3>
        <div style="display:flex;flex-direction:column;gap:12px">
          <div style="display:flex;align-items:center;gap:16px;padding:16px;background:var(--bg);border-radius:10px">
            <span style="font-size:24px">📧</span>
            <div style="flex:1"><strong style="font-size:14px">Thibitisha Barua Pepe</strong><p style="font-size:13px;color:var(--gray)">Bonyeza kiungo kilichotumwa kwa barua pepe yako</p></div>
            <button class="lt-btn" onclick="showToast('Barua pepe ya uthibitisho imetumwa!','success')">Tuma Tena</button>
          </div>
          <div style="display:flex;align-items:center;gap:16px;padding:16px;background:#fdf3e3;border-radius:10px;border:1px solid rgba(212,146,42,0.3)">
            <span style="font-size:24px">🔍</span>
            <div style="flex:1"><strong style="font-size:14px">Hati za Nyumba Zinapitiwa</strong><p style="font-size:13px;color:var(--gray)">Timu yetu inaangalia hati ulizopakia. Muda: masaa 24-48</p></div>
            <span style="background:#fdf3e3;color:var(--gold);font-size:12px;font-weight:700;padding:4px 10px;border-radius:100px">Inasubiri</span>
          </div>
        </div>
        <div style="margin-top:24px;padding:20px;background:linear-gradient(135deg,var(--green-pale),#c8eedd);border-radius:12px;text-align:center">
          <div style="font-size:32px;margin-bottom:8px">🏆</div>
          <strong>Badge ya Trusted Landlord</strong>
          <p style="font-size:13px;color:var(--gray);margin-top:4px">Kamilisha hatua 2 zinazobaki ili upate badge na kuonekana juu kwenye matokeo</p>
        </div>
      </div>
    </div>

    <!-- PROFILE PANEL -->
    <div id="panel-profile" style="display:none">
      <div class="dash-header"><h1>Wasifu Wangu</h1></div>
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
        <div class="dash-panel">
          <h3 style="font-weight:700;margin-bottom:20px">Taarifa Binafsi</h3>
          <div class="form-group"><label class="form-label">Jina Kamili</label><input class="form-control" id="profName" value="Mama Asha"></div>
          <div class="form-group"><label class="form-label">Simu</label><input class="form-control" id="profPhone" value="0712 345 678"></div>
          <div class="form-group"><label class="form-label">Barua Pepe</label><input class="form-control" id="profEmail" value="mama.asha@email.com"></div>
          <div class="form-group"><label class="form-label">Mkoa</label>
            <select class="form-control"><option selected>Dar es Salaam</option><option>Dodoma</option></select>
          </div>
          <button class="btn-full" onclick="showToast('Taarifa zimehifadhiwa ✓')">Hifadhi Mabadiliko</button>
        </div>
        <div class="dash-panel">
          <h3 style="font-weight:700;margin-bottom:20px">Usalama</h3>
          <div class="form-group"><label class="form-label">Nywila ya Sasa</label><input class="form-control" type="password" placeholder="••••••••"></div>
          <div class="form-group"><label class="form-label">Nywila Mpya</label><input class="form-control" type="password" placeholder="••••••••"></div>
          <div class="form-group"><label class="form-label">Rudia Nywila Mpya</label><input class="form-control" type="password" placeholder="••••••••"></div>
          <button class="btn-full" onclick="showToast('Nywila imebadilishwa ✓')">Badilisha Nywila</button>
        </div>
      </div>
    </div>

    <!-- COMMISSION PANEL -->
    <div id="panel-commission" style="display:none">
      <div class="dash-header"><h1>Commission</h1><p style="color:var(--gray)">Ufuatiliaji wa commission zako</p></div>
      <div class="stats-row" style="grid-template-columns:repeat(3,1fr)">
        <div class="stat-card"><div class="sc-icon">💵</div><div class="sc-value">TZS 420K</div><div class="sc-label">Jumla ya Mwezi</div></div>
        <div class="stat-card"><div class="sc-icon">📊</div><div class="sc-value">10%</div><div class="sc-label">Kiwango cha Commission</div></div>
        <div class="stat-card"><div class="sc-icon">🏠</div><div class="sc-value">3</div><div class="sc-label">Nyumba Zinazolipa</div></div>
      </div>
      <div class="dash-panel">
        <table class="listing-table" style="width:100%">
          <thead><tr><th>Nyumba</th><th>Mpangishaji</th><th>Kodi</th><th>Commission (10%)</th><th>Tarehe</th><th>Hali</th></tr></thead>
          <tbody>
            ${[
              {p:'Mbezi Beach House',l:'Mzee Juma',r:350000,d:'Mar 1, 2025',paid:true},
              {p:'Sinza Bedsitter',l:'Mama Asha',r:180000,d:'Mar 1, 2025',paid:true},
              {p:'Ubungo Apartment',l:'Bwana Hassan',r:650000,d:'Mar 1, 2025',paid:false},
            ].map(c=>`<tr>
              <td><strong>${c.p}</strong></td>
              <td style="color:var(--gray);font-size:13px">${c.l}</td>
              <td>TZS ${c.r.toLocaleString()}</td>
              <td style="color:var(--green);font-weight:700">TZS ${(c.r*0.1).toLocaleString()}</td>
              <td style="color:var(--gray);font-size:13px">${c.d}</td>
              <td><span class="lt-status ${c.paid?'lt-active':'lt-pending'}">${c.paid?'Imelipwa':'Inasubiri'}</span></td>
            </tr>`).join('')}
          </tbody>
        </table>
      </div>
    </div>

  </main>
</div>

<script src="app.js"></script>
<script>
const MOCK_REQS = [
  {name:'Joseph Makwela',phone:'0754 321 098',prop:'Mbezi Beach House',date:'Leo 09:15',emoji:'🏡'},
  {name:'Fatuma Ally',phone:'0712 876 543',prop:'Sinza Bedsitter',date:'Jana 14:30',emoji:'🏢'},
  {name:'Ali Hassan',phone:'0687 234 567',prop:'Mbezi Beach House',date:'Jana 09:00',emoji:'🏡'},
  {name:'Grace Mwangi',phone:'0765 432 109',prop:'Ubungo Apartment',date:'Mar 3, 2025',emoji:'🏙️'},
  {name:'Salim Bakari',phone:'0723 456 789',prop:'Sinza Bedsitter',date:'Mar 2, 2025',emoji:'🏢'},
];

const MOCK_PROPS = [
  {emoji:'🏡',title:'Nyumba ya Mbezi Beach',area:'Mbezi, DSM',price:350000,status:'active',tenants:2},
  {emoji:'🏢',title:'Sinza Bedsitter',area:'Sinza, DSM',price:180000,status:'active',tenants:1},
  {emoji:'🏙️',title:'Ubungo Apartment',area:'Ubungo, DSM',price:650000,status:'pending',tenants:0},
];

const MOCK_PAYMENTS = [
  {tenant:'Joseph Makwela',prop:'Mbezi Beach House',amount:350000,date:'Mar 1, 2025',method:'M-Pesa',status:'paid'},
  {tenant:'Fatuma Ally',prop:'Sinza Bedsitter',amount:180000,date:'Mar 1, 2025',method:'M-Pesa',status:'paid'},
  {tenant:'Ali Hassan',prop:'Mbezi Beach House',amount:350000,date:'Feb 1, 2025',method:'M-Pesa',status:'paid'},
  {tenant:'Grace Mwangi',prop:'Ubungo Apartment',amount:650000,date:'Mar 5, 2025',method:'M-Pesa',status:'pending'},
];

function init() {
  const user = getUser() || {name:'Mama Asha',role:'landlord',verified:['simu','nida','hati']};
  const roles = {landlord:'Mpangishaji',tenant:'Mpangaji',agent:'Dalali'};
  document.getElementById('dashGreet').textContent = 'Habari, ' + user.name + ' 👋';
  document.getElementById('dashRole').textContent = (roles[user.role]||'Mpangishaji') + ' · Dar es Salaam';
  if(user.role !== 'agent') document.getElementById('commLink').style.display = 'none';
  if(new URLSearchParams(location.search).get('welcome')) {
    document.getElementById('welcomeBanner').style.display = 'flex';
  }

  // Mini listings
  document.getElementById('miniListings').innerHTML = MOCK_PROPS.map(p=>`
    <tr>
      <td><div class="lt-img">${p.emoji}</div></td>
      <td><strong style="font-size:14px">${p.title}</strong><div style="font-size:12px;color:var(--gray)">${p.area}</div></td>
      <td style="font-size:14px">${p.tenants}</td>
      <td style="font-weight:700;color:var(--green)">TZS ${p.price.toLocaleString()}</td>
      <td><span class="lt-status ${p.status==='active'?'lt-active':'lt-pending'}">${p.status==='active'?'Hai':'Inasubiri'}</span></td>
    </tr>`).join('');

  // All listings table
  document.getElementById('allListingsTable').innerHTML = MOCK_PROPS.map(p=>`
    <tr>
      <td><div class="lt-img">${p.emoji}</div></td>
      <td><strong>${p.title}</strong></td>
      <td style="color:var(--gray);font-size:13px">${p.area}</td>
      <td style="font-weight:700;color:var(--green)">TZS ${p.price.toLocaleString()}</td>
      <td><span class="lt-status ${p.status==='active'?'lt-active':'lt-pending'}">${p.status==='active'?'Hai':'Inasubiri'}</span></td>
      <td>${p.tenants} mpangaji</td>
      <td><div class="lt-actions"><button class="lt-btn" onclick="showToast('Inafungua nyumba...')">Hariri</button><button class="lt-btn" onclick="showToast('Chumba kimefungwa','error')">Funga</button></div></td>
    </tr>`).join('');

  // Requests
  const reqHtml = MOCK_REQS.map((r,i)=>`
    <div class="notif-item">
      <span class="notif-icon">${r.emoji}</span>
      <div style="flex:1">
        <div class="notif-text">${r.name}</div>
        <div class="notif-time">${r.prop} · ${r.date} · ${r.phone}</div>
      </div>
      <div style="display:flex;gap:6px">
        <button class="lt-btn" style="background:var(--green);color:white;border-color:var(--green)" onclick="approveReq(this,'${r.name}')">Kubali</button>
        <button class="lt-btn" onclick="this.closest('.notif-item').style.opacity='0.4'">Kataa</button>
      </div>
    </div>`).join('');
  document.getElementById('reqList').innerHTML = reqHtml;
  document.getElementById('requestsList').innerHTML = reqHtml;

  // Payments
  document.getElementById('paymentsList').innerHTML = `
    <table class="listing-table" style="width:100%">
      <thead><tr><th>Mpangaji</th><th>Nyumba</th><th>Kiasi</th><th>Njia</th><th>Tarehe</th><th>Hali</th><th>Risiti</th></tr></thead>
      <tbody>${MOCK_PAYMENTS.map(p=>`
        <tr>
          <td><strong>${p.tenant}</strong></td>
          <td style="color:var(--gray);font-size:13px">${p.prop}</td>
          <td style="font-weight:700;color:var(--green)">TZS ${p.amount.toLocaleString()}</td>
          <td style="font-size:13px">${p.method}</td>
          <td style="color:var(--gray);font-size:13px">${p.date}</td>
          <td><span class="lt-status ${p.status==='paid'?'lt-active':'lt-pending'}">${p.status==='paid'?'Imelipwa':'Inasubiri'}</span></td>
          <td><button class="lt-btn" onclick="showToast('Risiti inashushwa...')">PDF</button></td>
        </tr>`).join('')}
      </tbody>
    </table>`;

  // Recent payments
  document.getElementById('recentPayments').innerHTML = MOCK_PAYMENTS.slice(0,3).map(p=>`
    <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border)">
      <span style="font-size:20px">💰</span>
      <div style="flex:1"><div style="font-weight:600;font-size:13px">${p.tenant} – ${p.prop}</div><div style="font-size:12px;color:var(--gray)">${p.date} · ${p.method}</div></div>
      <div style="font-weight:800;color:var(--green);font-size:14px">+TZS ${p.amount.toLocaleString()}</div>
    </div>`).join('');

  // Verify
  document.getElementById('verifyStatus').innerHTML = ['simu','nida','hati','ramani'].map(v=>`
    <div style="display:flex;align-items:center;gap:10px;padding:8px 0;border-bottom:1px solid var(--border)">
      <span style="${user.verified?.includes(v)?'color:var(--green)':'color:var(--gray-light)'};font-size:16px">${user.verified?.includes(v)?'✓':'○'}</span>
      <span style="font-size:13px">${VERIFICATION_LABELS[v]}</span>
      <span style="margin-left:auto;font-size:11px;font-weight:700;${user.verified?.includes(v)?'color:var(--green)':'color:var(--gold)'}">${user.verified?.includes(v)?'IMEKAMILIKA':'INASUBIRI'}</span>
    </div>`).join('');
}

function showPanel(name) {
  document.querySelectorAll('[id^="panel-"]').forEach(p => p.style.display = 'none');
  document.getElementById('panel-'+name).style.display = 'block';
  document.querySelectorAll('.sn-link').forEach(l => l.classList.remove('active'));
  event.currentTarget?.classList.add('active');
}

function approveReq(btn, name) {
  btn.closest('.notif-item').style.background = 'var(--green-pale)';
  btn.closest('.notif-item').querySelector('.notif-text').style.color = 'var(--green)';
  showToast(name + ' amekubaliwa! SMS imetumwa. ✓');
  btn.remove();
}

function showAddProp() { document.getElementById('addPropForm').style.display = 'block'; document.getElementById('addPropForm').scrollIntoView({behavior:'smooth'}); }
function hideAddProp() { document.getElementById('addPropForm').style.display = 'none'; }
function saveProperty() {
  const title = document.getElementById('newTitle').value;
  if(!title) { showToast('Weka jina la nyumba','error'); return; }
  showToast('Nyumba "'+title+'" imeongezwa! Inapitiwa na timu yetu. ✓');
  hideAddProp();
}

function showPreview(inputId, previewId) {
  const input = document.getElementById(inputId);
  const preview = document.getElementById(previewId);
  if(!input||!preview) return;
  preview.innerHTML = '';
  [...input.files].forEach(file => {
    if(!file.type.startsWith('image/')) return;
    const reader = new FileReader();
    reader.onload = e => { const img = document.createElement('img'); img.src = e.target.result; img.className = 'preview-img'; preview.appendChild(img); };
    reader.readAsDataURL(file);
  });
}

window.showPanel = showPanel;
window.approveReq = approveReq;
window.showAddProp = showAddProp;
window.hideAddProp = hideAddProp;
window.saveProperty = saveProperty;
window.showPreview = showPreview;

init();
</script>
</body>
</html>
