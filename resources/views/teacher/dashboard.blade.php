<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Clash of Subject – Teacher Dashboard</title>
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
    *, *::before, *::after {
      box-sizing: border-box; margin: 0; padding: 0;
    }

    :root {
      --gold:       #f0c030;
      --gold-dim:   #7a6000;
      --gold-light: #ffe050;
      --blue-dark:  #0e1530;
      --blue-mid:   #1e2a50;
      --blue-deep:  #090d1e;
      --blue-ui:    #131d3a;
      --text-dim:   #fff;
      --text-muted: rgba(255,255,255,0.82);
      --red:        #c0392b;
      --green:      #27ae60;
    }

    html, body {
      height: 100%;
      font-family: 'Outfit', sans-serif;
      background: #080b1b;
      color: #fff;
    }
    .dashboard-background {
      position: fixed;
      inset: 0;
      z-index: 0;
      pointer-events: none;
      background:
        radial-gradient(ellipse at 15% 15%, rgba(76,29,149,0.34), transparent 45%),
        radial-gradient(ellipse at 85% 25%, rgba(13,148,136,0.2), transparent 42%),
        radial-gradient(ellipse at 55% 85%, rgba(30,64,175,0.24), transparent 46%),
        linear-gradient(135deg, #080b1b 0%, #111a35 52%, #090d1e 100%);
      background-size: cover;
      background-repeat: no-repeat;
    }

    /* ===== SCANLINES & VIGNETTE ===== */
    /* ===== LAYOUT SHELL ===== */
    .shell {
      position: relative; z-index: 10;
      display: flex; flex-direction: column;
      height: 100vh;
      height: 100dvh;
      overflow: hidden;
    }

    /* ===== TOP BAR ===== */
    .topbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background: var(--blue-dark);
      border-bottom: 3px solid var(--blue-mid);
      box-shadow: 0 3px 0 var(--gold), 0 0 40px rgba(240,192,0,0.12);
      padding: 14px 28px;
      position: sticky;
      top: 0;
      z-index: 100;
      flex-shrink: 0;
    }

    /* gold top edge line */
    .topbar::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0; height: 2px;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
    }

    .topbar-brand {
      display: flex; align-items: center; gap: 14px;
    }
    .topbar-title {
      font-family: 'Cinzel', serif;
      font-size: 16px;
      font-weight: 700;
      color: var(--gold);
      text-shadow: 2px 2px 0 var(--gold-dim), 0 0 18px rgba(240,192,0,0.4);
      letter-spacing: 0.1em;
    }
    .topbar-subtitle {
      font-family: 'Outfit', sans-serif;
      font-size: 13px;
      color: var(--text-dim);
      letter-spacing: 0.2em;
      margin-top: 3px;
    }
    .topbar-gems { display: flex; gap: 5px; align-items: center; }
    .gem {
      width: 8px; height: 8px;
      background: var(--gold);
      transform: rotate(45deg);
      box-shadow: 0 0 6px rgba(240,192,0,0.5);
    }

    .logout-btn {
      background: var(--blue-mid);
      color: var(--gold);
      padding: 9px 16px;
      border: 2px solid var(--gold);
      font-family: 'Outfit', sans-serif;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 3px 3px 0 var(--gold-dim);
      text-decoration: none;
      letter-spacing: 0.1em;
      transition: all 0.05s steps(1);
    }
    .logout-btn:hover {
      background: var(--gold); color: var(--blue-deep);
      box-shadow: 4px 4px 0 var(--gold-dim);
      transform: translate(-1px,-1px);
    }
    .logout-btn:active { transform: translate(2px,2px); box-shadow: 1px 1px 0 var(--gold-dim); }

    .topbar-actions { display: flex; align-items: center; gap: 14px; }
    .manual-help-btn {
      display: grid;
      place-items: center;
      width: 40px;
      height: 40px;
      color: var(--gold);
      background: var(--blue-mid);
      border: 2px solid var(--gold);
      font: 700 20px 'Outfit', sans-serif;
      cursor: pointer;
    }
    .manual-help-btn:hover, .manual-help-btn:focus-visible {
      color: var(--blue-deep);
      background: var(--gold);
      outline: 2px solid #fff;
      outline-offset: 2px;
    }
    .manual-dialog {
      width: min(620px, calc(100vw - 32px));
      max-height: 85vh;
      margin: auto;
      padding: 22px;
      overflow-y: auto;
      color: var(--text-dim);
      background: var(--blue-dark);
      border: 2px solid var(--gold);
    }
    .manual-dialog::backdrop { background: rgba(3,5,16,0.82); }
    .manual-dialog h2 { margin-bottom: 8px; color: var(--gold); font: 700 19px 'Cinzel', serif; }
    .manual-dialog p { margin-bottom: 14px; line-height: 1.5; }
    .manual-dialog ul { padding-left: 22px; }
    .manual-dialog li { margin-bottom: 10px; line-height: 1.45; }
    .manual-dialog li strong { color: var(--gold-light); }
    .manual-dialog-close {
      display: block;
      min-height: 42px;
      margin: 18px 0 0 auto;
      padding: 8px 16px;
      color: var(--blue-deep);
      background: var(--gold);
      border: 0;
      font: 700 12px 'Outfit', sans-serif;
      cursor: pointer;
    }
    .manual-dialog-close:focus-visible { outline: 2px solid #fff; outline-offset: 3px; }
    .teacher-profile {
      display: flex;
      align-items: center;
      gap: 9px;
      min-height: 42px;
      padding: 4px 12px 4px 5px;
      background: var(--blue-ui);
      border: 1px solid var(--blue-mid);
    }
    .teacher-profile-avatar {
      display: grid;
      place-items: center;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      color: var(--blue-deep);
      background: #16a8dc;
      font-size: 13px;
      font-weight: 700;
    }
    .teacher-profile-copy { display: flex; flex-direction: column; gap: 2px; }
    .teacher-profile-name { color: #fff; font-size: 12px; font-weight: 600; }
    .teacher-profile-role { color: var(--text-muted); font-size: 9px; letter-spacing: 0.1em; }

    /* ===== WRAPPER ===== */
    .wrapper {
      display: flex;
      flex: 1;
      min-height: 0;
      overflow: hidden;
    }

    /* ===== SIDEBAR ===== */
    .sidebar {
      width: 180px;
      background: var(--blue-dark);
      border-right: 2px solid var(--blue-mid);
      box-shadow: 3px 0 0 var(--gold);
      display: flex;
      flex-direction: column;
      gap: 2px;
      padding: 20px 0;
      flex-shrink: 0;
      position: relative;
      overflow: hidden;
    }
    /* pixel dot pattern */
    .sidebar::after {
      content: '';
      position: absolute; inset: 0; pointer-events: none; z-index: 0;
      background-image: radial-gradient(rgba(240,192,0,0.06) 1px, transparent 1px);
      background-size: 20px 20px;
    }

    .nav-btn {
      display: block;
      width: 100%;
      position: relative; z-index: 1;
      background: transparent;
      color: var(--text-dim);
      border: none;
      border-left: 4px solid transparent;
      font-family: 'Outfit', sans-serif;
      font-size: 12px;
      font-weight: 600;
      text-align: left;
      padding: 14px 14px 14px 16px;
      cursor: pointer;
      letter-spacing: 0.08em;
      line-height: 1.8;
      transition: background 0.05s steps(1), border-color 0.05s steps(1);
    }
    .nav-btn i { margin-right: 9px; color: var(--text-muted); transition: color 0.05s steps(1); }
    .nav-btn:hover {
      background: var(--blue-mid);
      border-left-color: rgba(240,192,0,0.5);
      color: rgba(240,210,120,0.8);
    }
    .nav-btn.active {
      background: var(--blue-ui);
      border-left-color: var(--gold);
      color: var(--gold);
    }
    .nav-btn.active i { color: var(--gold); }

    .nav-divider {
      height: 2px;
      background: linear-gradient(90deg, transparent, var(--gold-dim), transparent);
      margin: 8px 16px;
      position: relative; z-index: 1;
    }

    /* ===== MAIN CONTENT ===== */
    .main {
      flex: 1;
      min-height: 0;
      padding: 24px;
      overflow-y: auto;
      position: relative; z-index: 1;
    }

    /* ===== SECTION PANELS ===== */
    .section { display: none; }
    .section.active { display: block; }

    /* ===== PIXEL PANEL ===== */
    .panel {
      background: var(--blue-dark);
      border: 2px solid var(--blue-mid);
      box-shadow: 4px 4px 0 var(--gold-dim), 0 0 0 1px var(--gold);
      padding: 22px;
      margin-bottom: 22px;
      position: relative;
    }
    /* corner gems */
    .panel::before, .panel::after {
      content: '';
      position: absolute;
      width: 8px; height: 8px;
      background: var(--gold);
    }
    .panel::before { top: -4px; left: -4px; }
    .panel::after  { top: -4px; right: -4px; }
    .panel .corner-bl, .panel .corner-br {
      position: absolute;
      width: 8px; height: 8px;
      background: var(--gold);
    }
    .panel .corner-bl { bottom: -4px; left: -4px; }
    .panel .corner-br { bottom: -4px; right: -4px; }

    .panel-title {
      font-family: 'Cinzel', serif;
      font-size: 16px;
      font-weight: 700;
      color: var(--gold);
      text-shadow: 2px 2px 0 var(--gold-dim);
      padding-bottom: 12px;
      margin-bottom: 18px;
      letter-spacing: 0.08em;
      position: relative;
    }
    .panel-title::after {
      content: '';
      position: absolute; bottom: 0; left: 0; right: 0; height: 2px;
      background: linear-gradient(90deg, var(--gold), var(--gold-dim), transparent);
    }

    /* pixel divider */
    .pixel-divider {
      height: 4px;
      background: repeating-linear-gradient(90deg, var(--gold) 0, var(--gold) 8px, transparent 8px, transparent 16px);
      margin: 20px 0;
      opacity: 0.4;
    }

    /* ===== CLASS GRID ===== */
    .class-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
      gap: 20px;
    }

    .class-card {
      background: var(--blue-ui);
      border: 2px solid var(--blue-mid);
      box-shadow: 4px 4px 0 var(--gold-dim);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px 14px;
      cursor: pointer;
      transition: transform 0.05s steps(1), box-shadow 0.05s steps(1);
      position: relative;
    }
    .class-card::after {
      content: '';
      position: absolute; top: 0; left: 0; right: 0; height: 2px;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
      opacity: 0;
      transition: opacity 0.05s steps(1);
    }
    .class-card:hover { transform: translateY(-3px); box-shadow: 4px 7px 0 var(--gold-dim); }
    .class-card:hover::after { opacity: 1; }
    .class-card:active { transform: translate(2px,2px); box-shadow: 2px 2px 0 var(--gold-dim); }

    .class-circle {
      width: 96px; height: 96px;
      border-radius: 50%;
      background: var(--blue-deep);
      border: 3px solid var(--gold);
      box-shadow: 0 0 0 2px var(--blue-mid), 0 0 14px rgba(240,192,0,0.2);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      font-family: 'Outfit', sans-serif;
      font-size: 14px;
      font-weight: 600;
      color: var(--gold);
      text-shadow: 1px 1px 0 var(--gold-dim);
      margin-bottom: 12px;
      text-align: center;
      line-height: 1.8;
      padding: 10px;
    }
    .class-label {
      font-family: 'Outfit', sans-serif;
      font-size: 11px;
      color: var(--text-muted);
      text-align: center;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }
    .question-set-card { width: 100%; color: #fff; font: inherit; text-align: center; }
    .question-set-card[hidden] { display: none !important; }
    .question-set-card .class-circle { flex-shrink: 0; }
    .question-set-wrapper { display: flex; flex-direction: column; min-width: 0; }
    .question-set-wrapper[hidden] { display: none !important; }
    .question-set-delete { width: 100%; margin-top: 8px; padding: 7px 10px; font-size: 10px; }
    .question-set-type { font-size: 13px; font-weight: 700; }
    .question-set-count { margin-top: 6px; color: var(--gold); font-size: 11px; }
    .question-set-access-code { display: flex; align-items: center; justify-content: center; gap: 6px; margin-top: 8px; color: var(--text-muted); font-size: 10px; }
    .question-set-access-code code { color: var(--gold); font-size: 13px; font-weight: 700; letter-spacing: 0.12em; }
    .question-set-code-button { margin-top: 7px; padding: 6px 10px; font-size: 9px; }
    .question-review-empty { padding: 18px; color: var(--text-muted); text-align: center; }
    .question-review-details[hidden] { display: none !important; }
    .question-review-card { background: var(--blue-ui); border: 2px solid var(--blue-mid); padding: 16px; margin-bottom: 12px; }
    .question-review-meta { display: flex; flex-wrap: wrap; gap: 7px; margin-bottom: 12px; }
    .question-review-delete { margin-top: 12px; padding: 7px 12px; font-size: 11px; }
    .question-review-tag { padding: 4px 8px; background: var(--blue-deep); border: 1px solid var(--blue-mid); color: var(--gold); font-size: 11px; }
    .question-review-prompt { margin-bottom: 12px; color: #fff; font-size: 15px; line-height: 1.6; white-space: pre-wrap; overflow-wrap: anywhere; }
    .question-review-choices { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
    .question-review-choice { padding: 8px 10px; background: var(--blue-deep); border: 1px solid var(--blue-mid); color: var(--text-muted); font-size: 13px; overflow-wrap: anywhere; }
    .question-review-choice.is-answer { border-color: var(--green); color: #8df0b2; }
    .question-review-edit { margin-top: 12px; }
    .question-edit-form { display: grid; gap: 12px; margin-top: 12px; }
    .question-edit-form[hidden] { display: none !important; }
    .question-edit-field { display: grid; gap: 6px; min-width: 0; }
    .question-edit-field .pixel-textarea, .question-edit-field .pixel-input, .question-edit-field .pixel-select { width: 100%; margin: 0; }
    .question-edit-status { color: var(--text-muted); font-size: 12px; }
    .question-answer-overview { display: flex; align-items: center; gap: 18px; margin-top: 14px; padding: 14px; background: var(--blue-deep); border: 1px solid var(--blue-mid); }
    .question-answer-donut { display: grid; width: 76px; height: 76px; flex: 0 0 76px; place-items: center; border-radius: 50%; background: conic-gradient(var(--green) var(--correct-rate), #c0392b 0); }
    .question-answer-donut.is-empty { background: var(--blue-mid); }
    .question-answer-donut::before { content: ''; grid-area: 1 / 1; width: 52px; height: 52px; border-radius: 50%; background: var(--blue-deep); }
    .question-answer-donut span { z-index: 1; grid-area: 1 / 1; color: var(--gold); font-size: 15px; font-weight: 700; }
    .question-answer-summary { display: flex; flex-wrap: wrap; gap: 8px 18px; color: #fff; font-size: 12px; }
    .question-answer-summary strong { margin-left: 4px; font-size: 14px; }
    .question-answer-correct { color: #8df0b2; }
    .question-answer-incorrect { color: #ff8e83; }
    .question-answer-empty { margin-top: 14px; padding: 12px; color: var(--text-muted); background: var(--blue-deep); border: 1px solid var(--blue-mid); font-size: 12px; }
    @media (max-width: 600px) { .question-review-choices { grid-template-columns: 1fr; } }
    @media (max-width: 420px) { .question-answer-overview { gap: 12px; padding: 10px; } .question-answer-donut { width: 64px; height: 64px; flex-basis: 64px; } .question-answer-donut::before { width: 44px; height: 44px; } }
    .class-card .add-class {
      font-size: 36px;
      color: var(--gold);
      line-height: 1;
    }

    /* ===== STUDENTS TABLE ===== */
    .pixel-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 16px;
    }
    .pixel-table th, .pixel-table td {
      border: 2px solid var(--blue-mid);
      padding: 9px 14px;
      text-align: left;
    }
    .pixel-table th {
      background: var(--blue-deep);
      color: var(--gold);
      text-shadow: 1px 1px 0 var(--gold-dim);
      font-family: 'Outfit', sans-serif;
      font-size: 13px;
      font-weight: 600;
      letter-spacing: 0.08em;
    }
    .sort-header {
      padding: 0;
      color: inherit;
      background: transparent;
      border: 0;
      font: inherit;
      letter-spacing: inherit;
      cursor: pointer;
    }
    .sort-header:hover { color: var(--gold-light); }
    .sort-indicator { display: inline-block; min-width: 12px; margin-left: 4px; }
    .pixel-table tr:nth-child(even) td { background: rgba(14,21,48,0.5); }
    .pixel-table tr:hover td { background: rgba(30,42,80,0.6); }
    .leaderboard-rank-gold td { border-top: 2px solid #ffd700; border-bottom: 2px solid #ffd700; }
    .leaderboard-rank-gold td:first-child { border-left: 2px solid #ffd700; }
    .leaderboard-rank-gold td:last-child { border-right: 2px solid #ffd700; }
    .leaderboard-rank-silver td { border-top: 2px solid #c0c0c0; border-bottom: 2px solid #c0c0c0; }
    .leaderboard-rank-silver td:first-child { border-left: 2px solid #c0c0c0; }
    .leaderboard-rank-silver td:last-child { border-right: 2px solid #c0c0c0; }
    .leaderboard-rank-bronze td { border-top: 2px solid #cd7f32; border-bottom: 2px solid #cd7f32; }
    .leaderboard-rank-bronze td:first-child { border-left: 2px solid #cd7f32; }
    .leaderboard-rank-bronze td:last-child { border-right: 2px solid #cd7f32; }
    .student-action-buttons {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 8px;
      min-width: 148px;
    }
    .student-action-btn {
      min-height: 36px;
      padding: 8px 12px;
      border: 2px solid var(--gold);
      font-size: 11px;
      font-weight: 700;
      line-height: 1.2;
      letter-spacing: 0.05em;
      white-space: nowrap;
    }
    .student-action-btn.student-email-btn {
      color: #fff;
      background: #8f211b;
      border-color: #ff8a80;
      box-shadow: 3px 3px 0 #4a1111;
    }
    .student-action-btn.student-email-btn:hover:not(:disabled) {
      color: #fff;
      background: #b52d26;
      border-color: #ffc1bc;
      box-shadow: 4px 4px 0 #4a1111;
    }
    .student-action-btn:focus-visible {
      outline: 3px solid #fff;
      outline-offset: 2px;
    }
    .student-action-btn:disabled {
      color: #e2e5eb;
      background: #3b465d;
      border-color: #aab4c4;
      box-shadow: none;
      opacity: 1;
      cursor: not-allowed;
    }
    .subject-best-list { display: flex; flex-wrap: wrap; gap: 5px; }
    .subject-best-chip {
      display: inline-block;
      padding: 4px 6px;
      background: var(--blue-deep);
      border: 1px solid var(--blue-mid);
      color: var(--text-muted);
      font-size: 10px;
      white-space: nowrap;
    }
    .subject-best-chip.is-earned { color: var(--gold); border-color: var(--gold-dim); }
    .student-pagination {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      margin-top: 14px;
      color: var(--text-muted);
      font-size: 12px;
    }
    .student-pagination-controls { display: flex; align-items: center; gap: 8px; }
    .student-pagination .pixel-btn { padding: 6px 10px; font-size: 10px; }
    .student-pagination .pixel-btn:disabled { opacity: 0.5; cursor: not-allowed; }
    @media (max-width: 480px) {
      .student-pagination { align-items: flex-start; flex-direction: column; }
    }

    .badge {
      display: inline-block;
      padding: 3px 10px;
      font-family: 'Outfit', sans-serif;
      font-size: 11px;
      font-weight: 600;
      border: 2px solid rgba(0,0,0,0.4);
      box-shadow: 2px 2px 0 rgba(0,0,0,0.4);
      letter-spacing: 0.06em;
    }
    .badge-green  { background: var(--green);  color: #fff; }
    .badge-gold   { background: var(--gold);   color: #0a0e1a; }
    .badge-yellow { background: var(--gold); color: #0a0e1a; }
    .badge-blue   { background: var(--blue-mid); color: var(--gold); border-color: var(--gold-dim); }
    .badge-red    { background: var(--red);    color: #fff; }

    /* ===== EXAM / QUIZ FORM ===== */
    .question-block {
      background: var(--blue-ui);
      border: 2px solid var(--blue-mid);
      box-shadow: 3px 3px 0 var(--gold-dim);
      padding: 20px;
      margin-bottom: 18px;
      position: relative;
    }
    .question-block::before {
      content: '';
      position: absolute; top: 0; left: 0; right: 0; height: 2px;
      background: linear-gradient(90deg, var(--gold), transparent);
      opacity: 0.5;
    }
    .question-preview {
      margin: 22px 0;
      padding: 18px;
      background: rgba(9,13,30,0.82);
      border: 2px solid var(--blue-mid);
    }
    .question-preview-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--blue-mid);
    }
    .question-preview-title {
      color: var(--gold);
      font-family: 'Cinzel', serif;
      font-size: 14px;
      font-weight: 700;
      letter-spacing: 0.06em;
    }
    .question-preview-hint { margin-top: 5px; color: var(--text-muted); font-size: 12px; }
    .question-preview-count {
      flex-shrink: 0;
      padding: 6px 9px;
      color: var(--gold-light);
      background: var(--blue-ui);
      border: 1px solid var(--gold-dim);
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.06em;
    }
    .question-preview-meta { display: flex; flex-wrap: wrap; gap: 7px; margin: 12px 0; }
    .question-preview-meta span {
      padding: 5px 8px;
      color: var(--text-muted);
      background: var(--blue-ui);
      border: 1px solid var(--blue-mid);
      font-size: 11px;
    }
    .question-preview-list { display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 12px; }
    .question-preview-empty { grid-column: 1 / -1; padding: 16px; color: var(--text-muted); font-size: 13px; }
    .question-preview-item { padding: 14px; background: var(--blue-ui); border: 1px solid var(--blue-mid); cursor: pointer; transition: border-color 0.15s, box-shadow 0.15s; }
    .question-preview-item:hover, .question-preview-item:focus-visible { border-color: var(--gold); box-shadow: 0 0 0 1px var(--gold-dim); outline: none; }
    .question-preview-item.is-editing { border-color: var(--gold); box-shadow: 0 0 0 1px var(--gold-dim); }
    .question-preview-item-title { margin-bottom: 10px; color: var(--gold); font-size: 11px; font-weight: 700; letter-spacing: 0.08em; }
    .question-preview-question { margin-bottom: 12px; color: #fff; font-size: 14px; line-height: 1.55; white-space: pre-wrap; overflow-wrap: anywhere; }
    .question-preview-choices { display: grid; gap: 7px; }
    .question-preview-choice {
      display: flex;
      gap: 8px;
      padding: 7px 9px;
      color: var(--text-muted);
      background: var(--blue-deep);
      border: 1px solid var(--blue-mid);
      font-size: 12px;
      overflow-wrap: anywhere;
    }
    .question-preview-choice-letter { flex: 0 0 18px; color: var(--gold); font-weight: 700; }
    .question-preview-choice.is-correct { border-color: var(--green); color: #fff; }
    .question-preview-choice.is-correct .question-preview-choice-letter { color: #5dde90; }
    .question-preview-answer { margin-top: 10px; color: #5dde90; font-size: 11px; font-weight: 700; }

    .q-number {
      font-family: 'Cinzel', serif;
      font-size: 14px;
      font-weight: 700;
      color: var(--gold);
      text-shadow: 1px 1px 0 var(--gold-dim);
      margin-bottom: 12px;
      letter-spacing: 0.08em;
    }

    .pixel-input, .pixel-textarea, .pixel-select {
      width: 100%;
      padding: 11px 14px;
      background: var(--blue-deep);
      border: 2px solid var(--blue-mid);
      color: #fff;
      font-family: 'Outfit', sans-serif;
      font-size: 15px;
      letter-spacing: 0.06em;
      margin-bottom: 10px;
      outline: none;
      transition: border-color 0.05s steps(1), background 0.05s steps(1);
    }
    .pixel-input:focus, .pixel-textarea:focus, .pixel-select:focus {
      border-color: var(--gold);
      background: #0b1025;
      color: #fff;
    }
    .pixel-input::placeholder, .pixel-textarea::placeholder {
      color: rgba(255,255,255,0.65);
    }
    .pixel-textarea { resize: vertical; min-height: 80px; }
    .pixel-select { appearance: none; -webkit-appearance: none; cursor: pointer; }
    .pixel-select option { background: var(--blue-deep); color: #fff; }
    .pixel-select {
      padding-right: 38px;
      background-image:
        linear-gradient(45deg, transparent 50%, var(--gold) 50%),
        linear-gradient(135deg, var(--gold) 50%, transparent 50%);
      background-position:
        calc(100% - 17px) 50%,
        calc(100% - 12px) 50%;
      background-size: 5px 5px, 5px 5px;
      background-repeat: no-repeat;
      border-radius: 0;
      color-scheme: dark;
    }

    .choices-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 10px;
      margin-bottom: 12px;
    }
    .choice-row { display: flex; align-items: center; gap: 8px; }
    .choice-label {
      font-family: 'Outfit', sans-serif;
      font-size: 13px;
      font-weight: 600;
      color: var(--gold);
      flex-shrink: 0;
      width: 20px;
    }

    /* ===== BUTTONS ===== */
    .pixel-btn {
      display: inline-block;
      padding: 11px 18px;
      background: var(--gold);
      color: #0a0e1a;
      border: none;
      font-family: 'Outfit', sans-serif;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
      box-shadow: 4px 4px 0 var(--gold-dim);
      letter-spacing: 0.1em;
      text-transform: uppercase;
      transition: all 0.05s steps(1);
    }
    .pixel-btn[hidden] { display: none !important; }
    .pixel-btn:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }
    .pixel-btn:hover {
      background: var(--gold-light);
      box-shadow: 5px 5px 0 var(--gold-dim);
      transform: translate(-1px,-1px);
    }
    .pixel-btn:active { transform: translate(3px,3px); box-shadow: 1px 1px 0 var(--gold-dim); }

    .pixel-btn-outline {
      background: var(--blue-mid);
      color: var(--gold);
      border: 2px solid var(--gold);
      box-shadow: 3px 3px 0 var(--gold-dim);
    }
    .pixel-btn-outline:hover { background: var(--blue-ui); }

    .pixel-btn-red {
      background: var(--red);
      color: #fff;
      box-shadow: 4px 4px 0 #600010;
    }
    .pixel-btn-red:hover { background: #922b21; box-shadow: 5px 5px 0 #600010; }
    .pixel-btn-red:active { box-shadow: 1px 1px 0 #600010; }

    .btn-row {
      display: flex;
      gap: 12px;
      margin-top: 18px;
      flex-wrap: wrap;
      align-items: center;
    }

    /* ===== COUNTER DISPLAY ===== */
    .counter-box {
      background: var(--blue-deep);
      border: 2px solid var(--gold);
      box-shadow: 3px 3px 0 var(--gold-dim);
      padding: 9px 16px;
      font-family: 'Outfit', sans-serif;
      font-size: 12px;
      font-weight: 600;
      color: var(--gold);
      display: inline-block;
      letter-spacing: 0.08em;
    }

    /* ===== FILTER ROW ===== */
    .filter-row {
      display: flex;
      gap: 14px;
      flex-wrap: wrap;
      margin-bottom: 18px;
      align-items: center;
    }
    .filter-label {
      font-family: 'Outfit', sans-serif;
      font-size: 11px;
      font-weight: 600;
      color: var(--text-muted);
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }
    .question-class-picker {
      width: min(440px, 100%);
      padding: 8px;
      background: var(--blue-deep);
      border: 2px solid var(--blue-mid);
    }
    .question-class-picker-toolbar {
      display: flex;
      align-items: center;
      gap: 7px;
      margin-bottom: 8px;
    }
    .question-class-picker-actions { display: flex; gap: 6px; }
    .question-class-action {
      padding: 5px 8px;
      background: var(--blue-mid);
      border: 1px solid var(--gold-dim);
      color: var(--gold);
      font: 600 10px 'Outfit', sans-serif;
      letter-spacing: 0.04em;
      cursor: pointer;
    }
    .question-class-selection {
      margin-left: auto;
      color: var(--text-muted);
      font-size: 11px;
      white-space: nowrap;
    }
    .question-class-options {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 6px;
      max-height: 132px;
      overflow-y: auto;
    }
    .question-class-option {
      display: flex;
      align-items: center;
      gap: 8px;
      min-width: 0;
      padding: 7px;
      border: 1px solid var(--blue-mid);
      color: var(--text-muted);
      font-size: 12px;
      cursor: pointer;
    }
    .question-class-option input {
      flex: 0 0 auto;
      width: 16px;
      height: 16px;
      margin: 0;
      accent-color: var(--gold);
    }
    .question-class-option input:checked + span { color: #fff; }
    .question-class-option span {
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
    }
    .question-set-field {
      display: flex;
      align-items: center;
      gap: 7px;
    }
    .question-set-field .pixel-select,
    .question-set-field .pixel-input {
      width: auto;
      min-width: 82px;
      margin: 0;
    }
    .question-set-field .pixel-input { width: 96px; }

    /* ===== MODAL ===== */
    .modal-overlay {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(5,3,8,0.85);
      z-index: 200;
      align-items: center;
      justify-content: center;
    }
    .modal-overlay.open { display: flex; }

    .modal-box {
      background: var(--blue-dark);
      border: 2px solid var(--blue-mid);
      box-shadow: 6px 6px 0 var(--gold-dim), 0 0 0 1px var(--gold), 0 0 40px rgba(240,192,0,0.15);
      padding: 28px;
      width: 90%;
      max-width: 580px;
      max-height: 85vh;
      overflow-y: auto;
      position: relative;
    }
    .modal-box::before {
      content: '';
      position: absolute; top: 0; left: 6px; right: 6px; height: 2px;
      background: linear-gradient(90deg, transparent, var(--gold), transparent);
    }
    /* corner squares on modal */
    .modal-box .mc { position: absolute; width: 8px; height: 8px; background: var(--gold); }
    .modal-box .mc.tl { top:-4px; left:-4px; }
    .modal-box .mc.tr { top:-4px; right:-4px; }
    .modal-box .mc.bl { bottom:-4px; left:-4px; }
    .modal-box .mc.br { bottom:-4px; right:-4px; }

    .modal-title {
      font-family: 'Cinzel', serif;
      font-size: 15px;
      font-weight: 700;
      color: var(--gold);
      text-shadow: 2px 2px 0 var(--gold-dim);
      margin-bottom: 18px;
      padding-bottom: 10px;
      position: relative;
      letter-spacing: 0.08em;
    }
    .modal-title::after {
      content: '';
      position: absolute; bottom: 0; left: 0; right: 0; height: 2px;
      background: linear-gradient(90deg, var(--gold), transparent);
    }

    /* ===== SCROLLBAR ===== */
    ::-webkit-scrollbar { width: 8px; height: 8px; }
    ::-webkit-scrollbar-track { background: var(--blue-deep); }
    ::-webkit-scrollbar-thumb { background: var(--blue-mid); border: 2px solid var(--gold-dim); }

    /* ===== LABEL TEXT ===== */
    .field-label {
      font-family: 'Outfit', sans-serif;
      font-size: 11px;
      font-weight: 600;
      color: var(--text-dim);
      display: block;
      margin-bottom: 7px;
      letter-spacing: 0.08em;
      text-transform: uppercase;
    }

    /* ===== STATUS INDICATORS ===== */
    #examItems, #quizItems {
      font-size: 16px;
      color: var(--text-muted);
      letter-spacing: 0.06em;
    }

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

    /* ===== TABLE SCROLL ===== */
    .table-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }

    /* ===== TABLET RESPONSIVE (769px – 1024px) ===== */
    @media (min-width: 769px) and (max-width: 1024px) {
      .sidebar { width: 155px; }
      .nav-btn { font-size: 11px; padding: 12px 12px; }
      .main { padding: 18px; }
      .topbar { padding: 12px 20px; }
      .topbar-title { font-size: 14px; }
      .topbar-subtitle { font-size: 12px; }
      .topbar-gems { display: none; }
      .logout-btn { font-size: 11px; padding: 8px 12px; }
      .class-grid { grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 14px; }
      .class-circle { width: 80px; height: 80px; font-size: 12px; }
      .choices-grid { grid-template-columns: 1fr; }
      .filter-row { flex-wrap: wrap; gap: 8px; }
      .filter-row select[style], .filter-row input[style] { max-width: 180px; margin: 0 !important; }
      .pixel-table th, .pixel-table td { padding: 8px 10px; font-size: 14px; }
      .panel { padding: 18px; }
    }

    /* ===== MOBILE RESPONSIVE (≤768px) ===== */
    @media (max-width: 768px) {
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
      .wrapper { overflow: hidden; }
      .topbar { padding: 12px 16px; flex-wrap: wrap; gap: 6px; }
      .topbar-title { font-size: 13px; }
      .topbar-subtitle { display: none; }
      .topbar-gems { display: none; }
      .topbar-actions { gap: 8px; }
      .teacher-profile { min-height: 38px; padding-right: 8px; }
      .teacher-profile-avatar { width: 28px; height: 28px; }
      .logout-btn { font-size: 11px; padding: 7px 12px; }
      .main { padding: 14px; }
      .choices-grid { grid-template-columns: 1fr; }
      .class-grid { grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap: 12px; }
      .filter-row { flex-direction: column; align-items: flex-start; gap: 8px; }
      .filter-row select, .filter-row input, .filter-row button { width: 100% !important; margin: 0 !important; max-width: 100%; }
      .pixel-table th, .pixel-table td { padding: 7px 10px; white-space: nowrap; font-size: 13px; }
      .btn-row { justify-content: flex-start; width: 100%; flex-wrap: wrap; }
      .modal-box { padding: 20px 16px; }
    }

    @media (max-width: 480px) {
      .topbar-title { font-size: 11px; }
      .panel { padding: 14px 12px; }
      .panel-title { font-size: 14px; }
      .pixel-btn { font-size: 10px; padding: 9px 12px; }
      .logout-btn { font-size: 10px; padding: 6px 10px; }
      .class-grid { grid-template-columns: repeat(2, 1fr); gap: 10px; }
      .class-circle { width: 72px; height: 72px; font-size: 11px; }
      .teacher-profile-copy { display: none; }
      .teacher-profile { padding: 3px; }
      .question-preview { padding: 13px 10px; }
      .question-preview-header { flex-direction: column; }
      .question-preview-list { grid-template-columns: 1fr; }
    }
    #leaderboardSubject:focus-visible,
    #analyticsClass:focus-visible {
      border-color: var(--gold);
      outline: 2px solid rgba(240,192,48,0.3);
      outline-offset: 2px;
    }
    .leaderboard-load-button {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      min-height: 44px;
      padding: 10px 16px;
      color: var(--gold);
      background: var(--blue-mid);
      border: 2px solid var(--gold);
      border-radius: 0;
      box-shadow: 3px 3px 0 var(--gold-dim);
      font: 700 11px 'Outfit', sans-serif;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      cursor: pointer;
      transition: background 0.15s ease, color 0.15s ease, transform 0.15s ease;
    }
    .leaderboard-load-button:hover,
    .leaderboard-load-button:focus-visible {
      color: var(--blue-deep);
      background: var(--gold);
      outline: 2px solid rgba(240,192,48,0.3);
      outline-offset: 2px;
    }
    .leaderboard-load-button:active { transform: translateY(1px); }
    .leaderboard-load-button:disabled { opacity: 0.65; cursor: wait; }

    .report-metric-grid {
      display: grid;
      grid-template-columns: repeat(4, minmax(0, 1fr));
      gap: 10px;
      margin-top: 12px;
    }
    .report-metric-card {
      min-height: 82px;
      padding: 14px;
      background: linear-gradient(135deg, rgba(28, 43, 77, 0.58), rgba(9, 16, 34, 0.78));
      border: 1px solid var(--blue-mid);
      border-radius: 12px;
    }
    .report-metric-card small {
      display: block;
      color: var(--text-muted);
      font-size: 10px;
      letter-spacing: 0.12em;
      margin-bottom: 8px;
    }
    .report-metric-card strong {
      color: #eff3ff;
      font-size: 22px;
    }
    .report-summary-banner {
      margin-top: 18px;
      padding: 16px;
      background: linear-gradient(135deg, rgba(245, 200, 75, 0.1), rgba(23, 36, 67, 0.78));
      border: 1px solid rgba(245, 200, 75, 0.32);
      border-radius: 12px;
    }

    @media (max-width: 900px) {
      .report-metric-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 520px) {
      .report-metric-grid { grid-template-columns: 1fr; }
    }

    @media print {
      body * { visibility: hidden !important; }
      #section-submissions,
      #section-submissions * { visibility: visible !important; }
      #section-submissions {
        display: block !important;
        position: absolute;
        inset: 0;
        width: 100%;
        background: #fff !important;
        color: #111 !important;
      }
      #section-submissions .corner-tl,
      #section-submissions .corner-tr,
      #section-submissions .corner-bl,
      #section-submissions .corner-br,
      #section-submissions .filter-row,
      #section-submissions .student-pagination,
      #section-submissions .no-print { display: none !important; }
      #section-submissions .panel-title,
      #section-submissions .report-metric-card small,
      #section-submissions p,
      #section-submissions span,
      #section-submissions th,
      #section-submissions td { color: #111 !important; text-shadow: none !important; }
      #section-submissions .panel,
      #section-submissions .report-metric-card,
      #section-submissions .report-summary-banner {
        background: #fff !important;
        border: 1px solid #999 !important;
        box-shadow: none;
      }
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
    .manual-help-btn, .teacher-profile, .hamburger, .sidebar-close-btn {
      border-radius: 10px;
    }
    .manual-help-btn {
      width: 40px;
      height: 40px;
      color: #f4d576;
      background: rgba(245, 200, 75, 0.08);
      border: 1px solid rgba(245, 200, 75, 0.25);
      font-size: 17px;
      transition: color 0.16s ease, background 0.16s ease, transform 0.16s ease;
    }
    .manual-help-btn:hover, .manual-help-btn:focus-visible {
      color: #10182d;
      background: var(--gold-light);
      outline: none;
      transform: translateY(-1px);
    }
    .teacher-profile {
      min-height: 42px;
      padding: 4px 12px 4px 5px;
      background: rgba(255, 255, 255, 0.035);
      border: 1px solid var(--line);
    }
    .teacher-profile-avatar {
      color: #10182d;
      background: linear-gradient(145deg, #ffe28a, #e9a92e);
    }
    .teacher-profile-name { color: #eff3ff; }
    .teacher-profile-role { color: #98a7c3; }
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
    .logout-btn:active { transform: none; box-shadow: none; }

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
    .sidebar::after { opacity: 0.32; }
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
    .nav-btn:hover {
      color: #fff;
      background: rgba(255, 255, 255, 0.045);
      border-color: var(--line);
      transform: translateX(2px);
    }
    .nav-btn.active {
      color: var(--gold-light);
      background: linear-gradient(100deg, rgba(245, 200, 75, 0.13), rgba(245, 200, 75, 0.035));
      border-color: rgba(245, 200, 75, 0.18);
      box-shadow: inset 3px 0 0 var(--gold);
    }
    .nav-btn.active i { color: var(--gold-light); }
    .nav-divider { height: 1px; margin: 7px 10px; background: var(--line); }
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
    .panel::before, .panel::after, .panel .corner-bl, .panel .corner-br { display: none; }
    .panel-title {
      padding-bottom: 15px;
      margin-bottom: 20px;
      color: #f8d879;
      text-shadow: none;
      font-family: 'Outfit', sans-serif;
      font-size: 17px;
      font-weight: 700;
      letter-spacing: 0.055em;
    }
    .panel-title::after { height: 1px; background: linear-gradient(90deg, rgba(245, 200, 75, 0.62), var(--line) 55%, transparent); }

    .class-grid { gap: 14px; }
    .class-card {
      padding: 20px 14px;
      background: linear-gradient(145deg, rgba(28, 44, 80, 0.92), rgba(15, 26, 52, 0.96));
      border: 1px solid rgba(157, 177, 220, 0.2);
      border-radius: 15px;
      box-shadow: 0 9px 22px rgba(0, 0, 0, 0.18);
      transition: transform 0.18s ease, border-color 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
    }
    .class-card::after { display: none; }
    .class-card:hover {
      background: linear-gradient(145deg, rgba(41, 61, 105, 0.98), rgba(18, 32, 63, 0.98));
      border-color: rgba(245, 200, 75, 0.48);
      box-shadow: 0 14px 28px rgba(0, 0, 0, 0.28);
      transform: translateY(-3px);
    }
    .class-card:active { transform: translateY(-1px); box-shadow: 0 8px 18px rgba(0, 0, 0, 0.2); }
    .class-circle {
      color: var(--gold-light);
      background: radial-gradient(circle at 30% 20%, #263c68, #0d1731 72%);
      border: 2px solid rgba(245, 200, 75, 0.65);
      box-shadow: 0 0 0 5px rgba(245, 200, 75, 0.06);
      text-shadow: none;
    }
    .class-label { color: #a7b3cd; }
    .question-block, .question-preview, .question-review-card, .question-preview-item {
      background: rgba(9, 17, 38, 0.56);
      border: 1px solid var(--line);
      border-radius: 12px;
      box-shadow: none;
    }
    .question-block { padding: 18px; }
    .question-block::before { height: 1px; }
    .question-preview { padding: 16px; }
    .question-preview-header { border-color: var(--line); }
    .question-preview-title, .question-review-tag, .q-number { color: #f2d579; text-shadow: none; }
    .question-preview-count, .question-preview-meta span, .question-preview-choice,
    .question-review-tag, .question-review-choice, .question-answer-overview,
    .question-answer-empty {
      background: rgba(23, 36, 67, 0.72);
      border-color: var(--line);
      border-radius: 8px;
    }
    .question-preview-item:hover, .question-preview-item:focus-visible,
    .question-preview-item.is-editing { border-color: rgba(245, 200, 75, 0.58); box-shadow: 0 0 0 3px rgba(245, 200, 75, 0.08); }
    .question-review-choice.is-answer { border-color: rgba(66, 201, 139, 0.48); color: #8ce2b5; }
    .question-class-picker, .section-choice-list {
      padding: 10px;
      background: rgba(7, 14, 30, 0.55);
      border: 1px solid var(--line);
      border-radius: 10px;
    }
    .question-class-option, .section-choice { border-color: var(--line); border-radius: 7px; }
    .question-class-option:hover, .section-choice:hover { background: rgba(255, 255, 255, 0.035); }

    .pixel-table { border-collapse: separate; border-spacing: 0; font-size: 14px; }
    .pixel-table th, .pixel-table td { border: 0; border-bottom: 1px solid var(--line); padding: 13px 15px; }
    .pixel-table th {
      color: #c9d4eb;
      background: rgba(7, 14, 30, 0.72);
      text-shadow: none;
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
    .leaderboard-rank-gold td, .leaderboard-rank-silver td, .leaderboard-rank-bronze td { border-top: 1px solid currentColor; border-bottom: 1px solid currentColor; }
    .leaderboard-rank-gold td { color: #f5d875; }
    .leaderboard-rank-silver td { color: #d5deef; }
    .leaderboard-rank-bronze td { color: #d89d6a; }
    .table-scroll { border-color: var(--line) !important; border-radius: 10px; }

    .filter-row {
      gap: 12px;
      padding: 14px;
      background: rgba(7, 14, 30, 0.42);
      border: 1px solid var(--line);
      border-radius: 11px;
    }
    .filter-label, .field-label { color: #bac6df; font-size: 10px; letter-spacing: 0.1em; }
    .pixel-input, .pixel-select, .pixel-textarea {
      padding: 11px 13px;
      color: #eef2ff;
      background-color: #0b142a;
      border: 1px solid rgba(157, 177, 220, 0.22);
      border-radius: 9px;
      font-size: 14px;
      letter-spacing: 0.015em;
      transition: border-color 0.16s ease, background 0.16s ease, box-shadow 0.16s ease;
    }
    .pixel-input:focus, .pixel-select:focus, .pixel-textarea:focus {
      border-color: rgba(245, 200, 75, 0.65);
      background-color: #0d1832;
      box-shadow: 0 0 0 3px rgba(245, 200, 75, 0.08);
    }
    .pixel-input::placeholder, .pixel-textarea::placeholder { color: #71809f; }
    .pixel-select option { background: #0b142a; }
    .pixel-select {
      padding-right: 40px;
      background-position: calc(100% - 17px) 50%, calc(100% - 12px) 50%;
      background-size: 5px 5px, 5px 5px;
      background-repeat: no-repeat;
    }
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
      background: linear-gradient(135deg, #ffebaa, #f3c75e);
      box-shadow: 0 7px 16px rgba(0, 0, 0, 0.24);
      filter: brightness(1.04);
      transform: translateY(-1px);
    }
    .pixel-btn:active:not(:disabled) { transform: translateY(0); box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2); }
    .pixel-btn-outline, .btn-outline {
      color: #e8d18c;
      background: rgba(245, 200, 75, 0.08);
      border: 1px solid rgba(245, 200, 75, 0.32);
      box-shadow: none;
    }
    .pixel-btn-outline:hover:not(:disabled), .btn-outline:hover:not(:disabled) {
      color: #fff;
      background: rgba(245, 200, 75, 0.16);
      box-shadow: none;
    }
    .pixel-btn-red, .btn-red, .teacher-delete-btn, .section-action-btn--delete {
      color: #ffdfe0;
      background: rgba(214, 91, 100, 0.16);
      border: 1px solid rgba(214, 91, 100, 0.38);
      box-shadow: none;
    }
    .pixel-btn-red:hover:not(:disabled), .btn-red:hover:not(:disabled),
    .teacher-delete-btn:hover:not(:disabled), .section-action-btn--delete:hover:not(:disabled) {
      color: #fff;
      background: rgba(214, 91, 100, 0.3);
      box-shadow: none;
    }
    .btn-green, .student-action-btn--grades, .section-action-btn--edit {
      color: #c7f5de;
      background: rgba(39, 174, 96, 0.16);
      border: 1px solid rgba(66, 201, 139, 0.35);
      box-shadow: none;
    }
    .btn-green:hover:not(:disabled), .student-action-btn--grades:hover:not(:disabled),
    .section-action-btn--edit:hover:not(:disabled) { background: rgba(39, 174, 96, 0.28); box-shadow: none; }
    .btn-sm { font-size: 9px; }
    .pixel-btn:disabled { box-shadow: none; }
    .counter-box, .question-preview-meta span, .question-preview-count,
    .subject-best-chip, .question-review-tag {
      border-radius: 999px;
    }
    .counter-box { padding: 8px 13px; background: rgba(245, 200, 75, 0.08); border: 1px solid rgba(245, 200, 75, 0.25); box-shadow: none; }
    .badge, .grade-badge, .student-verification-badge {
      border-radius: 999px;
      box-shadow: none;
      font-size: 10px;
    }
    .badge-green, .grade-a, .grade-b, .grade-green {
      color: #7ce2ac; background: rgba(39, 174, 96, 0.14); border-color: rgba(66, 201, 139, 0.3);
    }
    .badge-gold, .badge-yellow, .grade-c, .grade-yellow {
      color: #f8dc82; background: rgba(240, 192, 48, 0.13); border-color: rgba(245, 200, 75, 0.3);
    }
    .badge-blue { color: #a9c8ff; background: rgba(75, 125, 215, 0.13); border-color: rgba(126, 167, 240, 0.24); }
    .badge-red, .grade-d, .grade-f, .grade-red { color: #ff9a9f; background: rgba(192, 57, 43, 0.14); border-color: rgba(214, 91, 100, 0.3); }
    .grade-none { color: #a7b3cd; border-color: var(--line); border-radius: 999px; }
    .prog-wrap { height: 8px; overflow: hidden; background: #091126; border: 1px solid var(--line); border-radius: 999px; }
    .prog-fill { border-radius: inherit; }
    .student-verification-badge { border-width: 1px; }
    .student-verification-badge--verified { color: #7ce2ac; border-color: rgba(66, 201, 139, 0.34); background: rgba(39, 174, 96, 0.14); }
    .student-verification-badge--unverified { color: #ffabb0; border-color: rgba(214, 91, 100, 0.34); background: rgba(192, 57, 43, 0.14); }
    .student-action-btn.student-email-btn { color: #ffdfe0; background: rgba(214, 91, 100, 0.16); border-color: rgba(214, 91, 100, 0.38); box-shadow: none; }
    .student-action-btn.student-email-btn:hover:not(:disabled) { background: rgba(214, 91, 100, 0.3); box-shadow: none; }
    .student-action-btn:disabled { box-shadow: none; }
    .subject-best-chip { padding: 5px 8px; background: rgba(7, 14, 30, 0.55); border-color: var(--line); }
    .subject-best-chip.is-earned { color: var(--gold-light); border-color: rgba(245, 200, 75, 0.36); }
    .student-pagination { color: #a7b3cd; }
    .student-pagination .pixel-btn { padding: 8px 12px; }

    .question-review-details {
      border: 1px solid var(--line);
      border-radius: 12px;
    }
    .question-answer-donut { box-shadow: 0 0 0 5px rgba(255, 255, 255, 0.035); }
    .modal-overlay { background: rgba(3, 8, 20, 0.76); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); }
    .modal-box, .manual-dialog {
      background: #101b36;
      border: 1px solid rgba(245, 200, 75, 0.4);
      border-radius: 16px;
      box-shadow: 0 24px 70px rgba(0, 0, 0, 0.52);
    }
    .modal-box::before, .modal-box .mc { display: none; }
    .modal-title { color: #f8d879; text-shadow: none; border-color: var(--line); }
    .modal-title::after { height: 1px; background: linear-gradient(90deg, rgba(245, 200, 75, 0.62), transparent); }
    .teacher-card {
      background: linear-gradient(135deg, rgba(28, 43, 77, 0.58), rgba(9, 16, 34, 0.78));
      border: 1px solid var(--line);
      border-radius: 12px;
    }
    .teacher-avatar { color: var(--gold-light); background: rgba(245, 200, 75, 0.1); border: 1px solid rgba(245, 200, 75, 0.28); border-radius: 50%; }
    .teacher-name { color: #eff3ff; }
    .teacher-email, .teacher-assignment-sections { color: #9eacc7; }
    ::-webkit-scrollbar-track { background: #091126; }
    ::-webkit-scrollbar-thumb { background: #39496e; border: 2px solid #0c142b; border-radius: 999px; }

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
      .question-preview-list { grid-template-columns: 1fr; }
    }
    @media (max-width: 540px) {
      .topbar { padding: 9px 12px; flex-wrap: nowrap; gap: 8px; }
      .topbar-brand { min-width: 0; gap: 8px; }
      .topbar-brand > div:last-child { min-width: 0; }
      .topbar-title { overflow: hidden; font-size: 11px; letter-spacing: 0.035em; text-overflow: ellipsis; white-space: nowrap; }
      .topbar-actions { gap: 5px; }
      .teacher-profile { min-height: 36px; padding: 3px; }
      .teacher-profile-avatar { width: 28px; height: 28px; }
      .teacher-profile-copy { display: none; }
      .logout-btn { padding: 8px 9px; font-size: 9px; letter-spacing: 0.04em; }
      .main { padding: 12px; }
      .panel { padding: 17px 14px; margin-bottom: 14px; border-radius: 14px; }
      .panel-title { padding-bottom: 12px; margin-bottom: 16px; font-size: 14px; }
      .class-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
      .class-card { padding: 14px 8px; }
      .class-circle { width: 68px; height: 68px; font-size: 11px; }
      .question-preview { padding: 13px 10px; }
      .question-preview-header { flex-direction: column; }
      .student-pagination { align-items: flex-start; flex-direction: column; }
      .modal-box { padding: 20px 16px; }
    }
    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after { scroll-behavior: auto !important; transition-duration: 0.01ms !important; }
    }
  </style>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="dashboard-background" aria-hidden="true"></div>

<div class="shell">

<!-- Sidebar overlay for mobile -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- TOP BAR -->
<div class="topbar">
  <div class="topbar-brand">
    <button class="hamburger" id="hamburgerBtn" onclick="toggleSidebar()" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
    <div class="topbar-gems">
      <div class="gem"></div>
      <div class="gem" style="opacity:0.5;"></div>
      <div class="gem"></div>
    </div>
    <div>
      <div class="topbar-title">⚔ CLASH OF SUBJECT</div>
    <div class="topbar-subtitle">TEACHER PORTAL · SUBJECT: {{ $teacher->subject ? strtoupper($teacher->subject) : 'NOT ASSIGNED' }}</div>
    </div>
  </div>
  <div class="topbar-actions">
    <button type="button" class="manual-help-btn" aria-label="Open teacher system manual" aria-haspopup="dialog" aria-controls="systemManual" onclick="document.getElementById('systemManual').showModal()">?</button>
    <div class="teacher-profile" aria-label="Signed in as {{ session('user_full_name', session('user_name', 'Teacher')) }}">
      <span class="teacher-profile-avatar" aria-hidden="true">{{ strtoupper(substr(session('user_full_name', session('user_name', 'Teacher')), 0, 1)) }}</span>
      <span class="teacher-profile-copy">
        <span class="teacher-profile-name">{{ session('user_full_name', session('user_name', 'Teacher')) }}</span>
        <span class="teacher-profile-role">TEACHER</span>
      </span>
    </div>
    <a href="{{ route('logout') }}" class="logout-btn"><i class="fas fa-sign-out-alt" aria-hidden="true"></i> LOGOUT</a>
  </div>
</div>

<div class="wrapper">

  <!-- SIDEBAR -->
  <nav class="sidebar" id="sidebar">
    <div class="sidebar-mobile-header">
      <span class="sidebar-mobile-title">⚔ MENU</span>
      <button type="button" class="sidebar-close-btn" onclick="closeSidebar()" aria-label="Close menu">&times;</button>
    </div>
    <button class="nav-btn active" onclick="showSection('classes', this)">
      <i class="fas fa-users"></i>CLASSES
    </button>
    <button class="nav-btn" onclick="showSection('question-review', this)">
      <i class="fas fa-file-alt"></i>MY QUESTIONS
    </button>
    <div class="nav-divider"></div>
    <button class="nav-btn" onclick="showSection('assessment', this)">
      <i class="fas fa-bolt"></i>QUIZBEE
    </button>
    <button class="nav-btn" onclick="showSection('exam', this)">
      <i class="fas fa-scroll"></i>EXAM
    </button>
    <button class="nav-btn" onclick="showSection('quiz', this)">
      <i class="fas fa-bolt"></i>QUIZ
    </button>
    <div class="nav-divider"></div>
    <button class="nav-btn" onclick="showSection('grades', this)">
      <i class="fas fa-percent"></i>GRADES
    </button>
    <div class="nav-divider"></div>
    <button class="nav-btn" onclick="showSection('submissions', this)">
      <i class="fas fa-inbox"></i>SUBMISSIONS &amp; LEADERBOARD
    </button>
    <div class="nav-divider"></div>
    <button class="nav-btn" onclick="showSection('notes', this)">
      <i class="fas fa-envelope"></i>NOTES
    </button>
  </nav>

  <!-- MAIN -->
  <main class="main">

    <!-- ===== ASSESSMENT SECTION ===== -->
    <section id="section-classes" class="section active">
      <div class="panel">
        <div class="corner-bl"></div><div class="corner-br"></div>
        <div class="panel-title">⚔ MY CLASS SECTIONS</div>

        @php
            $uniqueSections = collect($classes)->pluck('section')->filter()->unique();
        @endphp
        <div class="filter-row" style="margin-bottom: 20px;">
          <span class="filter-label">SECTION:</span>
          <select class="pixel-select" style="width:auto;margin:0;" id="filterClassSection" onchange="filterClassGrid(this.value)">
            <option value="all">All Sections</option>
            @foreach($uniqueSections as $sec)
            <option value="{{ $sec }}">{{ $sec }}</option>
            @endforeach
          </select>
        </div>

        <div class="class-grid" id="classGrid">
          @foreach($classes as $c)
          <div class="class-card" data-section="{{ $c->section ?? '' }}">
            <div class="class-circle"
                 data-class-id="{{ $c->id }}"
                 data-class-name="{{ addslashes($c->name) }}"
                 data-section="{{ $c->section ?? '' }}"
                 data-action="show-students"
                 style="cursor:pointer;">
              {{ $c->name }}
            </div>
            @if($c->section)
            <div style="font-family:'Outfit',sans-serif;font-size:12px;color:var(--text-muted);margin-bottom:8px;text-align:center;line-height:1.8;letter-spacing:0.06em;">
              {{ $c->section }}
            </div>
            <div style="margin:-2px 0 10px;text-align:center;">
              <span style="display:inline-block;padding:5px 9px;border:1px solid var(--gold-dim);border-radius:999px;background:rgba(245,200,75,0.08);color:var(--gold);font-size:11px;font-weight:700;letter-spacing:0.12em;">
                CLASS CODE: {{ $c->enrollment_code ?: 'N/A' }}
              </span>
            </div>
            @endif
            <div class="class-label" style="margin-bottom:10px;">{{ $c->student_count }} student(s)</div>
            <div style="display:flex;gap:8px;justify-content:center;flex-wrap:wrap;">
              <button class="pixel-btn pixel-btn-red" style="padding:7px 12px;font-size:11px;"
                data-action="delete-class"
                data-class-id="{{ $c->id }}"
                data-class-name="{{ addslashes($c->name) }}">🗑️ DROP</button>
            </div>
          </div>
          @endforeach

          @if($classes->isEmpty())
            <p style="grid-column:1/-1;color:var(--text-muted);text-align:center;">No sections assigned yet. Ask an administrator to assign a section to your account.</p>
          @endif
        </div>
      </div>

      <!-- Student list -->
      <div class="panel" id="studentListPanel" style="display:none;">
        <div class="corner-bl"></div><div class="corner-br"></div>
        <div class="panel-title" id="studentListTitle">👥 CLASS STUDENTS</div>

        <div class="filter-row">
          <span class="filter-label">SUBJECT:</span>
          <select class="pixel-select" style="width:auto;margin:0;" id="filterSubject" {{ $assignedSubject ? '' : 'disabled' }}>
            @if($assignedSubject)
              <option value="{{ $assignedSubject }}">{{ ucfirst($assignedSubject) }}</option>
            @else
              <option value="">No subject assigned</option>
            @endif
          </select>
          <span class="filter-label">TYPE:</span>
          <select class="pixel-select" style="width:auto;margin:0;" id="filterType">
            <option value="all">All Types</option>
            <option value="quiz">⚡ Quiz</option>
            <option value="exam">📜 Exam</option>
            <option value="quizbee">⚡ Quizbee</option>
            <option value="grade">💯 Grade</option>
          </select>
          <span class="filter-label">QUARTER:</span>
          <select class="pixel-select" style="width:auto;margin:0;" id="filterQuarter">
            <option value="all">All Quarters</option>
            <option value="1">Quarter 1</option>
            <option value="2">Quarter 2</option>
            <option value="3">Quarter 3</option>
            <option value="4">Quarter 4</option>
          </select>
          <button class="pixel-btn pixel-btn-red" style="padding:8px 12px;font-size:7px;" onclick="closeStudentList()">✕ CLOSE</button>
        </div>
        <div class="filter-row" style="margin-top:0;">
          <label class="filter-label" for="classStudentSearch">SEARCH STUDENT:</label>
          <input type="search" class="pixel-input" id="classStudentSearch"
            style="width:min(100%, 320px);margin:0;"
            placeholder="Search by student name..."
            aria-label="Search students in this class">
        </div>
        <p id="parentAlertStatus" role="status" aria-live="polite" style="min-height:18px;margin:0 0 10px;color:var(--text-muted);font-size:12px;"></p>

        <div class="table-scroll">
          <table class="pixel-table" id="studentTable">
            <thead>
              <tr>
                <th>#</th>
                <th>STUDENT</th>
                <th>TYPE</th>
                <th>SUBJECT</th>
                <th>QUARTER</th>
                <th aria-sort="none" id="teacherScoreSortHeader">
                  <button type="button" class="sort-header" onclick="sortTeacherStudents()" aria-label="Sort students by score">
                    SCORE <span class="sort-indicator" id="teacherScoreSortIndicator" aria-hidden="true">↕</span>
                  </button>
                </th>
                <th>SUBJECT BESTS</th>
                <th>ACTION</th>
              </tr>
            </thead>
            <tbody id="studentTableBody"></tbody>
          </table>
        </div>
        <div class="student-pagination" id="teacherStudentPagination" hidden>
          <span id="teacherStudentPageInfo"></span>
          <div class="student-pagination-controls">
            <button type="button" class="pixel-btn" id="teacherStudentPrev" onclick="changeTeacherStudentPage(-1)">PREVIOUS</button>
            <span id="teacherStudentPageNumber"></span>
            <button type="button" class="pixel-btn" id="teacherStudentNext" onclick="changeTeacherStudentPage(1)">NEXT</button>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== SUBMITTED QUESTIONS REVIEW ===== -->
    <section id="section-question-review" class="section">
      <div class="panel">
        <div class="corner-bl"></div><div class="corner-br"></div>
        <div class="panel-title">📚 MY SUBMITTED QUESTIONS</div>
        <p style="color:var(--text-muted);font-size:14px;margin-bottom:16px;">
          Select a Quiz, QuizBee, or Exam set to review its questions and correct answers.
        </p>
        <div class="filter-row">
          <label class="filter-label" for="reviewQuestionType">QUESTION TYPE:</label>
          <select class="pixel-select" style="width:auto;margin:0;" id="reviewQuestionType" onchange="filterSubmittedQuestions()">
            <option value="all">All Types</option>
            <option value="quiz">Quiz</option>
            <option value="quizbee">QuizBee</option>
            <option value="exam">Exam</option>
          </select>
          <label class="filter-label" for="reviewQuestionSection">SECTION:</label>
          <select class="pixel-select" style="width:auto;margin:0;" id="reviewQuestionSection" onchange="filterSubmittedQuestions()">
            <option value="all">All Sections</option>
            @foreach($classes->pluck('section')->filter()->unique()->sort()->values() as $sectionName)
              <option value="{{ $sectionName }}">{{ $sectionName }}</option>
            @endforeach
          </select>
          <label class="filter-label" for="reviewQuestionQuarter">QUARTER:</label>
          <select class="pixel-select" style="width:auto;margin:0;" id="reviewQuestionQuarter" onchange="filterSubmittedQuestions()">
            <option value="all">All Quarters</option>
            <option value="1">Quarter 1</option>
            <option value="2">Quarter 2</option>
            <option value="3">Quarter 3</option>
            <option value="4">Quarter 4</option>
          </select>
          <label class="filter-label" for="reviewQuestionNumber">QUIZ/EXAM NUMBER:</label>
          <select class="pixel-select" style="width:auto;margin:0;" id="reviewQuestionNumber" onchange="filterSubmittedQuestions()">
            <option value="all">All Numbers</option>
          </select>
          <label class="filter-label" for="reviewQuestionStatus">STATUS:</label>
          <select class="pixel-select" style="width:auto;margin:0;" id="reviewQuestionStatus" onchange="filterSubmittedQuestions()">
            <option value="active">Active</option>
            <option value="archived">Archived</option>
            <option value="all">All</option>
          </select>
          <label class="filter-label" for="reviewQuestionTopic">TOPIC:</label>
          <input class="pixel-input" style="width:180px;margin:0;" id="reviewQuestionTopic" type="search" placeholder="Filter topic" oninput="filterSubmittedQuestions()">
        </div>
        <div class="class-grid" id="submittedQuestionSets">
          @forelse($submittedQuestionSets as $setIndex => $reviewSet)
            @php
              $submittedQuestion = $reviewSet->first;
              $reviewType = in_array($submittedQuestion->type, ['assessment', 'quizbee'], true) ? 'quizbee' : $submittedQuestion->type;
              $reviewTypeLabel = $reviewType === 'quizbee' ? 'QuizBee' : ucfirst($reviewType);
            @endphp
            <div class="question-set-wrapper">
              <button type="button" class="class-card question-set-card"
                data-question-type="{{ $reviewType }}"
                data-class-id="{{ $submittedQuestion->class_id }}"
                data-section="{{ $submittedQuestion->section }}"
                data-subject="{{ strtolower($submittedQuestion->subject) }}"
                data-quarter="{{ $submittedQuestion->quarter }}"
                data-sequence-number="{{ $submittedQuestion->sequence_number }}"
                data-archived="{{ $submittedQuestion->archived_at ? '1' : '0' }}"
                data-topic="{{ strtolower($reviewSet->questions->pluck('topic')->filter()->unique()->join(' ')) }}"
                aria-controls="submittedQuestionDetails-{{ $setIndex }}"
                aria-expanded="false"
                onclick="openSubmittedQuestionSet({{ $setIndex }}, this)">
                <span class="class-circle">
                  <span class="question-set-type">{{ strtoupper($reviewTypeLabel) }}</span>
                  <small>SET {{ $submittedQuestion->sequence_number }}</small>
                </span>
                <span class="class-label">{{ ucfirst($submittedQuestion->subject) }} · {{ $submittedQuestion->class_name }}</span>
                <span class="question-set-count">{{ $reviewSet->questions->count() }} QUESTION(S)</span>
                <span class="class-label">Quarter {{ $submittedQuestion->quarter }}</span>
                @if($submittedQuestion->archived_at)
                  <span class="question-review-tag">ARCHIVED</span>
                @endif
              </button>
              @if($reviewType === 'exam' && !$submittedQuestion->archived_at)
                <div class="question-set-access-code" data-exam-access-code>
                  @if($reviewSet->exam_access_code)
                    <span>EXAM CODE</span>
                    <code>{{ $reviewSet->exam_access_code }}</code>
                  @else
                    <span class="question-set-code-status">CODE NOT GENERATED</span>
                    <button type="button" class="pixel-btn pixel-btn-outline question-set-code-button"
                      data-class-id="{{ $submittedQuestion->class_id }}"
                      data-subject="{{ strtolower($submittedQuestion->subject) }}"
                      data-quarter="{{ $submittedQuestion->quarter }}"
                      data-sequence-number="{{ $submittedQuestion->sequence_number }}"
                      onclick="showSubmittedExamCode(event, this)">SHOW CODE</button>
                  @endif
                </div>
              @endif
              <button type="button" class="pixel-btn {{ $submittedQuestion->archived_at ? '' : 'pixel-btn-red' }} question-set-delete"
                onclick="{{ $submittedQuestion->archived_at ? 'restoreSubmittedQuestionSet' : 'archiveSubmittedQuestionSet' }}(event, this)">
                {{ $submittedQuestion->archived_at ? '↩ RESTORE SET' : 'ARCHIVE SET' }}
              </button>
            </div>
          @empty
            <p class="question-review-empty">You have not submitted any questions yet.</p>
          @endforelse
        </div>
        @if($submittedQuestionSets->isNotEmpty())
          <p id="submittedQuestionsNoMatch" class="question-review-empty" hidden>No submitted sets match these filters.</p>
        @endif
        @foreach($submittedQuestionSets as $setIndex => $reviewSet)
          @php
            $submittedQuestion = $reviewSet->first;
            $reviewType = in_array($submittedQuestion->type, ['assessment', 'quizbee'], true) ? 'quizbee' : $submittedQuestion->type;
            $reviewTypeLabel = $reviewType === 'quizbee' ? 'QuizBee' : ucfirst($reviewType);
          @endphp
          <div class="panel question-review-details" id="submittedQuestionDetails-{{ $setIndex }}" hidden>
            <div class="panel-title">{{ $reviewTypeLabel }} · {{ ucfirst($submittedQuestion->subject) }} · {{ $submittedQuestion->class_name }} · QUARTER {{ $submittedQuestion->quarter }} · SET {{ $submittedQuestion->sequence_number }}</div>
            @foreach($reviewSet->questions as $questionIndex => $submittedQuestion)
              <article class="question-review-card">
                <div class="question-review-meta">
                  <span class="question-review-tag">QUESTION {{ $questionIndex + 1 }}</span>
                  @if($submittedQuestion->topic)
                    <span class="question-review-tag" data-question-topic>TOPIC: {{ $submittedQuestion->topic }}</span>
                  @endif
                  @if($submittedQuestion->archived_at)
                    <span class="question-review-tag">ARCHIVED</span>
                  @endif
                </div>
                <div class="filter-row" style="gap:8px;margin:10px 0;">
                  <label class="question-set-field">
                    <span class="filter-label">TOPIC:</span>
                    <input class="pixel-input question-tag-topic" maxlength="150" value="{{ $submittedQuestion->topic }}" placeholder="e.g. Fractions">
                  </label>
                  <button type="button" class="pixel-btn pixel-btn-outline" onclick="saveQuestionTags(this, {{ $submittedQuestion->id }})">SAVE TAGS</button>
                  <span class="question-tag-status" role="status" aria-live="polite"></span>
                </div>
                <div class="question-review-display">
                  <div class="question-review-prompt">{{ $submittedQuestion->question }}</div>
                  <div class="question-review-choices">
                    @foreach(['A', 'B', 'C', 'D'] as $choiceLetter)
                      @php $choiceColumn = 'choice_' . strtolower($choiceLetter); @endphp
                      <div class="question-review-choice {{ strtoupper($submittedQuestion->answer) === $choiceLetter ? 'is-answer' : '' }}">
                        <strong>{{ $choiceLetter }}.</strong> {{ $submittedQuestion->$choiceColumn }}
                        @if(strtoupper($submittedQuestion->answer) === $choiceLetter)
                          <strong>✓ Correct answer</strong>
                        @endif
                      </div>
                    @endforeach
                  </div>
                </div>
                <button type="button" class="pixel-btn pixel-btn-outline question-review-edit" onclick="editSubmittedQuestion(this)">EDIT QUESTION</button>
                <form class="question-edit-form" hidden onsubmit="saveSubmittedQuestion(event, this, {{ $submittedQuestion->id }})">
                  <label class="question-edit-field">
                    <span class="filter-label">QUESTION:</span>
                    <textarea class="pixel-textarea question-edit-prompt" name="question" maxlength="10000" required>{{ $submittedQuestion->question }}</textarea>
                  </label>
                  <div class="question-review-choices question-edit-choices">
                    @foreach(['A', 'B', 'C', 'D'] as $choiceLetter)
                      @php $choiceColumn = 'choice_' . strtolower($choiceLetter); @endphp
                      <label class="question-edit-field">
                        <span class="filter-label">{{ $choiceLetter }}:</span>
                        <input class="pixel-input" name="{{ $choiceColumn }}" maxlength="255" value="{{ $submittedQuestion->$choiceColumn }}" required>
                      </label>
                    @endforeach
                  </div>
                  <label class="question-edit-field">
                    <span class="filter-label">CORRECT ANSWER:</span>
                    <select class="pixel-select" name="answer" required>
                      @foreach(['A', 'B', 'C', 'D'] as $answerLetter)
                        <option value="{{ $answerLetter }}" {{ strtoupper($submittedQuestion->answer) === $answerLetter ? 'selected' : '' }}>{{ $answerLetter }}</option>
                      @endforeach
                    </select>
                  </label>
                  <div class="btn-row">
                    <button type="submit" class="pixel-btn">SAVE QUESTION</button>
                    <button type="button" class="pixel-btn pixel-btn-outline" onclick="cancelSubmittedQuestionEdit(this)">CANCEL</button>
                    <span class="question-edit-status" role="status" aria-live="polite"></span>
                  </div>
                </form>
                @if($reviewType === 'quizbee')
                  @php
                    $correctStudentCount = $submittedQuestion->correct_student_count;
                    $incorrectStudentCount = $submittedQuestion->incorrect_student_count;
                    $answeredStudentCount = $submittedQuestion->answered_student_count;
                    $unansweredStudentCount = $submittedQuestion->unanswered_student_count;
                    $correctRate = $answeredStudentCount > 0
                      ? round(($correctStudentCount / $answeredStudentCount) * 100)
                      : 0;
                  @endphp
                  <div class="question-answer-overview"
                    data-section-answer-overview="{{ $submittedQuestion->section ?: $submittedQuestion->class_name }}"
                    data-correct-students="{{ $correctStudentCount }}"
                    data-incorrect-students="{{ $incorrectStudentCount }}"
                    data-answered-students="{{ $answeredStudentCount }}"
                    data-unanswered-students="{{ $unansweredStudentCount }}">
                    <div class="question-answer-donut {{ $answeredStudentCount === 0 ? 'is-empty' : '' }}" style="--correct-rate: {{ $correctRate }}%;" role="img"
                      aria-label="{{ $answeredStudentCount > 0 ? $correctStudentCount . ' of ' . $answeredStudentCount . ' students answered correctly' : 'No answers recorded yet' }}">
                      <span>{{ $answeredStudentCount > 0 ? $correctRate . '%' : '—' }}</span>
                    </div>
                    <div class="question-answer-summary">
                      <span class="question-answer-correct">CORRECT<strong>{{ $correctStudentCount }}</strong> {{ $correctStudentCount === 1 ? 'student' : 'students' }}</span>
                      <span class="question-answer-incorrect">WRONG<strong>{{ $incorrectStudentCount }}</strong> {{ $incorrectStudentCount === 1 ? 'student' : 'students' }}</span>
                      <span>ANSWERED<strong>{{ $answeredStudentCount }}</strong> {{ $answeredStudentCount === 1 ? 'student' : 'students' }}</span>
                    </div>
                  </div>
                @elseif(in_array($reviewType, ['quiz', 'exam'], true))
                  @foreach($submittedQuestion->section_answer_stats as $sectionStats)
                    @php
                      $sectionCorrectCount = $sectionStats->correct_student_count;
                      $sectionIncorrectCount = $sectionStats->incorrect_student_count;
                      $sectionAnsweredCount = $sectionStats->answered_student_count;
                      $sectionUnansweredCount = $sectionStats->unanswered_student_count;
                      $sectionCorrectRate = $sectionAnsweredCount > 0
                        ? round(($sectionCorrectCount / $sectionAnsweredCount) * 100)
                        : 0;
                      $sectionLabel = $sectionStats->section ?: $sectionStats->class_name;
                    @endphp
                    <div class="question-answer-overview"
                      data-section-answer-overview="{{ $sectionLabel }}"
                      data-correct-students="{{ $sectionCorrectCount }}"
                      data-incorrect-students="{{ $sectionIncorrectCount }}"
                      data-answered-students="{{ $sectionAnsweredCount }}"
                      data-unanswered-students="{{ $sectionUnansweredCount }}">
                      <div class="question-answer-donut {{ $sectionAnsweredCount === 0 ? 'is-empty' : '' }}" style="--correct-rate: {{ $sectionCorrectRate }}%;" role="img"
                        aria-label="{{ $sectionAnsweredCount > 0 ? $sectionCorrectCount . ' of ' . $sectionAnsweredCount . ' students in ' . $sectionLabel . ' answered correctly' : 'No answers recorded yet for ' . $sectionLabel }}">
                        <span>{{ $sectionAnsweredCount > 0 ? $sectionCorrectRate . '%' : '—' }}</span>
                      </div>
                      <div class="question-answer-summary">
                        <span class="question-review-tag">SECTION: {{ $sectionLabel }}</span>
                        <span class="question-answer-correct">CORRECT<strong>{{ $sectionCorrectCount }}</strong> {{ $sectionCorrectCount === 1 ? 'student' : 'students' }}</span>
                        <span class="question-answer-incorrect">WRONG<strong>{{ $sectionIncorrectCount }}</strong> {{ $sectionIncorrectCount === 1 ? 'student' : 'students' }}</span>
                        <span>NO ANSWER<strong>{{ $sectionUnansweredCount }}</strong> {{ $sectionUnansweredCount === 1 ? 'student' : 'students' }}</span>
                        <span style="width:100%;color:var(--text-muted);">FIRST TAKE ONLY</span>
                      </div>
                    </div>
                    @if($sectionAnsweredCount === 0 && $sectionUnansweredCount === 0)
                      <p class="question-answer-empty" data-section-answer-empty="{{ $sectionLabel }}">First-take counts begin after this update; no student answers have been recorded yet for {{ $sectionLabel }}.</p>
                    @endif
                  @endforeach
                @else
                  <p class="question-answer-empty">Individual answers are not recorded for this question type.</p>
                @endif
                <button type="button" class="pixel-btn {{ $submittedQuestion->archived_at ? '' : 'pixel-btn-red' }} question-review-delete"
                  onclick="{{ $submittedQuestion->archived_at ? 'restoreSubmittedQuestion' : 'archiveSubmittedQuestion' }}(this, {{ $submittedQuestion->id }})">
                  {{ $submittedQuestion->archived_at ? '↩ RESTORE QUESTION' : 'ARCHIVE QUESTION' }}
                </button>
              </article>
            @endforeach
            <button type="button" class="pixel-btn pixel-btn-red" onclick="closeSubmittedQuestionSet()">✕ CLOSE REVIEW</button>
          </div>
        @endforeach
      </div>
    </section>

        <!-- ===== QUIZBEE SECTION ===== -->
    <section id="section-assessment" class="section">
      <div class="panel">
        <div class="corner-bl"></div><div class="corner-br"></div>
        <div class="panel-title">⚡ QUIZBEE — ADD QUESTIONS</div>

        <div class="filter-row">
          <span class="filter-label">CLASSES:</span>
          <div class="question-class-picker" id="assessmentClassPicker" role="group" aria-label="Select classes for these questions">
            <div class="question-class-picker-toolbar">
              <div class="question-class-picker-actions">
                <button type="button" class="question-class-action" onclick="selectAllQuestionClasses('assessment')">SELECT ALL</button>
                <button type="button" class="question-class-action" onclick="clearQuestionClasses('assessment')">CLEAR</button>
              </div>
              <span class="question-class-selection" id="assessmentClassSelection" aria-live="polite">0 selected</span>
            </div>
            <div class="question-class-options">
              @forelse($classes as $c)
                <label class="question-class-option">
                  <input type="checkbox" class="question-class-checkbox" value="{{ $c->id }}" onchange="updateQuestionClassSelection('assessment')">
                  <span>{{ $c->name }}{{ $c->section && $c->section !== $c->name ? ' - '.$c->section : '' }}</span>
                </label>
              @empty
                <span class="question-class-selection">No classes assigned.</span>
              @endforelse
            </div>
          </div>
          <span class="filter-label">SUBJECT:</span>
          <select class="pixel-select" style="width:auto;margin:0;" id="assessmentSubject" {{ $assignedSubject ? '' : 'disabled' }}>
            @if($assignedSubject)
              <option value="{{ $assignedSubject }}">{{ ucfirst($assignedSubject) }}</option>
            @else
              <option value="">No subject assigned</option>
            @endif
          </select>
          <div class="counter-box">QUESTIONS: <span id="assessmentCount">0</span></div>
        </div>

        <div id="assessmentQuestions">
          <div class="question-block" id="assessmentQ1">
            <div class="q-number">ADD QUESTION</div>
            <textarea class="pixel-textarea" placeholder="Enter question here..."></textarea>
            <div class="choices-grid">
              <div class="choice-row"><span class="choice-label">A:</span><input class="pixel-input" style="margin:0;" placeholder="Choice A"></div>
              <div class="choice-row"><span class="choice-label">B:</span><input class="pixel-input" style="margin:0;" placeholder="Choice B"></div>
              <div class="choice-row"><span class="choice-label">C:</span><input class="pixel-input" style="margin:0;" placeholder="Choice C"></div>
              <div class="choice-row"><span class="choice-label">D:</span><input class="pixel-input" style="margin:0;" placeholder="Choice D"></div>
            </div>
            <div class="filter-row">
              <label class="question-set-field">
                <span class="filter-label">TOPIC:</span>
                <input class="pixel-input question-topic-input" maxlength="150" placeholder="e.g. Fractions">
              </label>
            </div>
            <div class="filter-row" style="gap:8px;">
              <span class="filter-label">ANSWER:</span>
              <select class="pixel-select" style="width:auto;margin:0;">
                <option>A</option><option>B</option><option>C</option><option>D</option>
              </select>
            </div>
          </div>
        </div>

        <div class="btn-row">
          <button type="button" class="pixel-btn" id="assessmentQuestionAction" onclick="addQuestion('assessment')" {{ $assignedSubject ? '' : 'disabled' }}>+ ADD QUESTION</button>
          <button type="button" class="pixel-btn pixel-btn-outline" id="assessmentCancelEdit" onclick="cancelQuestionEdit('assessment')" hidden>CANCEL EDIT</button>
          <button type="button" class="pixel-btn pixel-btn-outline" onclick="submitQuestions('assessment')" {{ $assignedSubject ? '' : 'disabled' }}>▶ SUBMIT</button>
          <input type="file" id="assessmentCsvFile" accept=".csv,text/csv" hidden onchange="uploadQuestionCsv('assessment', this)">
          <button type="button" class="pixel-btn pixel-btn-outline" onclick="document.getElementById('assessmentCsvFile').click()" {{ $assignedSubject ? '' : 'disabled' }}>UPLOAD CSV</button>
          <button type="button" class="pixel-btn pixel-btn-outline" onclick="downloadQuestionCsvTemplate()">CSV TEMPLATE</button>
          <span id="assessmentItems" style="font-size:16px;color:var(--text-muted);letter-spacing:0.06em;">Items: add questions to the live preview</span>
          <span style="font-size:12px;color:var(--text-muted);">Topic tags are optional. CSV imports append; manual sets replace active items. Similar questions will require confirmation.</span>
        </div>

        <div class="question-preview" id="assessmentPreview" aria-label="QuizBee question preview">
          <div class="question-preview-header">
            <div>
              <div class="question-preview-title">LIVE QUESTION PREVIEW</div>
              <p class="question-preview-hint">Click a question to edit it. Review answers before saving.</p>
            </div>
            <span class="question-preview-count" id="assessmentPreviewCount">0 QUESTIONS</span>
          </div>
          <div class="question-preview-meta" id="assessmentPreviewMeta"></div>
          <div class="question-preview-list" id="assessmentPreviewList">
            <p class="question-preview-empty">Questions you add will appear here.</p>
          </div>
        </div>

      </div>
    </section>

    <!-- ===== EXAM SECTION ===== -->
    <section id="section-exam" class="section">
      <div class="panel">
        <div class="corner-bl"></div><div class="corner-br"></div>
        <div class="panel-title">📜 EXAM — ADD QUESTIONS</div>

        <div class="filter-row">
          <span class="filter-label">CLASSES:</span>
          <div class="question-class-picker" id="examClassPicker" role="group" aria-label="Select classes for these questions">
            <div class="question-class-picker-toolbar">
              <div class="question-class-picker-actions">
                <button type="button" class="question-class-action" onclick="selectAllQuestionClasses('exam')">SELECT ALL</button>
                <button type="button" class="question-class-action" onclick="clearQuestionClasses('exam')">CLEAR</button>
              </div>
              <span class="question-class-selection" id="examClassSelection" aria-live="polite">0 selected</span>
            </div>
            <div class="question-class-options">
              @forelse($classes as $c)
                <label class="question-class-option">
                  <input type="checkbox" class="question-class-checkbox" value="{{ $c->id }}" onchange="updateQuestionClassSelection('exam')">
                  <span>{{ $c->name }}{{ $c->section && $c->section !== $c->name ? ' - '.$c->section : '' }}</span>
                </label>
              @empty
                <span class="question-class-selection">No classes assigned.</span>
              @endforelse
            </div>
          </div>
          <span class="filter-label">SUBJECT:</span>
          <select class="pixel-select" style="width:auto;margin:0;" id="examSubject" {{ $assignedSubject ? '' : 'disabled' }}>
            @if($assignedSubject)
              <option value="{{ $assignedSubject }}">{{ ucfirst($assignedSubject) }}</option>
            @else
              <option value="">No subject assigned</option>
            @endif
          </select>
          <label class="question-set-field">
            <span class="filter-label">QUARTER:</span>
            <select class="pixel-select" id="examQuarter" aria-label="Exam quarter">
              <option value="1">Quarter 1</option>
              <option value="2">Quarter 2</option>
              <option value="3">Quarter 3</option>
              <option value="4">Quarter 4</option>
            </select>
          </label>
          <label class="question-set-field">
            <span class="filter-label">EXAM NUMBER:</span>
            <input class="pixel-input" type="number" id="examNumber" aria-label="Exam number" min="1" step="1" value="1">
          </label>
          <button type="button" class="pixel-btn pixel-btn-outline" id="examCodeButton" onclick="showExamCode()" {{ $assignedSubject ? '' : 'disabled' }}>SHOW EXAM CODE</button>
          <div class="counter-box">QUESTIONS: <span id="examCount">0</span></div>
        </div>

        <div class="filter-row">
          <label class="question-set-field">
            <span class="filter-label">QUESTION TIMER (MINUTES PER QUESTION):</span>
            <input class="pixel-input" type="number" id="examTimeLimitMinutes" aria-label="Exam question timer in minutes" min="0" max="60" step="1" value="0">
          </label>
          <button type="button" class="pixel-btn pixel-btn-outline" onclick="saveAssessmentTimer('exam')" {{ $assignedSubject ? '' : 'disabled' }}>SAVE TIMER</button>
          <span id="examTimerStatus" role="status" aria-live="polite" style="font-size:12px;color:var(--text-muted);">Single-player only. Select a class to load its timer; 0 keeps the 30-second per-question timer.</span>
        </div>

        <div id="examQuestions">
          <div class="question-block" id="examQ1">
            <div class="q-number">ADD QUESTION</div>
            <textarea class="pixel-textarea" placeholder="Enter question here..."></textarea>
            <div class="choices-grid">
              <div class="choice-row"><span class="choice-label">A:</span><input class="pixel-input" style="margin:0;" placeholder="Choice A"></div>
              <div class="choice-row"><span class="choice-label">B:</span><input class="pixel-input" style="margin:0;" placeholder="Choice B"></div>
              <div class="choice-row"><span class="choice-label">C:</span><input class="pixel-input" style="margin:0;" placeholder="Choice C"></div>
              <div class="choice-row"><span class="choice-label">D:</span><input class="pixel-input" style="margin:0;" placeholder="Choice D"></div>
            </div>
            <div class="filter-row">
              <label class="question-set-field">
                <span class="filter-label">TOPIC:</span>
                <input class="pixel-input question-topic-input" maxlength="150" placeholder="e.g. Fractions">
              </label>
            </div>
            <div class="filter-row" style="gap:8px;">
              <span class="filter-label">ANSWER:</span>
              <select class="pixel-select" style="width:auto;margin:0;">
                <option>A</option><option>B</option><option>C</option><option>D</option>
              </select>
            </div>
          </div>
        </div>

        <div class="btn-row">
          <button type="button" class="pixel-btn" id="examQuestionAction" onclick="addQuestion('exam')" {{ $assignedSubject ? '' : 'disabled' }}>+ ADD QUESTION</button>
          <button type="button" class="pixel-btn pixel-btn-outline" id="examCancelEdit" onclick="cancelQuestionEdit('exam')" hidden>CANCEL EDIT</button>
          <button type="button" class="pixel-btn pixel-btn-outline" onclick="submitQuestions('exam')" {{ $assignedSubject ? '' : 'disabled' }}>▶ SUBMIT</button>
          <input type="file" id="examCsvFile" accept=".csv,text/csv" hidden onchange="uploadQuestionCsv('exam', this)">
          <button type="button" class="pixel-btn pixel-btn-outline" onclick="document.getElementById('examCsvFile').click()" {{ $assignedSubject ? '' : 'disabled' }}>UPLOAD CSV</button>
          <button type="button" class="pixel-btn pixel-btn-outline" onclick="downloadQuestionCsvTemplate()">CSV TEMPLATE</button>
          <span id="examItems" style="font-size:16px;color:var(--text-muted);letter-spacing:0.06em;">Items: add questions to the live preview</span>
          <span style="font-size:12px;color:var(--text-muted);">Topic tags are optional. CSV imports append; manual sets replace active items. Similar questions will require confirmation.</span>
        </div>

        <div class="question-preview" id="examPreview" aria-label="Exam question preview">
          <div class="question-preview-header">
            <div>
              <div class="question-preview-title">LIVE QUESTION PREVIEW</div>
              <p class="question-preview-hint">Click a question to edit it. Review answers before saving.</p>
            </div>
            <span class="question-preview-count" id="examPreviewCount">0 QUESTIONS</span>
          </div>
          <div class="question-preview-meta" id="examPreviewMeta"></div>
          <div class="question-preview-list" id="examPreviewList">
            <p class="question-preview-empty">Questions you add will appear here.</p>
          </div>
        </div>

      </div>
    </section>

    <!-- ===== QUIZ SECTION ===== -->
    <section id="section-quiz" class="section">
      <div class="panel">
        <div class="corner-bl"></div><div class="corner-br"></div>
        <div class="panel-title">⚡ QUIZ — ADD QUESTIONS</div>

        <div class="filter-row">
          <span class="filter-label">CLASSES:</span>
          <div class="question-class-picker" id="quizClassPicker" role="group" aria-label="Select classes for these questions">
            <div class="question-class-picker-toolbar">
              <div class="question-class-picker-actions">
                <button type="button" class="question-class-action" onclick="selectAllQuestionClasses('quiz')">SELECT ALL</button>
                <button type="button" class="question-class-action" onclick="clearQuestionClasses('quiz')">CLEAR</button>
              </div>
              <span class="question-class-selection" id="quizClassSelection" aria-live="polite">0 selected</span>
            </div>
            <div class="question-class-options">
              @forelse($classes as $c)
                <label class="question-class-option">
                  <input type="checkbox" class="question-class-checkbox" value="{{ $c->id }}" onchange="updateQuestionClassSelection('quiz')">
                  <span>{{ $c->name }}{{ $c->section && $c->section !== $c->name ? ' - '.$c->section : '' }}</span>
                </label>
              @empty
                <span class="question-class-selection">No classes assigned.</span>
              @endforelse
            </div>
          </div>
          <span class="filter-label">SUBJECT:</span>
          <select class="pixel-select" style="width:auto;margin:0;" id="quizSubject" {{ $assignedSubject ? '' : 'disabled' }}>
            @if($assignedSubject)
              <option value="{{ $assignedSubject }}">{{ ucfirst($assignedSubject) }}</option>
            @else
              <option value="">No subject assigned</option>
            @endif
          </select>
          <label class="question-set-field">
            <span class="filter-label">QUARTER:</span>
            <select class="pixel-select" id="quizQuarter" aria-label="Quiz quarter">
              <option value="1">Quarter 1</option>
              <option value="2">Quarter 2</option>
              <option value="3">Quarter 3</option>
              <option value="4">Quarter 4</option>
            </select>
          </label>
          <label class="question-set-field">
            <span class="filter-label">QUIZ NUMBER:</span>
            <input class="pixel-input" type="number" id="quizNumber" aria-label="Quiz number" min="1" step="1" value="1">
          </label>
          <div class="counter-box">QUESTIONS: <span id="quizCount">0</span></div>
        </div>

        <div class="filter-row">
          <label class="question-set-field">
            <span class="filter-label">QUESTION TIMER (MINUTES PER QUESTION):</span>
            <input class="pixel-input" type="number" id="quizTimeLimitMinutes" aria-label="Quiz question timer in minutes" min="0" max="60" step="1" value="0">
          </label>
          <button type="button" class="pixel-btn pixel-btn-outline" onclick="saveAssessmentTimer('quiz')" {{ $assignedSubject ? '' : 'disabled' }}>SAVE TIMER</button>
          <span id="quizTimerStatus" role="status" aria-live="polite" style="font-size:12px;color:var(--text-muted);">Single-player only. Select a class to load its timer; 0 keeps the 30-second per-question timer.</span>
        </div>

        <div id="quizQuestions">
          <div class="question-block" id="quizQ1">
            <div class="q-number">ADD QUESTION</div>
            <textarea class="pixel-textarea" placeholder="Enter question here..."></textarea>
            <div class="choices-grid">
              <div class="choice-row"><span class="choice-label">A:</span><input class="pixel-input" style="margin:0;" placeholder="Choice A"></div>
              <div class="choice-row"><span class="choice-label">B:</span><input class="pixel-input" style="margin:0;" placeholder="Choice B"></div>
              <div class="choice-row"><span class="choice-label">C:</span><input class="pixel-input" style="margin:0;" placeholder="Choice C"></div>
              <div class="choice-row"><span class="choice-label">D:</span><input class="pixel-input" style="margin:0;" placeholder="Choice D"></div>
            </div>
            <div class="filter-row">
              <label class="question-set-field">
                <span class="filter-label">TOPIC:</span>
                <input class="pixel-input question-topic-input" maxlength="150" placeholder="e.g. Fractions">
              </label>
            </div>
            <div class="filter-row" style="gap:8px;">
              <span class="filter-label">ANSWER:</span>
              <select class="pixel-select" style="width:auto;margin:0;">
                <option>A</option><option>B</option><option>C</option><option>D</option>
              </select>
            </div>
          </div>
        </div>

        <div class="btn-row">
          <button type="button" class="pixel-btn" id="quizQuestionAction" onclick="addQuestion('quiz')" {{ $assignedSubject ? '' : 'disabled' }}>+ ADD QUESTION</button>
          <button type="button" class="pixel-btn pixel-btn-outline" id="quizCancelEdit" onclick="cancelQuestionEdit('quiz')" hidden>CANCEL EDIT</button>
          <button type="button" class="pixel-btn pixel-btn-outline" onclick="submitQuestions('quiz')" {{ $assignedSubject ? '' : 'disabled' }}>▶ SUBMIT</button>
          <input type="file" id="quizCsvFile" accept=".csv,text/csv" hidden onchange="uploadQuestionCsv('quiz', this)">
          <button type="button" class="pixel-btn pixel-btn-outline" onclick="document.getElementById('quizCsvFile').click()" {{ $assignedSubject ? '' : 'disabled' }}>UPLOAD CSV</button>
          <button type="button" class="pixel-btn pixel-btn-outline" onclick="downloadQuestionCsvTemplate()">CSV TEMPLATE</button>
          <span id="quizItems" style="font-size:16px;color:var(--text-muted);letter-spacing:0.06em;">Items: add questions to the live preview</span>
          <span style="font-size:12px;color:var(--text-muted);">Topic tags are optional. CSV imports append; manual sets replace active items. Similar questions will require confirmation.</span>
        </div>

        <div class="question-preview" id="quizPreview" aria-label="Quiz question preview">
          <div class="question-preview-header">
            <div>
              <div class="question-preview-title">LIVE QUESTION PREVIEW</div>
              <p class="question-preview-hint">Click a question to edit it. Review answers before saving.</p>
            </div>
            <span class="question-preview-count" id="quizPreviewCount">0 QUESTIONS</span>
          </div>
          <div class="question-preview-meta" id="quizPreviewMeta"></div>
          <div class="question-preview-list" id="quizPreviewList">
            <p class="question-preview-empty">Questions you add will appear here.</p>
          </div>
        </div>

      </div>
    </section>

    <!-- ===== MANUAL GRADES SECTION ===== -->
    <section id="section-grades" class="section">
      <div class="panel">
        <div class="corner-bl"></div><div class="corner-br"></div>
        <div class="panel-title">💯 ADD STUDENT GRADE</div>
        <p style="font-family:'Outfit',sans-serif;color:var(--text-muted);font-size:14px;margin-bottom:18px;">
          Record a grade for a student in one of your classes. Grades are saved separately from quizzes and exams.
        </p>

        <div class="filter-row">
          <span class="filter-label">CLASS:</span>
          <select class="pixel-select" style="width:auto;margin:0;" id="manualGradeClass" onchange="loadManualGradeStudents()">
            <option value="">-- Select Class --</option>
            @foreach($classes as $c)
              <option value="{{ $c->id }}">{{ $c->name }}{{ $c->section ? ' - '.$c->section : '' }}</option>
            @endforeach
          </select>
          <span class="filter-label">STUDENT:</span>
          <select class="pixel-select" style="width:auto;margin:0;" id="manualGradeStudent" disabled>
            <option value="">-- Select a class first --</option>
          </select>
        </div>
        <div class="filter-row">
          <span class="filter-label">SUBJECT:</span>
          <select class="pixel-select" style="width:auto;margin:0;" id="manualGradeSubject" {{ $assignedSubject ? '' : 'disabled' }}>
            @if($assignedSubject)
              <option value="{{ $assignedSubject }}">{{ ucfirst($assignedSubject) }}</option>
            @else
              <option value="">No subject assigned</option>
            @endif
          </select>
          <span class="filter-label">QUARTER:</span>
          <select class="pixel-select" style="width:auto;margin:0;" id="manualGradeQuarter">
            <option value="1">1</option><option value="2">2</option><option value="3">3</option><option value="4">4</option>
          </select>
          <span class="filter-label">GRADE (%):</span>
          <input type="number" class="pixel-input" style="width:100px;margin:0;padding:5px;" id="manualGradeValue" min="0" max="100" step="1" placeholder="0-100">
          <button class="pixel-btn pixel-btn-outline" id="manualGradeSubmit" onclick="submitManualGrade()" {{ $assignedSubject ? '' : 'disabled' }}>▶ SAVE GRADE</button>
        </div>
        <div id="manualGradeStatus" aria-live="polite" style="margin-top:10px;font-size:14px;font-family:'Outfit',sans-serif;letter-spacing:0.06em;"></div>
      </div>
    </section>

    <!-- ===== SUBMISSIONS & ANALYTICS SECTION ===== -->
    <section id="section-submissions" class="section" data-teacher-subject="{{ $assignedSubject ?? '' }}">
      <div class="panel" id="teacher-report-panel">
        <div class="corner-bl"></div><div class="corner-br"></div>
        <div class="panel-title">📥 SUBMISSIONS &amp; LEADERBOARD</div>

        <div class="filter-row" style="margin-bottom:20px;">
          <span class="filter-label">CLASS:</span>
          <select class="pixel-select" style="width:auto;margin:0;" id="analyticsClass">
            <option value="">-- Select Class --</option>
                    @foreach($classes as $c)
            <option value="{{ $c->id }}">{{ $c->name }}{{ $c->section ? ' - '.$c->section : '' }}{{ $c->enrollment_code ? ' (Code: '.$c->enrollment_code.')' : '' }}</option>
          @endforeach
          </select>
          <label class="filter-label" for="submissionsTypeFilter">ASSESSMENT:</label>
          <select class="pixel-select" style="width:auto;margin:0;" id="submissionsTypeFilter">
            <option value="all">All types</option>
            <option value="quiz">Quiz</option>
            <option value="exam">Exam</option>
          </select>
          <button class="pixel-btn pixel-btn-outline" type="button" onclick="loadAnalytics()">LOAD DATA</button>
          <button class="pixel-btn pixel-btn-outline no-print" type="button" onclick="printTeacherReport()">PRINT REPORT</button>
        </div>
        <p id="submissionsSubjectFilter" style="margin:0 0 12px;color:var(--text-muted);font-size:13px;"></p>

        <!-- Submissions Table -->
        <div class="table-scroll" style="margin-bottom: 24px; max-height: 300px; overflow: auto; border: 2px solid var(--blue-mid);">
          <table class="pixel-table" id="submissionsTable" style="display:none;">
            <thead>
              <tr>
                <th>STUDENT</th>
                <th>TYPE</th>
                <th>SUBJECT</th>
                <th>QTR / NO.</th>
                <th>SCORE</th>
                <th>DATE</th>
              </tr>
            </thead>
            <tbody id="submissionsTableBody"></tbody>
          </table>
          <div id="submissionsLoading" style="color:var(--text-muted); font-size:18px; text-align:center; padding: 20px;">Select a class and load data</div>
        </div>
        <div class="student-pagination" id="submissionsPagination" hidden>
          <span id="submissionsPageSummary"></span>
          <div class="student-pagination-controls">
            <button type="button" class="pixel-btn" id="submissionsPrevious" onclick="changeSubmissionsPage(-1)">PREVIOUS</button>
            <span id="submissionsPageStatus"></span>
            <button type="button" class="pixel-btn" id="submissionsNext" onclick="changeSubmissionsPage(1)">NEXT</button>
          </div>
        </div>

        <!-- Pie Chart Container -->
        <div style="background:var(--blue-deep); border:2px solid var(--blue-mid); padding:24px; display:flex; align-items:center; justify-content:center; gap:48px; flex-wrap:wrap; min-height:300px;">
          <!-- Pie Chart -->
          <div style="position:relative; width:240px; height:240px; flex-shrink:0;">
            <canvas id="analyticsChart" style="display:none;"></canvas>
            <div id="analyticsLoading" style="color:var(--text-muted); font-size:18px; text-align:center; position:absolute; inset:0; display:flex; align-items:center; justify-content:center;">Select a class and load graph</div>
          </div>
          <!-- Stat Summary -->
          <div id="analyticsSummary" style="display:none;width:min(520px,100%);">
            <div style="font-family:'Cinzel',serif;font-size:14px;font-weight:700;color:var(--gold);letter-spacing:0.1em;margin-bottom:2px;">CLASS OVERVIEW</div>
            <div class="report-metric-grid">
              <div class="report-metric-card">
                <small>PASSED</small>
                <strong id="passedCount" style="color:#7ce2ac;">0</strong>
              </div>
              <div class="report-metric-card">
                <small>FAILED</small>
                <strong id="failedCount" style="color:#ffabb0;">0</strong>
              </div>
              <div class="report-metric-card">
                <small>PASS RATE</small>
                <strong id="passRate" style="color:var(--gold);">—</strong>
              </div>
              <div class="report-metric-card">
                <small>AVERAGE / RANGE</small>
                <strong id="averageRange">—</strong>
              </div>
            </div>
          </div>

          <div class="report-summary-banner">
            <div style="font-family:'Cinzel',serif;font-size:14px;font-weight:700;color:var(--gold);margin-bottom:8px;">REPORT SUMMARY</div>
            <p id="analyticsSummaryText" style="margin:0;color:#fff;font-size:13px;">No report data loaded.</p>
          </div>

          <div style="margin-top:24px;padding-top:20px;border-top:2px solid var(--blue-mid);">
            <h3 style="font-family:'Cinzel',serif;color:var(--gold);font-size:15px;margin-bottom:14px;">🏆 CLASS LEADERBOARD</h3>
            <p style="color:var(--text-muted);font-size:13px;margin-bottom:16px;">Ranked by average score for the selected subject. Multiplayer wins break score ties.</p>
            <div class="filter-row" style="margin-bottom:16px;">
              <label class="filter-label" for="leaderboardSubject">SUBJECT:</label>
              <select class="pixel-select" style="width:auto;margin:0;" id="leaderboardSubject" {{ $assignedSubject ? '' : 'disabled' }}>
                @if($assignedSubject)
                  <option value="{{ $assignedSubject }}">{{ ucfirst($assignedSubject) }}</option>
                @else
                  <option value="">No subject assigned</option>
                @endif
              </select>
              <button class="leaderboard-load-button" type="button" id="loadLeaderboardButton" onclick="loadLeaderboard()" {{ $assignedSubject ? '' : 'disabled' }}>
                <i class="fas fa-trophy" aria-hidden="true"></i> LOAD LEADERBOARD
              </button>
            </div>
            <div class="table-scroll" style="overflow:auto;">
              <table class="pixel-table" id="leaderboardTable" style="display:none;">
                <thead><tr><th>RANK</th><th>STUDENT</th><th>SCORE AVG.</th><th>MULTIPLAYER WINS</th></tr></thead>
                <tbody id="leaderboardTableBody"></tbody>
              </table>
            </div>
            <div id="leaderboardStatus" role="status" aria-live="polite" style="color:var(--text-muted);font-size:15px;text-align:center;padding:16px;">
              Select a class, subject, and load the leaderboard.
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===== NOTES SECTION ===== -->
    <section id="section-notes" class="section">
      <div class="panel">
        <div class="corner-bl"></div><div class="corner-br"></div>
        <div class="panel-title">📬 MESSAGE A STUDENT</div>

        <div class="filter-row" style="margin-bottom:10px;">
          <span class="filter-label" style="color:var(--text-muted);font-size:12px;text-transform:none;">Write a note to a student.</span>
        </div>

        <div class="filter-row">
          <label class="filter-label" for="noteSection">SECTION:</label>
          <select class="pixel-select" style="width:auto;margin:0;" id="noteSection" onchange="filterNoteStudents()">
            <option value="">All sections</option>
          </select>
          <label class="filter-label" for="noteStudent">STUDENT:</label>
          <select class="pixel-select" style="width:auto;margin:0;" id="noteStudent">
            <option value="">-- Loading Students --</option>
          </select>
        </div>
        <div class="filter-row" style="margin-top:0;">
          <label class="filter-label" for="noteStudentSearch">SEARCH STUDENT:</label>
          <input type="search" class="pixel-input" id="noteStudentSearch"
            style="width:min(100%, 320px);margin:0;"
            placeholder="Search student name..."
            aria-label="Search students for a teacher note"
            oninput="filterNoteStudents()">
        </div>
        <textarea class="pixel-textarea" id="noteText" placeholder="Enter your note here..."></textarea>
        <div class="btn-row">
          <button class="pixel-btn pixel-btn-outline" onclick="submitStudentNote()">▶ SEND NOTE</button>
          <button class="pixel-btn" onclick="issueQuizBeeCode()">▶ ISSUE QUIZBEE CODE</button>
          <span id="noteStatus" style="font-size:14px; font-family:'Outfit', sans-serif; letter-spacing:0.06em;"></span>
        </div>
        <div id="quizBeeCodeStatus" aria-live="polite" style="margin-top:12px;font-size:16px;color:var(--gold);"></div>
      </div>
    </section>

  </main>
</div><!-- .wrapper -->
</div><!-- .shell -->

<dialog class="manual-dialog" id="systemManual" aria-labelledby="teacherManualTitle" aria-describedby="teacherManualDescription">
  <h2 id="teacherManualTitle">TEACHER SYSTEM MANUAL</h2>
  <p id="teacherManualDescription">Use the sidebar to manage your classes, learning materials, grades, and student communication.</p>
  <ul>
    <li><strong>Classes:</strong> View your assigned classes and their students.</li>
    <li><strong>My Questions:</strong> Review questions submitted for your classes.</li>
    <li><strong>QuizBee, Exam, and Quiz:</strong> Create or manage question sets for each assessment type. Use the controls in each section to select classes and add or import questions.</li>
    <li><strong>Grades:</strong> Review student scores and grade information for your classes.</li>
    <li><strong>Submissions &amp; Leaderboard:</strong> Review student submissions and view the class leaderboard.</li>
    <li><strong>Notes:</strong> Send notes to your students.</li>
    <li><strong>Logout:</strong> Sign out of the teacher account when you are finished.</li>
  </ul>
  <button type="button" class="manual-dialog-close" onclick="document.getElementById('systemManual').close()">CLOSE</button>
</dialog>

<!-- ===== MODAL: STUDENT SCORES ===== -->
<div class="modal-overlay" id="modalStudentScore">
  <div class="modal-box">
    <div class="mc tl"></div><div class="mc tr"></div>
    <div class="mc bl"></div><div class="mc br"></div>
    <div class="modal-title">📊 SCORES — <span id="scoreModalTitle"></span></div>
    <div id="scoreModalBody" style="min-height:80px;"></div>
    <div class="btn-row" style="margin-top:18px;">
      <button class="pixel-btn pixel-btn-red" onclick="closeModal('modalStudentScore')">✕ CLOSE</button>
    </div>
  </div>
</div>

<!-- ===== MODAL: EXAM ACCESS CODES ===== -->
<div class="modal-overlay" id="modalExamCode">
  <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="examCodeModalTitle">
    <div class="mc tl"></div><div class="mc tr"></div>
    <div class="mc bl"></div><div class="mc br"></div>
    <div class="modal-title" id="examCodeModalTitle">🔐 EXAM ACCESS CODES</div>
    <p style="color:var(--text-muted);margin:12px 0;">Share the code only with students who should take this exam.</p>
    <div id="examCodeModalBody" aria-live="polite" style="min-height:60px;"></div>
    <div class="btn-row" style="margin-top:18px;">
      <button class="pixel-btn pixel-btn-red" onclick="closeModal('modalExamCode')">✕ CLOSE</button>
    </div>
  </div>
</div>

@include('components.app-dialog')

<!-- CSRF Token for Backend Data fetch via fetch() -->
<meta name="csrf-token" content="{{ csrf_token() }}">

<!-- ===== BACKGROUND CANVAS (same as index) ===== -->
<script>
/* ══════════════ UI LOGIC ══════════════ */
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
  document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('section-' + id).classList.add('active');
  btn.classList.add('active');
  if (id === 'notes' && document.getElementById('noteStudent').options.length <= 1) {
    loadNoteStudents();
  }
}

function filterSubmittedQuestions() {
  const typeFilter = document.getElementById('reviewQuestionType').value;
  const sectionFilter = document.getElementById('reviewQuestionSection').value;
  const quarterFilter = document.getElementById('reviewQuestionQuarter').value;
  const statusFilter = document.getElementById('reviewQuestionStatus').value;
  const topicFilter = document.getElementById('reviewQuestionTopic').value.trim().toLowerCase();
  const numberFilter = document.getElementById('reviewQuestionNumber');
  const cards = [...document.querySelectorAll('.question-set-card')];
  document.querySelectorAll('[data-section-answer-overview], [data-section-answer-empty]').forEach(stats => {
    const section = stats.dataset.sectionAnswerOverview || stats.dataset.sectionAnswerEmpty || '';
    stats.hidden = sectionFilter !== 'all' && section.trim().toLowerCase() !== sectionFilter.trim().toLowerCase();
  });
  const numberOptions = [...new Set(cards
    .filter(card => ['quiz', 'exam'].includes(card.dataset.questionType)
      && (typeFilter === 'all' || card.dataset.questionType === typeFilter))
    .map(card => card.dataset.sequenceNumber))]
    .sort((a, b) => Number(a) - Number(b));
  const selectedNumber = numberFilter.value;
  numberFilter.replaceChildren(new Option('All Numbers', 'all'));
  numberOptions.forEach(number => numberFilter.add(new Option(number, number)));
  numberFilter.disabled = typeFilter === 'quizbee' || numberOptions.length === 0;
  if (numberOptions.includes(selectedNumber)) {
    numberFilter.value = selectedNumber;
  }
  const activeNumberFilter = numberFilter.value;
  let visibleCount = 0;

  cards.forEach(card => {
    const matchesType = typeFilter === 'all' || card.dataset.questionType === typeFilter;
    const matchesSection = sectionFilter === 'all'
      || (card.dataset.section || '').trim().toLowerCase() === sectionFilter.trim().toLowerCase();
    const matchesQuarter = quarterFilter === 'all' || card.dataset.quarter === quarterFilter;
    const matchesStatus = statusFilter === 'all'
      || (statusFilter === 'archived' ? card.dataset.archived === '1' : card.dataset.archived === '0');
    const matchesTopic = !topicFilter || (card.dataset.topic || '').includes(topicFilter);
    const matchesNumber = activeNumberFilter === 'all'
      || (typeFilter === 'quizbee' && card.dataset.questionType === 'quizbee')
      || (card.dataset.questionType !== 'quizbee' && card.dataset.sequenceNumber === activeNumberFilter);
    const matches = matchesType && matchesSection && matchesQuarter && matchesNumber
      && matchesStatus && matchesTopic;
    const wrapper = card.closest('.question-set-wrapper');
    if (wrapper) wrapper.hidden = !matches;
    if (matches) visibleCount++;
  });

  closeSubmittedQuestionSet();
  const noMatchMessage = document.getElementById('submittedQuestionsNoMatch');
  if (noMatchMessage) noMatchMessage.hidden = visibleCount > 0 || cards.length === 0;
}

filterSubmittedQuestions();

function openSubmittedQuestionSet(setIndex, card) {
  closeSubmittedQuestionSet();
  const details = document.getElementById(`submittedQuestionDetails-${setIndex}`);
  if (!details) return;
  details.hidden = false;
  card.setAttribute('aria-expanded', 'true');
  details.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function closeSubmittedQuestionSet() {
  document.querySelectorAll('.question-review-details').forEach(details => {
    details.hidden = true;
  });
  document.querySelectorAll('.question-set-card[aria-expanded="true"]').forEach(card => {
    card.setAttribute('aria-expanded', 'false');
  });
}

async function saveQuestionTags(button, questionId) {
  const card = button.closest('.question-review-card');
  if (!card) return;
  const topic = card.querySelector('.question-tag-topic').value.trim();
  const status = card.querySelector('.question-tag-status');
  button.disabled = true;
  status.textContent = 'Saving tags...';
  status.style.color = 'var(--gold)';

  try {
    const response = await fetch('/backend/update_question_tags.php', {
      method: 'POST',
      headers: fetchConfig.headers,
      body: JSON.stringify({
        question_id: questionId,
        topic: topic || null
      })
    });
    const result = await response.json();
    if (!response.ok || !result.success) {
      throw new Error(result.message || 'Could not save curriculum tags.');
    }

    const meta = card.querySelector('.question-review-meta');
    const updateTag = (selector, label, value, dataAttribute) => {
      let tag = meta.querySelector(selector);
      if (!value) {
        tag?.remove();
        return;
      }
      if (!tag) {
        tag = document.createElement('span');
        tag.className = 'question-review-tag';
        tag.setAttribute(dataAttribute, '');
        meta.appendChild(tag);
      }
      tag.textContent = `${label}: ${value}`;
    };
    updateTag('[data-question-topic]', 'TOPIC', topic, 'data-question-topic');

    const details = card.closest('.question-review-details');
    const setCard = [...document.querySelectorAll('.question-set-card')]
      .find(item => item.getAttribute('aria-controls') === details?.id);
    if (setCard && details) {
      setCard.dataset.topic = [...details.querySelectorAll('.question-tag-topic')]
        .map(input => input.value.trim().toLowerCase()).filter(Boolean).join(' ');
    }
    status.textContent = 'Topic tag saved.';
    status.style.color = 'var(--green)';
    filterSubmittedQuestions();
  } catch (error) {
    status.textContent = error.message || 'Could not save curriculum tags.';
    status.style.color = 'var(--red)';
    console.error('saveQuestionTags error:', error);
  } finally {
    button.disabled = false;
  }
}

function editSubmittedQuestion(button) {
  const card = button.closest('.question-review-card');
  if (!card) return;
  const form = card.querySelector('.question-edit-form');
  const display = card.querySelector('.question-review-display');
  if (!form || !display) return;
  form.reset();
  form.querySelector('.question-edit-status').textContent = '';
  display.hidden = true;
  form.hidden = false;
  button.hidden = true;
  form.querySelector('[name="question"]').focus();
}

function cancelSubmittedQuestionEdit(button) {
  const form = button.closest('.question-edit-form');
  const card = form?.closest('.question-review-card');
  if (!form || !card) return;
  form.reset();
  form.querySelector('.question-edit-status').textContent = '';
  form.hidden = true;
  card.querySelector('.question-review-display').hidden = false;
  card.querySelector('.question-review-edit').hidden = false;
}

async function saveSubmittedQuestion(event, form, questionId) {
  event.preventDefault();
  const card = form.closest('.question-review-card');
  const status = form.querySelector('.question-edit-status');
  const saveButton = form.querySelector('[type="submit"]');
  if (!card || !status || !saveButton) return;

  const payload = Object.fromEntries(new FormData(form).entries());
  payload.question_id = questionId;
  status.textContent = 'Saving question...';
  status.style.color = 'var(--gold)';
  saveButton.disabled = true;

  try {
    const response = await fetch('/backend/update_submitted_question.php', {
      method: 'POST',
      headers: fetchConfig.headers,
      body: JSON.stringify(payload)
    });
    const result = await response.json();
    if (!response.ok || !result.success) {
      throw new Error(result.message || 'Could not save the question.');
    }

    const answer = String(payload.answer).toUpperCase();
    card.querySelector('.question-review-prompt').textContent = payload.question;
    const choices = card.querySelector('.question-review-choices');
    choices.replaceChildren();
    ['A', 'B', 'C', 'D'].forEach(letter => {
      const choice = document.createElement('div');
      choice.className = 'question-review-choice';
      if (answer === letter) choice.classList.add('is-answer');
      const label = document.createElement('strong');
      label.textContent = `${letter}.`;
      choice.append(label, document.createTextNode(` ${payload[`choice_${letter.toLowerCase()}`]}`));
      if (answer === letter) {
        const correct = document.createElement('strong');
        correct.textContent = ' ✓ Correct answer';
        choice.appendChild(correct);
      }
      choices.appendChild(choice);
    });

    form.querySelector('[name="question"]').defaultValue = payload.question;
    ['choice_a', 'choice_b', 'choice_c', 'choice_d'].forEach(name => {
      form.querySelector(`[name="${name}"]`).defaultValue = payload[name];
    });
    [...form.querySelector('[name="answer"]').options].forEach(option => {
      option.defaultSelected = option.value === answer;
    });

    form.hidden = true;
    card.querySelector('.question-review-display').hidden = false;
    const editButton = card.querySelector('.question-review-edit');
    editButton.hidden = false;
    editButton.textContent = 'QUESTION SAVED';
    status.textContent = 'Question saved.';
    status.style.color = 'var(--green)';
    window.setTimeout(() => {
      if (editButton.isConnected) editButton.textContent = 'EDIT QUESTION';
    }, 2000);
  } catch (error) {
    status.textContent = error.message || 'Could not save the question.';
    status.style.color = 'var(--red)';
    console.error('saveSubmittedQuestion error:', error);
  } finally {
    saveButton.disabled = false;
  }
}

async function updateSubmittedQuestionArchive(button, questionId, archived) {
  const card = button.closest('.question-review-card');
  const questionText = card ? card.querySelector('.question-review-prompt')?.textContent.trim() : '';
  const action = archived ? 'archive' : 'restore';
  if (!await showAppDialog(`${archived ? 'Archive' : 'Restore'} this question${questionText ? `: "${questionText}"` : ''}? ${archived ? 'It will stop appearing in student question pools; its history will be kept.' : 'It will become available to students again.'}`, {
    title: `${archived ? 'ARCHIVE' : 'RESTORE'} QUESTION`,
    confirm: true,
    confirmLabel: archived ? 'ARCHIVE' : 'RESTORE',
    danger: archived
  })) return;

  button.disabled = true;
  try {
    const response = await fetch(`/backend/${action}_question.php`, {
      method: 'POST',
      headers: fetchConfig.headers,
      body: JSON.stringify({ question_id: questionId })
    });
    const result = await response.json();
    if (!response.ok || !result.success) {
      throw new Error(result.message || `Could not ${action} the question.`);
    }

    await showAppDialog(`Question ${archived ? 'archived' : 'restored'} successfully.`, {
      title: 'QUESTION UPDATED'
    });
    window.location.reload();
  } catch (error) {
    await showAppDialog(error.message || `Could not ${action} the question. Please try again.`, {
      title: `QUESTION ${archived ? 'ARCHIVE' : 'RESTORE'} FAILED`
    });
    console.error('updateSubmittedQuestionArchive error:', error);
    button.disabled = false;
  }
}

function archiveSubmittedQuestion(button, questionId) {
  return updateSubmittedQuestionArchive(button, questionId, true);
}

function restoreSubmittedQuestion(button, questionId) {
  return updateSubmittedQuestionArchive(button, questionId, false);
}

async function updateSubmittedQuestionSetArchive(event, button, archived) {
  event.stopPropagation();
  const setCard = button.closest('.question-set-wrapper')?.querySelector('.question-set-card');
  if (!setCard) return;

  const typeLabel = setCard.querySelector('.question-set-type')?.textContent.trim() || 'question';
  const setNumber = setCard.dataset.sequenceNumber;
  const action = archived ? 'archive' : 'restore';
  if (!await showAppDialog(`${archived ? 'Archive' : 'Restore'} this ${typeLabel} set${setNumber ? ` #${setNumber}` : ''} and all of its questions? ${archived ? 'Student access will stop, but question history will be kept.' : 'The questions will become available to students again.'}`, {
    title: `${archived ? 'ARCHIVE' : 'RESTORE'} QUESTION SET`,
    confirm: true,
    confirmLabel: archived ? 'ARCHIVE' : 'RESTORE',
    danger: archived
  })) return;

  button.disabled = true;
  try {
    const response = await fetch(`/backend/${action}_question_set.php`, {
      method: 'POST',
      headers: fetchConfig.headers,
      body: JSON.stringify({
        class_id: Number(setCard.dataset.classId),
        subject: setCard.dataset.subject,
        type: setCard.dataset.questionType,
        quarter: Number(setCard.dataset.quarter),
        sequence_number: Number(setCard.dataset.sequenceNumber)
      })
    });
    const result = await response.json();
    if (!response.ok || !result.success) {
      throw new Error(result.message || `Could not ${action} the question set.`);
    }

    await showAppDialog(`Question set ${archived ? 'archived' : 'restored'} successfully.`, {
      title: 'QUESTION SET UPDATED'
    });
    window.location.reload();
  } catch (error) {
    await showAppDialog(error.message || `Could not ${action} the question set. Please try again.`, {
      title: `QUESTION SET ${archived ? 'ARCHIVE' : 'RESTORE'} FAILED`
    });
    console.error('updateSubmittedQuestionSetArchive error:', error);
    button.disabled = false;
  }
}

function archiveSubmittedQuestionSet(event, button) {
  return updateSubmittedQuestionSetArchive(event, button, true);
}

function restoreSubmittedQuestionSet(event, button) {
  return updateSubmittedQuestionSetArchive(event, button, false);
}

function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

document.querySelectorAll('.modal-overlay').forEach(overlay => {
  overlay.addEventListener('click', e => { if (e.target === overlay) overlay.classList.remove('open'); });
});

let currentClassId = null;
let teacherStudents = [];
let teacherStudentPage = 1;
let teacherScoreSortDirection = null;
const teacherStudentPageSize = 10;

const fetchConfig = {
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        'Content-Type': 'application/json',
        'Accept': 'application/json'
    }
};

// Event delegation for class-grid actions (replaces inline Blade onclick handlers)
document.getElementById('classGrid').addEventListener('click', function(e) {
  const target = e.target.closest('[data-action]');
  if (!target) return;
  const action    = target.dataset.action;
  const classId   = target.dataset.classId;
  const className = target.dataset.className;
  if (action === 'show-students') showClassStudents(classId, className, target.dataset.section);
  if (action === 'delete-class')  deleteClass(classId, className);
});

async function loadManualGradeStudents() {
  const classId = document.getElementById('manualGradeClass').value;
  const studentSelect = document.getElementById('manualGradeStudent');
  const status = document.getElementById('manualGradeStatus');
  studentSelect.disabled = true;
  studentSelect.innerHTML = '<option value="">-- Loading students --</option>';
  status.textContent = '';

  if (!classId) {
    studentSelect.innerHTML = '<option value="">-- Select a class first --</option>';
    return;
  }

  try {
    const response = await fetch(`/backend/get_class_students.php?class_id=${encodeURIComponent(classId)}`);
    const data = await response.json();
    if (!response.ok || !data.success) {
      throw new Error(data.message || 'Could not load class students.');
    }

    studentSelect.innerHTML = '<option value="">-- Select Student --</option>';
    data.students.forEach(student => {
      const option = document.createElement('option');
      option.value = student.id;
      option.textContent = student.name;
      studentSelect.appendChild(option);
    });
    studentSelect.disabled = data.students.length === 0;
    if (data.students.length === 0) {
      studentSelect.innerHTML = '<option value="">-- No students in this class --</option>';
    }
  } catch (error) {
    studentSelect.innerHTML = '<option value="">-- Could not load students --</option>';
    status.textContent = `✕ ${error.message}`;
    status.style.color = 'var(--red)';
    console.error('Loading students for grade entry failed:', error);
  }
}

async function submitManualGrade() {
  const status = document.getElementById('manualGradeStatus');
  const button = document.getElementById('manualGradeSubmit');
  const gradeValue = document.getElementById('manualGradeValue').value;
  const payload = {
    class_id: document.getElementById('manualGradeClass').value,
    student_id: document.getElementById('manualGradeStudent').value,
    subject: document.getElementById('manualGradeSubject').value,
    quarter: document.getElementById('manualGradeQuarter').value,
    grade: gradeValue,
  };

  if (!payload.class_id || !payload.student_id) {
    status.textContent = '⚠ Select a class and student.';
    status.style.color = 'var(--red)';
    return;
  }
  if (gradeValue === '' || Number(gradeValue) < 0 || Number(gradeValue) > 100) {
    status.textContent = '⚠ Enter a grade from 0 to 100.';
    status.style.color = 'var(--red)';
    return;
  }

  button.disabled = true;
  status.textContent = '⏳ SAVING GRADE...';
  status.style.color = 'var(--gold)';
  try {
    const response = await fetch('/backend/save_manual_grade.php', {
      method: 'POST',
      headers: fetchConfig.headers,
      body: JSON.stringify(payload),
    });
    const data = await response.json();
    if (!response.ok || !data.success) {
      throw new Error(data.message || 'Could not save grade.');
    }

    status.textContent = `✔ ${data.message}`;
    status.style.color = ['missing_parent_email', 'failed'].includes(data.notification_status)
      ? 'var(--orange)'
      : 'var(--green)';
    document.getElementById('manualGradeValue').value = '';
  } catch (error) {
    status.textContent = `✕ ${error.message}`;
    status.style.color = 'var(--red)';
    console.error('Saving manual grade failed:', error);
  } finally {
    button.disabled = false;
  }
}

async function loadNoteStudents() {
  const select = document.getElementById('noteStudent');
  select.innerHTML = '<option value="">-- Loading --</option>';
  try {
    const res = await fetch('/backend/get_students.php');
    const data = await res.json();
    if (data.success) {
      allNoteStudents = data.students;
      const sections = [...new Set(allNoteStudents.map(student => student.section).filter(Boolean))]
        .sort((a, b) => a.localeCompare(b));
      const sectionSelect = document.getElementById('noteSection');
      sectionSelect.replaceChildren(new Option('All sections', ''));
      sections.forEach(section => sectionSelect.add(new Option(section, section)));
      filterNoteStudents();
    } else {
      select.innerHTML = `<option value="">Error: ${data.message}</option>`;
    }
  } catch(err) {
    select.innerHTML = '<option value="">Network error.</option>';
  }
}

function filterNoteStudents() {
  const section = document.getElementById('noteSection').value;
  const search = document.getElementById('noteStudentSearch').value.trim().toLowerCase();
  const select = document.getElementById('noteStudent');
  const students = allNoteStudents.filter(student => {
    const matchesSection = !section || student.section === section;
    const matchesSearch = !search || student.name.toLowerCase().includes(search);
    return matchesSection && matchesSearch;
  });
  select.replaceChildren(new Option(
    students.length ? '-- Select Student --' : '-- No matching students --',
    ''
  ));
  students.forEach(student => select.add(new Option(student.name, student.id)));
}

async function submitStudentNote() {
  const studentId = document.getElementById('noteStudent').value;
  const note = document.getElementById('noteText').value;
  const statusEl = document.getElementById('noteStatus');
  
  if (!studentId) {
    statusEl.textContent = '⚠ Please select a student.';
    statusEl.style.color = 'var(--red)';
    return;
  }
  if (!note.trim()) {
    statusEl.textContent = '⚠ Note cannot be empty.';
    statusEl.style.color = 'var(--red)';
    return;
  }

  statusEl.textContent = '⏳ SENDING...';
  statusEl.style.color = 'var(--gold)';

  try {
    const res = await fetch('/backend/save_student_note.php', {
      method: 'POST',
      headers: fetchConfig.headers,
      body: JSON.stringify({ student_id: studentId, note: note })
    });
    const data = await res.json();
    if (data.success) {
      statusEl.textContent = `✔ ${data.message}`;
      statusEl.style.color = 'var(--green)';
      document.getElementById('noteText').value = '';
      setTimeout(() => statusEl.textContent = '', 3000);
    } else {
      statusEl.textContent = `✕ Error: ${data.message}`;
      statusEl.style.color = 'var(--red)';
    }
  } catch(err) {
    statusEl.textContent = '✕ Network error.';
    statusEl.style.color = 'var(--red)';
  }
}

async function issueQuizBeeCode() {
  const studentId = document.getElementById('noteStudent').value;
  const statusEl = document.getElementById('quizBeeCodeStatus');

  if (!studentId) {
    statusEl.textContent = '⚠ Please select a student.';
    statusEl.style.color = 'var(--red)';
    return;
  }

  statusEl.textContent = '⏳ GENERATING CODE...';
  statusEl.style.color = 'var(--gold)';

  try {
    const response = await fetch('/backend/issue_quizbee_code.php', {
      method: 'POST',
      headers: fetchConfig.headers,
      body: JSON.stringify({ student_id: studentId })
    });
    const data = await response.json();

    if (!response.ok || !data.success) {
      statusEl.textContent = `✕ Error: ${data.message || 'Could not issue code.'}`;
      statusEl.style.color = 'var(--red)';
      return;
    }

    const expiry = new Date(data.expires_at).toLocaleString();
    statusEl.textContent = `✔ Code ${data.code} — valid until ${expiry}. Recorded in the student's notes.`;
    statusEl.style.color = 'var(--green)';
  } catch (error) {
    console.error('QuizBee code issuance failed:', error);
    statusEl.textContent = '✕ Network error while issuing code.';
    statusEl.style.color = 'var(--red)';
  }
}

async function showClassStudents(classId, className, section) {
  currentClassId = classId;
  document.getElementById('classStudentSearch').value = '';
  const sectionLabel = section ? ` · ${section.toUpperCase()}` : '';
  document.getElementById('studentListTitle').textContent = `👥 ${className.toUpperCase()}${sectionLabel} – STUDENTS`;
  document.getElementById('studentListPanel').style.display = 'block';
  document.getElementById('studentListPanel').scrollIntoView({ behavior:'smooth' });
  const subject = document.getElementById('filterSubject').value || 'all';
  const type    = document.getElementById('filterType').value    || 'all';
  const quarter = document.getElementById('filterQuarter').value || 'all';
  await fetchAndRenderStudents(classId, subject, type, quarter);
}

async function fetchAndRenderStudents(classId, subject, type = 'all', quarter = 'all') {
  const tbody = document.getElementById('studentTableBody');
  teacherScoreSortDirection = null;
  document.getElementById('teacherScoreSortHeader').setAttribute('aria-sort', 'none');
  document.getElementById('teacherScoreSortIndicator').textContent = '↕';
  document.getElementById('teacherStudentPagination').hidden = true;
  document.getElementById('parentAlertStatus').textContent = '';
  tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:var(--gold);padding:16px;font-family:\'Outfit\',sans-serif;font-size:13px;font-weight:600;letter-spacing:0.08em;">⏳ LOADING...</td></tr>';
  try {
    const url = `/backend/get_class_students.php?class_id=${classId}&subject=${encodeURIComponent(subject)}&type=${encodeURIComponent(type)}&quarter=${encodeURIComponent(quarter)}`;
    const res  = await fetch(url);
    const data = await res.json();
    if (!data.success) {
      tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;color:var(--red);font-size:14px;">${data.message}</td></tr>`;
      return;
    }
    teacherStudents = data.students;
    teacherStudentPage = 1;
    renderTeacherStudentPage();
  } catch (err) {
    teacherStudents = [];
    document.getElementById('teacherStudentPagination').hidden = true;
    tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:var(--red);font-size:14px;">NETWORK ERROR. CHECK CONSOLE.</td></tr>';
    console.error('fetchAndRenderStudents error:', err);
  }
}

function renderTeacherStudentPage() {
  const tbody = document.getElementById('studentTableBody');
  const pagination = document.getElementById('teacherStudentPagination');
  const search = document.getElementById('classStudentSearch').value.trim().toLowerCase();
  const filteredStudents = teacherStudents.filter(student => student.name.toLowerCase().includes(search));
  if (filteredStudents.length === 0) {
    pagination.hidden = true;
    tbody.innerHTML = `<tr><td colspan="8" style="text-align:center;color:var(--text-muted);font-size:14px;">${teacherStudents.length ? 'NO STUDENTS MATCH YOUR SEARCH' : 'NO STUDENTS IN THIS SECTION YET'}</td></tr>`;
    return;
  }

  const pageCount = Math.ceil(filteredStudents.length / teacherStudentPageSize);
  teacherStudentPage = Math.min(teacherStudentPage, pageCount);
  const pageStart = (teacherStudentPage - 1) * teacherStudentPageSize;
  const pageStudents = filteredStudents.slice(pageStart, pageStart + teacherStudentPageSize);
  tbody.innerHTML = pageStudents.map((s, i) => {
      const pct       = s.score;
      const badgeCls  = pct >= 86 ? 'badge-green' : pct >= 75 ? 'badge-yellow' : 'badge-red';
      const scoreDisp = s.total > 0 ? `${s.correct}/${s.total} (${pct}%)` : 'No data';
      const subjDisp  = s.subject && s.subject !== '—' ? s.subject.charAt(0).toUpperCase() + s.subject.slice(1) : '—';
      const typeDisp  = s.type    && s.type    !== '—' ? s.type.charAt(0).toUpperCase()    + s.type.slice(1)    : '—';
      const typeColor  = s.type === 'quiz' ? 'badge-blue' : s.type === 'exam' || s.type === 'grade' ? 'badge-gold' : '';
    const safeName = escapeAttribute(s.name);
      const assignedSubject = document.getElementById('section-submissions').dataset.teacherSubject.trim().toLowerCase();
      const bestSubjects = (assignedSubject ? [assignedSubject] : []).map(subject => {
        const best = s.best_subjects?.[subject];
        const label = subject === 'english' ? 'ENG' : subject === 'science' ? 'SCI' : 'MATH';
        return `<span class="subject-best-chip ${best !== null && best !== undefined ? 'is-earned' : ''}">${label} ${best !== null && best !== undefined ? `${best}%` : '—'}</span>`;
      }).join('');
      return `
        <tr id="student-row-${s.id}" data-student-name="${safeName}">
          <td>${pageStart + i + 1}</td>
          <td>${s.name}</td>
          <td>${typeColor ? `<span class="badge ${typeColor}">${typeDisp}</span>` : typeDisp}</td>
          <td><span class="badge badge-blue">${subjDisp}</span></td>
          <td>${s.quarter}</td>
          <td><span class="badge ${badgeCls}">${scoreDisp}</span></td>
          <td><div class="subject-best-list">${bestSubjects}</div></td>
          <td>
            <div class="student-action-buttons">
            <button class="pixel-btn student-action-btn"
              onclick="viewStudentScore(${s.id}, this.closest('tr').dataset.studentName)">VIEW SCORES</button>
            ${s.total > 0 && s.score < 75
              ? `<button class="pixel-btn student-action-btn student-email-btn" ${s.has_parent_email ? '' : 'disabled title="Add a parent/guardian email to this student account first"'} onclick="emailParentLowGrade(${s.id}, this)">EMAIL PARENT</button>`
              : ''}
            </div>
          </td>
        </tr>`;
  }).join('');

  pagination.hidden = pageCount <= 1;
  document.getElementById('teacherStudentPageInfo').textContent =
    `Showing ${pageStart + 1}–${pageStart + pageStudents.length} of ${filteredStudents.length} students`;
  document.getElementById('teacherStudentPageNumber').textContent = `Page ${teacherStudentPage} of ${pageCount}`;
  document.getElementById('teacherStudentPrev').disabled = teacherStudentPage === 1;
  document.getElementById('teacherStudentNext').disabled = teacherStudentPage === pageCount;
}

function escapeAttribute(value) {
  return String(value).replace(/[&<>"']/g, character => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;',
  })[character]);
}

function sortTeacherStudents() {
  teacherScoreSortDirection = teacherScoreSortDirection === 'asc' ? 'desc' : 'asc';
  const direction = teacherScoreSortDirection === 'asc' ? 1 : -1;
  teacherStudents.sort((a, b) => {
    const scoreDifference = Number(a.score) - Number(b.score);
    return scoreDifference === 0
      ? a.name.localeCompare(b.name) * direction
      : scoreDifference * direction;
  });
  teacherStudentPage = 1;
  document.getElementById('teacherScoreSortHeader').setAttribute(
    'aria-sort',
    teacherScoreSortDirection === 'asc' ? 'ascending' : 'descending'
  );
  document.getElementById('teacherScoreSortIndicator').textContent =
    teacherScoreSortDirection === 'asc' ? '↑' : '↓';
  renderTeacherStudentPage();
}

function changeTeacherStudentPage(direction) {
  teacherStudentPage += direction;
  renderTeacherStudentPage();
}

document.getElementById('classStudentSearch').addEventListener('input', () => {
  teacherStudentPage = 1;
  renderTeacherStudentPage();
});

document.getElementById('filterSubject').addEventListener('change', function() {
  if (currentClassId) fetchAndRenderStudents(currentClassId, this.value || 'all', document.getElementById('filterType').value || 'all', document.getElementById('filterQuarter').value || 'all');
});
document.getElementById('filterType').addEventListener('change', function() {
  if (currentClassId) fetchAndRenderStudents(currentClassId, document.getElementById('filterSubject').value || 'all', this.value || 'all', document.getElementById('filterQuarter').value || 'all');
});
document.getElementById('filterQuarter').addEventListener('change', function() {
  if (currentClassId) fetchAndRenderStudents(currentClassId, document.getElementById('filterSubject').value || 'all', document.getElementById('filterType').value || 'all', this.value || 'all');
});

async function emailParentLowGrade(studentId, button) {
  const status = document.getElementById('parentAlertStatus');
  button.disabled = true;
  status.textContent = 'Sending failing-score notification...';
  status.style.color = 'var(--gold)';

  try {
    const response = await fetch('/backend/email_parent_low_grade.php', {
      method: 'POST',
      headers: fetchConfig.headers,
      body: JSON.stringify({
        class_id: currentClassId,
        student_id: studentId,
        subject: document.getElementById('filterSubject').value || 'all',
        type: document.getElementById('filterType').value || 'all',
        quarter: document.getElementById('filterQuarter').value || 'all',
      }),
    });
    const result = await response.json();
    if (!response.ok || !result.success) {
      throw new Error(result.message || 'Could not send the parent email.');
    }
    status.textContent = result.message;
    status.style.color = 'var(--green)';
  } catch (error) {
    status.textContent = error.message || 'Network error while sending parent email.';
    status.style.color = 'var(--red)';
    button.disabled = false;
  }
}

function closeStudentList() {
  document.getElementById('studentListPanel').style.display = 'none';
  currentClassId = null;
}

function filterClassGrid(val) {
  document.querySelectorAll('.class-card').forEach(card => {
    if (card.hasAttribute('data-section')) {
      const sec = card.getAttribute('data-section');
      if (val === 'all' || sec === val) {
        card.style.display = 'flex';
      } else {
        card.style.display = 'none';
      }
    }
  });
}

async function viewStudentScore(studentId, studentName) {
  document.getElementById('scoreModalTitle').textContent = studentName.toUpperCase();
  document.getElementById('scoreModalBody').innerHTML =
    '<p style="color:var(--text-muted);font-size:16px;text-align:center;padding:20px 0;">⏳ LOADING SCORES...</p>';
  openModal('modalStudentScore');
  try {
    const res  = await fetch('/backend/get_student_scores.php?student_id=' + studentId);
    const data = await res.json();
    if (!data.success) {
      document.getElementById('scoreModalBody').innerHTML =
        `<p style="color:var(--red);font-size:14px;text-align:center;">${data.message}</p>`;
      return;
    }
    const subjects  = ['english','math','science'];
    const typeLabel = { exam: '📜 EXAM', quiz: '⚡ QUIZ' };
    let html = '';
    subjects.forEach(sub => {
      const rows = data.scores.filter(s => s.subject === sub);
      if (rows.length === 0) return;
      html += `<div style="margin-bottom:14px;">
        <div style="font-family:'Press Start 2P',monospace;font-size:8px;color:var(--gold);border-bottom:2px solid var(--gold);
             padding-bottom:6px;margin-bottom:8px;text-transform:uppercase;letter-spacing:0.08em;">${sub}</div>`;
      rows.forEach(r => {
        const pct      = parseInt(r.percent);
        const barColor = pct >= 75 ? 'var(--green)' : pct >= 50 ? 'var(--gold)' : 'var(--red)';
        html += `
        <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px;">
          <span style="font-size:16px;color:var(--text-muted);width:80px;flex-shrink:0;">
            ${typeLabel[r.type] || r.type.toUpperCase()}
          </span>
          <div style="flex:1;height:10px;background:var(--blue-deep);border:2px solid var(--blue-mid);">
            <div style="width:${pct}%;height:100%;background:${barColor};"></div>
          </div>
          <span style="font-size:16px;color:#fff;width:100px;text-align:right;">
            ${r.correct}/${r.total} (${pct}%)
          </span>
        </div>`;
      });
      html += '</div>';
    });
    if (html === '') {
      html = '<p style="color:var(--text-muted);font-size:16px;text-align:center;padding:14px 0;">No scores recorded yet.</p>';
    }
    // Overall bar
    let totalCorrect = 0;
    let totalItems = 0;
    data.scores.forEach(s => {
      totalCorrect += parseInt(s.correct);
      totalItems += parseInt(s.total);
    });
    const op = totalItems > 0 ? Math.round((totalCorrect / totalItems) * 100) : 0;
    const ovColor = op >= 75 ? 'var(--green)' : op >= 50 ? 'var(--gold)' : 'var(--red)';
    html += `
      <div style="border-top:2px solid var(--gold);padding-top:12px;margin-top:4px;">
        <div style="font-family:'Press Start 2P',monospace;font-size:8px;color:var(--gold);margin-bottom:10px;letter-spacing:0.08em;">OVERALL</div>
        <div style="display:flex;align-items:center;gap:10px;">
          <div style="flex:1;height:12px;background:var(--blue-deep);border:2px solid var(--blue-mid);">
            <div style="width:${op}%;height:100%;background:${ovColor};"></div>
          </div>
          <span style="font-size:16px;color:#fff;width:110px;text-align:right;">
            ${totalCorrect}/${totalItems} (${op}%)
          </span>
        </div>
      </div>`;
    document.getElementById('scoreModalBody').innerHTML = html;
  } catch (err) {
    document.getElementById('scoreModalBody').innerHTML =
      '<p style="color:var(--red);font-size:14px;text-align:center;">Network error. Check console.</p>';
    console.error('viewStudentScore error:', err);
  }
}

// DELETE CLASS
async function deleteClass(classId, className) {
  if (!await showAppDialog(`Are you sure you want to drop the class "${className}"? Its questions will be archived, while scores and class settings will be removed.`, {
    title: 'DELETE CLASS',
    confirm: true,
    confirmLabel: 'DELETE',
    danger: true
  })) {
    return;
  }
  
  try {
    const res = await fetch('/backend/delete_class.php', {
      method: 'POST',
      headers: fetchConfig.headers,
      body: JSON.stringify({ class_id: classId })
    });
    const data = await res.json();
    if (data.success) {
      location.reload();
    } else {
      await showAppDialog('Error deleting class: ' + data.message, { title: 'CLASS DELETE FAILED' });
    }
  } catch (err) {
    await showAppDialog('Network error. Check console.', { title: 'NETWORK ERROR' });
    console.error('deleteClass error:', err);
  }
}

// QUESTION BUILDER
const questionDrafts = {
  assessment: [],
  exam: [],
  quiz: []
};
const hasImportedCsv = {
  assessment: false,
  exam: false,
  quiz: false
};
const editingQuestionIndex = {
  assessment: null,
  exam: null,
  quiz: null
};

function getSelectedQuestionClasses(type) {
  const picker = document.getElementById(type + 'ClassPicker');
  if (!picker) return [];
  return [...picker.querySelectorAll('.question-class-checkbox:checked')].map(input => ({
    id: Number(input.value),
    name: input.closest('.question-class-option').querySelector('span').textContent.trim()
  }));
}

function updateQuestionClassSelection(type) {
  const selectedClasses = getSelectedQuestionClasses(type);
  const selectionLabel = document.getElementById(type + 'ClassSelection');
  if (selectionLabel) {
    selectionLabel.textContent = `${selectedClasses.length} selected`;
  }
  updateQuestionPreview(type);
  if (type === 'exam' || type === 'quiz') {
    loadAssessmentTimer(type);
  }
}

function selectAllQuestionClasses(type) {
  const picker = document.getElementById(type + 'ClassPicker');
  if (!picker) return;
  picker.querySelectorAll('.question-class-checkbox').forEach(input => {
    input.checked = true;
  });
  updateQuestionClassSelection(type);
}

function clearQuestionClasses(type) {
  const picker = document.getElementById(type + 'ClassPicker');
  if (!picker) return;
  picker.querySelectorAll('.question-class-checkbox').forEach(input => {
    input.checked = false;
  });
  updateQuestionClassSelection(type);
}

function getQuestionSetMetadata(type) {
  if (type !== 'exam' && type !== 'quiz') {
    return { quarter: 1, sequence_number: 1 };
  }

  const quarter = Number(document.getElementById(type + 'Quarter').value);
  const sequenceNumber = Number(document.getElementById(type + 'Number').value);
  return { quarter, sequence_number: sequenceNumber };
}

async function showExamCode() {
  const modalBody = document.getElementById('examCodeModalBody');
  const selectedClasses = getSelectedQuestionClasses('exam');
  const { quarter, sequence_number } = getQuestionSetMetadata('exam');
  const subject = document.getElementById('examSubject').value;
  openModal('modalExamCode');
  modalBody.replaceChildren();

  if (selectedClasses.length === 0) {
    modalBody.textContent = 'Select one or more classes to view their exam code.';
    return;
  }
  if (!Number.isInteger(quarter) || quarter < 1 || quarter > 4 || !Number.isInteger(sequence_number) || sequence_number < 1) {
    modalBody.textContent = 'Choose a valid quarter and exam number first.';
    return;
  }

  modalBody.textContent = 'Loading exam codes...';
  const button = document.getElementById('examCodeButton');
  button.disabled = true;
  try {
    const response = await fetch('/backend/get_exam_codes', {
      method: 'POST',
      headers: fetchConfig.headers,
      body: JSON.stringify({
        class_ids: selectedClasses.map(selectedClass => selectedClass.id),
        subject,
        quarter,
        sequence_number
      })
    });
    const data = await response.json();
    if (!response.ok || !data.success) {
      throw new Error(data.message || 'Could not load the exam code.');
    }

    modalBody.replaceChildren();
    data.codes.forEach(({ class_name, code }) => {
      const row = document.createElement('div');
      row.style.cssText = 'display:flex;align-items:center;justify-content:space-between;gap:16px;padding:12px 0;border-bottom:1px solid var(--blue-mid);';
      const classLabel = document.createElement('strong');
      classLabel.textContent = class_name;
      const codeLabel = document.createElement('code');
      codeLabel.textContent = code;
      codeLabel.style.cssText = 'color:var(--gold);font-size:20px;letter-spacing:0.14em;';
      row.append(classLabel, codeLabel);
      modalBody.appendChild(row);
    });
  } catch (error) {
    console.error('Exam code retrieval failed:', error);
    modalBody.textContent = error.message || 'Could not load the exam code. Please try again.';
  } finally {
    button.disabled = false;
  }
}

async function showSubmittedExamCode(event, button) {
  event.stopPropagation();
  const wrapper = button.closest('.question-set-wrapper');
  const codeContainer = wrapper?.querySelector('[data-exam-access-code]');
  if (!codeContainer) return;

  button.disabled = true;
  try {
    const response = await fetch('/backend/get_exam_codes', {
      method: 'POST',
      headers: fetchConfig.headers,
      body: JSON.stringify({
        class_ids: [Number(button.dataset.classId)],
        subject: button.dataset.subject,
        quarter: Number(button.dataset.quarter),
        sequence_number: Number(button.dataset.sequenceNumber)
      })
    });
    const data = await response.json();
    if (!response.ok || !data.success || !data.codes?.[0]?.code) {
      throw new Error(data.message || 'Could not load the exam code.');
    }

    const label = document.createElement('span');
    label.textContent = 'EXAM CODE';
    const code = document.createElement('code');
    code.textContent = data.codes[0].code;
    codeContainer.replaceChildren(label, code);
  } catch (error) {
    console.error('Exam code retrieval failed:', error);
    const status = codeContainer.querySelector('.question-set-code-status');
    if (status) status.textContent = error.message || 'Could not load the exam code.';
  } finally {
    button.disabled = false;
  }
}

const assessmentTimerRequestIds = { exam: 0, quiz: 0 };

function getAssessmentTimerScope(type) {
  const { quarter, sequence_number } = getQuestionSetMetadata(type);
  return {
    class_ids: getSelectedQuestionClasses(type).map(selectedClass => selectedClass.id),
    subject: document.getElementById(type + 'Subject').value,
    type,
    quarter,
    sequence_number
  };
}

function setAssessmentTimerStatus(type, message, color = 'var(--text-muted)') {
  const status = document.getElementById(type + 'TimerStatus');
  if (status) {
    status.textContent = message;
    status.style.color = color;
  }
}

async function loadAssessmentTimer(type) {
  const scope = getAssessmentTimerScope(type);
  const input = document.getElementById(type + 'TimeLimitMinutes');
  const requestId = ++assessmentTimerRequestIds[type];
  if (!input) return;

  if (scope.class_ids.length === 0 || !scope.subject) {
    input.value = '0';
    setAssessmentTimerStatus(type, 'Single-player only. Select a class to load its timer; 0 keeps the existing 30-second question timer.');
    return;
  }
  if (
    !Number.isInteger(scope.quarter) || scope.quarter < 1 || scope.quarter > 4 ||
    !Number.isInteger(scope.sequence_number) || scope.sequence_number < 1
  ) {
    setAssessmentTimerStatus(type, 'Enter a valid quarter and positive whole-number assessment number.', 'var(--red)');
    return;
  }

  const params = new URLSearchParams({
    subject: scope.subject,
    type: scope.type,
    quarter: String(scope.quarter),
    sequence_number: String(scope.sequence_number)
  });
  scope.class_ids.forEach(classId => params.append('class_ids[]', String(classId)));

  try {
    const response = await fetch('/backend/get_assessment_timer?' + params.toString(), {
      method: 'GET',
      headers: fetchConfig.headers
    });
    const data = await response.json();
    if (requestId !== assessmentTimerRequestIds[type]) return;
    if (!response.ok || !data.success) {
      throw new Error(data.message || 'Could not load the saved timer.');
    }

    if (data.mixed) {
      input.value = '';
      setAssessmentTimerStatus(type, 'Selected classes have different timers. Enter a value to apply one timer to all.', 'var(--gold)');
    } else {
      input.value = data.time_limit_minutes === null ? '0' : String(data.time_limit_minutes);
      setAssessmentTimerStatus(
        type,
        data.time_limit_minutes === null
          ? 'No custom question timer saved; the default 30-second question timer will be used.'
          : `Saved question timer: ${data.time_limit_minutes} minute(s) per question.`
      );
    }
  } catch (error) {
    if (requestId !== assessmentTimerRequestIds[type]) return;
    setAssessmentTimerStatus(type, 'Could not load timer: ' + error.message, 'var(--red)');
    console.error('loadAssessmentTimer error:', error);
  }
}

async function saveAssessmentTimer(type) {
  const scope = getAssessmentTimerScope(type);
  const input = document.getElementById(type + 'TimeLimitMinutes');
  const minutes = input && input.value.trim() !== '' ? Number(input.value) : NaN;
  if (scope.class_ids.length === 0) {
    setAssessmentTimerStatus(type, 'Select one or more classes first.', 'var(--red)');
    return;
  }
  if (!Number.isInteger(minutes) || minutes < 0 || minutes > 60) {
    setAssessmentTimerStatus(type, 'Enter a whole number from 0 to 60 minutes.', 'var(--red)');
    return;
  }
  if (
    !Number.isInteger(scope.quarter) || scope.quarter < 1 || scope.quarter > 4 ||
    !Number.isInteger(scope.sequence_number) || scope.sequence_number < 1
  ) {
    setAssessmentTimerStatus(type, 'Enter a valid quarter and positive whole-number assessment number.', 'var(--red)');
    return;
  }

  const button = [...document.querySelectorAll(`#section-${type} button`)]
    .find(candidate => candidate.getAttribute('onclick') === `saveAssessmentTimer('${type}')`);
  if (button) button.disabled = true;
  setAssessmentTimerStatus(type, 'Saving timer...', 'var(--gold)');
  try {
    const response = await fetch('/backend/save_assessment_timer', {
      method: 'POST',
      headers: fetchConfig.headers,
      body: JSON.stringify({ ...scope, time_limit_minutes: minutes })
    });
    const data = await response.json();
    if (!response.ok || !data.success) {
      throw new Error(data.message || 'Could not save the timer.');
    }
    input.value = String(minutes);
    setAssessmentTimerStatus(
      type,
      minutes === 0
        ? 'Custom question timer removed; the default 30-second timer will be used.'
        : `Question timer saved: ${minutes} minute(s) per question.`,
      'var(--green)'
    );
  } catch (error) {
    setAssessmentTimerStatus(type, 'Could not save timer: ' + error.message, 'var(--red)');
    console.error('saveAssessmentTimer error:', error);
  } finally {
    if (button) button.disabled = false;
  }
}

function updateQuestionPreview(type) {
  const section = document.getElementById('section-' + type);
  const previewList = document.getElementById(type + 'PreviewList');
  const previewMeta = document.getElementById(type + 'PreviewMeta');
  const previewCount = document.getElementById(type + 'PreviewCount');
  if (!section || !previewList || !previewMeta || !previewCount) return;

  const questions = questionDrafts[type] || [];

  const subjectSelect = document.getElementById(type + 'Subject');
  const selectedClasses = getSelectedQuestionClasses(type);
  const selectedSubject = subjectSelect && subjectSelect.selectedIndex >= 0
    ? subjectSelect.options[subjectSelect.selectedIndex].text.trim()
    : 'No subject selected';
  const { quarter, sequence_number: sequenceNumber } = getQuestionSetMetadata(type);
  const metadata = [
    selectedClasses.length
      ? 'CLASSES: ' + selectedClasses.map(selectedClass => selectedClass.name).join(', ')
      : 'CLASSES: No class selected',
    'SUBJECT: ' + selectedSubject,
    ...(type === 'exam' || type === 'quiz'
      ? [`QUARTER: ${quarter}`, `${type === 'exam' ? 'EXAM' : 'QUIZ'} NUMBER: ${sequenceNumber}`]
      : [])
  ];

  previewMeta.textContent = '';
  metadata.forEach(value => {
    const item = document.createElement('span');
    item.textContent = value;
    previewMeta.appendChild(item);
  });

  previewCount.textContent = questions.length + (questions.length === 1 ? ' QUESTION' : ' QUESTIONS');
  document.getElementById(type + 'Count').textContent = questions.length;
  previewList.textContent = '';
  if (questions.length === 0) {
    const emptyMessage = document.createElement('p');
    emptyMessage.className = 'question-preview-empty';
    emptyMessage.textContent = 'Questions you add will appear here.';
    previewList.appendChild(emptyMessage);
    return;
  }

  questions.forEach((question, index) => {
    const card = document.createElement('article');
    const isEditing = editingQuestionIndex[type] === index;
    card.className = 'question-preview-item' + (isEditing ? ' is-editing' : '');
    card.setAttribute('role', 'button');
    card.setAttribute('tabindex', '0');
    card.setAttribute('aria-label', `Edit question ${index + 1}`);
    card.addEventListener('click', () => editQuestion(type, index));
    card.addEventListener('keydown', event => {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        editQuestion(type, index);
      }
    });

    const title = document.createElement('div');
    title.className = 'question-preview-item-title';
    title.textContent = 'QUESTION ' + (index + 1);
    card.appendChild(title);

    const questionText = document.createElement('p');
    questionText.className = 'question-preview-question';
    questionText.textContent = question.question || 'Question text not entered yet.';
    card.appendChild(questionText);

    if (question.topic) {
      const tags = document.createElement('p');
      tags.className = 'question-preview-meta';
      tags.textContent = 'TOPIC: ' + question.topic;
      card.appendChild(tags);
    }

    const choices = document.createElement('div');
    choices.className = 'question-preview-choices';
    ['A', 'B', 'C', 'D'].forEach((letter, choiceIndex) => {
      const choice = document.createElement('div');
      const isCorrect = question.answer === letter;
      choice.className = 'question-preview-choice' + (isCorrect ? ' is-correct' : '');

      const choiceLetter = document.createElement('span');
      choiceLetter.className = 'question-preview-choice-letter';
      choiceLetter.textContent = letter + '.';
      choice.appendChild(choiceLetter);

      const choiceText = document.createElement('span');
      choiceText.textContent = question.choices[choiceIndex] || 'Choice not entered yet.';
      choice.appendChild(choiceText);
      choices.appendChild(choice);
    });
    card.appendChild(choices);

    const answer = document.createElement('p');
    answer.className = 'question-preview-answer';
    answer.textContent = 'CORRECT ANSWER: ' + question.answer;
    card.appendChild(answer);
    previewList.appendChild(card);
  });
}

['assessment', 'exam', 'quiz'].forEach(type => {
  const section = document.getElementById('section-' + type);
  if (!section) return;
  section.addEventListener('input', () => updateQuestionPreview(type));
  section.addEventListener('change', () => updateQuestionPreview(type));
  updateQuestionPreview(type);
});

function addQuestion(type) {
  const container = document.getElementById(type + 'Questions');
  const block = container && container.querySelector('.question-block');
  const statusEl = document.getElementById(type + 'Items');
  if (!block || !questionDrafts[type]) return;
  if (!document.getElementById(type + 'Subject').value) {
    statusEl.textContent = '⚠ No subject is assigned to this teacher account.';
    statusEl.style.color = 'var(--red)';
    return;
  }

  const textarea = block.querySelector('textarea.pixel-textarea');
  const inputs = [...block.querySelector('.choices-grid').querySelectorAll('input.pixel-input')];
  const topicInput = block.querySelector('.question-topic-input');
  const answer = block.querySelector('select.pixel-select');
  const question = textarea ? textarea.value.trim() : '';
  const choices = inputs.map(input => input.value.trim());
  const fields = [textarea, ...inputs];
  let hasError = false;
  fields.forEach(field => {
    if (!field) return;
    const isEmpty = field.value.trim() === '';
    field.style.borderColor = isEmpty ? 'var(--red)' : 'var(--blue-mid)';
    hasError = hasError || isEmpty;
  });
  if (hasError) {
    statusEl.textContent = '⚠ Fill in the question and all four choices before adding it.';
    statusEl.style.color = 'var(--red)';
    return;
  }

  const updatedQuestion = {
    question,
    choices,
    answer: answer ? answer.value : 'A',
    topic: topicInput ? topicInput.value.trim() : ''
  };
  if (editingQuestionIndex[type] === null) {
    questionDrafts[type].push(updatedQuestion);
  } else {
    questionDrafts[type][editingQuestionIndex[type]] = updatedQuestion;
  }
  editingQuestionIndex[type] = null;
  updateQuestionAction(type);
  fields.forEach(field => {
    if (!field) return;
    field.value = '';
    field.style.borderColor = 'var(--blue-mid)';
  });
  if (topicInput) topicInput.value = '';
  if (answer) answer.value = 'A';
  statusEl.textContent = `✔ ${questionDrafts[type].length} question(s) ready to submit.`;
  statusEl.style.color = 'var(--green)';
  updateQuestionPreview(type);
}

function updateQuestionAction(type) {
  const actionButton = document.getElementById(type + 'QuestionAction');
  const cancelButton = document.getElementById(type + 'CancelEdit');
  const isEditing = editingQuestionIndex[type] !== null;
  actionButton.textContent = isEditing ? '✓ UPDATE QUESTION' : '+ ADD QUESTION';
  cancelButton.hidden = !isEditing;
}

function editQuestion(type, index) {
  const question = questionDrafts[type] && questionDrafts[type][index];
  const container = document.getElementById(type + 'Questions');
  const block = container && container.querySelector('.question-block');
  if (!question || !block) return;

  const textarea = block.querySelector('textarea.pixel-textarea');
  const inputs = [...block.querySelector('.choices-grid').querySelectorAll('input.pixel-input')];
  const answer = block.querySelector('select.pixel-select');
  textarea.value = question.question;
  inputs.forEach((input, choiceIndex) => {
    input.value = question.choices[choiceIndex] || '';
    input.style.borderColor = 'var(--blue-mid)';
  });
  block.querySelector('.question-topic-input').value = question.topic || '';
  if (answer) answer.value = question.answer;
  editingQuestionIndex[type] = index;
  updateQuestionAction(type);
  const statusEl = document.getElementById(type + 'Items');
  statusEl.textContent = `Editing question ${index + 1}. Update it to save your changes.`;
  statusEl.style.color = 'var(--gold)';
  updateQuestionPreview(type);
  block.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function cancelQuestionEdit(type) {
  if (editingQuestionIndex[type] === null) return;
  const container = document.getElementById(type + 'Questions');
  const block = container && container.querySelector('.question-block');
  if (block) {
    block.querySelector('textarea.pixel-textarea').value = '';
    block.querySelectorAll('input.pixel-input').forEach(input => {
      input.value = '';
      input.style.borderColor = 'var(--blue-mid)';
    });
    block.querySelector('select.pixel-select').value = 'A';
  }
  editingQuestionIndex[type] = null;
  updateQuestionAction(type);
  const statusEl = document.getElementById(type + 'Items');
  statusEl.textContent = 'Items: add questions to the live preview';
  statusEl.style.color = 'var(--text-muted)';
  updateQuestionPreview(type);
}

function downloadQuestionCsvTemplate() {
  const csv = [
    'question,choice_a,choice_b,choice_c,choice_d,answer,topic',
    '"What is 2 + 2?","3","4","5","6","B","Addition"',
  ].join('\r\n');
  const url = URL.createObjectURL(new Blob(['\uFEFF', csv], { type: 'text/csv;charset=utf-8;' }));
  const link = document.createElement('a');
  link.href = url;
  link.download = 'questions-template.csv';
  link.click();
  URL.revokeObjectURL(url);
}

function parseQuestionCsv(csvText) {
  const rows = [];
  let row = [];
  let field = '';
  let inQuotes = false;
  let afterQuote = false;

  for (let index = 0; index < csvText.length; index++) {
    const character = csvText[index];
    if (inQuotes) {
      if (character === '"') {
        if (csvText[index + 1] === '"') {
          field += '"';
          index++;
        } else {
          inQuotes = false;
          afterQuote = true;
        }
      } else {
        field += character;
      }
      continue;
    }

    if (afterQuote && character !== ',' && character !== '\r' && character !== '\n' && character !== ' ' && character !== '\t') {
      throw new Error('CSV contains unexpected characters after a quoted value.');
    }
    if (afterQuote && (character === ' ' || character === '\t')) continue;
    if (character === '"') {
      if (field !== '') throw new Error('CSV contains an unexpected quote in an unquoted value.');
      inQuotes = true;
    } else if (character === ',') {
      row.push(field);
      field = '';
      afterQuote = false;
    } else if (character === '\n' || character === '\r') {
      if (character === '\r' && csvText[index + 1] === '\n') index++;
      row.push(field);
      rows.push(row);
      row = [];
      field = '';
      afterQuote = false;
    } else {
      field += character;
    }
  }

  if (inQuotes) throw new Error('CSV contains an unclosed quoted value.');
  if (field !== '' || row.length > 0 || afterQuote) {
    row.push(field);
    rows.push(row);
  }
  return rows;
}

function uploadQuestionCsv(type, fileInput) {
  const file = fileInput.files[0];
  if (!file) return;

  const statusEl = document.getElementById(type + 'Items');
  const classIds = getSelectedQuestionClasses(type).map(selectedClass => selectedClass.id);
  const subject = document.getElementById(type + 'Subject').value;
  if (classIds.length === 0) {
    statusEl.textContent = '⚠ Select one or more classes before uploading.';
    statusEl.style.color = 'var(--red)';
    fileInput.value = '';
    return;
  }
  if (!subject) {
    statusEl.textContent = '⚠ No subject is assigned to this teacher account.';
    statusEl.style.color = 'var(--red)';
    fileInput.value = '';
    return;
  }
  if (editingQuestionIndex[type] !== null) {
    statusEl.textContent = '⚠ Update or cancel the current question edit before importing a CSV.';
    statusEl.style.color = 'var(--red)';
    fileInput.value = '';
    return;
  }
  const container = document.getElementById(type + 'Questions');
  const block = container && container.querySelector('.question-block');
  const editorHasContent = block && [
    block.querySelector('textarea.pixel-textarea'),
    ...block.querySelectorAll('input.pixel-input')
  ].some(field => field && field.value.trim() !== '');
  if (editorHasContent) {
    statusEl.textContent = '⚠ Add or clear the current question before importing a CSV.';
    statusEl.style.color = 'var(--red)';
    fileInput.value = '';
    return;
  }

  statusEl.textContent = '⏳ Validating CSV for live preview...';
  statusEl.style.color = 'var(--gold)';
  const reader = new FileReader();
  reader.onload = () => {
    try {
      const rows = parseQuestionCsv(String(reader.result || '').replace(/^\uFEFF/, ''));
      if (rows.length === 0) throw new Error('The CSV file is empty.');

      const headers = rows[0].map(header => header.trim().toLowerCase());
      if (new Set(headers).size !== headers.length) throw new Error('CSV header contains duplicate column names.');
      const requiredHeaders = ['question', 'choice_a', 'choice_b', 'choice_c', 'choice_d', 'answer'];
      const optionalHeaders = ['topic'];
      const indexes = {};
      requiredHeaders.forEach(header => {
        const index = headers.indexOf(header);
        if (index === -1) throw new Error(`CSV is missing the required column: ${header}.`);
        indexes[header] = index;
      });
      optionalHeaders.forEach(header => {
        const index = headers.indexOf(header);
        if (index !== -1) indexes[header] = index;
      });

      const importedQuestions = [];
      for (let rowIndex = 1; rowIndex < rows.length; rowIndex++) {
        const record = rows[rowIndex];
        if (record.every(value => value.trim() === '')) continue;
        const displayRow = rowIndex + 1;
        if (record.length !== headers.length) {
          throw new Error(`CSV row ${displayRow} has a different number of columns than the header.`);
        }
        const values = {};
        requiredHeaders.forEach(header => {
          values[header] = record[indexes[header]].trim();
        });
        optionalHeaders.forEach(header => {
          values[header] = indexes[header] === undefined ? '' : record[indexes[header]].trim();
        });
        for (const header of ['question', 'choice_a', 'choice_b', 'choice_c', 'choice_d']) {
          if (!values[header]) throw new Error(`CSV row ${displayRow} is missing ${header}.`);
        }
        if (values.question.length > 10000) throw new Error(`CSV row ${displayRow} question exceeds 10,000 characters.`);
        for (const header of ['choice_a', 'choice_b', 'choice_c', 'choice_d']) {
          if (values[header].length > 255) throw new Error(`CSV row ${displayRow} ${header} exceeds 255 characters.`);
        }
        if (values.topic.length > 150) throw new Error(`CSV row ${displayRow} topic exceeds 150 characters.`);
        values.answer = values.answer.toUpperCase();
        if (!['A', 'B', 'C', 'D'].includes(values.answer)) {
          throw new Error(`CSV row ${displayRow} answer must be A, B, C, or D.`);
        }
        importedQuestions.push({
          question: values.question,
          choices: [values.choice_a, values.choice_b, values.choice_c, values.choice_d],
          answer: values.answer,
          topic: values.topic
        });
        if (importedQuestions.length > 500) throw new Error('A CSV may contain no more than 500 questions.');
      }
      if (importedQuestions.length === 0) throw new Error('The CSV contains no question rows.');

      questionDrafts[type].push(...importedQuestions);
      hasImportedCsv[type] = true;
      updateQuestionPreview(type);
      statusEl.textContent = type === 'exam'
        ? `✔ ${importedQuestions.length} CSV question(s) added to preview. Click SUBMIT to create a new exam set with its own access code.`
        : `✔ ${importedQuestions.length} CSV question(s) added to preview. Click SUBMIT to append all ${questionDrafts[type].length} question(s).`;
      statusEl.style.color = 'var(--green)';
    } catch (error) {
      statusEl.textContent = `✕ ${error.message || 'Could not read the CSV file.'}`;
      statusEl.style.color = 'var(--red)';
    }
    fileInput.value = '';
  };
  reader.onerror = () => {
    statusEl.textContent = '✕ Could not read the selected CSV file.';
    statusEl.style.color = 'var(--red)';
    fileInput.value = '';
  };
  reader.readAsText(file);
}

async function submitQuestions(type) {
  const subject = document.getElementById(type + 'Subject').value;
  const class_ids = getSelectedQuestionClasses(type).map(selectedClass => selectedClass.id);
  const { quarter, sequence_number } = getQuestionSetMetadata(type);

  const container = document.getElementById(type + 'Questions');
  const block     = container.querySelector('.question-block');
  const statusEl  = document.getElementById(type + 'Items');
  if (!subject) {
    statusEl.textContent = '⚠ No subject is assigned to this teacher account.';
    statusEl.style.color = 'var(--red)';
    return;
  }
  if (editingQuestionIndex[type] !== null) {
    statusEl.textContent = '⚠ Update or cancel the current question edit before submitting.';
    statusEl.style.color = 'var(--red)';
    return;
  }
  const editorHasContent = block && [
    block.querySelector('textarea.pixel-textarea'),
    ...block.querySelectorAll('input.pixel-input')
  ].some(field => field && field.value.trim() !== '');
  if (editorHasContent) {
    statusEl.textContent = '⚠ Add the current question to the live preview before submitting.';
    statusEl.style.color = 'var(--red)';
    return;
  }
  const questions = (questionDrafts[type] || []).map(question => ({
    question: question.question,
    choice_a: question.choices[0],
    choice_b: question.choices[1],
    choice_c: question.choices[2],
    choice_d: question.choices[3],
    answer: question.answer,
    topic: question.topic || null
  }));
  if (questions.length === 0) {
    statusEl.textContent = '⚠ Add a question to the live preview before submitting.';
    statusEl.style.color = 'var(--red)';
    return;
  }
  if (
    !Number.isInteger(quarter) || quarter < 1 || quarter > 4 ||
    !Number.isInteger(sequence_number) || sequence_number < 1
  ) {
    statusEl.textContent = '⚠ Select a valid quarter and enter a positive whole number.';
    statusEl.style.color = 'var(--red)';
    return;
  }
  const submitBtn = [...document.querySelectorAll(`#section-${type} .pixel-btn`)].find(b => b.textContent.includes('SUBMIT'));
  if (submitBtn) submitBtn.disabled = true;
  statusEl.textContent = '⏳ Saving...';
  statusEl.style.color = 'var(--gold)';
  try {
    if (class_ids.length === 0) {
      statusEl.textContent = '⚠ Select one or more classes.';
      statusEl.style.color = 'var(--red)';
      if (submitBtn) submitBtn.disabled = false;
      return;
    }
    let payload = {
      type: type === 'assessment' ? 'quizbee' : type,
      subject,
      quarter,
      sequence_number,
      class_ids,
      append: hasImportedCsv[type],
      questions
    };
    let res = await fetch('/backend/save_questions.php', {
      method:  'POST',
      headers: fetchConfig.headers,
      body:    JSON.stringify(payload),
    });
    let data = await res.json();
    if (res.status === 409 && Array.isArray(data.duplicate_warnings)) {
      const examples = data.duplicate_warnings.map(warning =>
        `Row ${warning.row} in ${warning.class}: ${warning.kind} match${warning.matched_row ? ` with row ${warning.matched_row}` : ` (question #${warning.question_id})`}`
      ).join('\n');
      const proceed = await showAppDialog(
        `${data.duplicate_count} possible duplicate(s) were found in this subject, quarter, and set.\n\n${examples}\n\nImport them anyway?`,
        {
          title: 'POSSIBLE DUPLICATES',
          confirm: true,
          confirmLabel: 'IMPORT ANYWAY'
        }
      );
      if (!proceed) {
        statusEl.textContent = 'Import canceled. Review the duplicate warnings or submit again to keep intentional repeats.';
        statusEl.style.color = 'var(--gold)';
        return;
      }

      payload = { ...payload, confirm_duplicates: true };
      res = await fetch('/backend/save_questions.php', {
        method: 'POST',
        headers: fetchConfig.headers,
        body: JSON.stringify(payload)
      });
      data = await res.json();
    }

    if (!res.ok) {
      throw new Error(data.message || 'Could not save the questions.');
    }
    if (data.success) {
      if (type === 'exam' && Number.isInteger(data.sequence_number)) {
        document.getElementById('examNumber').value = String(data.sequence_number);
      }
      const examCodeSummary = type === 'exam' && Array.isArray(data.exam_codes) && data.exam_codes.length
        ? ` Access codes: ${data.exam_codes.map(({ class_name, code }) => `${class_name}: ${code}`).join(' | ')}`
        : '';
      statusEl.textContent = `✔ ${data.message || `${data.inserted} question(s) saved!`}` +
        (data.skipped > 0 ? ` (${data.skipped} skipped)` : '') + examCodeSummary;
      statusEl.style.color = 'var(--green)';
      questionDrafts[type].length = 0;
      hasImportedCsv[type] = false;
      editingQuestionIndex[type] = null;
      updateQuestionAction(type);
      if (block) {
        block.querySelector('textarea.pixel-textarea').value = '';
        block.querySelectorAll('input.pixel-input').forEach(input => {
          input.value = '';
          input.style.borderColor = 'var(--blue-mid)';
        });
        block.querySelector('select.pixel-select').value = 'A';
      }
      updateQuestionPreview(type);
      setTimeout(() => {
        statusEl.textContent = 'Items: add questions to the live preview';
        statusEl.style.color = 'var(--text-muted)';
      }, 2000);
    } else {
      statusEl.textContent = '✕ Error: ' + data.message;
      statusEl.style.color = 'var(--red)';
    }
  } catch (err) {
    statusEl.textContent = '✕ Network error. Check console.';
    statusEl.style.color = 'var(--red)';
    console.error('submitQuestions error:', err);
  } finally {
    if (submitBtn) submitBtn.disabled = false;
  }
}

['exam', 'quiz'].forEach(type => {
  document.getElementById(type + 'Quarter').addEventListener('change', () => loadAssessmentTimer(type));
  document.getElementById(type + 'Number').addEventListener('change', () => loadAssessmentTimer(type));
});
</script>

<script>
let myChart = null;
let allNoteStudents = [];
let currentSubmissions = [];
let loadedAnalyticsData = null;
let submissionsPage = 1;
const submissionsPageSize = 10;
const teacherSubject = document.getElementById('section-submissions').dataset.teacherSubject.trim().toLowerCase();

function printTeacherReport() {
  if (!document.getElementById('analyticsClass').value) {
    document.getElementById('analyticsLoading').textContent = 'Select a class before printing.';
    return;
  }
  window.print();
}

async function loadAnalytics() {
  if (!teacherSubject) {
    document.getElementById('analyticsLoading').textContent = 'No subject is assigned to this teacher account.';
    document.getElementById('submissionsLoading').textContent = 'No subject is assigned to this teacher account.';
    document.getElementById('submissionsSubjectFilter').textContent = '';
    return;
  }
  const classId = document.getElementById('analyticsClass').value;
  if (!classId) return;
  submissionsPage = 1;
  currentSubmissions = [];
  loadedAnalyticsData = null;
  document.getElementById('submissionsPagination').hidden = true;
  document.getElementById('analyticsLoading').style.display = 'block';
  document.getElementById('submissionsLoading').style.display = 'block';
  document.getElementById('analyticsLoading').textContent = '⏳ Fetching data...';
  document.getElementById('submissionsLoading').textContent = '⏳ Fetching data...';
  document.getElementById('analyticsChart').style.display = 'none';
  document.getElementById('submissionsTable').style.display = 'none';
  try {
    const res = await fetch('/backend/get_student_analytics.php?class_id=' + classId);
    const data = await res.json();
    if (!data.success) {
      document.getElementById('analyticsLoading').textContent = 'Error: ' + data.message;
      document.getElementById('submissionsLoading').textContent = 'Error: ' + data.message;
      return;
    }

    loadedAnalyticsData = data.analytics;
    renderChart(data.analytics);
    renderSubmissionsTable(loadedAnalyticsData);
  } catch(err) {
    console.error(err);
    document.getElementById('analyticsLoading').textContent = 'Error loading data.';
    document.getElementById('submissionsLoading').textContent = 'Error loading data.';
  }
}

async function loadLeaderboard() {
  const classId = document.getElementById('analyticsClass').value;
  const subject = teacherSubject;
  const status = document.getElementById('leaderboardStatus');
  const table = document.getElementById('leaderboardTable');
  const tbody = document.getElementById('leaderboardTableBody');
  const button = document.getElementById('loadLeaderboardButton');

  if (!subject) {
    status.textContent = 'No subject is assigned to this teacher account.';
    status.style.display = 'block';
    table.style.display = 'none';
    return;
  }
  if (!classId) {
    status.textContent = 'Select a class before loading the leaderboard.';
    status.style.display = 'block';
    table.style.display = 'none';
    return;
  }

  status.textContent = 'Loading leaderboard...';
  status.style.display = 'block';
  table.style.display = 'none';
  button.disabled = true;
  try {
    const response = await fetch(`/leaderboard?class_id=${encodeURIComponent(classId)}&subject=${encodeURIComponent(subject)}`, {
      headers: { 'Accept': 'application/json' }
    });
    const data = await response.json();
    if (!response.ok || !data.success) {
      throw new Error(data.message || 'Could not load the leaderboard.');
    }

    tbody.replaceChildren();
    data.students.forEach(student => {
      const row = document.createElement('tr');
      if (student.rank <= 3) row.classList.add(['', 'leaderboard-rank-gold', 'leaderboard-rank-silver', 'leaderboard-rank-bronze'][student.rank]);
      [
        student.rank,
        student.name,
        student.average_percent === null ? 'No score' : `${Number(student.average_percent).toFixed(2)}%`,
        student.multiplayer_wins
      ].forEach(value => {
        const cell = document.createElement('td');
        cell.textContent = value;
        row.appendChild(cell);
      });
      tbody.appendChild(row);
    });
    table.style.display = 'table';
    status.textContent = data.students.length ? '' : 'No students are currently assigned to this class.';
    status.style.display = data.students.length ? 'none' : 'block';
  } catch (error) {
    console.error('Teacher leaderboard loading failed:', error);
    status.textContent = error.message || 'Could not load the leaderboard.';
    status.style.display = 'block';
  } finally {
    button.disabled = false;
  }
}

function renderSubmissionsTable(analyticsData) {
  document.getElementById('submissionsLoading').style.display = 'none';
  const table = document.getElementById('submissionsTable');
  const tbody = document.getElementById('submissionsTableBody');
  table.style.display = 'table';

  const selectedType = document.getElementById('submissionsTypeFilter').value;
  currentSubmissions = analyticsData.filter(score =>
    String(score.subject || '').trim().toLowerCase() === teacherSubject &&
    (selectedType === 'all' || String(score.type || '').trim().toLowerCase() === selectedType)
  );
  const subjectFilter = document.getElementById('submissionsSubjectFilter');
  const typeLabel = selectedType === 'all' ? 'all types' : selectedType.toUpperCase() + ' only';
  subjectFilter.textContent = teacherSubject
    ? `Showing ${typeLabel} for your assigned subject: ${teacherSubject.toUpperCase()}`
    : 'No subject is assigned to your account.';

  if (currentSubmissions.length === 0) {
    tbody.innerHTML = '<tr><td colspan="6" style="text-align:center;color:var(--text-muted);font-size:14px;">NO SUBMISSIONS FOUND</td></tr>';
    document.getElementById('submissionsPagination').hidden = true;
    document.getElementById('submissionsPageSummary').textContent = '';
    document.getElementById('submissionsPageStatus').textContent = '';
    return;
  }

  renderSubmissionsPage();
}

function renderSubmissionsPage() {
  const tbody = document.getElementById('submissionsTableBody');
  const pageCount = Math.ceil(currentSubmissions.length / submissionsPageSize);
  submissionsPage = Math.min(Math.max(1, submissionsPage), pageCount);
  const start = (submissionsPage - 1) * submissionsPageSize;
  const pageRows = currentSubmissions.slice(start, start + submissionsPageSize);

  tbody.innerHTML = pageRows.map(s => {
    const pct = s.total > 0 ? Math.round((s.correct / s.total) * 100) : 0;
    const badgeCls = pct >= 86 ? 'badge-green' : pct >= 75 ? 'badge-yellow' : 'badge-red';
    const scoreDisp = s.total > 0 ? `${s.correct}/${s.total} (${pct}%)` : 'No data';
    const subjDisp = s.subject && s.subject !== '—' ? s.subject.charAt(0).toUpperCase() + s.subject.slice(1) : '—';
    const typeDisp = s.type && s.type !== '—' ? s.type.charAt(0).toUpperCase() + s.type.slice(1) : '—';
    const typeColor = s.type === 'quiz' ? 'badge-blue' : s.type === 'exam' || s.type === 'grade' ? 'badge-gold' : 'badge-green';
    const dateDisp = s.created_at ? new Date(s.created_at).toLocaleDateString() : '—';
    
    return `
      <tr>
        <td>${s.first_name} ${s.last_name}</td>
        <td><span class="badge ${typeColor}">${typeDisp}</span></td>
        <td><span class="badge badge-blue">${subjDisp}</span></td>
        <td style="color:var(--gold); font-size:14px;">Q${s.quarter} / #${s.sequence_number}</td>
        <td><span class="badge ${badgeCls}">${scoreDisp}</span></td>
        <td style="color:var(--text-dim); font-size:14px;">${dateDisp}</td>
      </tr>
    `;
  }).join('');

  const pagination = document.getElementById('submissionsPagination');
  pagination.hidden = pageCount <= 1;
  document.getElementById('submissionsPageSummary').textContent =
    `Showing ${start + 1}–${Math.min(start + pageRows.length, currentSubmissions.length)} of ${currentSubmissions.length} submissions`;
  document.getElementById('submissionsPageStatus').textContent = `Page ${submissionsPage} of ${pageCount}`;
  document.getElementById('submissionsPrevious').disabled = submissionsPage === 1;
  document.getElementById('submissionsNext').disabled = submissionsPage === pageCount;
}

function changeSubmissionsPage(direction) {
  submissionsPage += direction;
  renderSubmissionsPage();
}

document.getElementById('submissionsTypeFilter').addEventListener('change', () => {
  if (loadedAnalyticsData !== null) {
    submissionsPage = 1;
    renderSubmissionsTable(loadedAnalyticsData);
    renderChart(loadedAnalyticsData);
  }
});

function renderChart(analyticsData) {
  document.getElementById('analyticsLoading').style.display = 'none';
  const cvs = document.getElementById('analyticsChart');
  cvs.style.display = 'block';
  cvs.width  = 240;
  cvs.height = 240;

  if (myChart) myChart.destroy();

  const selectedType = document.getElementById('submissionsTypeFilter').value;
  const filteredData = analyticsData.filter(score =>
    String(score.subject || '').trim().toLowerCase() === teacherSubject &&
    (selectedType === 'all' || String(score.type || '').trim().toLowerCase() === selectedType)
  );

  // Compute per-student average percent; pass = avg >= 75
  const studentTotals = {};
  filteredData.forEach(r => {
    if (!studentTotals[r.student_id]) {
      studentTotals[r.student_id] = { correct: 0, total: 0 };
    }
    studentTotals[r.student_id].correct += Number(r.correct);
    studentTotals[r.student_id].total   += Number(r.total);
  });

  let passed = 0, failed = 0;
  const studentPercentages = [];
  Object.values(studentTotals).forEach(s => {
    const pct = s.total > 0 ? (s.correct / s.total) * 100 : 0;
    studentPercentages.push(pct);
    if (pct >= 75) passed++; else failed++;
  });

  const total = passed + failed;
  const passRate = total > 0 ? Math.round((passed / total) * 100) : 0;
  const averagePercent = studentPercentages.length
    ? Math.round(studentPercentages.reduce((sum, pct) => sum + pct, 0) / studentPercentages.length)
    : 0;
  const highestPercent = studentPercentages.length ? Math.max(...studentPercentages) : null;
  const lowestPercent = studentPercentages.length ? Math.min(...studentPercentages) : null;
  const status = total === 0
    ? 'No submissions are available for this report filter.'
    : averagePercent >= 86
      ? 'Overall class performance is excellent.'
      : averagePercent >= 75
        ? 'Overall class performance is good.'
        : 'Overall class performance needs improvement.';

  // Update summary cards
  document.getElementById('passedCount').textContent = passed;
  document.getElementById('failedCount').textContent = failed;
  document.getElementById('passRate').textContent    = passRate + '%';
  document.getElementById('averageRange').textContent = total
    ? `${averagePercent}% / ${Math.round(lowestPercent)}–${Math.round(highestPercent)}`
    : '—';
  document.getElementById('analyticsSummary').style.display = 'flex';
  document.getElementById('analyticsSummaryText').textContent = total
    ? `${status} Average: ${averagePercent}%. Highest: ${Math.round(highestPercent)}%. Lowest: ${Math.round(lowestPercent)}%.`
    : status;

  const ctx = cvs.getContext('2d');
  Chart.defaults.color = '#fff';
  Chart.defaults.font.family = '"Outfit", sans-serif';
  Chart.defaults.font.size = 12;

  myChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['PASSED', 'FAILED'],
      datasets: [{
        data: [passed, failed],
        backgroundColor: ['#27ae60', '#c0392b'],
        borderColor:     ['#1a6e3c', '#7b241c'],
        borderWidth: 3,
        hoverOffset: 12
      }]
    },
    options: {
      responsive: false,
      cutout: '60%',
      plugins: {
        legend: {
          display: false
        },
        tooltip: {
          callbacks: {
            label: ctx => ` ${ctx.label}: ${ctx.raw} students`
          },
          bodyFont: { size: 12, family: 'Outfit' },
          padding: 10
        }
      }
    }
  });
}
</script>
</body>
</html>
