<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Clash of Subject – Admin Dashboard</title>
  <meta name="theme-color" content="#0e1530">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-title" content="Clash of Subject">
  <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
  <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('icons/favicon-64.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@550;700;800&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* ===== RESET & BASE ===== */
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --gold: #f0c030; --gold-dim: #7a6000; --gold-light: #ffe050;
      --blue-dark: #0e1530; --blue-mid: #1e2a50; --blue-deep: #090d1e; --blue-ui: #131d3a;
      --text-dim: #fff; --text-muted: rgba(255,255,255,0.82);
      --red: #c0392b; --green: #27ae60; --orange: #e67e22; --purple: #8e44ad;
      --grade-a: #27ae60; --grade-b: #2980b9; --grade-c: #f0c030; --grade-d: #e67e22; --grade-f: #c0392b;
    }
    html, body { min-height: 100%; font-family: 'Outfit', sans-serif; background: #080b1b; color: #fff; }
    .dashboard-background { position: fixed; inset: 0; z-index: 0; pointer-events: none; background: radial-gradient(ellipse at 15% 15%, rgba(76,29,149,0.34), transparent 45%), radial-gradient(ellipse at 85% 25%, rgba(13,148,136,0.2), transparent 42%), radial-gradient(ellipse at 55% 85%, rgba(30,64,175,0.24), transparent 46%), linear-gradient(135deg, #080b1b 0%, #111a35 52%, #090d1e 100%); background-size: cover; background-repeat: no-repeat; }
    /* ===== LAYOUT ===== */
    .shell { position: relative; z-index: 10; display: flex; flex-direction: column; height: 100vh; height: 100dvh; min-height: 0; }

    /* ===== TOPBAR ===== */
    .topbar { display: flex; align-items: center; justify-content: space-between; background: var(--blue-dark); border-bottom: 3px solid var(--blue-mid); box-shadow: 0 3px 0 var(--gold), 0 0 40px rgba(240,192,0,0.12); padding: 14px 28px; position: sticky; top: 0; z-index: 100; }
    .topbar::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 2px; background: linear-gradient(90deg, transparent, var(--gold), transparent); }
    .topbar-brand { display: flex; align-items: center; gap: 14px; }
    .topbar-title { font-family: 'Cinzel', serif; font-size: 16px; font-weight: 700; color: var(--gold); text-shadow: 2px 2px 0 var(--gold-dim), 0 0 18px rgba(240,192,0,0.4); letter-spacing: 0.1em; }
    .topbar-subtitle { font-family: 'Outfit', sans-serif; font-size: 13px; color: var(--text-dim); letter-spacing: 0.2em; margin-top: 3px; }
    .topbar-gems { display: flex; gap: 5px; align-items: center; }
    .gem { width: 8px; height: 8px; background: var(--gold); transform: rotate(45deg); box-shadow: 0 0 6px rgba(240,192,0,0.5); }
    .logout-btn { background: var(--blue-mid); color: var(--gold); padding: 9px 16px; border: 2px solid var(--gold); font-family: 'Outfit', sans-serif; font-size: 12px; font-weight: 600; cursor: pointer; box-shadow: 3px 3px 0 var(--gold-dim); text-decoration: none; letter-spacing: 0.1em; transition: all 0.05s steps(1); }
    .logout-btn:hover { background: var(--gold); color: var(--blue-deep); box-shadow: 4px 4px 0 var(--gold-dim); transform: translate(-1px,-1px); }
    .topbar-actions { display: flex; align-items: center; gap: 12px; }
    .manual-help-btn { width: 40px; height: 40px; color: var(--gold); background: var(--blue-mid); border: 2px solid var(--gold); font: 700 20px 'Outfit', sans-serif; cursor: pointer; }
    .manual-help-btn:hover, .manual-help-btn:focus-visible { color: var(--blue-deep); background: var(--gold); outline: 2px solid #fff; outline-offset: 2px; }
    .manual-dialog { width: min(620px, calc(100vw - 32px)); max-height: 85vh; margin: auto; padding: 22px; overflow-y: auto; color: var(--text-muted); background: var(--blue-dark); border: 2px solid var(--gold); }
    .manual-dialog::backdrop { background: rgba(3,5,16,0.82); }
    .manual-dialog h2 { margin-bottom: 8px; color: var(--gold); font: 700 19px 'Cinzel', serif; }
    .manual-dialog p { margin-bottom: 14px; line-height: 1.5; }
    .manual-dialog ul { padding-left: 22px; }
    .manual-dialog li { margin-bottom: 10px; line-height: 1.45; }
    .manual-dialog li strong { color: var(--gold-light); }
    .manual-dialog-close { display: block; min-height: 42px; margin: 18px 0 0 auto; padding: 8px 16px; color: var(--blue-deep); background: var(--gold); border: 0; font: 700 12px 'Outfit', sans-serif; cursor: pointer; }
    .manual-dialog-close:focus-visible { outline: 2px solid #fff; outline-offset: 3px; }

    /* ===== SIDEBAR / MAIN ===== */
    .wrapper { display: flex; flex: 1; min-height: 0; overflow: hidden; }
    .sidebar { align-self: stretch; width: 190px; overflow-y: auto; background: var(--blue-dark); border-right: 2px solid var(--blue-mid); box-shadow: 3px 0 0 var(--gold); display: flex; flex-direction: column; gap: 2px; padding: 20px 0; flex-shrink: 0; }
    .nav-btn { display: block; width: 100%; background: transparent; color: var(--text-dim); border: none; border-left: 4px solid transparent; font-family: 'Outfit', sans-serif; font-size: 12px; font-weight: 600; text-align: left; padding: 14px 16px; cursor: pointer; letter-spacing: 0.08em; line-height: 1.8; transition: background 0.05s steps(1); }
    .nav-btn i { margin-right: 9px; color: var(--text-muted); }
    .nav-btn:hover { background: var(--blue-mid); color: rgba(240,210,120,0.8); }
    .nav-btn.active { background: var(--blue-ui); border-left-color: var(--gold); color: var(--gold); }
    .nav-btn.active i { color: var(--gold); }
    .main { flex: 1; min-width: 0; min-height: 0; padding: 24px; overflow-y: auto; position: relative; z-index: 1; }
    .section { display: none; }
    .section.active { display: block; }

    /* ===== PANELS ===== */
    .panel { background: var(--blue-dark); border: 2px solid var(--blue-mid); box-shadow: 4px 4px 0 var(--gold-dim), 0 0 0 1px var(--gold); padding: 22px; margin-bottom: 22px; position: relative; }
    .panel-title { font-family: 'Cinzel', serif; font-size: 16px; font-weight: 700; color: var(--gold); text-shadow: 2px 2px 0 var(--gold-dim); padding-bottom: 12px; margin-bottom: 18px; letter-spacing: 0.08em; border-bottom: 2px solid var(--gold-dim); }

    /* ===== TABLE ===== */
    .pixel-table { width: 100%; border-collapse: collapse; font-size: 16px; }
    .pixel-table th, .pixel-table td { border: 2px solid var(--blue-mid); padding: 9px 14px; text-align: left; }
    .pixel-table th { background: var(--blue-deep); color: var(--gold); font-family: 'Outfit', sans-serif; font-size: 13px; font-weight: 600; letter-spacing: 0.08em; }
    .pixel-table tr:nth-child(even) td { background: rgba(14,21,48,0.5); }
    .pixel-table tr:hover td { background: rgba(30,42,80,0.6); }
    .sort-header { padding: 0; color: inherit; background: transparent; border: 0; font: inherit; letter-spacing: inherit; cursor: pointer; }
    .sort-header:hover { color: var(--gold-light); }
    .sort-indicator { display: inline-block; min-width: 12px; margin-left: 4px; }
    .student-pagination { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-top: 14px; color: var(--text-muted); font-size: 12px; }
    .student-pagination-controls { display: flex; align-items: center; gap: 8px; }
    .student-pagination .pixel-btn { padding: 6px 10px; font-size: 10px; }
    .student-pagination .pixel-btn:disabled { opacity: 0.5; cursor: not-allowed; }
    .student-action-buttons { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; min-width: 220px; }
    .student-action-buttons .student-action-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; flex: 1 1 auto; min-height: 38px; padding: 8px 10px; font-size: 10px; font-weight: 700; letter-spacing: 0.04em; line-height: 1.2; white-space: nowrap; }
    .student-action-btn:focus-visible { outline: 3px solid #fff; outline-offset: 2px; }
    .student-action-btn--edit { background: var(--gold); color: #090d1e; }
    .lrn-review-row .student-action-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; min-height: 38px; padding: 8px 12px; font-size: 11px; font-weight: 700; letter-spacing: 0.04em; line-height: 1.2; white-space: nowrap; }
    .student-action-btn--grades { background: #218838; color: #fff; box-shadow: 4px 4px 0 #145523; }
    .student-action-btn--grades:hover { background: #2fb34b; }
    .student-verification-badge { display: inline-block; min-width: 96px; padding: 6px 8px; border: 2px solid; font-size: 10px; font-weight: 700; letter-spacing: 0.06em; text-align: center; }
    .student-verification-badge--verified { color: #5dde90; border-color: var(--green); background: rgba(39,174,96,0.16); }
    .student-verification-badge--unverified { color: #ffb4a8; border-color: var(--red); background: rgba(192,57,43,0.16); }
    .student-action-btn--remove { background: var(--red); color: #fff; box-shadow: 3px 3px 0 #600010; }
    .student-action-btn--remove:hover { background: #e04b3b; }
    .student-action-btn--remove:disabled { opacity: 0.6; cursor: wait; }
    .section-action-buttons { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
    .section-action-btn { min-height: 34px; padding: 7px 10px; font-size: 10px; line-height: 1.2; white-space: nowrap; }
    .section-action-btn:focus-visible { outline: 3px solid #fff; outline-offset: 2px; }
    .section-action-btn--edit { background: var(--gold); color: #090d1e; }
    .section-action-btn--delete { background: var(--red); color: #fff; box-shadow: 4px 4px 0 #600010; }
    .section-action-btn--delete:hover { background: #e04b3b; }

    /* ===== FORMS ===== */
    .pixel-input, .pixel-select { width: 100%; padding: 11px 14px; background: var(--blue-deep); border: 2px solid var(--blue-mid); color: #fff; font-family: 'Outfit', sans-serif; font-size: 15px; letter-spacing: 0.06em; margin-bottom: 10px; outline: none; }
    .pixel-input:focus, .pixel-select:focus { border-color: var(--gold); background: #0b1025; color: rgba(220,235,255,0.9); }
    .pixel-btn { display: inline-block; padding: 11px 18px; background: var(--gold); color: #0a0e1a; border: none; font-family: 'Outfit', sans-serif; font-size: 12px; font-weight: 600; cursor: pointer; box-shadow: 4px 4px 0 var(--gold-dim); letter-spacing: 0.1em; text-transform: uppercase; transition: all 0.05s steps(1); }
    .pixel-btn:hover { background: var(--gold-light); transform: translate(-1px,-1px); box-shadow: 5px 5px 0 var(--gold-dim); }
    .pixel-btn:active { transform: translate(3px,3px); box-shadow: 1px 1px 0 var(--gold-dim); }
    .btn-sm { padding: 5px 10px; font-size: 6px; }
    .btn-outline { background: var(--blue-mid); color: var(--gold); }
    .btn-green  { background: var(--green);  color: #fff; box-shadow: 4px 4px 0 #1a6e3c; }
    .btn-row { display: flex; gap: 12px; margin-top: 18px; flex-wrap: wrap; align-items: center; }
    .filter-row { display: flex; gap: 14px; flex-wrap: wrap; margin-bottom: 18px; align-items: center; }
    .filter-label { font-family: 'Outfit', sans-serif; font-size: 11px; font-weight: 600; color: var(--text-muted); letter-spacing: 0.08em; text-transform: uppercase; }
    .form-group { margin-bottom: 15px; }
    .form-grid { display: grid; grid-template-columns: 1fr; gap: 15px 20px; }
    .form-grid .form-group { margin-bottom: 0; }
    .form-grid .pixel-input { margin-bottom: 0; }
    .admin-pw-wrap { position: relative; }
    .admin-pw-wrap .pixel-input { padding-right: 44px; }
    .admin-pw-toggle { position: absolute; top: 50%; right: 12px; transform: translateY(-50%); border: 0; background: transparent; color: var(--text-muted); cursor: pointer; }
    .admin-pw-toggle:hover, .admin-pw-toggle:focus-visible { color: var(--gold); }
    .admin-strength-row { display: flex; gap: 4px; margin-top: 7px; }
    .admin-strength-segment { height: 5px; flex: 1; background: var(--blue-mid); }
    .admin-strength-segment.weak { background: #c0392b; }
    .admin-strength-segment.moderate { background: #e67e22; }
    .admin-strength-segment.strong { background: #27ae60; }
    .admin-strength-label { min-height: 18px; margin-top: 4px; color: var(--text-muted); font-size: 12px; text-align: right; }
    .section-choice-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 6px 12px; max-height: 170px; overflow-y: auto; padding: 8px; background: var(--blue-deep); border: 1px solid var(--blue-mid); }
    .section-choice { display: flex; align-items: center; gap: 8px; min-height: 32px; color: #fff; font-size: 13px; cursor: pointer; }
    .section-choice input { width: 16px; height: 16px; accent-color: var(--gold); flex: 0 0 auto; }
    .section-choice-toolbar { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin: 8px 0 4px; }
    .section-choice-toolbar button { padding: 4px 8px; font-size: 10px; }
    .section-choice-count { color: var(--text-muted); font-size: 12px; }
    .teacher-assignment { margin-top: 8px; }
    .teacher-assignment-sections { color: var(--text-muted); font-size: 13px; }
    .col-span-2 { grid-column: 1 / -1; }
    @media (min-width: 768px) {
      .form-grid { grid-template-columns: 1fr 1fr; }
    }
    .form-label { font-family: 'Outfit', sans-serif; font-size: 11px; font-weight: 600; color: var(--text-dim); display: block; margin-bottom: 7px; letter-spacing: 0.08em; }

    /* ===== GRADE BADGE ===== */
    .grade-badge { display: inline-block; font-family: 'Outfit', sans-serif; font-size: 12px; font-weight: 700; padding: 4px 10px; border: 2px solid; min-width: 44px; text-align: center; }
    .grade-a, .grade-b, .grade-green { color: #5dde90; border-color: var(--green); background: rgba(39,174,96,0.18); }
    .grade-c, .grade-yellow { color: var(--gold-light); border-color: var(--gold); background: rgba(240,192,48,0.18); }
    .grade-d, .grade-f, .grade-red { color: #ff7770; border-color: var(--red); background: rgba(192,57,43,0.18); }
    .grade-none { color: var(--text-muted); border-color: var(--blue-mid); background: transparent; font-size: 14px; }

    /* ===== PROGRESS BAR ===== */
    .prog-wrap { width: 120px; background: var(--blue-deep); border: 2px solid var(--blue-mid); height: 14px; display: inline-block; vertical-align: middle; position: relative; }
    .prog-fill { height: 100%; display: block; transition: width 0.3s; }
    .prog-text { font-size: 13px; color: var(--text-dim); margin-left: 6px; vertical-align: middle; }

    /* ===== MODALS ===== */
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(5,3,8,0.88); z-index: 200; align-items: center; justify-content: center; }
    .modal-overlay.open { display: flex; }
    .modal-box { background: var(--blue-dark); border: 2px solid var(--blue-mid); box-shadow: 6px 6px 0 var(--gold-dim), 0 0 0 1px var(--gold); padding: 28px; width: 90%; max-width: 560px; max-height: 90vh; overflow-y: auto; }
    .modal-box.wide { max-width: 750px; }
    .modal-title { font-family: 'Cinzel', serif; font-size: 15px; font-weight: 700; color: var(--gold); text-shadow: 2px 2px 0 var(--gold-dim); margin-bottom: 18px; padding-bottom: 10px; border-bottom: 2px solid var(--gold-dim); }
    .modal-student-meta { display: flex; gap: 24px; margin-bottom: 18px; flex-wrap: wrap; }
    .meta-item { font-size: 16px; color: var(--text-dim); }
    .meta-item b { color: var(--gold); font-family: 'Outfit', sans-serif; font-size: 11px; font-weight: 600; display: block; margin-bottom: 4px; }

    /* ===== OVERALL GRADE CARD ===== */
    .overall-card { background: var(--blue-ui); border: 2px solid var(--gold-dim); padding: 16px 22px; margin-bottom: 18px; display: flex; align-items: center; gap: 20px; flex-wrap: wrap; }
    .overall-big { font-family: 'Cinzel', serif; font-weight: 700; font-size: 26px; }
    .overall-label { font-size: 16px; color: var(--text-dim); }
    .overall-percent { font-size: 22px; color: #fff; }

    /* ===== TEACHERS LIST ===== */
    .teacher-card { display: flex; align-items: center; gap: 14px; background: var(--blue-ui); border: 2px solid var(--blue-mid); padding: 14px 18px; margin-bottom: 10px; }
    .teacher-card-details { min-width: 0; overflow-wrap: anywhere; }
    .teacher-delete-btn { margin-left: auto; flex-shrink: 0; padding: 8px 12px; background: var(--red); box-shadow: 3px 3px 0 #600010; color: #fff; }
    .teacher-delete-btn:hover { background: #e04b3b; }
    .teacher-avatar { width: 40px; height: 40px; background: var(--blue-mid); border: 2px solid var(--gold-dim); display: flex; align-items: center; justify-content: center; font-family: 'Outfit', sans-serif; font-size: 14px; font-weight: 600; color: var(--gold); flex-shrink: 0; }
    .teacher-name { font-size: 18px; color: rgba(220,235,255,0.9); }
    .teacher-email { font-size: 14px; color: var(--text-muted); }

    /* ===== SCROLLBAR ===== */
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: var(--blue-deep); }
    ::-webkit-scrollbar-thumb { background: var(--blue-mid); border: 2px solid var(--gold-dim); }

    /* ===== TABLE SCROLL ===== */
    .table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }

    /* ===== HAMBURGER ===== */
    .hamburger {
      display: none;
      width: 44px;
      height: 44px;
      flex: 0 0 44px;
      align-items: center;
      justify-content: center;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      background: transparent;
      border: 1px solid rgba(240,192,0,0.3);
      border-radius: 4px;
      padding: 0;
      margin-right: 10px;
      touch-action: manipulation;
      -webkit-tap-highlight-color: rgba(240,192,48,0.2);
    }
    .hamburger:hover, .hamburger:focus-visible {
      background: rgba(240,192,0,0.1);
      border-color: var(--gold);
    }
    .hamburger span { display: block; width: 22px; height: 3px; background: var(--gold); transition: all 0.2s; }

    /* ===== SIDEBAR OVERLAY ===== */
    .sidebar-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.65);
      backdrop-filter: blur(2px);
      -webkit-backdrop-filter: blur(2px);
      z-index: 990;
    }
    .sidebar-overlay.open { display: block; }

    /* ===== SIDEBAR MOBILE HEADER ===== */
    .sidebar-mobile-header {
      display: none;
      align-items: center;
      justify-content: space-between;
      padding: 14px 16px;
      border-bottom: 2px solid var(--blue-mid);
      margin-bottom: 8px;
      background: var(--blue-deep);
    }
    .sidebar-mobile-title {
      font-family: 'Cinzel', serif;
      font-size: 14px;
      font-weight: 700;
      color: var(--gold);
      letter-spacing: 0.1em;
    }
    .sidebar-close-btn {
      background: none;
      border: 1px solid var(--gold-dim);
      color: var(--gold);
      font-size: 22px;
      line-height: 1;
      width: 34px;
      height: 34px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      border-radius: 4px;
      padding: 0;
    }
    .sidebar-close-btn:hover {
      background: var(--gold);
      color: var(--blue-deep);
    }

    /* ===== TABLET RESPONSIVE (769px – 1024px) ===== */
    @media (min-width: 769px) and (max-width: 1024px) {
      .sidebar { width: 160px; }
      .nav-btn { font-size: 11px; padding: 12px 12px; }
      .main { padding: 18px; }
      .topbar { padding: 12px 20px; }
      .topbar-title { font-size: 14px; }
      .topbar-subtitle { font-size: 12px; }
      .panel { padding: 18px; }
      .pixel-table th, .pixel-table td { padding: 8px 10px; font-size: 14px; }
      .filter-row { flex-wrap: wrap; gap: 8px; }
      .filter-row select[style], .filter-row input[style] { width: 100% !important; max-width: 200px; margin: 0 !important; }
    }

    /* ===== MOBILE RESPONSIVE (≤768px) ===== */
    @media (max-width: 768px) {
      .shell { height: auto; min-height: 100vh; min-height: 100dvh; }
      .hamburger { display: flex; }
      .sidebar-mobile-header { display: flex; }
      .sidebar {
        position: fixed;
        top: 0; left: 0; bottom: 0;
        height: 100%;
        height: 100dvh;
        z-index: 1000;
        transform: translateX(-100%);
        transition: transform 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        padding: 0 0 20px 0 !important;
        width: 240px;
        max-width: 80vw;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
        box-shadow: 4px 0 25px rgba(0,0,0,0.7), 2px 0 0 var(--gold);
      }
      .sidebar.open { transform: translateX(0); }
      .wrapper { overflow: visible; }
      .topbar { padding: 12px 16px; flex-wrap: wrap; gap: 6px; }
      .topbar-title { font-size: 13px; }
      .topbar-subtitle { display: none; }
      .topbar-gems { display: none; }
      .logout-btn { font-size: 11px; padding: 7px 12px; }
      .main { min-height: auto; padding: 14px; overflow: visible; }
      .form-grid { grid-template-columns: 1fr !important; }
      .filter-row { flex-direction: column; align-items: flex-start; gap: 8px; }
      .filter-row select, .filter-row input { width: 100% !important; margin: 0 !important; max-width: 100%; }
      .pixel-table th, .pixel-table td { padding: 7px 10px; white-space: nowrap; font-size: 13px; }
      .btn-row { flex-wrap: wrap; }
    }

    @media (max-width: 480px) {
      .topbar-title { font-size: 11px; }
      .panel { padding: 14px 12px; }
      .panel-title { font-size: 14px; }
      .pixel-btn { font-size: 10px; padding: 9px 12px; }
      .logout-btn { font-size: 10px; padding: 6px 10px; }
      .student-pagination { align-items: flex-start; flex-direction: column; }
    }
    /* ===== SHARED DASHBOARD DESIGN SYSTEM ===== */
    :root {
      --gold: #f5c84b;
      --gold-dim: #806422;
      --gold-light: #ffe28a;
      --blue-dark: #0c142b;
      --blue-mid: #2a385d;
      --blue-deep: #091126;
      --blue-ui: #172443;
      --text-dim: #eef2ff;
      --text-muted: #a7b3cd;
      --red: #d65b64;
      --green: #42c98b;
      --surface: rgba(15, 25, 50, 0.94);
      --surface-soft: rgba(25, 39, 72, 0.72);
      --line: rgba(157, 177, 220, 0.16);
      --radius-lg: 18px;
      --radius-md: 12px;
    }
    html, body { color: #eef2ff; }
    body { background: #080e1f; }
    .dashboard-background {
      background:
        radial-gradient(ellipse at 12% 8%, rgba(116, 72, 201, 0.2), transparent 38%),
        radial-gradient(ellipse at 92% 18%, rgba(19, 151, 145, 0.14), transparent 36%),
        radial-gradient(ellipse at 55% 100%, rgba(34, 79, 170, 0.2), transparent 44%),
        linear-gradient(135deg, #080e1f 0%, #111d39 55%, #090f20 100%);
    }
    button, a, select, summary { -webkit-tap-highlight-color: transparent; }
    :focus-visible { outline: 2px solid var(--gold-light); outline-offset: 3px; }
    .topbar {
      padding: 14px clamp(16px, 3vw, 36px);
      background: rgba(10, 18, 38, 0.94);
      border-bottom: 1px solid var(--line);
      box-shadow: 0 8px 28px rgba(0, 0, 0, 0.24);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
    }
    .topbar::before { height: 1px; opacity: 0.7; }
    .topbar-title { color: var(--gold-light); text-shadow: none; font-size: 15px; letter-spacing: 0.08em; }
    .topbar-subtitle { color: var(--text-muted); font-size: 11px; letter-spacing: 0.12em; }
    .topbar-gems { display: none; }
    .topbar-actions { gap: 8px; }
    .manual-help-btn {
      display: grid;
      place-items: center;
      width: 40px;
      height: 40px;
      color: #f4d576;
      background: rgba(245, 200, 75, 0.08);
      border: 1px solid rgba(245, 200, 75, 0.25);
      border-radius: 10px;
      font-size: 17px;
      transition: color 0.16s ease, background 0.16s ease, transform 0.16s ease;
    }
    .manual-help-btn:hover, .manual-help-btn:focus-visible {
      color: #10182d;
      background: var(--gold-light);
      outline: none;
      transform: translateY(-1px);
    }
    .logout-btn {
      padding: 9px 14px;
      color: #f0c4c6;
      background: rgba(214, 91, 100, 0.1);
      border: 1px solid rgba(214, 91, 100, 0.28);
      border-radius: 9px;
      box-shadow: none;
      font-size: 10px;
      transition: color 0.16s ease, background 0.16s ease, border-color 0.16s ease;
    }
    .logout-btn:hover {
      color: #fff;
      background: rgba(214, 91, 100, 0.26);
      border-color: rgba(214, 91, 100, 0.55);
      box-shadow: none;
      transform: translateY(-1px);
    }

    .sidebar {
      width: 220px;
      padding: 18px 12px;
      gap: 5px;
      background: rgba(10, 18, 38, 0.88);
      border-right: 1px solid var(--line);
      box-shadow: none;
      backdrop-filter: blur(14px);
      -webkit-backdrop-filter: blur(14px);
    }
    .nav-btn {
      min-height: 46px;
      padding: 12px 14px;
      border: 1px solid transparent;
      border-left: 1px solid transparent;
      border-radius: 10px;
      color: #b7c2d9;
      font-size: 12px;
      letter-spacing: 0.045em;
      line-height: 1.4;
      transition: color 0.16s ease, background 0.16s ease, border-color 0.16s ease, transform 0.16s ease;
    }
    .nav-btn i { width: 18px; margin-right: 8px; color: #8594b2; text-align: center; }
    .nav-btn:hover { color: #fff; background: rgba(255, 255, 255, 0.045); border-color: var(--line); transform: translateX(2px); }
    .nav-btn.active {
      color: var(--gold-light);
      background: linear-gradient(100deg, rgba(245, 200, 75, 0.13), rgba(245, 200, 75, 0.035));
      border-color: rgba(245, 200, 75, 0.18);
      box-shadow: inset 3px 0 0 var(--gold);
    }
    .nav-btn.active i { color: var(--gold-light); }
    .main { padding: clamp(18px, 3vw, 36px); scrollbar-color: #39496e transparent; }
    .section { max-width: 1440px; margin: 0 auto; }
    .panel {
      padding: clamp(18px, 2.4vw, 28px);
      margin-bottom: 20px;
      background: linear-gradient(145deg, rgba(17, 29, 57, 0.96), rgba(12, 21, 43, 0.96));
      border: 1px solid var(--line);
      border-radius: var(--radius-lg);
      box-shadow: 0 16px 38px rgba(0, 0, 0, 0.2), inset 0 1px 0 rgba(255, 255, 255, 0.025);
    }
    .panel-title {
      padding-bottom: 15px;
      margin-bottom: 20px;
      color: #f8d879;
      text-shadow: none;
      font-family: 'Outfit', sans-serif;
      font-size: 17px;
      font-weight: 700;
      letter-spacing: 0.055em;
      border-bottom: 1px solid var(--line);
    }

    .pixel-table { border-collapse: separate; border-spacing: 0; font-size: 14px; }
    .pixel-table th, .pixel-table td { border: 0; border-bottom: 1px solid var(--line); padding: 13px 15px; }
    .pixel-table th {
      color: #c9d4eb;
      background: rgba(7, 14, 30, 0.72);
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.11em;
      white-space: nowrap;
    }
    .pixel-table th:first-child { border-radius: 9px 0 0 0; }
    .pixel-table th:last-child { border-radius: 0 9px 0 0; }
    .pixel-table td { color: #dbe3f4; }
    .pixel-table tr:nth-child(even) td { background: rgba(255, 255, 255, 0.018); }
    .pixel-table tr:hover td { background: rgba(245, 200, 75, 0.045); }
    .sort-header:hover { color: var(--gold-light); }
    .leaderboard-rank-gold td, .leaderboard-rank-silver td, .leaderboard-rank-bronze td { border-top: 1px solid currentColor; border-bottom: 1px solid currentColor; }
    .leaderboard-rank-gold td { color: #f5d875; }
    .leaderboard-rank-silver td { color: #d5deef; }
    .leaderboard-rank-bronze td { color: #d89d6a; }

    .filter-row {
      gap: 12px;
      padding: 14px;
      background: rgba(7, 14, 30, 0.42);
      border: 1px solid var(--line);
      border-radius: 11px;
    }
    .filter-label, .form-label { color: #bac6df; font-size: 10px; letter-spacing: 0.1em; }
    .pixel-input, .pixel-select {
      padding: 11px 13px;
      color: #eef2ff;
      background-color: #0b142a;
      border: 1px solid rgba(157, 177, 220, 0.22);
      border-radius: 9px;
      font-size: 14px;
      letter-spacing: 0.015em;
      transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
    }
    .pixel-input:focus, .pixel-select:focus {
      border-color: rgba(245, 200, 75, 0.65);
      background: #0d1832;
      box-shadow: 0 0 0 3px rgba(245, 200, 75, 0.08);
    }
    .pixel-input::placeholder { color: #71809f; }
    .pixel-select {
      padding-right: 40px;
      background-image:
        linear-gradient(45deg, transparent 50%, var(--gold) 50%),
        linear-gradient(135deg, var(--gold) 50%, transparent 50%);
      background-position: calc(100% - 17px) 50%, calc(100% - 12px) 50%;
      background-size: 5px 5px, 5px 5px;
      background-repeat: no-repeat;
      appearance: none;
      -webkit-appearance: none;
    }
    .pixel-select option { background: #0b142a; }
    .pixel-btn {
      padding: 10px 15px;
      color: #171d2d;
      background: linear-gradient(135deg, #ffe28a, #eeb943);
      border: 1px solid rgba(255, 236, 171, 0.72);
      border-radius: 9px;
      box-shadow: 0 5px 13px rgba(0, 0, 0, 0.18);
      font-size: 10px;
      letter-spacing: 0.065em;
      transition: filter 0.16s ease, transform 0.16s ease, background 0.16s ease;
    }
    .pixel-btn:hover:not(:disabled) {
      color: #171d2d;
      background: linear-gradient(135deg, #ffebaa, #f3c75e);
      box-shadow: 0 7px 16px rgba(0, 0, 0, 0.24);
      filter: brightness(1.04);
      transform: translateY(-1px);
    }
    .pixel-btn:active:not(:disabled) { transform: translateY(0); }
    .btn-outline {
      color: #e8d18c;
      background: rgba(245, 200, 75, 0.08);
      border: 1px solid rgba(245, 200, 75, 0.32);
      box-shadow: none;
    }
    .btn-outline:hover:not(:disabled) { color: #fff; background: rgba(245, 200, 75, 0.16); box-shadow: none; }
    .btn-green, .student-action-btn--grades, .section-action-btn--edit {
      color: #c7f5de;
      background: rgba(39, 174, 96, 0.16);
      border: 1px solid rgba(66, 201, 139, 0.35);
      box-shadow: none;
    }
    .btn-green:hover:not(:disabled), .student-action-btn--grades:hover:not(:disabled),
    .section-action-btn--edit:hover:not(:disabled) { color: #eafff3; background: rgba(39, 174, 96, 0.28); box-shadow: none; }
    .teacher-delete-btn, .section-action-btn--delete, .student-action-btn--remove {
      color: #ffdfe0;
      background: rgba(214, 91, 100, 0.16);
      border: 1px solid rgba(214, 91, 100, 0.38);
      box-shadow: none;
    }
    .teacher-delete-btn:hover:not(:disabled), .section-action-btn--delete:hover:not(:disabled),
    .student-action-btn--remove:hover:not(:disabled) { color: #fff; background: rgba(214, 91, 100, 0.3); box-shadow: none; }
    .pixel-btn:disabled { box-shadow: none; }

    .class-card, .teacher-card, .overall-card {
      background: linear-gradient(135deg, rgba(28, 43, 77, 0.58), rgba(9, 16, 34, 0.78));
      border: 1px solid var(--line);
      border-radius: 12px;
      box-shadow: none;
    }
    .teacher-card { padding: 16px; }
    .teacher-avatar {
      color: var(--gold-light);
      background: rgba(245, 200, 75, 0.1);
      border: 1px solid rgba(245, 200, 75, 0.28);
      border-radius: 50%;
    }
    .teacher-name { color: #eff3ff; }
    .teacher-email, .teacher-assignment-sections { color: #9eacc7; }
    .section-choice-list {
      padding: 10px;
      background: rgba(7, 14, 30, 0.55);
      border: 1px solid var(--line);
      border-radius: 10px;
    }
    .section-choice { padding: 7px; border-radius: 7px; }
    .section-choice:hover { background: rgba(255, 255, 255, 0.035); }
    .student-verification-badge, .grade-badge {
      border-radius: 999px;
      box-shadow: none;
      font-size: 10px;
    }
    .student-verification-badge { border-width: 1px; }
    .student-verification-badge--verified, .grade-a, .grade-b, .grade-green {
      color: #7ce2ac; border-color: rgba(66, 201, 139, 0.34); background: rgba(39, 174, 96, 0.14);
    }
    .student-verification-badge--unverified, .grade-d, .grade-f, .grade-red {
      color: #ffabb0; border-color: rgba(214, 91, 100, 0.34); background: rgba(192, 57, 43, 0.14);
    }
    .grade-c, .grade-yellow { color: #f8dc82; border-color: rgba(245, 200, 75, 0.34); background: rgba(240, 192, 48, 0.13); }
    .grade-none { color: #a7b3cd; border-color: var(--line); border-radius: 999px; }
    .prog-wrap { height: 8px; overflow: hidden; background: #091126; border: 1px solid var(--line); border-radius: 999px; }
    .prog-fill { border-radius: inherit; }
    .student-action-btn, .section-action-btn { border-radius: 8px; }
    .student-action-buttons { min-width: 200px; }
    .student-pagination { color: #a7b3cd; }
    .student-pagination .pixel-btn { padding: 8px 12px; }

    .modal-overlay { background: rgba(3, 8, 20, 0.76); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); }
    .modal-box, .manual-dialog {
      background: #101b36;
      border: 1px solid rgba(245, 200, 75, 0.4);
      border-radius: 16px;
      box-shadow: 0 24px 70px rgba(0, 0, 0, 0.52);
    }
    .modal-title { color: #f8d879; text-shadow: none; border-color: var(--line); }
    .manual-dialog h2 { color: #f8d879; }
    ::-webkit-scrollbar-track { background: #091126; }
    ::-webkit-scrollbar-thumb { background: #39496e; border: 2px solid #0c142b; border-radius: 999px; }

    .grade-report-summary {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
      margin: 12px 0 18px;
    }
    .grade-report-summary-card {
      min-height: 92px;
      padding: 14px;
      background: linear-gradient(135deg, rgba(28, 43, 77, 0.58), rgba(9, 16, 34, 0.78));
      border: 1px solid var(--line);
      border-radius: 12px;
    }
    .grade-report-summary-card small {
      display: block;
      color: #9eacc7;
      font-size: 10px;
      letter-spacing: 0.12em;
      margin-bottom: 8px;
    }
    .grade-report-summary-card strong {
      color: #eff3ff;
      font-family: 'Cinzel', serif;
      font-size: 18px;
    }

    @media print {
      body * { visibility: hidden !important; }
      #modalGrades,
      #modalGrades * { visibility: visible !important; }
      #modalGrades {
        display: flex !important;
        position: absolute !important;
        inset: 0 !important;
        min-height: 100vh;
        background: #fff !important;
      }
      #modalGrades .modal-box {
        width: 100% !important;
        max-width: none !important;
        max-height: none !important;
        margin: 0;
        overflow: visible;
        background: #fff !important;
        color: #111 !important;
        border: 0;
        border-radius: 0;
        box-shadow: none;
      }
      #modalGrades .btn-row,
      #modalGrades .modal-overlay-close { display: none !important; }
      #modalGrades .modal-title,
      #modalGrades .overall-label,
      #modalGrades .grade-report-summary-card small,
      #modalGrades .overall-percent,
      #modalGrades .modal-student-meta,
      #modalGrades .pixel-table { color: #111 !important; }
      #modalGrades .overall-card,
      #gradesSummary,
      #modalGrades .grade-report-summary-card {
        background: #fff !important;
        border: 1px solid #999 !important;
        box-shadow: none;
      }
    }
    @media (max-width: 560px) {
      .grade-report-summary { grid-template-columns: 1fr; }
    }

    @media (max-width: 768px) {
      .sidebar {
        padding: 0 0 20px !important;
        background: rgba(10, 18, 38, 0.98);
        border-right: 1px solid var(--line);
        box-shadow: 18px 0 45px rgba(0, 0, 0, 0.42);
      }
      .sidebar-mobile-header { border-color: var(--line); background: #0a1226; }
      .main { padding: 16px; }
      .panel { padding: 20px; }
      .filter-row { flex-direction: column; align-items: stretch; }
      .filter-row select, .filter-row input, .filter-row button { width: 100% !important; max-width: 100%; }
      .pixel-table { min-width: 650px; }
      .pixel-table th, .pixel-table td { padding: 10px 12px; }
    }
    @media (max-width: 540px) {
      .topbar { padding: 9px 12px; flex-wrap: nowrap; gap: 8px; }
      .topbar-brand { min-width: 0; gap: 8px; }
      .topbar-brand > div:last-child { min-width: 0; }
      .topbar-title { overflow: hidden; font-size: 11px; letter-spacing: 0.035em; text-overflow: ellipsis; white-space: nowrap; }
      .topbar-actions { gap: 5px; }
      .logout-btn { padding: 8px 9px; font-size: 9px; letter-spacing: 0.04em; }
      .main { padding: 12px; }
      .panel { padding: 17px 14px; margin-bottom: 14px; border-radius: 14px; }
      .panel-title { padding-bottom: 12px; margin-bottom: 16px; font-size: 14px; }
      .student-action-buttons { min-width: 160px; }
      .student-pagination { align-items: flex-start; flex-direction: column; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; }
    }
  </style>
</head>
<body>

<div class="dashboard-background" aria-hidden="true"></div>

<div class="shell">
  <!-- Sidebar overlay for mobile -->
  <div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

  <!-- TOPBAR -->
  <div class="topbar">
    <div class="topbar-brand">
      <button class="hamburger" id="hamburgerBtn" onclick="toggleSidebar()" aria-label="Menu">
        <span></span><span></span><span></span>
      </button>
      <div class="topbar-gems">
        <div class="gem"></div><div class="gem" style="opacity:0.5;"></div><div class="gem"></div>
      </div>
      <div>
        <div class="topbar-title">CLASH OF SUBJECT</div>
        <div class="topbar-subtitle">ADMIN COMMAND CENTER</div>
      </div>
    </div>
    <div class="topbar-actions">
      <button type="button" class="manual-help-btn" aria-label="Open admin system manual" aria-haspopup="dialog" aria-controls="systemManual" onclick="document.getElementById('systemManual').showModal()">?</button>
      <a href="{{ route('logout') }}" class="logout-btn"><i class="fas fa-sign-out-alt"></i> LOGOUT</a>
    </div>
  </div>

  <div class="wrapper">
    <!-- SIDEBAR -->
    <nav class="sidebar" id="sidebar">
      <div class="sidebar-mobile-header">
        <span class="sidebar-mobile-title">⚔ MENU</span>
        <button type="button" class="sidebar-close-btn" onclick="closeSidebar()" aria-label="Close menu">&times;</button>
      </div>
      <button class="nav-btn active" id="nav-students" onclick="showSection('students', this)">
        <i class="fas fa-users"></i>STUDENTS
      </button>
      <button class="nav-btn" id="nav-lrn-verification" onclick="showSection('lrn-verification', this)">
        <i class="fas fa-id-card"></i>LRN VERIFICATION
      </button>
      <button class="nav-btn" id="nav-teachers-list" onclick="showSection('teachers-list', this)">
        <i class="fas fa-chalkboard-teacher"></i>TEACHERS
      </button>
      <button class="nav-btn" id="nav-teacher" onclick="showSection('teacher', this)">
        <i class="fas fa-user-plus"></i>REGISTER
      </button>
      <button class="nav-btn" id="nav-sections" onclick="showSection('sections', this)">
        <i class="fas fa-school"></i>SECTIONS
      </button>
    </nav>

    <!-- MAIN -->
    <main class="main">
      {{-- ===== STUDENTS SECTION ===== --}}
      <section id="section-students" class="section active">
        <div class="panel">
          <div class="panel-title">👥 STUDENTS MANAGEMENT</div>

          @php
            $uniqueSections = collect($students)->pluck('section')->filter()->unique()->sort()->values();
          @endphp

          <div class="filter-row">
            <span class="filter-label">FILTER SECTION:</span>
            <select class="pixel-select" style="width:auto;margin:0;" id="filterStudentSection" onchange="filterStudents(this.value)">
              <option value="all">All Sections</option>
              @foreach($uniqueSections as $sec)
                <option value="{{ $sec }}">{{ $sec }}</option>
              @endforeach
            </select>
            <span class="filter-label" style="margin-left:20px;">SEARCH:</span>
            <input type="text" class="pixel-input" id="searchStudent" style="width:200px;margin:0;" placeholder="Name or LRN..." oninput="filterStudents()">
          </div>

          <div style="overflow-x:auto;">
            <table class="pixel-table">
              <thead>
                <tr>
                  <th>#</th>
                  <th>LRN</th>
                  <th>NAME</th>
                  <th>SECTION</th>
                  <th>VERIFICATION</th>
                  <th>GRADE</th>
                  <th aria-sort="none" id="adminScoreSortHeader">
                    <button type="button" class="sort-header" onclick="sortAdminStudentsByScore()" aria-label="Sort students by overall percentage">
                      OVERALL % <span class="sort-indicator" id="adminScoreSortIndicator" aria-hidden="true">↕</span>
                    </button>
                  </th>
                  <th>ACTIONS</th>
                </tr>
              </thead>
              <tbody id="studentsTableBody">
                @forelse($students as $s)
                  @php
                    $sm = $scoreMap[$s->id] ?? null;
                    $pct = $sm ? (float)$sm->overall_percent : null;
                    if ($pct === null) {
                      $gradeClass = 'grade-none';
                    } else {
                      $gradeClass = $pct >= 86 ? 'grade-green' : ($pct >= 75 ? 'grade-yellow' : 'grade-red');
                    }
                    $progColor = $pct === null ? '#1e2a50' : ($pct >= 86 ? '#27ae60' : ($pct >= 75 ? '#f0c030' : '#c0392b'));
                  @endphp
                  <tr class="student-row"
                      data-section="{{ strtolower($s->section ?? '') }}"
                      data-name="{{ strtolower($s->first_name.' '.$s->last_name) }}"
                      data-lrn="{{ $s->lrn ?? '' }}"
                      data-is-verified="{{ $s->is_verified ? 'true' : 'false' }}"
                      data-parent-email="{{ $s->parent_email ?? '' }}"
                      data-overall-percent="{{ $pct ?? '' }}">
                    <td>{{ $s->id }}</td>
                    <td><span style="color:var(--gold);">{{ $s->lrn ?: '—' }}</span></td>
                    <td>{{ $s->first_name }} {{ $s->last_name }}</td>
                    <td>{{ $s->section ?: '—' }}</td>
                    <td>
                      <span class="student-verification-badge {{ $s->is_verified ? 'student-verification-badge--verified' : 'student-verification-badge--unverified' }}">
                        {{ $s->is_verified ? 'VERIFIED' : 'NOT VERIFIED' }}
                      </span>
                    </td>
                    <td>
                      <span class="grade-badge {{ $gradeClass }}">{{ $pct !== null ? $pct.'%' : 'N/A' }}</span>
                    </td>
                    <td>
                      @if($pct !== null)
                        <span class="prog-wrap">
                          <span class="prog-fill" style="width:{{ min($pct,100) }}%; background:{{ $progColor }};"></span>
                        </span>
                        <span class="prog-text">{{ $pct }}%</span>
                      @else
                        <span style="color:var(--text-muted);font-size:15px;">No data</span>
                      @endif
                    </td>
                    <td>
                      <div class="student-action-buttons">
                      <button class="pixel-btn btn-sm student-action-btn student-action-btn--edit"
                        onclick="openEditStudent({{ $s->id }}, '{{ addslashes($s->lrn ?? '') }}', '{{ addslashes($s->section ?? '') }}', '{{ addslashes($s->first_name.' '.$s->last_name) }}', this.closest('tr').dataset.parentEmail, this.closest('tr').dataset.isVerified === 'true')">
                        <i class="fas {{ $s->lrn ? 'fa-pen' : 'fa-id-card' }}"></i> {{ $s->lrn ? 'EDIT' : 'ADD LRN' }}
                      </button>
                      <button class="pixel-btn btn-sm btn-green student-action-btn student-action-btn--grades"
                        onclick="openGrades({{ $s->id }}, '{{ addslashes($s->first_name.' '.$s->last_name) }}')">
                        <i class="fas fa-chart-bar"></i> GRADES
                      </button>
                      <button type="button" class="pixel-btn btn-sm student-action-btn student-action-btn--remove" onclick="removeStudent({{ $s->id }}, this)">
                        <i class="fas fa-trash"></i> REMOVE
                      </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="8" style="text-align:center;color:var(--text-muted);padding:20px;">No students registered yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="student-pagination" id="adminStudentPagination" hidden>
            <span id="adminStudentPageInfo"></span>
            <div class="student-pagination-controls">
              <button type="button" class="pixel-btn" id="adminStudentPrev" onclick="changeAdminStudentPage(-1)">PREVIOUS</button>
              <span id="adminStudentPageNumber"></span>
              <button type="button" class="pixel-btn" id="adminStudentNext" onclick="changeAdminStudentPage(1)">NEXT</button>
            </div>
          </div>
        </div>
      </section>

      {{-- ===== LRN VERIFICATION SECTION ===== --}}
      <section id="section-lrn-verification" class="section">
        <div class="panel">
          <div class="panel-title"><i class="fas fa-id-card"></i> STUDENT LRN VERIFICATION</div>
          <p style="color:var(--text-muted);font-size:15px;margin-bottom:18px;">
            Add a student's 12-digit LRN and verify it after confirming the student record. Matching roster LRNs are verified automatically.
          </p>
          @php
            $studentsNeedingLrnReview = $students->filter(fn ($student) => !$student->lrn || !$student->is_verified);
          @endphp
          <div class="filter-row">
            <label class="filter-label" for="searchLrnReview">SEARCH STUDENTS:</label>
            <input type="search" class="pixel-input" id="searchLrnReview"
              style="width:min(100%, 360px);margin:0;"
              placeholder="Name, LRN, or section..."
              aria-label="Search students by name, LRN, or section">
          </div>
          <div style="overflow-x:auto;">
            <table class="pixel-table">
              <thead>
                <tr>
                  <th>NAME</th>
                  <th>LRN</th>
                  <th>SECTION</th>
                  <th>VERIFICATION</th>
                  <th>ACTION</th>
                </tr>
              </thead>
              <tbody>
                @forelse($studentsNeedingLrnReview as $student)
                  <tr class="lrn-review-row"
                      data-student-id="{{ $student->id }}"
                      data-lrn="{{ $student->lrn ?? '' }}"
                      data-section="{{ $student->section ?? '' }}"
                      data-name="{{ $student->first_name . ' ' . $student->last_name }}"
                      data-parent-email="{{ $student->parent_email ?? '' }}"
                      data-is-verified="{{ $student->is_verified ? 'true' : 'false' }}">
                    <td>{{ $student->first_name }} {{ $student->last_name }}</td>
                    <td style="color:var(--gold);">{{ $student->lrn ?: 'Not assigned' }}</td>
                    <td>{{ $student->section ?: '—' }}</td>
                    <td>
                      <span class="student-verification-badge student-verification-badge--unverified">
                        {{ $student->is_verified ? 'LRN NEEDED' : 'NOT VERIFIED' }}
                      </span>
                    </td>
                    <td>
                      <button type="button" class="pixel-btn btn-sm student-action-btn student-action-btn--edit"
                        onclick="openLrnReviewStudent(this)">
                        <i class="fas {{ $student->lrn ? 'fa-check' : 'fa-id-card' }}"></i>
                        {{ $student->lrn ? 'VERIFY LRN' : 'ADD LRN' }}
                      </button>
                    </td>
                  </tr>
                @empty
                  <tr id="lrnReviewEmpty">
                    <td colspan="5" style="text-align:center;color:var(--text-muted);padding:20px;">
                      All students have an assigned and verified LRN.
                    </td>
                  </tr>
                @endforelse
                <tr id="lrnReviewNoResults" hidden>
                  <td colspan="5" style="text-align:center;color:var(--text-muted);padding:20px;">
                    No students match your search.
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
          <div class="student-pagination" id="lrnReviewPagination" hidden>
            <span id="lrnReviewPageInfo"></span>
            <div class="student-pagination-controls">
              <button type="button" class="pixel-btn" id="lrnReviewPrev" onclick="changeLrnReviewPage(-1)">PREVIOUS</button>
              <span id="lrnReviewPageNumber"></span>
              <button type="button" class="pixel-btn" id="lrnReviewNext" onclick="changeLrnReviewPage(1)">NEXT</button>
            </div>
          </div>
        </div>
      </section>

      {{-- ===== TEACHERS LIST SECTION ===== --}}
      <section id="section-teachers-list" class="section">
        <div class="panel">
          <div class="panel-title">🎓 REGISTERED TEACHERS</div>
          @if($teachers->isEmpty())
            <p style="color:var(--text-muted);font-size:18px;">No teachers registered yet. Use the REGISTER tab to add one.</p>
          @else
            <div style="margin-bottom:14px;font-size:16px;color:var(--text-dim);">
              Total teachers: <strong id="teacherCount" style="color:var(--gold);">{{ $teachers->count() }}</strong>
            </div>
            <div id="teacherList">
            @foreach($teachers as $t)
              <div class="teacher-card" data-teacher-card="{{ $t->id }}">
                <div class="teacher-avatar">{{ strtoupper(substr($t->first_name,0,1)) }}</div>
                <div class="teacher-card-details">
                  <div class="teacher-name">{{ $t->first_name }} {{ $t->last_name }}</div>
                  <div class="teacher-email">{{ $t->email }}</div>
                  <div class="teacher-email">Subject: {{ $t->subject ? ucfirst($t->subject) : 'Not assigned' }}</div>
                  <div class="teacher-assignment-sections">
                    Sections:
                    {{ ($teacherSections->get($t->id) ?? collect())->isNotEmpty() ? ($teacherSections->get($t->id) ?? collect())->implode(', ') : 'None assigned' }}
                  </div>
                  <div class="teacher-assignment">
                    <div class="section-choice-toolbar">
                      <button type="button" class="pixel-btn btn-outline" onclick="toggleAllSectionChoices('teacher-sections-{{ $t->id }}', true)">SELECT ALL</button>
                      <button type="button" class="pixel-btn btn-outline" onclick="toggleAllSectionChoices('teacher-sections-{{ $t->id }}', false)">CLEAR</button>
                      <span class="section-choice-count" id="teacher-sections-count-{{ $t->id }}">0 selected</span>
                    </div>
                    <div class="section-choice-list" id="teacher-sections-{{ $t->id }}" aria-label="Sections to assign to {{ $t->first_name }} {{ $t->last_name }}">
                      @foreach($sections as $section)
                        <label class="section-choice">
                          <input type="checkbox" value="{{ $section->id }}" onchange="updateSectionChoiceCount('teacher-sections-{{ $t->id }}', 'teacher-sections-count-{{ $t->id }}')" {{ $sections->isEmpty() ? 'disabled' : '' }}>
                          <span>{{ $section->name }}</span>
                        </label>
                      @endforeach
                    </div>
                    <button type="button" class="pixel-btn" onclick="assignTeacherSection({{ $t->id }}, this)" {{ $sections->isEmpty() ? 'disabled' : '' }}>
                      <i class="fas fa-link" aria-hidden="true"></i> ASSIGN SECTIONS
                    </button>
                  </div>
                </div>
                <button type="button" class="pixel-btn teacher-delete-btn" onclick="removeTeacher({{ $t->id }}, this)" aria-label="Delete teacher {{ $t->first_name }} {{ $t->last_name }}">
                  <i class="fas fa-trash" aria-hidden="true"></i> DELETE
                </button>
              </div>
            @endforeach
            </div>
            <p id="noTeachersMessage" style="display:none;color:var(--text-muted);font-size:16px;">No teachers registered yet. Use the REGISTER tab to add one.</p>
          @endif
          <div class="btn-row" style="margin-top:16px;">
            <button class="pixel-btn" onclick="showSection('teacher', document.getElementById('nav-teacher'))">
              <i class="fas fa-plus"></i> REGISTER NEW TEACHER
            </button>
          </div>
        </div>
      </section>

      {{-- ===== REGISTER TEACHER SECTION ===== --}}
      <section id="section-teacher" class="section">
        <div class="panel">
          <div class="panel-title">➕ REGISTER TEACHER ACCOUNT</div>

          <form action="{{ route('admin.register_teacher') }}" method="POST" id="teacherForm">
            @csrf
            <div class="form-grid">
              <div class="form-group">
                <label class="form-label" for="t_first_name">FIRST NAME</label>
                <input type="text" id="t_first_name" name="first_name" class="pixel-input" value="{{ old('first_name') }}" pattern="[^0-9]+" title="Names cannot contain numbers." required placeholder="e.g. Maria">
              </div>
              <div class="form-group">
                <label class="form-label" for="t_last_name">LAST NAME</label>
                <input type="text" id="t_last_name" name="last_name" class="pixel-input" value="{{ old('last_name') }}" pattern="[^0-9]+" title="Names cannot contain numbers." required placeholder="e.g. Santos">
              </div>
              <div class="form-group col-span-2">
                <label class="form-label" for="t_email">EMAIL ADDRESS (LOGIN ID)</label>
                <input type="email" id="t_email" name="email" class="pixel-input" value="{{ old('email') }}" required placeholder="teacher@school.edu">
              </div>
              <div class="form-group col-span-2">
                <label class="form-label" for="t_subject">SUBJECT</label>
                <select id="t_subject" name="subject" class="pixel-input" required>
                  <option value="" disabled {{ old('subject') ? '' : 'selected' }}>Select a subject</option>
                  <option value="english" {{ old('subject') === 'english' ? 'selected' : '' }}>English</option>
                  <option value="math" {{ old('subject') === 'math' ? 'selected' : '' }}>Math</option>
                  <option value="science" {{ old('subject') === 'science' ? 'selected' : '' }}>Science</option>
                </select>
              </div>
              <div class="form-group col-span-2">
                <span class="form-label">ASSIGN SECTIONS (OPTIONAL)</span>
                <div class="section-choice-toolbar">
                  <button type="button" class="pixel-btn btn-outline" onclick="toggleAllSectionChoices('new-teacher-sections', true)">SELECT ALL</button>
                  <button type="button" class="pixel-btn btn-outline" onclick="toggleAllSectionChoices('new-teacher-sections', false)">CLEAR</button>
                  <span class="section-choice-count" id="new-teacher-sections-count">0 selected</span>
                </div>
                <div class="section-choice-list" id="new-teacher-sections" aria-label="Sections to assign to the new teacher">
                  @foreach($sections as $section)
                    <label class="section-choice">
                      <input type="checkbox" name="section_ids[]" value="{{ $section->id }}" onchange="updateSectionChoiceCount('new-teacher-sections', 'new-teacher-sections-count')" {{ in_array((string) $section->id, old('section_ids', []), true) ? 'checked' : '' }}>
                      <span>{{ $section->name }}</span>
                    </label>
                  @endforeach
                </div>
              </div>
              <div class="form-group">
                <label class="form-label" for="t_password">PASSWORD</label>
                <div class="admin-pw-wrap">
                  <input type="password" id="t_password" name="password" class="pixel-input" minlength="6" pattern="(?=.*[A-Z])(?=.*[0-9])(?=.*[^A-Za-z0-9]).{6,}" title="Use at least 6 characters, including a number, an uppercase letter, and a special character." required placeholder="Create a password" oninput="checkAdminPasswordStrength(this)">
                  <button type="button" class="admin-pw-toggle" onclick="toggleAdminPassword('t_password', this)" aria-label="Show password" aria-pressed="false"><i class="fas fa-eye" aria-hidden="true"></i></button>
                </div>
                <div class="admin-strength-row" aria-hidden="true">
                  <span class="admin-strength-segment"></span><span class="admin-strength-segment"></span>
                  <span class="admin-strength-segment"></span><span class="admin-strength-segment"></span>
                </div>
                <div class="admin-strength-label" aria-live="polite"></div>
                <small class="teacher-email">At least 6 characters, a number, an uppercase letter, and one special character.</small>
              </div>
              <div class="form-group">
                <label class="form-label" for="t_confirm_password">CONFIRM PASSWORD</label>
                <div class="admin-pw-wrap">
                  <input type="password" id="t_confirm_password" name="confirm_password" class="pixel-input" required placeholder="Repeat password">
                  <button type="button" class="admin-pw-toggle" onclick="toggleAdminPassword('t_confirm_password', this)" aria-label="Show password" aria-pressed="false"><i class="fas fa-eye" aria-hidden="true"></i></button>
                </div>
              </div>
            </div>
            <div class="btn-row">
              <button type="submit" class="pixel-btn"><i class="fas fa-user-plus"></i> CREATE TEACHER</button>
              <button type="button" class="pixel-btn btn-outline" onclick="document.getElementById('teacherForm').reset()">CLEAR</button>
            </div>
          </form>
        </div>
      </section>

      {{-- ===== SECTIONS SECTION ===== --}}
      <section id="section-sections" class="section">
        <div class="panel">
          <div class="panel-title">🏫 SECTIONS MANAGEMENT <span style="font-size:12px;font-weight:400;">(Share each enrollment code with students in that section.)</span></div>

          <!-- Add Section Form -->
          <form id="addSectionForm" onsubmit="addSection(event)" style="margin-bottom: 24px;">
            @csrf
            <div class="filter-row" style="align-items: flex-end;">
              <div style="flex: 1; min-width: 250px;">
                <label class="form-label" for="new_section_name">ADD NEW SECTION</label>
                <input type="text" id="new_section_name" class="pixel-input" placeholder="e.g. Grade 7 - Rizal" required style="margin: 0;">
              </div>
              <button type="submit" class="pixel-btn" style="height: 46px; margin-bottom: 0;"><i class="fas fa-plus"></i> ADD SECTION</button>
            </div>
          </form>

          <!-- Sections List / Table -->
          <div style="overflow-x:auto;">
            <table class="pixel-table">
              <thead>
                <tr>
                  <th style="width: 80px;">#</th>
                  <th>SECTION NAME</th>
                  <th style="width: 180px;">STUDENT ENROLLMENT CODE</th>
                  <th style="width: 200px;">ACTIONS</th>
                </tr>
              </thead>
              <tbody id="sectionsTableBody">
                @forelse($sections as $sec)
                  <tr id="section-row-{{ $sec->id }}">
                    <td>{{ $sec->id }}</td>
                    <td>
                      <span id="section-name-display-{{ $sec->id }}">{{ $sec->name }}</span>
                      <input type="text" id="section-name-input-{{ $sec->id }}" class="pixel-input" value="{{ $sec->name }}" style="display: none; width: 100%; margin: 0; padding: 6px 10px;">
                    </td>
                    <td><strong>{{ $sec->enrollment_code }}</strong></td>
                    <td>
                      <div id="section-actions-view-{{ $sec->id }}" class="section-action-buttons">
                        <button class="pixel-btn section-action-btn section-action-btn--edit" onclick="startEditSection({{ $sec->id }})">
                          <i class="fas fa-pen"></i> EDIT
                        </button>
                        <button class="pixel-btn section-action-btn section-action-btn--delete" onclick="deleteSection({{ $sec->id }})">
                          <i class="fas fa-trash"></i> DELETE
                        </button>
                      </div>
                      <div id="section-actions-edit-{{ $sec->id }}" class="section-action-buttons" style="display: none;">
                        <button class="pixel-btn section-action-btn btn-green" onclick="saveSectionEdit({{ $sec->id }})">
                          <i class="fas fa-save"></i> SAVE
                        </button>
                        <button class="pixel-btn section-action-btn btn-outline" onclick="cancelEditSection({{ $sec->id }})">
                          <i class="fas fa-times"></i> CANCEL
                        </button>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr id="no-sections-row"><td colspan="4" style="text-align:center;color:var(--text-muted);padding:20px;">No sections registered yet.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>

        </div>
      </section>

    </main>
  </div>
</div>

{{-- ===== MODAL: EDIT STUDENT SECTION ===== --}}
<div class="modal-overlay" id="modalEditStudent">
  <div class="modal-box">
    <div class="modal-title">✏️ EDIT STUDENT — <span id="editStudentName" style="color:#fff;font-family:'Outfit',sans-serif;font-size:16px;"></span></div>

    <div class="form-group">
      <label class="form-label" for="editLrn">LEARNER REFERENCE NUMBER (LRN) <span style="font-size:12px;color:var(--text-muted);font-weight:normal;">(12 digits)</span></label>
      <input type="text" id="editLrn" class="pixel-input" placeholder="12-digit LRN" maxlength="12" pattern="[0-9]{12}" inputmode="numeric">
    </div>

    <div class="form-group">
      <label class="form-label" style="display:flex;align-items:center;gap:10px;">
        <input type="checkbox" id="editLrnVerified" style="width:18px;height:18px;accent-color:var(--green);">
        VERIFY THIS LRN
      </label>
      <small style="color:var(--text-muted);">Only verify after confirming the student’s LRN. Matching roster records are verified automatically.</small>
    </div>

    <div class="form-group">
      <label class="form-label" for="editSection">SECTION</label>
      <select id="editSection" class="pixel-select">
        <option value="">-- No Section Assigned --</option>
        @foreach($sections as $sec)
          <option value="{{ $sec->name }}">{{ $sec->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="form-group">
      <label class="form-label" for="editParentEmail">PARENT / GUARDIAN EMAIL</label>
      <input type="email" id="editParentEmail" class="pixel-input" placeholder="parent@example.com" maxlength="150">
    </div>

    <p id="editStudentMsg" style="font-size:16px;margin-bottom:10px;min-height:20px;"></p>

    <div class="btn-row">
      <button class="pixel-btn" onclick="saveStudent()"><i class="fas fa-save"></i> SAVE CHANGES</button>
      <button class="pixel-btn btn-outline" onclick="closeModal('modalEditStudent')">CANCEL</button>
    </div>
  </div>
</div>

<dialog class="manual-dialog" id="systemManual" aria-labelledby="adminManualTitle" aria-describedby="adminManualDescription">
  <h2 id="adminManualTitle">ADMIN SYSTEM MANUAL</h2>
  <p id="adminManualDescription">Use the sidebar to manage student accounts, teachers, and school sections.</p>
  <ul>
    <li><strong>Students:</strong> Browse and manage student records, including account details and assigned sections.</li>
    <li><strong>LRN Verification:</strong> Review student LRN verification submissions and their current status.</li>
    <li><strong>Teachers:</strong> View registered teachers and manage their section assignments.</li>
    <li><strong>Register:</strong> Create a teacher account and assign the teacher to one or more sections.</li>
    <li><strong>Sections:</strong> Add, edit, or delete school sections. Review the confirmation before deleting.</li>
    <li><strong>Logout:</strong> Sign out of the admin account when you are finished.</li>
  </ul>
  <button type="button" class="manual-dialog-close" onclick="document.getElementById('systemManual').close()">CLOSE</button>
</dialog>

{{-- ===== MODAL: STUDENT GRADES ===== --}}
<div class="modal-overlay" id="modalGrades">
  <div class="modal-box wide">
    <div class="modal-title">📊 GRADE REPORT — <span id="gradesStudentName" style="color:#fff;font-family:'Outfit',sans-serif;font-size:16px;"></span></div>

    <div class="modal-student-meta" id="gradesMeta"></div>

    <div class="overall-card" id="gradesOverall">
      <div class="overall-big" id="gradesLetter">—</div>
      <div>
        <div class="overall-label">OVERALL GRADE</div>
        <div class="overall-percent" id="gradesPercent">—</div>
        <div style="font-size:14px;color:var(--text-muted);" id="gradesRatio">— / — questions correct</div>
      </div>
    </div>

    <div id="gradesSummary" style="display:none;">
      <div style="font-family:'Cinzel',serif;font-size:14px;font-weight:700;color:var(--gold);margin-bottom:10px;">PERFORMANCE SUMMARY</div>
      <div class="grade-report-summary">
        <div class="grade-report-summary-card">
          <small>PERFORMANCE</small>
          <strong id="gradesSummaryStatus">—</strong>
        </div>
        <div class="grade-report-summary-card">
          <small>STRONGEST SUBJECT</small>
          <strong id="gradesSummaryStrongest">—</strong>
        </div>
        <div class="grade-report-summary-card">
          <small>NEEDS ATTENTION</small>
          <strong id="gradesSummaryWeakest">—</strong>
        </div>
      </div>
      <p id="gradesSummarySubjects" style="display:none;margin:0;color:var(--text-muted);"></p>
    </div>

    <div id="gradesTableWrap" style="overflow-x:auto;">
      <p style="color:var(--text-muted);font-size:17px;" id="gradesEmpty">Loading...</p>
    </div>

    <div class="btn-row" style="margin-top:18px;">
      <button type="button" class="pixel-btn btn-outline" onclick="printGradeReport()">PRINT REPORT</button>
      <button class="pixel-btn btn-outline" onclick="closeModal('modalGrades')">CLOSE</button>
    </div>
  </div>
</div>

@include('components.app-dialog')

<script>
  @if(session('success'))
    showAppDialog(@json(session('success')), { title: 'SUCCESS' });
  @endif
  @if(session('error'))
    showAppDialog(@json(session('error')), { title: 'ERROR' });
  @endif
  @if($errors->any())
    showAppDialog(@json($errors->all()).join('\n'), { title: 'PLEASE CHECK YOUR INPUT' });
  @endif
</script>

<script>
  // ===== NAV =====
  function toggleSidebar() {
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('sidebarOverlay');
    const btn = document.getElementById('hamburgerBtn');
    if (!sb || !ov) return;
    const isOpen = sb.classList.toggle('open');
    ov.classList.toggle('open', isOpen);
    if (btn) btn.setAttribute('aria-expanded', String(isOpen));
    document.body.style.overflow = isOpen ? 'hidden' : '';
  }
  function closeSidebar() {
    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('sidebarOverlay');
    const btn = document.getElementById('hamburgerBtn');
    if (sb) sb.classList.remove('open');
    if (ov) ov.classList.remove('open');
    if (btn) btn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
  }
  document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeSidebar();
  });

  function showSection(id, btn) {
    closeSidebar();
    document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
    const sectionEl = document.getElementById('section-' + id);
    if (sectionEl) sectionEl.classList.add('active');
    document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
    if (btn) btn.classList.add('active');
    
    // Save active tab to localStorage to persist across reloads
    localStorage.setItem('admin_active_tab', id);
  }

  // Restore active tab on load
  window.addEventListener('DOMContentLoaded', () => {
    // If Laravel returned a success session variable (usually redirects to teachers-list)
    @if(session('success') && request()->is('admin/dashboard'))
      showSection('teachers-list', document.getElementById('nav-teachers-list'));
      return;
    @endif

    const activeTab = localStorage.getItem('admin_active_tab') || 'students';
    const btn = document.getElementById('nav-' + activeTab) || document.getElementById('nav-students');
    showSection(activeTab, btn);
  });

  // ===== FILTER / SEARCH STUDENTS =====
  let adminStudentPage = 1;
  let adminFilteredStudents = [];
  let adminScoreSortDirection = null;
  const adminStudentPageSize = 10;

  function filterStudents(sectionVal) {
    const secFilter = sectionVal !== undefined ? sectionVal : document.getElementById('filterStudentSection').value;
    const search    = document.getElementById('searchStudent').value.trim().toLowerCase();
    const rows = Array.from(document.querySelectorAll('.student-row'));
    adminScoreSortDirection = null;
    document.getElementById('adminScoreSortHeader').setAttribute('aria-sort', 'none');
    document.getElementById('adminScoreSortIndicator').textContent = '↕';
    adminFilteredStudents = rows.filter(row => {
      const rowSec  = row.getAttribute('data-section');
      const rowName = row.getAttribute('data-name');
      const rowLrn  = row.getAttribute('data-lrn').toLowerCase();
      const secOk   = secFilter === 'all' || rowSec === secFilter.toLowerCase();
      const srchOk  = !search || rowName.includes(search) || rowLrn.includes(search);
      return secOk && srchOk;
    });

    adminStudentPage = 1;
    renderAdminStudentPage(rows);
  }

  function renderAdminStudentPage(rows = Array.from(document.querySelectorAll('.student-row'))) {
    const filteredRows = adminFilteredStudents;
    const pageCount = Math.max(1, Math.ceil(filteredRows.length / adminStudentPageSize));
    adminStudentPage = Math.min(adminStudentPage, pageCount);
    const pageStart = (adminStudentPage - 1) * adminStudentPageSize;
    const visibleRows = filteredRows.slice(pageStart, pageStart + adminStudentPageSize);
    rows.forEach(row => { row.style.display = 'none'; });
    visibleRows.forEach(row => { row.style.display = 'table-row'; });

    const pagination = document.getElementById('adminStudentPagination');
    pagination.hidden = filteredRows.length <= adminStudentPageSize;
    document.getElementById('adminStudentPageInfo').textContent = filteredRows.length
      ? `Showing ${pageStart + 1}–${pageStart + visibleRows.length} of ${filteredRows.length} students`
      : 'No students match your filters';
    document.getElementById('adminStudentPageNumber').textContent = `Page ${adminStudentPage} of ${pageCount}`;
    document.getElementById('adminStudentPrev').disabled = adminStudentPage === 1;
    document.getElementById('adminStudentNext').disabled = adminStudentPage === pageCount;

    let noResults = document.getElementById('studentNoResults');
    if (!noResults && rows.length) {
      noResults = document.createElement('tr');
      noResults.id = 'studentNoResults';
      noResults.innerHTML = '<td colspan="8" style="text-align:center;color:var(--text-muted);padding:20px;">No students match your filters.</td>';
      document.getElementById('studentsTableBody').appendChild(noResults);
    }
    if (noResults) noResults.style.display = filteredRows.length ? 'none' : 'table-row';
  }

  function changeAdminStudentPage(direction) {
    adminStudentPage += direction;
    const rows = Array.from(document.querySelectorAll('.student-row'));
    renderAdminStudentPage(rows);
  }

  function sortAdminStudentsByScore() {
    adminScoreSortDirection = adminScoreSortDirection === 'asc' ? 'desc' : 'asc';
    const direction = adminScoreSortDirection === 'asc' ? 1 : -1;
    adminFilteredStudents.sort((a, b) => {
      const scoreA = a.dataset.overallPercent === '' ? null : Number(a.dataset.overallPercent);
      const scoreB = b.dataset.overallPercent === '' ? null : Number(b.dataset.overallPercent);
      if (scoreA === null || scoreB === null) {
        if (scoreA === scoreB) return Number(a.cells[0].textContent) - Number(b.cells[0].textContent);
        return scoreA === null ? 1 : -1;
      }
      const scoreDifference = scoreA - scoreB;
      return scoreDifference === 0
        ? Number(a.cells[0].textContent) - Number(b.cells[0].textContent)
        : scoreDifference * direction;
    });
    adminStudentPage = 1;
    document.getElementById('adminScoreSortHeader').setAttribute(
      'aria-sort',
      adminScoreSortDirection === 'asc' ? 'ascending' : 'descending'
    );
    document.getElementById('adminScoreSortIndicator').textContent =
      adminScoreSortDirection === 'asc' ? '↑' : '↓';
    renderAdminStudentPage();
  }

  // Keep section filter in sync when typing in search
  document.getElementById('searchStudent').addEventListener('input', () => filterStudents());
  filterStudents();

  const lrnReviewSearch = document.getElementById('searchLrnReview');
  let lrnReviewPage = 1;
  const lrnReviewPageSize = 10;

  function renderLrnReviewPage() {
    const rows = Array.from(document.querySelectorAll('.lrn-review-row'));
    const search = lrnReviewSearch.value.trim().toLowerCase();
    const filteredRows = rows.filter(row => [
      row.dataset.name,
      row.dataset.lrn,
      row.dataset.section
    ].join(' ').toLowerCase().includes(search));
    const pageCount = Math.max(1, Math.ceil(filteredRows.length / lrnReviewPageSize));
    lrnReviewPage = Math.min(lrnReviewPage, pageCount);
    const pageStart = (lrnReviewPage - 1) * lrnReviewPageSize;
    const visibleRows = filteredRows.slice(pageStart, pageStart + lrnReviewPageSize);

    rows.forEach(row => { row.hidden = true; });
    visibleRows.forEach(row => { row.hidden = false; });

    const emptyState = document.getElementById('lrnReviewEmpty');
    if (emptyState) emptyState.hidden = rows.length > 0;
    document.getElementById('lrnReviewNoResults').hidden = rows.length === 0 || filteredRows.length > 0;

    const pagination = document.getElementById('lrnReviewPagination');
    pagination.hidden = filteredRows.length <= lrnReviewPageSize;
    document.getElementById('lrnReviewPageInfo').textContent = filteredRows.length
      ? `Showing ${pageStart + 1}–${pageStart + visibleRows.length} of ${filteredRows.length} students`
      : 'No students match your search';
    document.getElementById('lrnReviewPageNumber').textContent = `Page ${lrnReviewPage} of ${pageCount}`;
    document.getElementById('lrnReviewPrev').disabled = lrnReviewPage === 1;
    document.getElementById('lrnReviewNext').disabled = lrnReviewPage === pageCount;
  }

  function changeLrnReviewPage(direction) {
    lrnReviewPage += direction;
    renderLrnReviewPage();
  }

  if (lrnReviewSearch) {
    lrnReviewSearch.addEventListener('input', () => {
      lrnReviewPage = 1;
      renderLrnReviewPage();
    });
    renderLrnReviewPage();
  }

  // ===== EDIT STUDENT MODAL =====
  let currentStudentId = null;

  function openEditStudent(id, lrn, section, name, parentEmail = '', isVerified = false) {
    currentStudentId = id;
    document.getElementById('editStudentName').textContent = name;
    document.getElementById('editLrn').value     = lrn;
    document.getElementById('editLrnVerified').checked = isVerified;
    document.getElementById('editParentEmail').value = parentEmail;
    
    // Set editSection dropdown value
    const select = document.getElementById('editSection');
    select.value = ''; // Reset first
    
    // Check if the section option exists
    let exists = false;
    for (let i = 0; i < select.options.length; i++) {
      if (select.options[i].value === section) {
        exists = true;
        break;
      }
    }
    
    // If it doesn't exist and is not empty, dynamically add a temporary option (legacy value)
    if (!exists && section) {
      const opt = document.createElement('option');
      opt.value = section;
      opt.textContent = section + ' (Legacy)';
      select.appendChild(opt);
    }
    
    select.value = section;
    document.getElementById('editStudentMsg').textContent = '';
    document.getElementById('modalEditStudent').classList.add('open');
  }

  function openLrnReviewStudent(button) {
    const row = button.closest('.lrn-review-row');
    if (!row) return;

    openEditStudent(
      Number(row.dataset.studentId),
      row.dataset.lrn,
      row.dataset.section,
      row.dataset.name,
      row.dataset.parentEmail,
      row.dataset.isVerified === 'true'
    );
  }

  function closeModal(id) {
    document.getElementById(id).classList.remove('open');
  }

  async function removeStudent(id, button) {
    const row = button.closest('.student-row');
    const studentName = row?.cells[2]?.textContent.trim() || 'this student';
    if (!await showAppDialog(`Permanently remove ${studentName} and their saved scores and class links? This cannot be undone.`, {
      title: 'DELETE STUDENT',
      confirm: true,
      confirmLabel: 'DELETE',
      danger: true
    })) return;

    button.disabled = true;
    try {
      const response = await fetch('/backend/admin/delete_student', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ student_id: id })
      });
      const data = await response.json();
      if (!response.ok || !data.success) {
        throw new Error(data.message || 'Could not remove the student.');
      }
      row.remove();
      filterStudents();
    } catch (error) {
      console.error('Student removal failed:', error);
      await showAppDialog(error.message || 'Could not remove the student. Please try again.', { title: 'STUDENT DELETE FAILED' });
      button.disabled = false;
    }
  }

  async function removeTeacher(id, button) {
    const card = button.closest('[data-teacher-card]');
    const teacherName = card?.querySelector('.teacher-name')?.textContent.trim() || 'this teacher';
    if (!await showAppDialog(`Permanently remove ${teacherName}, their classes, questions, and class scores? Student accounts will remain. This cannot be undone.`, {
      title: 'DELETE TEACHER',
      confirm: true,
      confirmLabel: 'DELETE',
      danger: true
    })) return;

    button.disabled = true;
    try {
      const response = await fetch('/backend/admin/delete_teacher', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ teacher_id: id })
      });
      const data = await response.json();
      if (!response.ok || !data.success) {
        throw new Error(data.message || 'Could not remove the teacher.');
      }

      card.remove();
      const remainingTeachers = document.querySelectorAll('[data-teacher-card]').length;
      const count = document.getElementById('teacherCount');
      if (count) count.textContent = String(remainingTeachers);
      if (remainingTeachers === 0) {
        document.getElementById('noTeachersMessage').style.display = 'block';
      }
    } catch (error) {
      console.error('Teacher removal failed:', error);
      await showAppDialog(error.message || 'Could not remove the teacher. Please try again.', { title: 'TEACHER DELETE FAILED' });
      button.disabled = false;
    }
  }

  async function saveStudent() {
    const lrn     = document.getElementById('editLrn').value.trim();
    const isVerified = document.getElementById('editLrnVerified').checked;
    const section = document.getElementById('editSection').value.trim();
    const parentEmail = document.getElementById('editParentEmail').value.trim();
    const msg     = document.getElementById('editStudentMsg');

    if (lrn && !/^[0-9]{12}$/.test(lrn)) {
      msg.style.color = 'var(--red)';
      msg.textContent  = 'LRN must be exactly 12 numeric digits.';
      return;
    }
    if (!lrn && isVerified) {
      msg.style.color = 'var(--red)';
      msg.textContent = 'Enter the student LRN before verifying it.';
      return;
    }

    msg.style.color = 'var(--gold)';
    msg.textContent  = 'Saving...';

    try {
      const res = await fetch("/backend/admin/update_student", {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ student_id: currentStudentId, lrn, is_verified: isVerified, section, parent_email: parentEmail })
      });
      const data = await res.json();
      if (res.ok && data.success) {
        msg.style.color = 'var(--green)';
        msg.textContent  = `✓ ${data.message || 'Student updated.'} Refreshing...`;
        setTimeout(() => location.reload(), 900);
      } else {
        msg.style.color = 'var(--red)';
        msg.textContent  = data.message || 'Error saving.';
      }
    } catch (e) {
      msg.style.color = 'var(--red)';
      msg.textContent  = 'Network error.';
    }
  }

  // ===== GRADE MODAL =====
  function letterGrade(pct) {
    const letter = pct >= 90 ? 'A' : pct >= 80 ? 'B' : pct >= 70 ? 'C' : pct >= 60 ? 'D' : 'F';
    const cls = pct >= 86 ? 'grade-green' : pct >= 75 ? 'grade-yellow' : 'grade-red';
    return { letter, cls };
  }

  function printGradeReport() {
    if (!document.getElementById('modalGrades').classList.contains('open')) return;
    window.print();
  }

  async function openGrades(id, name) {
    // Reset
    document.getElementById('gradesStudentName').textContent = name;
    document.getElementById('gradesMeta').innerHTML         = '';
    document.getElementById('gradesTableWrap').innerHTML    = '<p style="color:var(--text-muted);font-size:17px;">Loading...</p>';
    document.getElementById('gradesLetter').textContent     = '—';
    document.getElementById('gradesPercent').textContent    = '—';
    document.getElementById('gradesRatio').textContent      = '— / — questions correct';
    document.getElementById('gradesSummary').style.display = 'none';
    document.getElementById('modalGrades').classList.add('open');

    try {
      const url = `/backend/admin/get_student_grades/${id}`;
      const res  = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
      const data = await res.json();

      if (!data.success) {
        document.getElementById('gradesTableWrap').innerHTML = `<p style="color:var(--red);">Error: ${data.message}</p>`;
        return;
      }

      // Meta
      document.getElementById('gradesMeta').innerHTML = `
        <div class="meta-item"><b>LRN</b>${data.student.lrn || 'Not set'}</div>
        <div class="meta-item"><b>SECTION</b>${data.student.section || 'Not assigned'}</div>
      `;
      
      // Overall
      const o = data.overall;
      if (o.total > 0) {
        const { letter, cls } = letterGrade(o.percent);
        const overallEl = document.getElementById('gradesLetter');
        overallEl.textContent = letter;
        overallEl.className   = 'overall-big grade-badge ' + cls;
        document.getElementById('gradesPercent').textContent = o.percent + '%';
        document.getElementById('gradesRatio').textContent   = `${o.correct} / ${o.total} questions correct`;
      } else {
        document.getElementById('gradesLetter').textContent  = 'N/A';
        document.getElementById('gradesPercent').textContent = 'No scores yet';
        document.getElementById('gradesRatio').textContent   = '';
      }

      const summary = data.summary;
      if (summary && summary.submission_count > 0) {
        document.getElementById('gradesSummaryStatus').textContent =
          `${summary.status} • ${o.percent}%`;

        const strongest = summary.strongest_subject
          ? `${summary.strongest_subject} • ${summary.strongest_percent}%`
          : 'No data';
        const weakest = summary.weakest_subject
          ? `${summary.weakest_subject} • ${summary.weakest_percent}%`
          : 'No data';
        document.getElementById('gradesSummaryStrongest').textContent = strongest;
        document.getElementById('gradesSummaryWeakest').textContent =
          summary.strongest_subject === summary.weakest_subject ? 'None identified' : weakest;
        document.getElementById('gradesSummary').style.display = 'block';
      }

      // Scores table
      if (!data.scores || data.scores.length === 0) {
        document.getElementById('gradesTableWrap').innerHTML =
          '<p style="color:var(--text-muted);font-size:17px;">No game scores recorded for this student yet.</p>';
        return;
      }

      let rows = '';
      data.scores.forEach(s => {
        const pct  = s.total > 0 ? Math.round((s.correct / s.total) * 100) : 0;
        const g    = letterGrade(pct);
        const fill = `background:${pct >= 86 ? '#27ae60' : pct >= 75 ? '#f0c030' : '#c0392b'}`;
        rows += `<tr>
          <td>${s.subject}</td>
          <td><span style="text-transform:capitalize;">${s.type}</span></td>
          <td>${s.correct} / ${s.total}</td>
          <td>
            <span class="prog-wrap"><span class="prog-fill" style="width:${pct}%;${fill};"></span></span>
            <span class="prog-text">${pct}%</span>
          </td>
          <td><span class="grade-badge ${g.cls}">${g.letter}</span></td>
        </tr>`;
      });

      document.getElementById('gradesTableWrap').innerHTML = `
        <table class="pixel-table" style="margin-top:4px;">
          <thead>
            <tr>
              <th>SUBJECT</th>
              <th>TYPE</th>
              <th>SCORE</th>
              <th>PROGRESS</th>
              <th>GRADE</th>
            </tr>
          </thead>
          <tbody>${rows}</tbody>
        </table>`;

    } catch (e) {
      document.getElementById('gradesTableWrap').innerHTML = '<p style="color:var(--red);">Failed to load grades.</p>';
    }
  }

  // Close modal on overlay click
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', e => { if (e.target === overlay) overlay.classList.remove('open'); });
  });

  // Re-open correct tab if teacher registration just succeeded
  @if(session('success') && request()->is('admin/dashboard'))
    showSection('teachers-list', document.getElementById('nav-teachers-list'));
  @endif

  async function assignTeacherSection(teacherId, button) {
    const sectionList = document.getElementById(`teacher-sections-${teacherId}`);
    const sectionIds = Array.from(sectionList?.querySelectorAll('input[type="checkbox"]:checked') ?? [], checkbox => checkbox.value);
    if (!sectionIds.length) {
      await showAppDialog('Select at least one section to assign.', { title: 'SECTION REQUIRED' });
      sectionList?.querySelector('input[type="checkbox"]')?.focus();
      return;
    }

    button.disabled = true;
    try {
      const response = await fetch("{{ route('admin.assign_teacher_section') }}", {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: JSON.stringify({ teacher_id: teacherId, section_ids: sectionIds })
      });
      const data = await response.json();
      if (!response.ok || !data.success) {
        throw new Error(data.message || 'Could not assign the section.');
      }

      location.reload();
    } catch (error) {
      console.error('Teacher section assignment failed:', error);
      await showAppDialog(error.message || 'Could not assign the section. Please try again.', { title: 'SECTION ASSIGNMENT FAILED' });
      button.disabled = false;
    }
  }

  function toggleAllSectionChoices(listId, checked) {
    const list = document.getElementById(listId);
    if (!list) return;
    list.querySelectorAll('input[type="checkbox"]:not(:disabled)').forEach(checkbox => {
      checkbox.checked = checked;
    });
    updateSectionChoiceCount(listId);
  }

  function updateSectionChoiceCount(listId, countId = null) {
    const list = document.getElementById(listId);
    if (!list) return;
    const selectedCount = list.querySelectorAll('input[type="checkbox"]:checked').length;
    const count = document.getElementById(countId || `${listId}-count`);
    if (count) count.textContent = `${selectedCount} selected`;
  }

  document.querySelectorAll('.section-choice-list').forEach(list => updateSectionChoiceCount(list.id));

  function toggleAdminPassword(inputId, button) {
    const input = document.getElementById(inputId);
    const isVisible = input.type === 'text';
    input.type = isVisible ? 'password' : 'text';
    button.setAttribute('aria-pressed', String(!isVisible));
    button.setAttribute('aria-label', isVisible ? 'Show password' : 'Hide password');
    button.innerHTML = `<i class="fas fa-eye${isVisible ? '' : '-slash'}" aria-hidden="true"></i>`;
  }

  function checkAdminPasswordStrength(input) {
    const field = input.closest('.form-group');
    const segments = field.querySelectorAll('.admin-strength-segment');
    const label = field.querySelector('.admin-strength-label');
    segments.forEach(segment => segment.className = 'admin-strength-segment');

    if (!input.value) {
      label.textContent = '';
      return;
    }

    let score = 0;
    if (input.value.length >= 8) score++;
    if (/[A-Z]/.test(input.value)) score++;
    if (/[0-9]/.test(input.value)) score++;
    if (/[^A-Za-z0-9]/.test(input.value)) score++;

    const level = score <= 2 ? 'weak' : (score === 3 ? 'moderate' : 'strong');
    segments.forEach((segment, index) => {
      if (index < score) segment.classList.add(level);
    });
    label.textContent = `${level[0].toUpperCase()}${level.slice(1)} password`;
    label.style.color = level === 'weak' ? '#e57373' : (level === 'moderate' ? '#f0a050' : '#5dde90');
  }

  // ===== SECTION CRUD =====
  async function addSection(e) {
    e.preventDefault();
    const nameInput = document.getElementById('new_section_name');
    const name = nameInput.value.trim();
    if (!name) return;

    try {
      const res = await fetch("{{ route('admin.add_section') }}", {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ name })
      });
      const data = await res.json();
      if (data.success) {
        location.reload();
      } else {
        await showAppDialog(data.message || 'Error adding section.', { title: 'SECTION ADD FAILED' });
      }
    } catch (err) {
      await showAppDialog('Network error adding section.', { title: 'NETWORK ERROR' });
    }
  }

  function startEditSection(id) {
    document.getElementById('section-name-display-' + id).style.display = 'none';
    document.getElementById('section-name-input-' + id).style.display = 'block';
    document.getElementById('section-actions-view-' + id).style.display = 'none';
    document.getElementById('section-actions-edit-' + id).style.display = 'block';
  }

  function cancelEditSection(id) {
    const displaySpan = document.getElementById('section-name-display-' + id);
    const input = document.getElementById('section-name-input-' + id);
    input.value = displaySpan.textContent; // Reset input
    
    displaySpan.style.display = 'inline';
    input.style.display = 'none';
    document.getElementById('section-actions-view-' + id).style.display = 'block';
    document.getElementById('section-actions-edit-' + id).style.display = 'none';
  }

  async function saveSectionEdit(id) {
    const input = document.getElementById('section-name-input-' + id);
    const name = input.value.trim();
    if (!name) return;

    try {
      const res = await fetch("{{ route('admin.update_section') }}", {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ section_id: id, name })
      });
      const data = await res.json();
      if (data.success) {
        location.reload();
      } else {
        await showAppDialog(data.message || 'Error updating section.', { title: 'SECTION UPDATE FAILED' });
      }
    } catch (err) {
      await showAppDialog('Network error updating section.', { title: 'NETWORK ERROR' });
    }
  }

  async function deleteSection(id) {
    if (!await showAppDialog('Are you sure you want to delete this section? Students in this section will have their section cleared.', {
      title: 'DELETE SECTION',
      confirm: true,
      confirmLabel: 'DELETE',
      danger: true
    })) return;

    try {
      const res = await fetch("{{ route('admin.delete_section') }}", {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ section_id: id })
      });
      const data = await res.json();
      if (data.success) {
        location.reload();
      } else {
        await showAppDialog(data.message || 'Error deleting section.', { title: 'SECTION DELETE FAILED' });
      }
    } catch (err) {
      await showAppDialog('Network error deleting section.', { title: 'NETWORK ERROR' });
    }
  }

</script>
</body>
</html>
