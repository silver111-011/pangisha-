<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Jiandikishe – Pangisha</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body style="background:var(--bg)">
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="index.html" class="logo"><span class="logo-mark">P</span><span class="logo-text">Pangisha</span></a>
    <div class="nav-actions"><a href="login.html" class="btn-ghost">Tayari una akaunti? Ingia</a></div>
  </div>
</nav>

<div style="max-width:560px;margin:auto;padding:40px 24px 80px">
  <!-- STEP INDICATOR -->
  <div class="wizard-steps" id="wizardSteps">
    <div class="wstep active"><div class="ws-dot">1</div><div class="ws-label">Jukumu</div></div>
    <div class="wstep"><div class="ws-dot">2</div><div class="ws-label">Taarifa</div></div>
    <div class="wstep"><div class="ws-dot">3</div><div class="ws-label">Thibitisha</div></div>
    <div class="wstep"><div class="ws-dot">4</div><div class="ws-label">Usalama</div></div>
  </div>

  <!-- STEP 1: ROLE -->
  <div class="wizard-panel" id="step1">
    <div class="auth-card">
      <div class="auth-logo"><span class="logo-mark" style="width:48px;height:48px;font-size:24px;margin:auto">P</span></div>
      <h2 class="auth-title">Karibu Pangisha</h2>
      <p class="auth-sub">Chagua jukumu lako kwenye mfumo</p>
      <div class="role-tabs">
        <div class="role-tab" id="roleT" onclick="selectRole('tenant')">
          <div class="rt-icon">🏠</div>
          <div class="rt-label">Mpangaji</div>
          <div style="font-size:10px;color:var(--gray);margin-top:2px">Natafuta</div>
        </div>
        <div class="role-tab" id="roleL" onclick="selectRole('landlord')">
          <div class="rt-icon">🔑</div>
          <div class="rt-label">Mpangishaji</div>
          <div style="font-size:10px;color:var(--gray);margin-top:2px">Nina nyumba</div>
        </div>
        <div class="role-tab" id="roleA" onclick="selectRole('agent')">
          <div class="rt-icon">🤝</div>
          <div class="rt-label">Dalali</div>
          <div style="font-size:10px;color:var(--gray);margin-top:2px">Nasaidia</div>
        </div>
      </div>
      <div id="roleDesc" style="background:var(--bg);border-radius:10px;padding:16px;margin-bottom:24px;font-size:14px;color:var(--gray);display:none"></div>
      <button class="btn-full" id="nextRole" onclick="goStep2()" disabled>Endelea →</button>
      <div class="divider">au</div>
      <a href="login.html" class="btn-outline" style="display:block;text-align:center">Ingia kwa Akaunti iliyopo</a>
    </div>
  </div>

  <!-- STEP 2: PERSONAL INFO -->
  <div class="wizard-panel" id="step2" style="display:none">
    <div class="auth-card">
      <h2 class="auth-title">Taarifa Binafsi</h2>
      <p class="auth-sub">Taarifa zako zitatumika kuthibitisha utambulisho wako</p>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Jina la Kwanza <span>*</span></label>
          <input class="form-control" placeholder="Jina lako" id="fName">
        </div>
        <div class="form-group">
          <label class="form-label">Jina la Ukoo <span>*</span></label>
          <input class="form-control" placeholder="Ukoo wako" id="lName">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Namba ya Simu <span>*</span></label>
        <div class="input-group">
          <input class="form-control" placeholder="0712 345 678" id="phone" maxlength="10">
          <div class="input-addon"><button class="input-btn" onclick="sendOTP()">Tuma OTP</button></div>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Barua Pepe</label>
        <input class="form-control" type="email" placeholder="jina@email.com" id="email">
      </div>
      <div class="form-group">
        <label class="form-label">Namba ya NIDA <span>*</span></label>
        <input class="form-control" placeholder="NIDA-XXXX-XXXX-XXXX" id="nida" maxlength="19">
        <div style="font-size:12px;color:var(--gray);margin-top:4px">Namba yako ya NIDA itahakikishwa moja kwa moja</div>
      </div>
      <div class="form-group">
        <label class="form-label">Picha ya NIDA <span>*</span></label>
        <div class="upload-area" onclick="document.getElementById('nidaImg').click()">
          <input type="file" id="nidaImg" accept="image/*" style="display:none" onchange="showPreview('nidaImg','nidaPrev')">
          <div class="upload-icon">🪪</div>
          <div class="upload-label">Pakia picha ya NIDA yako</div>
          <div class="upload-sub">PNG, JPG hadi 10MB</div>
        </div>
        <div class="upload-preview" id="nidaPrev"></div>
      </div>
      <div class="form-group">
        <label class="form-label">Selfie (Picha Yako Mwenyewe) <span>*</span></label>
        <div class="upload-area" onclick="document.getElementById('selfieImg').click()">
          <input type="file" id="selfieImg" accept="image/*" style="display:none" onchange="showPreview('selfieImg','selfiePrev')">
          <div class="upload-icon">🤳</div>
          <div class="upload-label">Piga picha yako sasa</div>
          <div class="upload-sub">Hakikisha uso wako unaonekana vizuri</div>
        </div>
        <div class="upload-preview" id="selfiePrev"></div>
      </div>
      <div style="display:flex;gap:12px">
        <button class="btn-outline" style="flex:1" onclick="showStep(0)">← Rudi</button>
        <button class="btn-full" style="flex:2" onclick="goStep3()">Endelea →</button>
      </div>
    </div>
  </div>

  <!-- STEP 3: VERIFY PHONE -->
  <div class="wizard-panel" id="step3" style="display:none">
    <div class="auth-card">
      <div style="text-align:center">
        <div style="font-size:48px;margin-bottom:16px">📱</div>
        <h2 class="auth-title">Thibitisha Simu Yako</h2>
        <p class="auth-sub">Namba ya siri (OTP) imetumwa kwa simu yako. Ingiza hapa:</p>
        <div class="otp-boxes">
          <input class="otp-box" maxlength="1" id="otp1">
          <input class="otp-box" maxlength="1" id="otp2">
          <input class="otp-box" maxlength="1" id="otp3">
          <input class="otp-box" maxlength="1" id="otp4">
          <input class="otp-box" maxlength="1" id="otp5">
          <input class="otp-box" maxlength="1" id="otp6">
        </div>
        <p style="font-size:13px;color:var(--gray);margin-bottom:24px">Hukupata? <a href="#" style="color:var(--green)" onclick="sendOTP()">Tuma tena</a></p>
        <button class="btn-full" onclick="verifyOTP()">Thibitisha →</button>
        <div style="margin-top:16px">
          <button class="btn-outline" onclick="showStep(1)">← Rudi</button>
        </div>
      </div>
    </div>
  </div>

  <!-- STEP 4: PASSWORD + PROPERTY (landlord/agent) -->
  <div class="wizard-panel" id="step4" style="display:none">
    <div class="auth-card">
      <h2 class="auth-title">Weka Nywila</h2>
      <p class="auth-sub">Nywila salama itakuinda kwenye akaunti yako</p>
      <div class="form-group">
        <label class="form-label">Nywila <span>*</span></label>
        <input class="form-control" type="password" placeholder="Angalau herufi 8" id="pass">
      </div>
      <div class="form-group">
        <label class="form-label">Rudia Nywila <span>*</span></label>
        <input class="form-control" type="password" placeholder="Rudia nywila" id="pass2">
      </div>

      <!-- PROPERTY SECTION (shown for landlord/agent) -->
      <div id="propertySection" style="display:none">
        <div style="border-top:1px solid var(--border);margin:24px 0;padding-top:24px">
          <h3 style="font-weight:700;font-size:16px;margin-bottom:4px">Taarifa za Nyumba</h3>
          <p style="font-size:13px;color:var(--gray);margin-bottom:20px">Unaweza kuongeza nyumba zaidi baadaye kwenye dashibodi yako.</p>
          <div class="form-group">
            <label class="form-label">Mkoa <span>*</span></label>
            <select class="form-control" id="propRegion">
              <option value="">Chagua mkoa...</option>
              <option>Dar es Salaam</option><option>Dodoma</option><option>Mwanza</option>
              <option>Arusha</option><option>Moshi</option><option>Mbeya</option>
              <option>Zanzibar</option><option>Tanga</option><option>Morogoro</option>
            </select>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label class="form-label">Wilaya</label>
              <input class="form-control" placeholder="Mfano: Kinondoni" id="propDistrict">
            </div>
            <div class="form-group">
              <label class="form-label">Mtaa</label>
              <input class="form-control" placeholder="Mfano: Mbezi" id="propStreet">
            </div>
          </div>
          <div class="form-group">
            <label class="form-label">Picha za Nyumba <span>*</span></label>
            <div class="upload-area" onclick="document.getElementById('propImgs').click()">
              <input type="file" id="propImgs" accept="image/*" multiple style="display:none" onchange="showPreview('propImgs','propImgPrev',true)">
              <div class="upload-icon">📸</div>
              <div class="upload-label">Pakia picha za nyumba (angalau 3)</div>
              <div class="upload-sub">PNG, JPG hadi 10MB kila moja</div>
            </div>
            <div class="upload-preview" id="propImgPrev"></div>
          </div>
          <div class="form-group">
            <label class="form-label">Hati ya Umiliki / Thibitisho <span>*</span></label>
            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:12px">
              <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer"><input type="radio" name="docType" value="tanesco"> Mkataba wa TANESCO (Umeme)</label>
              <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer"><input type="radio" name="docType" value="maji"> Mkataba wa Maji</label>
              <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer"><input type="radio" name="docType" value="hati"> Hati ya Nyumba / Ardhi</label>
              <label style="display:flex;align-items:center;gap:8px;font-size:14px;cursor:pointer"><input type="radio" name="docType" value="barua"> Barua ya Serikali ya Mtaa</label>
            </div>
            <div class="upload-area" onclick="document.getElementById('docImg').click()">
              <input type="file" id="docImg" accept="image/*,.pdf" style="display:none" onchange="showPreview('docImg','docPrev')">
              <div class="upload-icon">📄</div>
              <div class="upload-label">Pakia hati yako</div>
              <div class="upload-sub">PNG, JPG, au PDF hadi 10MB</div>
            </div>
            <div class="upload-preview" id="docPrev"></div>
          </div>
        </div>
      </div>

      <div style="display:flex;gap:12px">
        <button class="btn-outline" style="flex:1" onclick="showStep(2)">← Rudi</button>
        <button class="btn-full" style="flex:2" onclick="completeReg()">Maliza Usajili ✓</button>
      </div>
    </div>
  </div>
</div>

<script src="app.js"></script>
<script>
let selectedRole = '';
let currentStep = 0;

const params = new URLSearchParams(location.search);
if(params.get('role')) selectRole(params.get('role'));

function selectRole(role) {
  selectedRole = role;
  ['T','L','A'].forEach(r => document.getElementById('role'+r).classList.remove('active'));
  const descs = {
    tenant:'Unatafuta nyumba ya kupanga. Utaweza kutafuta nyumba, kutuma maombi, na kulipa kodi kupitia M-Pesa.',
    landlord:'Una nyumba moja au zaidi za kupangisha. Utaweza ku-post vyumba, kupokea maombi, na kusimamia malipo.',
    agent:'Unafanya kazi kama dalali. Utaweza kusimamia nyumba za wenyewe na kupata commission.'
  };
  const roleMap = {tenant:'T',landlord:'L',agent:'A'};
  document.getElementById('role'+roleMap[role]).classList.add('active');
  const desc = document.getElementById('roleDesc');
  desc.style.display = 'block';
  desc.textContent = descs[role];
  document.getElementById('nextRole').disabled = false;
}

function goStep2() {
  if(!selectedRole) return;
  showStep(1);
  if(selectedRole!=='tenant') {
    document.getElementById('propertySection').style.display = 'block';
  }
}

function sendOTP() {
  const ph = document.getElementById('phone')?.value;
  if(!ph || ph.length < 9) { showToast('Weka namba ya simu sahihi','error'); return; }
  showToast('OTP imetumwa kwa '+ph,'success');
}

function goStep3() {
  const fn = document.getElementById('fName')?.value;
  const ph = document.getElementById('phone')?.value;
  const nida = document.getElementById('nida')?.value;
  if(!fn || !ph || !nida) { showToast('Jaza taarifa zote zinazohitajika','error'); return; }
  showStep(2);
  setupOTP();
}

function verifyOTP() {
  const code = ['otp1','otp2','otp3','otp4','otp5','otp6'].map(id=>document.getElementById(id).value).join('');
  if(code.length < 6) { showToast('Ingiza namba zote 6 za OTP','error'); return; }
  showToast('Simu imethibitishwa! ✓','success');
  setTimeout(()=>showStep(3), 800);
}

function completeReg() {
  const pass = document.getElementById('pass')?.value;
  const pass2 = document.getElementById('pass2')?.value;
  if(!pass || pass.length < 8) { showToast('Nywila lazima iwe na herufi 8 au zaidi','error'); return; }
  if(pass !== pass2) { showToast('Nywila hazilingani','error'); return; }
  const user = {
    name: (document.getElementById('fName')?.value||'') + ' ' + (document.getElementById('lName')?.value||''),
    phone: document.getElementById('phone')?.value,
    email: document.getElementById('email')?.value,
    role: selectedRole,
    verified: ['simu'],
    rating: null,
  };
  setUser(user);
  window.location.href = 'dashboard.html?welcome=1';
}

function showPreview(inputId, previewId, multiple) {
  const input = document.getElementById(inputId);
  const preview = document.getElementById(previewId);
  if(!input||!preview) return;
  preview.innerHTML = '';
  [...input.files].forEach(file => {
    if(!file.type.startsWith('image/')) {
      preview.innerHTML = `<div style="font-size:13px;color:var(--green);margin-top:8px">📄 ${file.name}</div>`;
      return;
    }
    const reader = new FileReader();
    reader.onload = e => {
      const img = document.createElement('img');
      img.src = e.target.result;
      img.className = 'preview-img';
      preview.appendChild(img);
    };
    reader.readAsDataURL(file);
  });
}
window.showPreview = showPreview;

function showStep(step) {
  ['step1','step2','step3','step4'].forEach((id,i)=>{
    document.getElementById(id).style.display = i===step?'block':'none';
  });
  currentStep = step;
  document.querySelectorAll('.wstep').forEach((s,i)=>{
    s.classList.toggle('active',i===step);
    s.classList.toggle('done',i<step);
  });
}
window.showStep = showStep;
window.goStep2 = goStep2;
window.goStep3 = goStep3;
window.verifyOTP = verifyOTP;
window.completeReg = completeReg;
window.selectRole = selectRole;
window.sendOTP = sendOTP;
</script>
</body>
</html>
