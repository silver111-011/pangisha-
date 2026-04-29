<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ingia – Pangisha</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Syne:wght@700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body style="background:var(--bg)">
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="index.html" class="logo"><span class="logo-mark">P</span><span class="logo-text">Pangisha</span></a>
    <div class="nav-actions"><a href="register.html" class="btn-primary-sm">Jiandikishe</a></div>
  </div>
</nav>

<div class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <span class="logo-mark" style="width:56px;height:56px;font-size:28px;margin:auto;display:flex;align-items:center;justify-content:center">P</span>
    </div>
    <h2 class="auth-title">Karibu Tena</h2>
    <p class="auth-sub">Ingia kwenye akaunti yako ya Pangisha</p>

    <div id="loginAlert"></div>

    <div class="form-group">
      <label class="form-label">Namba ya Simu au Barua Pepe <span>*</span></label>
      <input class="form-control" placeholder="0712 345 678 au jina@email.com" id="loginId">
    </div>
    <div class="form-group">
      <label class="form-label">Nywila <span>*</span></label>
      <input class="form-control" type="password" placeholder="Nywila yako" id="loginPass">
    </div>
    <div style="text-align:right;margin-bottom:20px">
      <a href="#" style="font-size:13px;color:var(--green)">Umesahau nywila?</a>
    </div>
    <button class="btn-full" onclick="doLogin()">Ingia →</button>
    <div class="divider">au ingia haraka</div>
    <button class="btn-outline" onclick="demoLogin('landlord')" style="margin-bottom:10px">🔑 Demo: Ingia kama Mpangishaji</button>
    <button class="btn-outline" onclick="demoLogin('tenant')" style="margin-bottom:10px">🏠 Demo: Ingia kama Mpangaji</button>
    <button class="btn-outline" onclick="demoLogin('agent')">🤝 Demo: Ingia kama Dalali</button>
    <p style="text-align:center;font-size:14px;color:var(--gray);margin-top:24px">Huna akaunti? <a href="register.html" style="color:var(--green);font-weight:600">Jiandikishe Bure</a></p>
  </div>
</div>

<script src="app.js"></script>
<script>
function doLogin() {
  const id = document.getElementById('loginId').value;
  const pass = document.getElementById('loginPass').value;
  if(!id||!pass) { document.getElementById('loginAlert').innerHTML='<div class="alert alert-error">Jaza namba ya simu na nywila</div>'; return; }
  demoLogin('landlord');
}
function demoLogin(role) {
  const names = {landlord:'Mama Asha',tenant:'Joseph Makwela',agent:'Dalali Rama'};
  setUser({name:names[role],role,phone:'0712345678',verified:['simu','nida','hati'],rating:4.8});
  window.location.href = 'dashboard.html';
}
window.doLogin = doLogin;
window.demoLogin = demoLogin;
</script>
</body>
</html>
