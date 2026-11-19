@php
    $redirect_form = session('form', (old('lrn') || old('first_name')) ? 'registerForm' : 'loginForm');
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Clash of Subject</title>
<meta name="theme-color" content="#0e1530">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="Clash of Subject">
<link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
<link rel="icon" type="image/png" sizes="64x64" href="{{ asset('icons/favicon-64.png') }}">
<link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@550;700;800&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }

:root {
  --gold: #f0c030;
  --gold-dim: #7a6000;
  --blue-dark: #0e1530;
  --blue-mid: #1e2a50;
  --blue-deep: #090d1e;
  --text-dim: rgba(180,200,255,0.6);
  --text-muted: rgba(140,170,230,0.45);
}

body {
  font-family: 'Outfit', sans-serif;
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: #050308;
  overflow-x: hidden;
  overflow-y: auto;
  position: relative;
}

body[data-active-form="registerForm"],
body[data-active-form="forgotForm"],
body[data-active-form="resetForm"] {
  align-items: flex-start;
  overflow-y: auto;
}

/* ── BACKGROUND ── */
#bgCanvas { position: fixed; inset: 0; z-index: 0; }

.scanlines {
  position: fixed; inset: 0; z-index: 4; pointer-events: none;
  background: repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(0,0,0,0.18) 2px, rgba(0,0,0,0.18) 4px);
}
.vignette {
  position: fixed; inset: 0; z-index: 5; pointer-events: none;
  background: radial-gradient(ellipse at center, transparent 50%, rgba(0,0,0,0.82) 100%);
}
.embers { position: fixed; inset: 0; z-index: 3; pointer-events: none; }
.ember {
  position: absolute; width: 4px; height: 4px;
  background: #f08000; animation: emberUp linear infinite; opacity: 0;
}
@keyframes emberUp {
  0%   { opacity: 0; transform: translate(0,0); }
  10%  { opacity: 1; }
  80%  { opacity: 0.7; }
  100% { opacity: 0; transform: translate(var(--ex), var(--ey)); }
}

/* ── BATS ── */
.bat-wrap { position: fixed; z-index: 3; animation: batFly linear infinite; pointer-events: none; }
@keyframes batFly { from { left: -60px; } to { left: calc(100vw + 60px); } }
.bat-sprite { width: 24px; height: 12px; position: relative; animation: batFlap 0.25s steps(2) infinite; }
@keyframes batFlap { 0% { transform: scaleY(1); } 50% { transform: scaleY(-0.4); } 100% { transform: scaleY(1); } }
.bat-sprite::before, .bat-sprite::after {
  content: ''; position: absolute; width: 10px; height: 8px;
  background: #0a0612; clip-path: polygon(0 100%, 50% 0, 100% 80%, 60% 60%, 40% 60%); top: 0;
}
.bat-sprite::before { left: 0; }
.bat-sprite::after  { right: 0; transform: scaleX(-1); }

/* ── CARD ── */
.card-wrap {
  position: relative;
  z-index: 10;
  width: 420px;
  max-width: 96vw;
  max-height: 100vh;
  overflow: visible;
  padding: 8px 10px;
}

body[data-active-form="registerForm"] .card-wrap,
body[data-active-form="forgotForm"] .card-wrap,
body[data-active-form="resetForm"] .card-wrap {
  max-height: none;
}

.card {
  background: var(--blue-dark);
  position: relative;
  padding: 22px 30px 24px;
  border: 3px solid var(--blue-mid);
  box-shadow: 0 0 0 1px var(--gold), 0 0 40px rgba(240,160,0,0.18), inset 0 0 80px rgba(0,0,30,0.6);
}
.card::before {
  content: '';
  position: absolute; top: -1px; left: 6px; right: 6px; height: 2px;
  background: linear-gradient(90deg, transparent, var(--gold), transparent);
}

.corner { position: absolute; width: 10px; height: 10px; background: var(--gold); z-index: 13; }
.corner.tl { top: -5px; left: -5px; }
.corner.tr { top: -5px; right: -5px; }
.corner.bl { bottom: -5px; left: -5px; }
.corner.br { bottom: -5px; right: -5px; }

.crest-title {
  font-family: 'Cinzel', serif;
  font-size: 24px; color: var(--gold); text-align: center;
  letter-spacing: 0.12em; line-height: 1.35; margin-bottom: 4px;
  text-shadow: 3px 3px 0 #7a5000, 0 0 20px rgba(240,192,0,0.5);
  font-weight: 700;
}
.crest-sub {
  font-family: 'Outfit', sans-serif;
  font-size: 14px; color: rgba(180,200,255,0.55);
  text-align: center; letter-spacing: 0.25em; margin-bottom: 12px;
  font-weight: 400;
  text-transform: uppercase;
}
.divider { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; }
.divider-line { flex: 1; height: 2px; background: linear-gradient(90deg, transparent, #2a3860, var(--gold), #2a3860, transparent); }
.divider-gem { width: 10px; height: 10px; background: var(--gold); transform: rotate(45deg); box-shadow: 0 0 8px rgba(240,192,0,0.6); }

/* ── TABS ── */
.tabs { display: flex; gap: 0; margin-bottom: 12px; border: 2px solid var(--blue-mid); }
.tab-btn {
  flex: 1; padding: 8px 6px; border: none;
  background: #0b1228; color: rgba(180,200,255,0.45);
  font-family: 'Outfit', sans-serif; font-size: 12px; font-weight: 600;
  letter-spacing: 0.1em; cursor: pointer; transition: all 0.1s steps(1); line-height: 1.6;
}
.tab-btn:first-child { border-right: 2px solid var(--blue-mid); }
.tab-btn.active { background: var(--gold); color: #0a0e1a; text-shadow: none; }
.tab-btn:not(.active):hover { background: #151e3a; color: rgba(240,192,48,0.8); }

/* ── PANELS ── */
.panel { display: none; }
.panel.active { display: block; }
.login-subform { display: none; }
.login-subform.active { display: block; }

/* ── FIELDS ── */
.field { margin-bottom: 10px; }
.field label {
  display: flex; align-items: center; gap: 8px;
  font-family: 'Outfit', sans-serif; font-size: 11px; font-weight: 600;
  letter-spacing: 0.1em; color: var(--text-dim); margin-bottom: 5px; text-transform: uppercase;
}
.field input, .field select {
  width: 100%; background: var(--blue-deep);
  border: 2px solid var(--blue-mid); padding: 10px 14px 10px 42px;
  color: rgba(180,200,255,0.75); font-family: 'Outfit', sans-serif;
  font-size: 15px; outline: none; letter-spacing: 0.08em;
  transition: border-color 0.1s steps(1), background 0.1s steps(1);
}
.field input::placeholder { color: rgba(100,130,200,0.3); }
.field input:focus, .field select:focus {
  border-color: var(--gold); background: #0b1025; color: rgba(220,235,255,0.9);
}
.field select { appearance: none; -webkit-appearance: none; cursor: pointer; }
.field select option { background: #0e1530; color: rgba(180,200,255,0.85); }

.input-wrap { position: relative; }
.input-icon {
  position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
  font-size: 15px; pointer-events: none; z-index: 1; color: rgba(100,130,200,0.5);
}

.name-row { display: flex; gap: 10px; }
.name-row .field { flex: 1; }

.pw-wrap { position: relative; }
.pw-wrap input { padding-right: 46px; }
.pw-toggle {
  position: absolute; right: 13px; top: 50%; transform: translateY(-50%);
  background: none; border: none; cursor: pointer;
  color: rgba(100,130,200,0.4); transition: color 0.1s steps(1);
  display: flex; align-items: center;
}
.pw-toggle:hover { color: var(--gold); }

.strength-row { display: flex; gap: 3px; margin-top: 7px; }
.s-seg { flex: 1; height: 5px; background: rgba(30,42,80,0.8); transition: background 0.1s steps(1); }
.s-seg.s1 { background: #c01020; }
.s-seg.s3 { background: #a08000; }
.s-seg.s4 { background: #20a030; }
.s-label { font-size: 14px; color: rgba(180,200,255,0.4); text-align: right; margin-top: 3px; }
.password-hint { font-size: 12px; color: var(--text-muted); margin-top: 5px; }

.forgot-row { display: flex; justify-content: flex-end; margin: -3px 0 12px; }
.forgot-link { font-size: 16px; color: var(--text-muted); cursor: pointer; text-decoration: none; letter-spacing: 0.06em; }
.forgot-link:hover { color: var(--gold); }

/* ── BUTTON ── */
.btn-submit {
  width: 100%; padding: 9px 12px; border: none;
  background: var(--gold); color: #0a0e1a;
  font-family: 'Cinzel', serif; font-size: 15px;
  font-weight: 700; letter-spacing: 0.12em; cursor: pointer;
  text-transform: uppercase; line-height: 1.5;
  box-shadow: 4px 4px 0 var(--gold-dim), 0 0 20px rgba(240,192,0,0.25);
  transition: all 0.05s steps(1);
}
.btn-submit:hover {
  background: #ffe050;
  box-shadow: 6px 6px 0 var(--gold-dim), 0 0 30px rgba(240,210,0,0.5);
  transform: translate(-1px,-1px);
}
.btn-submit:active { transform: translate(3px,3px); box-shadow: 1px 1px 0 var(--gold-dim); }

.card-footer {
  text-align: center; margin-top: 12px; font-size: 17px;
  color: var(--text-muted); letter-spacing: 0.06em;
}
.card-footer a { color: var(--gold); cursor: pointer; text-decoration: none; font-weight: bold; }
.card-footer a:hover { text-decoration: underline; }

/* ===== TABLET RESPONSIVE (481px – 768px) ===== */
@media (min-width: 481px) and (max-width: 768px) {
  .card-wrap {
    width: 92vw;
    max-width: 460px;
    padding: 30px 10px;
  }
  .card { padding: 22px 28px 24px; }
  .crest-title { font-size: 22px; }
  .tab-btn { font-size: 11px; padding: 12px 6px; }
}

/* ===== MOBILE RESPONSIVE (≤480px) ===== */
@media (max-width: 480px) {
  body {
    align-items: center;
    min-height: 100vh;
    min-height: 100svh;
    overflow-y: auto;
    padding: 8px 0;
  }
  body[data-active-form="registerForm"],
  body[data-active-form="forgotForm"],
  body[data-active-form="resetForm"] {
    align-items: flex-start;
  }
  .card-wrap {
    width: 100%;
    max-width: 100%;
    max-height: none;
    padding: 8px 6px;
  }
  .card {
    padding: 18px 14px 20px;
    border-left: none;
    border-right: none;
  }
  .crest-title { font-size: 18px; }
  .crest-sub { font-size: 12px; letter-spacing: 0.12em; }
  .tab-btn { font-size: 10px; padding: 11px 4px; }
  .field input, .field select { font-size: 14px; padding: 9px 12px 9px 38px; }
  .input-icon { font-size: 13px; left: 10px; }
  .name-row { flex-direction: column; gap: 0; }
  .btn-submit { font-size: 12px; padding: 9px 12px; }
  .card-footer { font-size: 15px; }
  .strength-row { gap: 2px; }
}

@media (max-width: 480px) and (max-height: 600px) {
  body { align-items: flex-start; }
}

@media (max-width: 360px) {
  .card { padding: 18px 12px 22px; }
  .crest-title { font-size: 15px; letter-spacing: 0.06em; }
  .tabs { gap: 0; }
  .tab-btn { font-size: 9px; }
  .field label { font-size: 10px; }
}

/* ===== AUTHENTICATION DESIGN SYSTEM ===== */
:root {
  --gold: #f5c84b;
  --gold-dim: #806422;
  --blue-dark: #0c142b;
  --blue-mid: #2a385d;
  --blue-deep: #091126;
  --text-dim: #eef2ff;
  --text-muted: #a7b3cd;
}
body {
  min-height: 100vh;
  min-height: 100svh;
  display: grid;
  place-items: center;
  overflow-x: hidden;
  overflow-y: auto;
  padding: 28px 16px;
  background: #080e1f;
}
body[data-active-form="registerForm"],
body[data-active-form="forgotForm"],
body[data-active-form="resetForm"] {
  place-items: start center;
}
.scanlines {
  opacity: 0.35;
  background: repeating-linear-gradient(0deg, transparent 0 3px, rgba(0, 0, 0, 0.12) 3px 4px);
}
.vignette { background: radial-gradient(ellipse at center, transparent 48%, rgba(0, 0, 0, 0.66) 100%); }
.card-wrap {
  width: min(460px, 100%);
  max-width: 460px;
  max-height: none;
  padding: 0;
  margin: auto;
}
body[data-active-form="registerForm"] .card-wrap,
body[data-active-form="forgotForm"] .card-wrap,
body[data-active-form="resetForm"] .card-wrap {
  max-height: none;
  margin-top: 8px;
}
.card {
  padding: clamp(24px, 5vw, 36px);
  overflow: hidden;
  background: linear-gradient(150deg, rgba(17, 29, 57, 0.97), rgba(10, 18, 39, 0.98));
  border: 1px solid rgba(157, 177, 220, 0.22);
  border-radius: 20px;
  box-shadow: 0 26px 80px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(245, 200, 75, 0.26), inset 0 1px 0 rgba(255, 255, 255, 0.05);
  backdrop-filter: blur(18px);
  -webkit-backdrop-filter: blur(18px);
}
.card::before {
  left: 18px;
  right: 18px;
  height: 1px;
  opacity: 0.8;
}
.corner { width: 7px; height: 7px; border-radius: 2px; }
.corner.tl { top: -3px; left: -3px; }
.corner.tr { top: -3px; right: -3px; }
.corner.bl { bottom: -3px; left: -3px; }
.corner.br { bottom: -3px; right: -3px; }
.crest-title {
  color: #ffe28a;
  font-size: clamp(23px, 5vw, 28px);
  letter-spacing: 0.075em;
  text-shadow: 0 0 26px rgba(245, 200, 75, 0.18);
}
.crest-sub {
  margin-bottom: 20px;
  color: #9eacc7;
  font-size: 11px;
  letter-spacing: 0.2em;
}
.divider { gap: 12px; margin-bottom: 20px; }
.divider-line { height: 1px; opacity: 0.72; }
.divider-gem {
  width: 8px;
  height: 8px;
  box-shadow: 0 0 14px rgba(245, 200, 75, 0.42);
}
.tabs {
  gap: 4px;
  margin-bottom: 20px;
  padding: 4px;
  background: rgba(7, 14, 30, 0.56);
  border: 1px solid rgba(157, 177, 220, 0.16);
  border-radius: 11px;
}
.tab-btn {
  min-height: 42px;
  padding: 10px 8px;
  color: #9eacc7;
  background: transparent;
  border: 0 !important;
  border-radius: 8px;
  font-size: 11px;
  letter-spacing: 0.08em;
  transition: color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
}
.tab-btn.active {
  color: #182033;
  background: linear-gradient(135deg, #ffe28a, #eeb943);
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
}
.tab-btn:not(.active):hover { color: #fff; background: rgba(255, 255, 255, 0.045); }
.field { margin-bottom: 17px; }
.field label {
  gap: 7px;
  margin-bottom: 7px;
  color: #b7c3dc;
  font-size: 10px;
  letter-spacing: 0.11em;
}
.field input, .field select {
  min-height: 48px;
  padding: 11px 42px;
  color: #eef2ff;
  background-color: rgba(7, 14, 30, 0.72);
  border: 1px solid rgba(157, 177, 220, 0.2);
  border-radius: 9px;
  font-size: 14px;
  letter-spacing: 0.015em;
  transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
}
.field input::placeholder { color: #7887a5; }
.field input:focus, .field select:focus {
  color: #fff;
  background-color: #0b1731;
  border-color: rgba(245, 200, 75, 0.7);
  box-shadow: 0 0 0 3px rgba(245, 200, 75, 0.1);
}
.field select {
  padding-right: 42px;
  background-image:
    linear-gradient(45deg, transparent 50%, var(--gold) 50%),
    linear-gradient(135deg, var(--gold) 50%, transparent 50%);
  background-position: calc(100% - 17px) 50%, calc(100% - 12px) 50%;
  background-size: 5px 5px, 5px 5px;
  background-repeat: no-repeat;
}
.field select option { color: #eef2ff; background: #0b142a; }
.input-icon { left: 14px; color: #91a2c2; font-size: 14px; }
.pw-wrap input { padding-right: 46px; }
.pw-toggle {
  right: 13px;
  color: #91a2c2;
  border-radius: 6px;
  transition: color 0.16s ease;
}
.pw-toggle:hover, .pw-toggle:focus-visible { color: var(--gold-light); }
.pw-toggle:focus-visible { outline: 2px solid var(--gold-light); outline-offset: 3px; }
.strength-row { gap: 4px; margin-top: 8px; }
.s-seg { height: 4px; border-radius: 999px; background: rgba(157, 177, 220, 0.16); }
.s-label { color: #a7b3cd; font-size: 11px; }
.password-hint { color: #9eacc7; font-size: 11px; line-height: 1.5; }
.forgot-row { margin: -5px 0 18px; }
.forgot-link {
  color: #aebbd3;
  font-size: 12px;
  letter-spacing: 0.015em;
  transition: color 0.16s ease;
}
.forgot-link:hover { color: var(--gold-light); }
.btn-submit {
  min-height: 48px;
  padding: 11px 16px;
  color: #182033;
  background: linear-gradient(135deg, #ffe28a, #eeb943);
  border: 1px solid rgba(255, 236, 171, 0.78);
  border-radius: 10px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.24), 0 0 20px rgba(245, 200, 75, 0.12);
  font-family: 'Outfit', sans-serif;
  font-size: 12px;
  letter-spacing: 0.1em;
  transition: filter 0.16s ease, transform 0.16s ease, box-shadow 0.16s ease;
}
.btn-submit:hover {
  background: linear-gradient(135deg, #ffebaa, #f3c75e);
  box-shadow: 0 10px 24px rgba(0, 0, 0, 0.3), 0 0 26px rgba(245, 200, 75, 0.2);
  filter: brightness(1.03);
  transform: translateY(-1px);
}
.btn-submit:active { transform: translateY(0); }
.btn-submit:focus-visible, .tab-btn:focus-visible {
  outline: 2px solid #fff;
  outline-offset: 3px;
}
.btn-submit:disabled { opacity: 0.65; cursor: wait; }
.card-footer {
  margin-top: 18px;
  color: #9eacc7;
  font-size: 13px;
  letter-spacing: 0;
}
.card-footer a { color: #f5d875; }
.card-footer a:hover { color: #ffe9a8; }

@media (max-width: 480px) {
  body { padding: 14px 10px; }
  body[data-active-form="registerForm"],
  body[data-active-form="forgotForm"],
  body[data-active-form="resetForm"] { place-items: start center; }
  .card-wrap { width: 100%; max-width: 440px; padding: 0; }
  .card { padding: 24px 20px; border-radius: 16px; }
  .crest-title { font-size: 21px; }
  .crest-sub { margin-bottom: 16px; font-size: 10px; }
  .divider { margin-bottom: 16px; }
  .tabs { margin-bottom: 16px; }
  .field input, .field select { min-height: 46px; padding-left: 38px; font-size: 14px; }
  .field select { padding-right: 40px; }
  .input-icon { left: 12px; }
  .pw-wrap input { padding-right: 42px; }
  .pw-toggle { right: 11px; }
}
@media (max-width: 360px) {
  body { padding: 10px 8px; }
  .card { padding: 21px 16px; }
  .crest-title { font-size: 19px; }
  .field label { font-size: 9px; }
}
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; }
  .bat-wrap, .bat-sprite, .ember { animation: none !important; }
}
</style>
</head>
<body data-redirect-form="{{ $redirect_form }}" data-active-form="{{ $redirect_form }}">

<canvas id="bgCanvas"></canvas>
<div class="scanlines"></div>
<div class="vignette"></div>
<div class="embers" id="embers"></div>

<!-- Bats -->
<div class="bat-wrap" style="top:12%;animation-duration:20s;animation-delay:-4s;"><div class="bat-sprite"></div></div>
<div class="bat-wrap" style="top:18%;animation-duration:26s;animation-delay:-13s;"><div class="bat-sprite" style="transform:scale(0.7);"></div></div>
<div class="bat-wrap" style="top:8%;animation-duration:17s;animation-delay:-8s;"><div class="bat-sprite" style="transform:scale(0.5);"></div></div>

<!-- ═══ CARD ═══ -->
<div class="card-wrap">
  <div class="card">
    <div class="corner tl"></div>
    <div class="corner tr"></div>
    <div class="corner bl"></div>
    <div class="corner br"></div>

    <div class="crest-title">CLASH OF SUBJECT</div>
    <div class="crest-sub">Enter the Realm</div>

    <div class="divider">
      <div class="divider-line"></div>
      <div class="divider-gem"></div>
      <div class="divider-line"></div>
    </div>

    <!-- TABS -->
    <div class="tabs">
      <button type="button" class="tab-btn {{ in_array($redirect_form, ['loginForm', 'forgotForm', 'resetForm']) ? 'active' : '' }}" onclick="showPanel('loginPanel', this)">LOGIN</button>
      <button type="button" class="tab-btn {{ $redirect_form === 'registerForm' ? 'active' : '' }}" onclick="showPanel('registerPanel', this)">REGISTER</button>
    </div>

    <!-- ══ LOGIN PANEL ══ -->
    <div class="panel {{ in_array($redirect_form, ['loginForm','forgotForm','resetForm']) ? 'active' : '' }}" id="loginPanel">

      <!-- LOGIN FORM -->
      <div id="loginForm" class="login-subform {{ $redirect_form === 'loginForm' ? 'active' : '' }}">
        <form action="{{ route('login') }}" method="POST">
          @csrf
          <div class="field">
            <label>LRN / Email</label>
            <div class="input-wrap">
              <span class="input-icon">🆔</span>
              <input type="text" name="login_id" placeholder="Student LRN or Teacher Email" required>
            </div>
          </div>

          <div class="field">
            <label>Password</label>
            <div class="input-wrap pw-wrap">
              <span class="input-icon">🛡️</span>
              <input type="password" name="password" id="l-pw" placeholder="Enter your password" required>
              <button type="button" class="pw-toggle" onclick="togglePw('l-pw',this)">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>

          <div class="forgot-row">
            <a class="forgot-link" onclick="showSubForm('forgotForm')">Forgot Password?</a>
          </div>

          <button type="submit" class="btn-submit">▶ ENTER THE REALM</button>
        </form>
        <div class="card-footer">No account yet? <a onclick="showPanel('registerPanel', document.querySelectorAll('.tab-btn')[1])">Register here</a></div>
      </div>

      <!-- FORGOT PASSWORD FORM -->
      <div id="forgotForm" class="login-subform {{ $redirect_form === 'forgotForm' ? 'active' : '' }}">
        <form action="{{ route('forgotPassword') }}" method="POST">
          @csrf
          <div class="field">
            <label>Registered Email</label>
            <div class="input-wrap">
              <span class="input-icon">✉️</span>
              <input type="email" name="email" placeholder="your@email.com" required>
            </div>
          </div>

          <button type="submit" class="btn-submit">▶ SEND VERIFICATION CODE</button>
        </form>
        <div class="card-footer"><a onclick="showSubForm('loginForm')">◀ Back to Login</a></div>
      </div>

      <!-- RESET PASSWORD FORM -->
      <div id="resetForm" class="login-subform {{ $redirect_form === 'resetForm' ? 'active' : '' }}">
        <form action="{{ route('resetPassword') }}" method="POST">
          @csrf
          <div class="field">
            <label>Email</label>
            <div class="input-wrap">
              <span class="input-icon">✉️</span>
              <input type="email" name="email" placeholder="your@email.com" required>
            </div>
          </div>

          <div class="field">
            <label>Verification Code</label>
            <div class="input-wrap">
              <span class="input-icon">🔐</span>
              <input type="text" name="verification_code" placeholder="6-digit code" maxlength="6" required>
            </div>
          </div>

          <div class="field">
            <label>New Password</label>
            <div class="input-wrap pw-wrap">
              <span class="input-icon">🛡️</span>
              <input type="password" name="new_password" id="r-npw" placeholder="New password" minlength="6" pattern="(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{6,}" title="Use at least 6 characters, including a number, an uppercase letter, and a special character." required oninput="checkStrength(this)">
              <button type="button" class="pw-toggle" onclick="togglePw('r-npw',this)">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
            <div class="strength-row">
              <div class="s-seg"></div><div class="s-seg"></div>
              <div class="s-seg"></div><div class="s-seg"></div>
            </div>
            <div class="s-label"></div>
          </div>

          <div class="field">
            <label>Confirm Password</label>
            <div class="input-wrap pw-wrap">
              <span class="input-icon">🛡️</span>
              <input type="password" name="confirm_password" id="r-cpw" placeholder="Confirm password" required>
              <button type="button" class="pw-toggle" onclick="togglePw('r-cpw',this)">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>

          <button type="submit" class="btn-submit">▶ RESET PASSWORD</button>
        </form>
        <div class="card-footer"><a onclick="showSubForm('loginForm')">◀ Back to Login</a></div>
      </div>

    </div><!-- end loginPanel -->

    <!-- ══ REGISTER PANEL ══ -->
    <div class="panel {{ $redirect_form === 'registerForm' ? 'active' : '' }}" id="registerPanel">
      <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="name-row">
          <div class="field">
            <label>First Name</label>
            <div class="input-wrap">
              <span class="input-icon">👤</span>
              <input type="text" name="first_name" placeholder="First Name" value="{{ old('first_name') }}" pattern="[^0-9]+" title="Names cannot contain numbers." required>
            </div>
          </div>
          <div class="field">
            <label>Last Name</label>
            <div class="input-wrap">
              <span class="input-icon">👤</span>
              <input type="text" name="last_name" placeholder="Last Name" value="{{ old('last_name') }}" pattern="[^0-9]+" title="Names cannot contain numbers." required>
            </div>
          </div>
        </div>

        <div class="field">
          <label>Age</label>
          <div class="input-wrap">
            <span class="input-icon">🎂</span>
            <input type="number" name="age" placeholder="Age" min="12" max="99" value="{{ old('age') }}" required>
          </div>
        </div>

        <div class="field">
          <label>LRN (12 Digits)</label>
          <div class="input-wrap">
            <span class="input-icon">🆔</span>
            <input type="text" name="lrn" placeholder="12-digit Learner Reference Number" value="{{ old('lrn') }}" maxlength="12" pattern="[0-9]{12}" inputmode="numeric" title="LRN must be exactly 12 numeric digits" required>
          </div>
        </div>

        <div class="field">
          <label>Section</label>
          <div class="input-wrap">
            <span class="input-icon">🏫</span>
            <select name="section" required>
              <option value="" disabled {{ old('section') ? '' : 'selected' }}>Select your section</option>
              @foreach($sections as $sec)
                <option value="{{ $sec->name }}" {{ old('section') === $sec->name ? 'selected' : '' }}>{{ $sec->name }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <div class="field">
          <label>Email Address</label>
          <div class="input-wrap">
            <span class="input-icon">✉️</span>
            <input type="email" name="email" placeholder="your@email.com" value="{{ old('email') }}" required>
          </div>
        </div>

        <div class="field">
          <label>Parent / Guardian Email <span style="opacity:.7;">(for grade alerts)</span></label>
          <div class="input-wrap">
            <span class="input-icon">👨‍👩‍👧</span>
            <input type="email" name="parent_email" placeholder="parent@example.com" value="{{ old('parent_email') }}">
          </div>
        </div>

        <div class="field">
          <label>Password</label>
          <div class="input-wrap pw-wrap">
            <span class="input-icon">🛡️</span>
            <input type="password" name="password" id="reg-pw" placeholder="Create a password" minlength="6" pattern="(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{6,}" title="Use at least 6 characters, including a number, an uppercase letter, and a special character." required oninput="checkStrength(this)">
            <button type="button" class="pw-toggle" onclick="togglePw('reg-pw',this)">
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          <div class="password-hint">At least 6 characters, with a number, an uppercase letter, and one special character.</div>
          <div class="strength-row">
            <div class="s-seg"></div><div class="s-seg"></div>
            <div class="s-seg"></div><div class="s-seg"></div>
          </div>
          <div class="s-label"></div>
        </div>

        <div class="field">
          <label>Confirm Password</label>
          <div class="input-wrap pw-wrap">
            <span class="input-icon">🛡️</span>
            <input type="password" name="confirm_password" id="reg-cpw" placeholder="Confirm password" required>
            <button type="button" class="pw-toggle" onclick="togglePw('reg-cpw',this)">
              <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </div>

        <button type="submit" class="btn-submit">▶ CREATE ACCOUNT</button>
      </form>
      <div class="card-footer">Already a member? <a onclick="showPanel('loginPanel', document.querySelectorAll('.tab-btn')[0])">Login here</a></div>
    </div>

  </div><!-- end .card -->
</div><!-- end .card-wrap -->

@include('components.app-dialog')

@if(session()->has('success') || session()->has('error') || $errors->any())
@php
    if (session()->has('success')) {
        $message = session('success');
        $isError = 'false';
    } elseif (session()->has('error')) {
        $message = session('error');
        $isError = 'true';
    } else {
        $message = $errors->first();
        $isError = 'true';
    }
@endphp
<div
  id="flash-toast"
  data-message="{{ '> ' . strtoupper($message) }}"
  data-is-error="{{ $isError }}"
  hidden
></div>
@endif

<script>
/* ══════════════ PIXEL BACKGROUND ══════════════ */
const canvas = document.getElementById('bgCanvas');
const ctx = canvas.getContext('2d');
ctx.imageSmoothingEnabled = false;
const TILE = 8;
let W, H, cols, rows, tick = 0;
const STAR_GRID = [];

function resize() {
  W = canvas.width = window.innerWidth;
  H = canvas.height = window.innerHeight;
  cols = Math.ceil(W / TILE); rows = Math.ceil(H / TILE);
  STAR_GRID.length = 0;
  for (let i = 0; i < 80; i++) {
    STAR_GRID.push({ x: Math.floor(Math.random()*cols), y: Math.floor(Math.random()*Math.floor(rows*0.5)), phase: Math.random()*Math.PI*2, speed: 0.02+Math.random()*0.04 });
  }
}
window.addEventListener('resize', resize); resize();

function lerpColor(a,b,t) { return [Math.round(a[0]+(b[0]-a[0])*t),Math.round(a[1]+(b[1]-a[1])*t),Math.round(a[2]+(b[2]-a[2])*t)]; }
function rgb(c) { return `rgb(${c[0]},${c[1]},${c[2]})`; }

function drawScene() {
  ctx.clearRect(0,0,W,H);
  const horizonRow = Math.floor(rows*0.72);
  for (let r=0;r<horizonRow;r++) {
    let t=r/horizonRow, c;
    if(t<0.5) c=lerpColor([8,2,18],[22,6,38],t*2); else c=lerpColor([22,6,38],[50,18,5],(t-0.5)*2);
    ctx.fillStyle=rgb(c); ctx.fillRect(0,r*TILE,W,TILE);
  }
  for (let r=horizonRow;r<rows;r++) {
    const t=(r-horizonRow)/(rows-horizonRow), c=lerpColor([10,6,2],[4,2,0],t);
    ctx.fillStyle=rgb(c); ctx.fillRect(0,r*TILE,W,TILE);
  }
  const mtns=[{cx:0.05,h:18},{cx:0.15,h:22},{cx:0.28,h:16},{cx:0.40,h:20},{cx:0.55,h:26},{cx:0.68,h:19},{cx:0.80,h:22},{cx:0.92,h:17},{cx:1.0,h:14}];
  mtns.forEach(m => {
    const pc=Math.floor(m.cx*cols), pr=horizonRow-m.h;
    ctx.fillStyle=rgb([10,6,3]);
    for(let dr=0;dr<m.h;dr++){const half=Math.floor((dr/m.h)*m.h*0.7)+1;ctx.fillRect((pc-half)*TILE,(pr+dr)*TILE,half*2*TILE,TILE);}
    ctx.fillStyle='rgba(200,180,150,0.15)';
    for(let dr=0;dr<3;dr++){const half=Math.floor((dr/m.h)*m.h*0.7)+1;ctx.fillRect((pc-half)*TILE,(pr+dr)*TILE,half*2*TILE,TILE);}
  });
  const cx=Math.floor(cols/2), cb=horizonRow;
  for(let dr=0;dr<12;dr++){ctx.fillStyle=dr===0?'#1a0e06':'#100804';ctx.fillRect((cx-9)*TILE,(cb-dr)*TILE,18*TILE,TILE);}
  for(let dr=0;dr<6;dr++){ctx.fillStyle='#030201';const gw=dr<5?4:2;ctx.fillRect((cx-gw/2)*TILE,(cb-dr)*TILE,gw*TILE,TILE);}
  const towers=[-10,-5,0,5,10], tH=[16,18,22,18,16];
  towers.forEach((off,i)=>{
    const tx=cx+off, th=tH[i];
    for(let dr=0;dr<th;dr++){ctx.fillStyle=dr<2?'#1e1208':'#0c0804';ctx.fillRect((tx-2)*TILE,(cb-12-dr)*TILE,4*TILE,TILE);}
    for(let b=0;b<3;b++){if(b%2===0){ctx.fillStyle='#0c0804';ctx.fillRect((tx-2+b)*TILE,(cb-12-th-2)*TILE,TILE,3*TILE);}}
    if(i===2){const fp=Math.sin(tick*0.05);ctx.fillStyle='#8b1a1a';for(let fr=0;fr<4;fr++){const fw=Math.round(4+fp*1.5)-fr;if(fw>0)ctx.fillRect(tx*TILE,(cb-12-th-6+fr)*TILE,fw*TILE,TILE);}ctx.fillStyle='#5a3010';ctx.fillRect(tx*TILE-1,(cb-12-th-6)*TILE,2,6*TILE);}
    const fl=0.6+0.4*Math.sin(tick*0.08+i*1.3);ctx.fillStyle=`rgba(255,180,40,${0.6*fl})`;ctx.fillRect(tx*TILE,(cb-12-Math.floor(th*0.5))*TILE,2*TILE,2*TILE);
  });
  [Math.floor(cols*0.18),Math.floor(cols*0.82)].forEach((tx,ti)=>{
    ctx.fillStyle='#4a2806';ctx.fillRect(tx*TILE,(cb-5)*TILE,TILE,5*TILE);
    const flick=Math.floor(tick*0.25)%3;const fc=[[255,140,0],[255,80,0],[255,200,0]][flick];
    for(let fr=0;fr<3;fr++){const fw=3-fr,off2=fr%2===0?0:TILE;ctx.fillStyle=`rgba(${fc[0]},${fc[1]},${fc[2]},${0.9-fr*0.2})`;ctx.fillRect((tx-fw/2)*TILE+off2,(cb-5-fr-1)*TILE,fw*TILE,TILE);}
    const g=ctx.createRadialGradient((tx+0.5)*TILE,(cb-7)*TILE,0,(tx+0.5)*TILE,(cb-7)*TILE,8*TILE);
    g.addColorStop(0,'rgba(255,140,0,0.25)');g.addColorStop(1,'rgba(255,100,0,0)');
    ctx.fillStyle=g;ctx.fillRect((tx-8)*TILE,(cb-14)*TILE,16*TILE,14*TILE);
  });
  STAR_GRID.forEach(s=>{
    const br=0.4+0.6*Math.abs(Math.sin(tick*s.speed+s.phase));
    ctx.fillStyle=`rgba(255,250,220,${br})`;
    if(br>0.7){ctx.fillRect(s.x*TILE,s.y*TILE,TILE,TILE);if(br>0.9){ctx.fillRect((s.x+1)*TILE,s.y*TILE,TILE,TILE);ctx.fillRect(s.x*TILE,(s.y+1)*TILE,TILE,TILE);}}
    else{ctx.fillRect(s.x*TILE+2,s.y*TILE+2,TILE-4,TILE-4);}
  });
  const mx=Math.floor(cols*0.82),my=4,mg2=0.7+0.3*Math.sin(tick*0.03);
  const gr=ctx.createRadialGradient((mx+3)*TILE,(my+3)*TILE,0,(mx+3)*TILE,(my+3)*TILE,10*TILE);
  gr.addColorStop(0,`rgba(220,180,60,${0.3*mg2})`);gr.addColorStop(1,'rgba(200,140,20,0)');
  ctx.fillStyle=gr;ctx.fillRect((mx-7)*TILE,(my-7)*TILE,20*TILE,20*TILE);
  [[1,0,4],[0,1,6],[0,2,6],[0,3,6],[0,4,6],[0,5,6],[1,6,4]].forEach(([ox,oy,w])=>{ctx.fillStyle=`rgba(240,210,80,${mg2})`;ctx.fillRect((mx+ox)*TILE,(my+oy)*TILE,w*TILE,TILE);});
  tick++;
}
(function animBG(){drawScene();requestAnimationFrame(animBG);})();

/* ══════════════ EMBERS ══════════════ */
const embersEl=document.getElementById('embers');
[18,82].forEach(pct=>{
  for(let i=0;i<14;i++){
    const e=document.createElement('div'); e.className='ember';
    const spread=(Math.random()-0.5)*50;
    e.style.cssText=`left:calc(${pct}% + ${spread}px);top:${60+Math.random()*8}%;animation-duration:${1.5+Math.random()*3}s;animation-delay:${-Math.random()*5}s;width:${Math.random()>0.5?4:8}px;height:${Math.random()>0.5?4:8}px;`;
    e.style.setProperty('--ex',(Math.random()-0.5)*60+'px');
    e.style.setProperty('--ey',-(50+Math.random()*80)+'px');
    embersEl.appendChild(e);
  }
});

/* ══════════════ UI LOGIC ══════════════ */
// Sub-forms within login panel (login / forgot / reset)
const loginSubForms = ['loginForm', 'forgotForm', 'resetForm'];

function showSubForm(id) {
  loginSubForms.forEach(f => {
    const el = document.getElementById(f);
    if (el) el.classList.toggle('active', f === id);
  });
  document.body.dataset.activeForm = id;
  // Make sure loginPanel is active
  document.getElementById('loginPanel').classList.add('active');
  document.getElementById('registerPanel').classList.remove('active');
  document.querySelectorAll('.tab-btn')[0].classList.add('active');
  document.querySelectorAll('.tab-btn')[1].classList.remove('active');
}

// Top-level tab switching (Login vs Register)
function showPanel(panelId, btn) {
  ['loginPanel','registerPanel'].forEach(id => {
    document.getElementById(id).classList.toggle('active', id === panelId);
  });
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
  if (panelId === 'loginPanel') {
    showSubForm('loginForm');
  } else {
    document.body.dataset.activeForm = 'registerForm';
  }
}

function togglePw(id, btn) {
  const inp = document.getElementById(id);
  const hide = inp.type === 'text';
  inp.type = hide ? 'password' : 'text';
  btn.style.color = hide ? 'rgba(240,160,0,0.4)' : 'rgba(240,160,0,0.9)';
}

function checkStrength(input) {
  const field = input.closest('.field');
  if (!field) return;
  const segs = field.querySelectorAll('.s-seg');
  const lbl = field.querySelector('.s-label');
  if (!segs.length || !lbl) return;
  segs.forEach(s => s.className = 's-seg');
  const val = input.value;
  if (!val) { lbl.textContent = ''; return; }
  let score = 0;
  if (val.length >= 8) score++;
  if (/[A-Z]/.test(val)) score++;
  if (/[0-9]/.test(val)) score++;
  if (/[^A-Za-z0-9]/.test(val)) score++;
  const lbls = ['Weak Password', 'Weak Password', 'Weak Password', 'Moderate Password', 'Strong Password'];
  const cls  = ['s1','s1','s1','s3','s4'];
  const colors = ['#c01020','#c01020','#c01020','#a08000','#20a030'];
  for (let i = 0; i < score; i++) segs[i].classList.add(cls[score]);
  lbl.textContent = lbls[score];
  lbl.style.color = colors[score];
}

function showToast(msg, isError = false) {
  showAppDialog(msg, { title: isError ? 'NOTICE' : 'SUCCESS' });
}

window.addEventListener('DOMContentLoaded', () => {
  const flashToast = document.getElementById('flash-toast');
  if (flashToast) {
    showToast(flashToast.dataset.message, flashToast.dataset.isError === 'true');
  }
});

// Handle hash routing from PHP backends that redirect with #hash
window.addEventListener('load', () => {
  const hash = window.location.hash.replace('#','');
  if (hash === 'registerForm') {
    showPanel('registerPanel', document.querySelectorAll('.tab-btn')[1]);
  } else if (hash === 'forgotForm') {
    showSubForm('forgotForm');
  } else if (hash === 'resetForm') {
    showSubForm('resetForm');
  } else {
    // If not using hash routing, fallback to session variable driven UI state
    const redirectForm = document.body.dataset.redirectForm;
    if (redirectForm === 'registerForm') {
      showPanel('registerPanel', document.querySelectorAll('.tab-btn')[1]);
    } else if (redirectForm === 'forgotForm' || redirectForm === 'resetForm') {
      showSubForm(redirectForm);
    } else {
      showSubForm('loginForm');
    }
  }
});
</script>
</body>
</html>