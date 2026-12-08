<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Clash of Subject – Student Dashboard</title>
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
    }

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

    .topbar-actions {
      display: flex;
      align-items: center;
      gap: 14px;
    }
    .header-menu { position: relative; }
    .header-icon-btn {
      position: relative;
      display: grid;
      place-items: center;
      width: 42px;
      height: 42px;
      color: var(--text-dim);
      background: transparent;
      border: 1px solid transparent;
      font-size: 18px;
      cursor: pointer;
      touch-action: manipulation;
    }
    .header-icon-btn:hover,
    .header-icon-btn[aria-expanded="true"] {
      color: var(--gold);
      background: var(--blue-ui);
      border-color: var(--blue-mid);
    }
    .notification-count {
      position: absolute;
      top: 1px;
      right: 0;
      min-width: 18px;
      height: 18px;
      padding: 0 4px;
      display: grid;
      place-items: center;
      border: 2px solid var(--blue-dark);
      border-radius: 50%;
      background: #ef5350;
      color: #fff;
      font-size: 9px;
      font-weight: 700;
    }
    .profile-toggle {
      display: flex;
      align-items: center;
      gap: 9px;
      padding: 4px 8px 4px 4px;
      color: var(--text-dim);
      background: transparent;
      border: 1px solid transparent;
      font-family: 'Outfit', sans-serif;
      font-size: 13px;
      cursor: pointer;
      touch-action: manipulation;
    }
    .profile-toggle:hover,
    .profile-toggle[aria-expanded="true"] {
      color: var(--gold);
      background: var(--blue-ui);
      border-color: var(--blue-mid);
    }
    .profile-avatar {
      display: grid;
      place-items: center;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      color: var(--blue-deep);
      background: #16a8dc;
      font-size: 12px;
      font-weight: 700;
    }
    .header-popover {
      position: absolute;
      top: calc(100% + 10px);
      right: 0;
      z-index: 120;
      width: 360px;
      max-width: calc(100vw - 24px);
      padding: 14px;
      color: rgba(220,230,255,0.9);
      background: var(--blue-dark);
      border: 2px solid var(--blue-mid);
      box-shadow: 4px 4px 0 var(--gold-dim), 0 0 0 1px var(--gold);
    }
    .header-popover[hidden] { display: none; }
    .popover-heading {
      padding: 4px 5px 10px;
      color: var(--gold);
      font-family: 'Cinzel', serif;
      font-size: 13px;
      font-weight: 700;
      letter-spacing: 0.06em;
      border-bottom: 1px solid var(--blue-mid);
    }
    .notification-summary {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      padding: 10px 5px 4px;
      color: var(--text-muted);
      font-size: 12px;
    }
    .notification-item {
      padding: 10px 5px;
      border-bottom: 1px solid var(--blue-mid);
    }
    .notification-item.is-unread { border-left: 3px solid var(--gold); padding-left: 9px; }
    .notification-item:last-of-type { border-bottom: 0; }
    .notification-author {
      margin-bottom: 4px;
      color: var(--gold-light);
      font-size: 12px;
      font-weight: 600;
    }
    .notification-message {
      overflow: hidden;
      color: var(--text-dim);
      font-size: 12px;
      line-height: 1.45;
      display: -webkit-box;
      -webkit-box-orient: vertical;
      -webkit-line-clamp: 2;
    }
    .notification-meta {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
      margin-top: 7px;
      color: var(--text-muted);
      font-size: 10px;
    }
    .notification-state,
    .note-state {
      color: var(--text-muted);
      font-size: 11px;
      font-weight: 600;
      white-space: nowrap;
    }
    .notification-item.is-unread .notification-state,
    .note-card.is-unread .note-state { color: var(--gold-light); }
    .note-action {
      padding: 5px 8px;
      color: var(--gold);
      background: transparent;
      border: 1px solid var(--gold-dim);
      font-family: 'Outfit', sans-serif;
      font-size: 10px;
      font-weight: 600;
      cursor: pointer;
      touch-action: manipulation;
    }
    .note-action:hover:not(:disabled) { color: var(--blue-deep); background: var(--gold); }
    .note-action:disabled { opacity: 0.55; cursor: wait; }
    .notification-feedback {
      min-height: 16px;
      padding: 4px 5px;
      color: #ff9999;
      font-size: 11px;
    }
    .notification-empty,
    .profile-detail {
      padding: 12px 5px;
      color: var(--text-dim);
      font-size: 12px;
    }
    .profile-detail { display: grid; gap: 5px; }
    .profile-detail-label {
      color: var(--text-muted);
      font-size: 12px;
      font-weight: 500;
      letter-spacing: 0.04em;
    }
    .profile-detail strong {
      color: #fff;
      font-size: 17px;
      font-weight: 700;
      line-height: 1.35;
      overflow-wrap: anywhere;
    }
    .popover-link {
      display: block;
      width: 100%;
      padding: 10px 5px 4px;
      color: var(--gold);
      background: transparent;
      border: 0;
      font-family: 'Outfit', sans-serif;
      font-size: 12px;
      font-weight: 600;
      text-align: left;
      cursor: pointer;
      touch-action: manipulation;
    }
    .popover-link:hover { color: var(--gold-light); }
    .profile-logout {
      display: block;
      padding: 10px 5px 4px;
      color: var(--gold);
      font-size: 12px;
      text-decoration: none;
    }
    .profile-logout:hover { color: var(--gold-light); }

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

    /* ===== WRAPPER ===== */
    .wrapper { display: flex; flex: 1; min-height: 0; overflow: hidden; }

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
    .sidebar::after {
      content: '';
      position: absolute; inset: 0; pointer-events: none; z-index: 0;
      background-image: radial-gradient(rgba(240,192,0,0.06) 1px, transparent 1px);
      background-size: 20px 20px;
    }

    .nav-btn {
      display: block;
      width: 100%;
      min-height: 48px;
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

    .section { display: none; }
    .section.active { display: block; }

    /* ===== GAME MODES ===== */
    .game-modes-panel { padding: 22px; }
    .game-modes-title { text-align: center; }
    .game-mode-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 20px;
      max-width: 920px;
      margin: 0 auto 8px;
    }
    .game-mode-card {
      display: flex;
      min-height: 145px;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 18px;
      padding: 22px 14px;
      background: var(--blue-ui);
      color: var(--gold);
      border: 2px solid var(--blue-mid);
      box-shadow: 3px 3px 0 var(--gold-dim);
      font-family: 'Cinzel', serif;
      font-size: 15px;
      font-weight: 700;
      letter-spacing: 0.06em;
      text-align: center;
      text-decoration: none;
      cursor: pointer;
      transition: transform 0.05s steps(1), background 0.05s steps(1), border-color 0.05s steps(1), box-shadow 0.05s steps(1);
      touch-action: manipulation;
      -webkit-tap-highlight-color: rgba(240,192,48,0.2);
    }
    .game-mode-card i {
      font-size: 42px;
      color: var(--gold);
    }
    .game-mode-card:hover,
    .game-mode-card:focus-visible {
      background: var(--blue-mid);
      border-color: var(--gold);
      box-shadow: 4px 4px 0 var(--gold-dim);
      transform: translate(-1px, -1px);
      outline: none;
    }
    .game-mode-card:active {
      box-shadow: 1px 1px 0 var(--gold-dim);
      transform: translate(2px, 2px);
    }

    .quizbee-dialog {
      width: min(440px, calc(100vw - 32px));
      max-height: 90vh;
      overflow-y: auto;
      margin: auto;
      padding: 0;
      color: rgba(220,230,255,0.9);
      background: var(--blue-dark);
      border: 2px solid var(--gold);
    }
    .quizbee-dialog::backdrop { background: rgba(3,5,16,0.78); }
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
    .manual-dialog li { margin: 0 0 10px; line-height: 1.45; }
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
    .sr-only {
      position: absolute;
      width: 1px;
      height: 1px;
      padding: 0;
      margin: -1px;
      overflow: hidden;
      clip: rect(0, 0, 0, 0);
      white-space: nowrap;
      border: 0;
    }
    .quizbee-dialog-content { padding: 24px; }
    .quizbee-dialog-title {
      margin-bottom: 10px;
      color: var(--gold);
      font-family: 'Cinzel', serif;
      font-size: 18px;
      font-weight: 700;
      letter-spacing: 0.06em;
    }
    .quizbee-dialog-description {
      margin-bottom: 16px;
      color: var(--text-dim);
      font-size: 14px;
      line-height: 1.5;
    }
    .quizbee-code-input {
      width: 100%;
      min-height: 48px;
      padding: 10px 12px;
      color: #fff;
      background: var(--blue-deep);
      border: 2px solid var(--blue-mid);
      font: 600 20px 'Outfit', sans-serif;
      letter-spacing: 0.3em;
    }
    .quizbee-code-input:focus {
      border-color: var(--gold);
      outline: 2px solid rgba(240,192,48,0.3);
    }
    .quizbee-error {
      min-height: 21px;
      margin-top: 8px;
      color: #ff8b83;
      font-size: 13px;
    }
    .quizbee-dialog-actions {
      display: flex;
      justify-content: flex-end;
      gap: 10px;
      margin-top: 16px;
    }
    .quizbee-dialog-actions button {
      min-height: 44px;
      padding: 9px 14px;
      border: 2px solid var(--gold);
      font: 600 12px 'Outfit', sans-serif;
      letter-spacing: 0.06em;
      cursor: pointer;
    }
    .quizbee-cancel {
      color: var(--text-dim);
      background: var(--blue-mid);
    }
    .quizbee-submit {
      color: var(--blue-deep);
      background: var(--gold);
    }
    .quizbee-dialog-actions button:disabled { cursor: wait; opacity: 0.65; }

    /* ===== PANEL ===== */
    .panel {
      background: var(--blue-dark);
      border: 2px solid var(--blue-mid);
      box-shadow: 4px 4px 0 var(--gold-dim), 0 0 0 1px var(--gold);
      padding: 22px;
      margin-bottom: 22px;
      position: relative;
    }
    .panel::before, .panel::after {
      content: ''; position: absolute; width: 8px; height: 8px; background: var(--gold);
    }
    .panel::before { top: -4px; left: -4px; }
    .panel::after  { top: -4px; right: -4px; }
    .panel .corner-bl, .panel .corner-br {
      position: absolute; width: 8px; height: 8px; background: var(--gold);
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
      content: ''; position: absolute; bottom: 0; left: 0; right: 0; height: 2px;
      background: linear-gradient(90deg, var(--gold), var(--gold-dim), transparent);
    }

    /* ===== TABLE ===== */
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
    .leaderboard-trophy {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      margin-right: 8px;
      font-size: 12px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.04em;
    }
    .leaderboard-trophy.tier-bronze { color: #cd7f32; }
    .leaderboard-trophy.tier-silver { color: #c0c7d1; }
    .leaderboard-trophy.tier-gold { color: #f0c030; }
    .leaderboard-filter-row {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      margin: 0 0 20px;
      padding: 14px;
      background: rgba(9,13,30,0.72);
      border: 2px solid var(--blue-mid);
    }
    .leaderboard-filter-label {
      color: var(--gold);
      font-family: 'Cinzel', serif;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.08em;
    }
    .leaderboard-filter-select {
      width: auto;
      min-width: 150px;
      min-height: 44px;
      margin: 0;
      padding: 9px 38px 9px 12px;
      color: #fff;
      background-color: var(--blue-deep);
      background-image:
        linear-gradient(45deg, transparent 50%, var(--gold) 50%),
        linear-gradient(135deg, var(--gold) 50%, transparent 50%);
      background-position:
        calc(100% - 17px) 50%,
        calc(100% - 12px) 50%;
      background-size: 5px 5px, 5px 5px;
      background-repeat: no-repeat;
      border: 2px solid var(--blue-mid);
      border-radius: 0;
      color-scheme: dark;
      font: 600 14px 'Outfit', sans-serif;
      appearance: none;
      -webkit-appearance: none;
      cursor: pointer;
    }
    .leaderboard-filter-select:focus-visible {
      border-color: var(--gold);
      outline: 2px solid rgba(240,192,48,0.3);
      outline-offset: 2px;
    }
    .leaderboard-filter-select:disabled { opacity: 0.55; cursor: not-allowed; }
    .leaderboard-filter-select option { color: #fff; background: var(--blue-deep); }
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
    .mission-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 12px;
    }
    @media (max-width: 900px) {
      .mission-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 768px) {
      .leaderboard-filter-row { align-items: stretch; flex-direction: column; }
      .leaderboard-filter-label { margin-top: 4px; }
      .leaderboard-filter-select, #studentLeaderboardLoad { width: 100%; max-width: none; }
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

    /* ===== MULTIPLAYER REWARD ===== */
    .reward-card {
      display: flex;
      align-items: center;
      gap: 24px;
    }
    .reward-emblem {
      width: 112px;
      height: 112px;
      flex: 0 0 112px;
      display: grid;
      place-items: center;
      background: var(--blue-deep);
      border: 2px solid var(--blue-mid);
      box-shadow: 3px 3px 0 rgba(0,0,0,0.4);
    }
    .reward-emblem-icon {
      font-size: 58px;
      color: #667085;
      transition: color 0.25s ease;
    }
    .reward-card.tier-bronze .reward-emblem-icon,
    .reward-card.tier-bronze .reward-progress-fill { color: #cd7f32; background-color: #cd7f32; }
    .reward-card.tier-silver .reward-emblem-icon,
    .reward-card.tier-silver .reward-progress-fill { color: #c0c7d1; background-color: #c0c7d1; }
    .reward-card.tier-gold .reward-emblem-icon,
    .reward-card.tier-gold .reward-progress-fill { color: #f0c030; background-color: #f0c030; }
    .reward-card.tier-unranked .reward-progress-fill { background-color: #667085; }
    .reward-tier {
      display: inline-block;
      margin: 0 0 10px;
      padding: 4px 8px;
      border: 1px solid currentColor;
      color: var(--text-dim);
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.08em;
    }
    .reward-card.tier-bronze .reward-tier { color: #cd7f32; }
    .reward-card.tier-silver .reward-tier { color: #c0c7d1; }
    .reward-card.tier-gold .reward-tier { color: #f0c030; }
    .reward-milestone.tier-bronze.is-unlocked { color: #cd7f32; border-color: #cd7f32; }
    .reward-milestone.tier-silver.is-unlocked { color: #c0c7d1; border-color: #c0c7d1; }
    .reward-milestone.tier-gold.is-unlocked { color: #f0c030; border-color: #f0c030; }
    .reward-emblem.tier-bronze { border-color: #cd7f32; }
    .reward-emblem.tier-silver { border-color: #c0c7d1; }
    .reward-emblem.tier-gold { border-color: #f0c030; }
    .reward-details { flex: 1; min-width: 0; }
    .reward-name {
      color: var(--gold);
      font-family: 'Cinzel', serif;
      font-size: 16px;
      font-weight: 700;
      letter-spacing: 0.08em;
      margin-bottom: 6px;
    }
    .reward-caption {
      color: var(--text-dim);
      font-size: 13px;
      margin-bottom: 14px;
    }
    .reward-progress-track {
      height: 14px;
      background: var(--blue-deep);
      border: 2px solid var(--blue-mid);
      margin-bottom: 8px;
      overflow: hidden;
    }
    .reward-progress-fill {
      height: 100%;
      width: var(--win-progress);
      background: var(--gold);
      box-shadow: 0 0 10px rgba(240,192,48,0.5);
      transition: width 0.25s ease;
    }
    .reward-progress-label {
      color: var(--text-dim);
      font-size: 12px;
      letter-spacing: 0.06em;
    }
    .reward-milestones {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin-top: 16px;
    }
    .reward-milestone {
      padding: 6px 9px;
      color: var(--text-muted);
      background: var(--blue-deep);
      border: 1px solid var(--blue-mid);
      font-size: 11px;
      letter-spacing: 0.04em;
    }
    .reward-milestone.is-unlocked {
      color: var(--gold);
      border-color: var(--gold-dim);
    }
    .multiplayer-history {
      margin-top: 28px;
      padding-top: 22px;
      border-top: 1px solid rgba(135, 159, 214, 0.18);
    }
    .multiplayer-history-header {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 16px;
    }
    .multiplayer-history-heading { min-width: 0; }
    .multiplayer-history-eyebrow {
      margin-bottom: 5px;
      color: #8d9cbd;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.14em;
    }
    .multiplayer-history-title {
      margin: 0;
      color: #fff;
      font-family: 'Cinzel', serif;
      font-size: 18px;
      font-weight: 700;
      letter-spacing: 0.035em;
    }
    .multiplayer-history-description {
      margin: 5px 0 0;
      color: var(--text-muted);
      font-size: 12px;
      line-height: 1.5;
    }
    .multiplayer-history-window {
      flex: 0 0 auto;
      padding: 7px 10px;
      color: var(--gold-light);
      background: rgba(240, 192, 48, 0.08);
      border: 1px solid rgba(240, 192, 48, 0.28);
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.08em;
      white-space: nowrap;
    }
    .multiplayer-history-stats {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 10px;
      margin-bottom: 14px;
    }
    .multiplayer-history-stat {
      display: flex;
      align-items: center;
      gap: 11px;
      min-width: 0;
      padding: 12px 14px;
      background: linear-gradient(135deg, rgba(30, 42, 80, 0.7), rgba(9, 13, 30, 0.85));
      border: 1px solid rgba(135, 159, 214, 0.16);
    }
    .multiplayer-history-stat-icon {
      display: grid;
      place-items: center;
      width: 34px;
      height: 34px;
      flex: 0 0 34px;
      color: #a9b5ce;
      background: rgba(169, 181, 206, 0.09);
      border: 1px solid rgba(169, 181, 206, 0.14);
      font-size: 13px;
    }
    .multiplayer-history-stat.is-win .multiplayer-history-stat-icon {
      color: #52dda0;
      background: rgba(39, 174, 96, 0.1);
      border-color: rgba(82, 221, 160, 0.2);
    }
    .multiplayer-history-stat.is-loss .multiplayer-history-stat-icon {
      color: #ff847b;
      background: rgba(192, 57, 43, 0.1);
      border-color: rgba(255, 132, 123, 0.2);
    }
    .multiplayer-history-stat-copy { min-width: 0; }
    .multiplayer-history-stat-value {
      display: block;
      color: #fff;
      font-size: 18px;
      font-weight: 700;
      line-height: 1.1;
    }
    .multiplayer-history-stat-label {
      display: block;
      margin-top: 4px;
      color: #9aa8c5;
      font-size: 9px;
      font-weight: 700;
      letter-spacing: 0.1em;
    }
    .multiplayer-history-list {
      display: grid;
      gap: 9px;
      margin: 0;
      padding: 0;
      list-style: none;
    }
    .multiplayer-history-entry {
      position: relative;
      display: grid;
      grid-template-columns: 42px minmax(0, 1fr) auto;
      align-items: center;
      gap: 13px;
      min-width: 0;
      padding: 11px 14px;
      overflow: hidden;
      background: linear-gradient(100deg, rgba(30, 42, 80, 0.48), rgba(9, 13, 30, 0.78));
      border: 1px solid rgba(135, 159, 214, 0.16);
      border-left: 3px solid #8797b5;
      transition: transform 0.16s ease, border-color 0.16s ease, background 0.16s ease;
    }
    .multiplayer-history-entry:hover {
      transform: translateX(3px);
      background: linear-gradient(100deg, rgba(30, 42, 80, 0.82), rgba(9, 13, 30, 0.92));
      border-color: rgba(169, 181, 206, 0.3);
    }
    .multiplayer-history-entry.is-win { border-left-color: #3acb86; }
    .multiplayer-history-entry.is-loss { border-left-color: #ef625a; }
    .multiplayer-history-entry.is-win:hover { border-color: rgba(82, 221, 160, 0.38); }
    .multiplayer-history-entry.is-loss:hover { border-color: rgba(255, 132, 123, 0.36); }
    .multiplayer-history-icon {
      display: grid;
      place-items: center;
      width: 38px;
      height: 38px;
      color: #a9b5ce;
      background: rgba(169, 181, 206, 0.08);
      border: 1px solid rgba(169, 181, 206, 0.14);
      font-size: 14px;
    }
    .multiplayer-history-entry.is-win .multiplayer-history-icon {
      color: #52dda0;
      background: rgba(39, 174, 96, 0.1);
      border-color: rgba(82, 221, 160, 0.2);
    }
    .multiplayer-history-entry.is-loss .multiplayer-history-icon {
      color: #ff847b;
      background: rgba(192, 57, 43, 0.1);
      border-color: rgba(255, 132, 123, 0.2);
    }
    .multiplayer-history-copy { min-width: 0; }
    .multiplayer-history-result-line {
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 8px;
    }
    .multiplayer-history-result {
      color: #dce5f7;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: 0.1em;
    }
    .multiplayer-history-entry.is-win .multiplayer-history-result { color: #52dda0; }
    .multiplayer-history-entry.is-loss .multiplayer-history-result { color: #ff847b; }
    .multiplayer-history-number {
      color: #7785a3;
      font-size: 9px;
      font-weight: 600;
      letter-spacing: 0.08em;
    }
    .multiplayer-history-detail {
      display: block;
      margin-top: 3px;
      color: #a6b2cb;
      font-size: 11px;
    }
    .multiplayer-history-date {
      display: grid;
      justify-items: end;
      gap: 3px;
      color: #aab5cb;
      font-size: 11px;
      text-align: right;
      white-space: nowrap;
    }
    .multiplayer-history-time {
      color: #7785a3;
      font-size: 10px;
    }
    .multiplayer-history-empty {
      display: flex;
      align-items: center;
      gap: 14px;
      padding: 18px;
      background: linear-gradient(120deg, rgba(30, 42, 80, 0.55), rgba(9, 13, 30, 0.88));
      border: 1px dashed rgba(135, 159, 214, 0.28);
    }
    .multiplayer-history-empty-icon {
      display: grid;
      place-items: center;
      width: 42px;
      height: 42px;
      flex: 0 0 42px;
      color: var(--gold);
      background: rgba(240, 192, 48, 0.08);
      border: 1px solid rgba(240, 192, 48, 0.2);
    }
    .multiplayer-history-empty-title {
      margin: 0 0 4px;
      color: #fff;
      font-size: 13px;
      font-weight: 700;
    }
    .multiplayer-history-empty-copy {
      margin: 0;
      color: var(--text-muted);
      font-size: 11px;
      line-height: 1.5;
    }
    @media (max-width: 600px) {
      .multiplayer-history-header { gap: 8px; }
      .multiplayer-history-title { font-size: 15px; }
      .multiplayer-history-window { padding: 6px 7px; font-size: 9px; }
      .multiplayer-history-stats { gap: 7px; }
      .multiplayer-history-stat { justify-content: center; gap: 7px; padding: 10px 6px; }
      .multiplayer-history-stat-icon { width: 28px; height: 28px; flex-basis: 28px; font-size: 11px; }
      .multiplayer-history-stat-value { font-size: 16px; }
      .multiplayer-history-stat-label { font-size: 8px; letter-spacing: 0.05em; }
      .multiplayer-history-entry { grid-template-columns: 36px minmax(0, 1fr); gap: 10px; padding: 10px; }
      .multiplayer-history-icon { width: 34px; height: 34px; }
      .multiplayer-history-date { grid-column: 2; display: flex; justify-items: initial; justify-self: start; gap: 8px; text-align: left; }
    }
    @media (prefers-reduced-motion: reduce) {
      .multiplayer-history-entry { transition: none; }
      .multiplayer-history-entry:hover { transform: none; }
    }

    /* ===== HAMBURGER BUTTON ===== */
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
      margin-right: 12px;
      touch-action: manipulation;
      -webkit-tap-highlight-color: rgba(240,192,48,0.2);
    }
    .hamburger:hover, .hamburger:focus-visible {
      background: rgba(240,192,0,0.1);
      border-color: var(--gold);
    }
    .hamburger span {
      display: block;
      width: 22px;
      height: 3px;
      background: var(--gold);
      transition: all 0.2s;
    }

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
      .logout-btn { font-size: 11px; padding: 8px 13px; }
    }

    /* ===== MOBILE RESPONSIVE (≤768px) ===== */
    @media (max-width: 768px) {
      .hamburger {
        display: flex;
      }

      .sidebar-mobile-header {
        display: flex;
      }

      .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        bottom: 0;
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
      .nav-btn {
        min-height: 56px;
        padding: 14px 12px;
        font-size: 14px;
        touch-action: manipulation;
        -webkit-tap-highlight-color: rgba(240,192,48,0.2);
      }

      .wrapper { overflow: hidden; }

      .topbar { padding: 8px 10px; flex-wrap: nowrap; gap: 6px; }
      .topbar-brand { flex: 1 1 auto; min-width: 0; gap: 8px; }
      .topbar-brand > div { min-width: 0; }
      .hamburger { width: 40px; height: 40px; flex-basis: 40px; margin-right: 0; }
      .topbar-title { overflow: hidden; font-size: 12px; letter-spacing: 0.04em; text-overflow: ellipsis; white-space: nowrap; }
      .topbar-subtitle { font-size: 11px; display: none; }

      .topbar > div:last-child {
        display: flex;
        flex: 0 0 auto;
        gap: 2px;
        flex-wrap: nowrap;
      }
      .topbar-actions { gap: 2px !important; }
      .header-icon-btn { width: 40px; height: 40px; }
      .profile-toggle { min-height: 40px; padding: 2px; }
      .profile-label { display: none; }
      .topbar .header-popover {
        position: fixed;
        top: calc(env(safe-area-inset-top, 0px) + 62px);
        right: 12px;
        left: 12px;
        width: auto;
        max-width: none;
        max-height: min(65dvh, 420px);
        overflow-y: auto;
        overscroll-behavior: contain;
        -webkit-overflow-scrolling: touch;
      }
      .logout-btn {
        font-size: 10px;
        padding: 7px 10px;
        margin-right: 0;
      }

      .main { padding: 10px; }
      .panel { padding: 16px 14px; margin-bottom: 16px; }
      .panel-title { margin-bottom: 14px; padding-bottom: 10px; }
      .game-modes-panel { padding: 14px 12px; }
      .game-mode-grid { grid-template-columns: 1fr; gap: 10px; max-width: none; margin-bottom: 2px; }
      .game-mode-card { min-height: 72px; flex-direction: row; justify-content: space-between; gap: 12px; padding: 12px 16px; font-size: 13px; text-align: left; }
      .game-mode-card i { font-size: 26px; }

      .pixel-table { font-size: 13px; }
      .pixel-table th, .pixel-table td { padding: 7px 10px; white-space: nowrap; }
      #section-grades > .panel:nth-of-type(2) > p { font-size: 15px !important; padding: 12px 6px !important; }

      .reward-card { align-items: flex-start; gap: 16px; }
      .reward-emblem { width: 80px; height: 80px; flex-basis: 80px; }
      .reward-emblem-icon { font-size: 42px; }
    }

    @media (max-width: 480px) {
      .topbar-title { font-size: clamp(9px, 3vw, 11px); }
      .logout-btn span { display: none; }
      .panel { padding: 14px 11px; }
      .panel-title { font-size: 13px; }
      .logout-btn { font-size: 9px; padding: 6px 8px; }
      .game-modes-panel { padding: 12px 10px; }
      .game-mode-card { min-height: 64px; padding: 10px 13px; }
      .game-mode-card i { font-size: 23px; }
      .quizbee-dialog-content { padding: 20px; }
      .reward-card { gap: 12px; }
      .reward-emblem { width: 64px; height: 64px; flex-basis: 64px; }
      .reward-emblem-icon { font-size: 34px; }
      .reward-name { font-size: 13px; }
      .reward-caption { font-size: 11px; }
    }

    /* ===== NOTES CONTAINER ===== */
    .note-card {
      background: var(--blue-ui);
      border: 2px solid var(--blue-mid);
      padding: 15px;
      margin-bottom: 15px;
      position: relative;
    }
    .note-card.is-unread { border-color: var(--gold-dim); }
    .note-card::after {
      content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%;
      background: var(--gold);
    }
    .note-header {
      font-family: 'Outfit', sans-serif;
      font-size: 12px;
      font-weight: 600;
      color: var(--gold);
      margin-bottom: 8px;
      display: flex;
      justify-content: space-between;
      gap: 12px;
    }
    .note-header > span:last-child { color: var(--text-muted); text-align: right; }
    .note-body {
      font-size: 18px;
      color: rgba(220,230,255,0.9);
      white-space: pre-wrap;
      line-height: 1.4;
    }
    .note-footer {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 12px;
      margin-top: 12px;
    }
    .notes-feedback { margin: 0 0 10px; color: #ff9999; font-size: 12px; }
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
    .pagination-link {
      display: inline-block;
      padding: 6px 10px;
      color: var(--gold);
      background: var(--blue-ui);
      border: 1px solid var(--gold-dim);
      font-size: 11px;
      text-decoration: none;
    }
    .pagination-link:hover,
    .pagination-link:focus-visible { color: var(--blue-deep); background: var(--gold); }
    .pagination-link.is-disabled { opacity: 0.5; cursor: not-allowed; }
    @media (max-width: 480px) {
      .student-pagination { align-items: flex-start; flex-direction: column; }
    }
    .quizbee-attempt {
      margin-bottom: 16px;
      padding: 14px;
      background: var(--blue-ui);
      border: 2px solid var(--blue-mid);
    }
    .quizbee-attempt summary {
      color: var(--gold);
      font-size: 14px;
      font-weight: 700;
      cursor: pointer;
    }
    .quizbee-history-question {
      margin-top: 12px;
      padding: 12px;
      background: var(--blue-deep);
      border-left: 3px solid var(--gold);
      line-height: 1.5;
    }
    .quizbee-history-answer { margin-top: 6px; color: #8ee6a0; }
    .quizbee-history-answer--wrong { color: #ff9999; }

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
    .topbar-title {
      color: var(--gold-light);
      text-shadow: none;
      font-size: 15px;
      letter-spacing: 0.08em;
    }
    .topbar-subtitle { color: var(--text-muted); font-size: 11px; letter-spacing: 0.12em; }
    .topbar-actions { gap: 8px; }
    .header-icon-btn, .profile-toggle {
      border-color: transparent;
      border-radius: 10px;
      transition: color 0.16s ease, background 0.16s ease, border-color 0.16s ease;
    }
    .header-icon-btn:hover, .header-icon-btn[aria-expanded="true"],
    .profile-toggle:hover, .profile-toggle[aria-expanded="true"] {
      color: var(--gold-light);
      background: rgba(245, 200, 75, 0.08);
      border-color: rgba(245, 200, 75, 0.2);
    }
    .profile-avatar {
      color: #10182d;
      background: linear-gradient(145deg, #ffe28a, #e9a92e);
    }
    .header-popover {
      border: 1px solid var(--line);
      border-radius: var(--radius-md);
      background: rgba(12, 21, 43, 0.98);
      box-shadow: 0 20px 50px rgba(0, 0, 0, 0.42);
    }
    .popover-heading { border-color: var(--line); }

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
      min-height: 48px;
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
    .nav-divider {
      height: 1px;
      margin: 7px 10px;
      background: var(--line);
    }

    .main {
      padding: clamp(18px, 3vw, 36px);
      scrollbar-color: #39496e transparent;
    }
    .section { max-width: 1440px; margin: 0 auto; }
    .panel {
      padding: clamp(18px, 2.4vw, 28px);
      margin-bottom: 20px;
      overflow: hidden;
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
    .panel-title::after {
      height: 1px;
      background: linear-gradient(90deg, rgba(245, 200, 75, 0.62), var(--line) 55%, transparent);
    }
    .dashboard-empty-state {
      padding: 18px;
      background: rgba(7, 14, 30, 0.42);
      border: 1px dashed var(--line);
      border-radius: 12px;
      line-height: 1.55;
    }
    .game-modes-panel { padding: clamp(18px, 2.4vw, 28px); }
    .game-modes-title { text-align: left; }
    .game-mode-grid { gap: 14px; max-width: none; }
    .game-mode-card {
      position: relative;
      min-height: 132px;
      gap: 14px;
      padding: 22px;
      overflow: hidden;
      color: #f6d576;
      background: linear-gradient(145deg, rgba(28, 44, 80, 0.92), rgba(15, 26, 52, 0.96));
      border: 1px solid rgba(157, 177, 220, 0.2);
      border-radius: 15px;
      box-shadow: 0 9px 22px rgba(0, 0, 0, 0.18);
      font-family: 'Outfit', sans-serif;
      font-size: 14px;
      letter-spacing: 0.08em;
      transition: transform 0.18s ease, border-color 0.18s ease, background 0.18s ease, box-shadow 0.18s ease;
    }
    .game-mode-card i { color: var(--gold); font-size: 34px; transition: transform 0.18s ease; }
    .game-mode-card:hover, .game-mode-card:focus-visible {
      color: #fff;
      background: linear-gradient(145deg, rgba(41, 61, 105, 0.98), rgba(18, 32, 63, 0.98));
      border-color: rgba(245, 200, 75, 0.58);
      box-shadow: 0 14px 28px rgba(0, 0, 0, 0.28);
      transform: translateY(-3px);
    }
    .game-mode-card:hover i { transform: scale(1.08); }
    .game-mode-card:active { transform: translateY(-1px); }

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
    .leaderboard-rank-gold td, .leaderboard-rank-silver td, .leaderboard-rank-bronze td {
      border-top: 1px solid currentColor;
      border-bottom: 1px solid currentColor;
    }
    .leaderboard-rank-gold td { color: #f5d875; }
    .leaderboard-rank-silver td { color: #d5deef; }
    .leaderboard-rank-bronze td { color: #d89d6a; }

    .leaderboard-filter-row {
      gap: 12px;
      padding: 16px;
      background: rgba(7, 14, 30, 0.48);
      border: 1px solid var(--line);
      border-radius: var(--radius-md);
    }
    .leaderboard-filter-label {
      color: #bac6df;
      font-family: 'Outfit', sans-serif;
      font-size: 10px;
      letter-spacing: 0.1em;
    }
    .leaderboard-filter-select {
      min-height: 44px;
      padding-right: 40px;
      color: #eef2ff;
      background-color: #0b142a;
      border: 1px solid rgba(157, 177, 220, 0.22);
      border-radius: 9px;
      font-size: 13px;
      background-position: calc(100% - 17px) 50%, calc(100% - 12px) 50%;
    }
    .leaderboard-filter-select:focus-visible { border-color: var(--gold); outline-offset: 1px; }
    .leaderboard-load-button {
      min-height: 44px;
      padding: 10px 17px;
      color: #171d2d;
      background: linear-gradient(135deg, #ffe28a, #eeb943);
      border: 1px solid rgba(255, 236, 171, 0.72);
      border-radius: 9px;
      font-size: 10px;
      letter-spacing: 0.07em;
      transition: filter 0.16s ease, transform 0.16s ease;
    }
    .leaderboard-load-button:hover, .leaderboard-load-button:focus-visible {
      color: #171d2d;
      background: linear-gradient(135deg, #ffebaa, #f3c75e);
      filter: brightness(1.04);
      outline: none;
      transform: translateY(-1px);
    }
    .leaderboard-load-button:active { transform: translateY(0); }
    .score-trend-summary {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 0 0 18px;
      padding: 14px 16px;
      background: rgba(7, 14, 30, 0.48);
      border: 1px solid var(--line);
      border-radius: var(--radius-md);
    }
    .score-trend-indicator {
      display: grid;
      flex: 0 0 42px;
      width: 42px;
      height: 42px;
      place-items: center;
      color: #c1cce1;
      background: rgba(157, 177, 220, 0.1);
      border: 1px solid var(--line);
      border-radius: 12px;
      font-size: 19px;
    }
    .score-trend-indicator.is-up { color: #7ce2ac; background: rgba(39, 174, 96, 0.12); }
    .score-trend-indicator.is-down { color: #ff9a9f; background: rgba(192, 57, 43, 0.12); }
    .score-trend-copy { min-width: 0; }
    .score-trend-result { color: #f1f5ff; font-size: 14px; font-weight: 700; }
    .score-trend-caption { margin-top: 3px; color: #aebbd3; font-size: 12px; line-height: 1.45; }
    .score-trend-chart-scroll { overflow-x: auto; }
    .score-trend-chart { display: block; width: 100%; min-width: 540px; height: auto; }
    .score-trend-grid { stroke: rgba(157, 177, 220, 0.16); stroke-width: 1; }
    .score-trend-axis-label { fill: #aebbd3; font: 11px 'Outfit', sans-serif; }
    .score-trend-date-label { fill: #c9d4eb; font: 10px 'Outfit', sans-serif; }
    .score-trend-line { fill: none; stroke: #f5c84b; stroke-width: 3; stroke-linecap: round; stroke-linejoin: round; }
    .score-trend-point { stroke: #0c152b; stroke-width: 3; }
    .score-trend-point--quiz { fill: #73b7ff; }
    .score-trend-point--exam { fill: #f5c84b; }
    .score-trend-legend { display: flex; flex-wrap: wrap; gap: 16px; margin-top: 12px; color: #b4bfd5; font-size: 11px; }
    .score-trend-legend span { display: inline-flex; align-items: center; gap: 7px; }
    .score-trend-legend i { width: 9px; height: 9px; border-radius: 50%; }
    .score-trend-legend .legend-quiz { background: #73b7ff; }
    .score-trend-legend .legend-exam { background: #f5c84b; }
    .badge { padding: 4px 8px; border: 1px solid transparent; border-radius: 999px; box-shadow: none; font-size: 10px; }
    .badge-green { color: #7ce2ac; background: rgba(39, 174, 96, 0.14); border-color: rgba(66, 201, 139, 0.24); }
    .badge-gold, .badge-yellow { color: #f8dc82; background: rgba(240, 192, 48, 0.13); border-color: rgba(245, 200, 75, 0.25); }
    .badge-blue { color: #a9c8ff; background: rgba(75, 125, 215, 0.13); border-color: rgba(126, 167, 240, 0.24); }
    .badge-red { color: #ff9a9f; background: rgba(192, 57, 43, 0.14); border-color: rgba(214, 91, 100, 0.24); }

    .reward-card {
      gap: 22px;
      padding: 18px;
      background: linear-gradient(115deg, rgba(28, 43, 77, 0.68), rgba(8, 16, 34, 0.55));
      border: 1px solid var(--line);
      border-radius: 15px;
    }
    .reward-emblem {
      border-radius: 16px;
      background: radial-gradient(circle, rgba(245, 200, 75, 0.1), rgba(9, 17, 38, 0.9) 72%);
      border-width: 1px;
      box-shadow: inset 0 0 24px rgba(245, 200, 75, 0.04);
    }
    .reward-tier, .reward-milestone { border-radius: 999px; }
    .reward-progress-track { height: 10px; border: 0; border-radius: 999px; }
    .reward-progress-fill { border-radius: inherit; }
    .reward-caption { color: #b4bfd5; line-height: 1.55; }
    .reward-progress-label { color: #c1cce1; }

    .multiplayer-history { border-color: var(--line); }
    .multiplayer-history-stat, .multiplayer-history-entry {
      background: linear-gradient(135deg, rgba(28, 43, 77, 0.54), rgba(9, 16, 34, 0.78));
      border-color: var(--line);
      border-radius: 11px;
    }
    .multiplayer-history-entry { border-left-width: 3px; }
    .multiplayer-history-entry:hover { border-radius: 11px; }
    .multiplayer-history-icon, .multiplayer-history-stat-icon, .multiplayer-history-empty-icon {
      border-radius: 10px;
    }
    .multiplayer-history-window { border-radius: 999px; }
    .multiplayer-history-empty { border-color: rgba(157, 177, 220, 0.25); border-radius: 12px; }

    .note-card {
      padding: 18px 20px;
      background: linear-gradient(135deg, rgba(28, 43, 77, 0.58), rgba(9, 16, 34, 0.78));
      border: 1px solid var(--line);
      border-radius: var(--radius-md);
      transition: border-color 0.16s ease, background 0.16s ease;
    }
    .note-card:hover { border-color: rgba(157, 177, 220, 0.3); }
    .note-card.is-unread { border-color: rgba(245, 200, 75, 0.36); }
    .note-card::after { width: 3px; border-radius: var(--radius-md) 0 0 var(--radius-md); }
    .note-header { align-items: flex-start; color: #f3d87c; }
    .note-header > span:last-child { color: #8f9db8; font-size: 11px; }
    .note-body { color: #e1e7f4; font-size: 15px; line-height: 1.65; }
    .note-action, .pagination-link {
      border-radius: 8px;
      transition: color 0.16s ease, background 0.16s ease, border-color 0.16s ease;
    }
    .note-action { border-color: rgba(245, 200, 75, 0.32); }
    .pagination-link { padding: 8px 12px; border-color: var(--line); }
    .student-pagination { color: #a7b3cd; }
    .quizbee-attempt {
      padding: 0;
      background: rgba(9, 17, 38, 0.58);
      border: 1px solid var(--line);
      border-radius: 12px;
      overflow: hidden;
    }
    .quizbee-attempt summary {
      padding: 16px 18px;
      color: #f2d579;
      background: rgba(255, 255, 255, 0.025);
      font-size: 13px;
      letter-spacing: 0.025em;
    }
    .quizbee-attempt[open] summary { border-bottom: 1px solid var(--line); }
    .quizbee-history-question {
      margin: 12px;
      background: rgba(23, 36, 67, 0.78);
      border-left-color: var(--gold);
      border-radius: 0 9px 9px 0;
      color: #dce4f4;
    }
    .quizbee-dialog, .manual-dialog {
      background: #101b36;
      border: 1px solid rgba(245, 200, 75, 0.48);
      border-radius: 16px;
      box-shadow: 0 24px 70px rgba(0, 0, 0, 0.52);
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
      .game-mode-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 10px; }
      .game-mode-card { min-height: 100px; flex-direction: column; justify-content: center; gap: 10px; padding: 14px 9px; text-align: center; }
      .game-mode-card i { font-size: 26px; }
      .panel { padding: 20px; }
      .panel-title { font-size: 16px; }
      .leaderboard-filter-row { align-items: stretch; }
      .leaderboard-filter-row .leaderboard-load-button { width: 100%; }
      .reward-card { padding: 14px; }
    }
    @media (max-width: 540px) {
      .main { padding: 12px; }
      .mission-grid { grid-template-columns: 1fr; }
      .panel { padding: 17px 14px; margin-bottom: 14px; border-radius: 14px; }
      .panel-title { padding-bottom: 12px; margin-bottom: 16px; font-size: 14px; }
      .game-modes-panel { padding: 16px 13px; }
      .game-mode-grid { grid-template-columns: 1fr; gap: 9px; }
      .game-mode-card { min-height: 64px; flex-direction: row; justify-content: space-between; padding: 12px 16px; font-size: 12px; text-align: left; }
      .game-mode-card i { font-size: 22px; }
      .pixel-table { min-width: 620px; font-size: 12px; }
      .pixel-table th, .pixel-table td { padding: 10px; }
      .reward-card { align-items: flex-start; gap: 12px; padding: 12px; }
      .reward-emblem { width: 58px; height: 58px; flex-basis: 58px; }
      .reward-emblem-icon { font-size: 30px; }
      .reward-name { font-size: 12px; }
      .reward-caption { font-size: 11px; }
      .note-header { flex-direction: column; gap: 5px; }
      .note-header > span:last-child { text-align: left; }
      .note-body { font-size: 14px; }
      .student-pagination-controls { flex-wrap: wrap; }
      .multiplayer-history { margin-top: 20px; padding-top: 18px; }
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

  <div class="topbar">
    <div class="topbar-brand">
      <button class="hamburger" id="hamburgerBtn" onclick="toggleSidebar()" aria-label="Menu" aria-controls="sidebar" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
      <div>
        <div class="topbar-title">⚔ CLASH OF SUBJECT</div>
        <div class="topbar-subtitle">STUDENT PORTAL — {{ strtoupper(session('user_name', 'Student')) }}</div>
      </div>
    </div>
    <div class="topbar-actions">
      <div class="header-menu">
        <button type="button" class="header-icon-btn" id="notificationToggle" aria-label="Notifications{{ $unreadNotes ? ', ' . $unreadNotes . ' unread teacher messages' : '' }}" aria-controls="notificationPopover" aria-expanded="false" onclick="toggleHeaderMenu('notificationPopover', this)">
          <i class="fas fa-bell" aria-hidden="true"></i>
          @if($unreadNotes > 0)
            <span class="notification-count" id="notificationCount" aria-hidden="true">{{ $unreadNotes > 99 ? '99+' : $unreadNotes }}</span>
          @endif
        </button>
        <div class="header-popover" id="notificationPopover" role="region" aria-label="Teacher note notifications" data-note-read-url="{{ url('/student/notes') }}" data-read-all-url="{{ route('student.notes.read-all') }}" hidden>
          <div class="popover-heading">NOTIFICATIONS</div>
          <div class="notification-summary">
            <span id="notificationSummary">{{ $unreadNotes }} unread {{ \Illuminate\Support\Str::plural('message', $unreadNotes) }}</span>
            @if($unreadNotes > 0)
              <button type="button" class="note-action" id="markAllNotesRead" onclick="markAllTeacherNotesRead(this)">Mark all read</button>
            @endif
          </div>
          @forelse($notificationNotes as $note)
            <div class="notification-item {{ $note->read_at ? '' : 'is-unread' }}" data-note-id="{{ $note->id }}">
              <div class="notification-author">NOTE FROM {{ strtoupper($note->teacher_first . ' ' . $note->teacher_last) }}</div>
              <div class="notification-message">{{ $note->note }}</div>
              <div class="notification-meta">
                <span class="notification-state" data-note-state>{{ $note->read_at ? 'Read' : 'Unread' }}</span>
                @if(!$note->read_at)
                  <button type="button" class="note-action" data-note-read-button onclick="markTeacherNoteRead(this)">Mark read</button>
                @endif
              </div>
            </div>
          @empty
            <p class="notification-empty">No teacher notes right now.</p>
          @endforelse
          <p class="notification-feedback" id="notificationFeedback" role="status" aria-live="polite"></p>
          @if($notes->total() > 0)
            <button type="button" class="popover-link" onclick="showSection('notes', document.getElementById('teacherNotesNav')); closeHeaderMenus();">VIEW ALL TEACHER NOTES</button>
          @endif
        </div>
      </div>
      <button type="button" class="header-icon-btn" aria-label="Open student system manual" aria-haspopup="dialog" aria-controls="systemManual" onclick="document.getElementById('systemManual').showModal()">
        <span aria-hidden="true">?</span>
      </button>
      <div class="header-menu">
        <button type="button" class="profile-toggle" id="profileToggle" aria-label="Student account menu" aria-controls="profilePopover" aria-expanded="false" onclick="toggleHeaderMenu('profilePopover', this)">
          <span class="profile-avatar" aria-hidden="true">{{ strtoupper(substr(session('user_full_name', session('user_name', 'Student')), 0, 1)) }}</span>
          <span class="profile-label">Student</span>
          <i class="fas fa-chevron-down" aria-hidden="true"></i>
        </button>
        <div class="header-popover" id="profilePopover" role="region" aria-label="Student account" hidden>
          <div class="popover-heading">STUDENT ACCOUNT</div>
          <div class="profile-detail">
            <span class="profile-detail-label">Signed in as</span>
            <strong>{{ session('user_full_name', session('user_name', 'Student')) }}</strong>
          </div>
          <div class="profile-detail">
            <span class="profile-detail-label">Section</span>
            <strong>{{ $studentProfile->section ?: 'Not assigned' }}</strong>
          </div>
          <div class="profile-detail">
            <span class="profile-detail-label">LRN</span>
            <strong>{{ $studentProfile->lrn ?: 'Not provided' }}</strong>
          </div>
          <a href="{{ route('logout') }}" class="profile-logout"><i class="fas fa-sign-out-alt" aria-hidden="true"></i> LOG OUT</a>
        </div>
      </div>
    </div>
  </div>

  <div class="wrapper">
    <nav class="sidebar" id="sidebar">
      <div class="sidebar-mobile-header">
        <span class="sidebar-mobile-title">⚔ MENU</span>
        <button type="button" class="sidebar-close-btn" onclick="closeSidebar()" aria-label="Close menu">&times;</button>
      </div>
      <button class="nav-btn {{ $activeSection === 'grades' ? 'active' : '' }}" onclick="showSection('grades', this)">
        <i class="fas fa-gamepad"></i>GAME &amp; GRADES
      </button>
      <div class="nav-divider"></div>
      <button class="nav-btn" onclick="showSection('missions', this)">
        <i class="fas fa-scroll"></i>MISSIONS
        <span style="margin-left:auto;background:rgba(245,200,75,0.14);color:var(--gold);border-radius:999px;padding:2px 7px;font-size:10px;">{{ $missionPoints }}</span>
      </button>
      <div class="nav-divider"></div>
      <button class="nav-btn" onclick="showSection('quizbee-history', this)">
        <i class="fas fa-clipboard-list"></i>QUIZBEE HISTORY
      </button>
      <div class="nav-divider"></div>
      <button class="nav-btn" onclick="showSection('leaderboard', this)">
        <i class="fas fa-trophy"></i>LEADERBOARD
      </button>
      <div class="nav-divider"></div>
      <button class="nav-btn {{ $activeSection === 'notes' ? 'active' : '' }}" id="teacherNotesNav" onclick="showSection('notes', this)">
        <i class="fas fa-envelope"></i>TEACHER NOTES
      </button>
    </nav>

    <main class="main">
      <!-- ===== GAME AND GRADES SECTION ===== -->
      <section id="section-grades" class="section {{ $activeSection === 'grades' ? 'active' : '' }}">
        <div class="panel game-modes-panel">
          <div class="corner-bl"></div><div class="corner-br"></div>
          <div class="panel-title game-modes-title">GAME MODES</div>
          <div class="game-mode-grid">
            <a href="{{ route('general.knowledge.play') }}" class="game-mode-card">
              <span>GK ARENA</span>
              <i class="fas fa-brain" aria-hidden="true"></i>
            </a>
            <button type="button" class="game-mode-card" onclick="enterQuizBee()">
              <span>QUIZBEE</span>
              <i class="fas fa-key" aria-hidden="true"></i>
            </button>
            <a href="{{ route('gameplay', ['uid' => session('user_id')]) }}" class="game-mode-card">
              <span>GAMEPLAY</span>
              <i class="fas fa-gamepad" aria-hidden="true"></i>
            </a>
          </div>
        </div>

        @php
          $multiplayerWins = (int) ($multiplayerWins ?? 0);
          $winProgress = min(100, ($multiplayerWins / 20) * 100);
          $badgeTier = $multiplayerWins >= 20 ? 'gold' : ($multiplayerWins >= 15 ? 'silver' : ($multiplayerWins >= 10 ? 'bronze' : 'unranked'));
        @endphp
        <div class="panel">
          <div class="corner-bl"></div><div class="corner-br"></div>
          <div class="panel-title">⚔ MULTIPLAYER REWARD</div>
          <div class="reward-card tier-{{ $badgeTier }}" style="--win-progress: {{ $winProgress }}%;">
            <div class="reward-emblem tier-{{ $badgeTier }}" role="img" aria-label="{{ $badgeTier === 'unranked' ? 'Unranked' : ucfirst($badgeTier) }} multiplayer trophy badge">
              <i class="fas fa-trophy reward-emblem-icon" aria-hidden="true"></i>
            </div>
            <div class="reward-details">
              <div class="reward-name">VICTORY BADGE</div>
              <p class="reward-caption">Earn trophy points by winning multiplayer matches. Each loss costs 1 point.</p>
              <span class="reward-tier">{{ $badgeTier === 'unranked' ? 'NO TIER YET' : strtoupper($badgeTier) . ' TROPHY' }}</span>
              <div
                class="reward-progress-track"
                role="progressbar"
                aria-label="Progress toward the multiplayer victory badge"
                aria-valuemin="0"
                aria-valuemax="20"
                aria-valuenow="{{ min(20, $multiplayerWins) }}"
              >
                <div class="reward-progress-fill"></div>
              </div>
              <div class="reward-progress-label">{{ $multiplayerWins }} / 20 TROPHY POINTS · {{ $winProgress }}%</div>
              <div class="reward-milestones" aria-label="Badge milestones">
                @foreach ([10 => 'bronze', 15 => 'silver', 20 => 'gold'] as $milestone => $tier)
                  <span class="reward-milestone tier-{{ $tier }} {{ $multiplayerWins >= $milestone ? 'is-unlocked' : '' }}">
                    {{ $milestone }} POINTS{{ $multiplayerWins >= $milestone ? ' · ' . strtoupper($tier) : '' }}
                  </span>
                @endforeach
              </div>
            </div>
          </div>
          <div class="multiplayer-history">
            @php
              $recentMatchCount = $multiplayerHistory->count();
              $recentMatchWins = $multiplayerHistory->where('result', 'win')->count();
              $recentMatchLosses = $multiplayerHistory->where('result', 'loss')->count();
            @endphp
            <div class="multiplayer-history-header">
              <div class="multiplayer-history-heading">
                <div class="multiplayer-history-eyebrow">ARENA ACTIVITY</div>
                <h3 class="multiplayer-history-title">Your match history</h3>
                <p class="multiplayer-history-description">Your latest multiplayer results, newest first.</p>
              </div>
              <span class="multiplayer-history-window">{{ $multiplayerHistory->total() }} TOTAL MATCHES</span>
            </div>
            @if($recentMatchCount > 0)
              <div class="multiplayer-history-stats" aria-label="Summary of your recent matches">
                <div class="multiplayer-history-stat">
                  <span class="multiplayer-history-stat-icon"><i class="fas fa-gamepad" aria-hidden="true"></i></span>
                  <span class="multiplayer-history-stat-copy">
                    <span class="multiplayer-history-stat-value">{{ $recentMatchCount }}</span>
                    <span class="multiplayer-history-stat-label">MATCHES</span>
                  </span>
                </div>
                <div class="multiplayer-history-stat is-win">
                  <span class="multiplayer-history-stat-icon"><i class="fas fa-trophy" aria-hidden="true"></i></span>
                  <span class="multiplayer-history-stat-copy">
                    <span class="multiplayer-history-stat-value">{{ $recentMatchWins }}</span>
                    <span class="multiplayer-history-stat-label">WINS</span>
                  </span>
                </div>
                <div class="multiplayer-history-stat is-loss">
                  <span class="multiplayer-history-stat-icon"><i class="fas fa-shield-alt" aria-hidden="true"></i></span>
                  <span class="multiplayer-history-stat-copy">
                    <span class="multiplayer-history-stat-value">{{ $recentMatchLosses }}</span>
                    <span class="multiplayer-history-stat-label">LOSSES</span>
                  </span>
                </div>
              </div>
              <ol class="multiplayer-history-list" aria-label="Matches {{ $multiplayerHistory->firstItem() }} through {{ $multiplayerHistory->lastItem() }} of {{ $multiplayerHistory->total() }}">
                @foreach($multiplayerHistory as $match)
                  @php
                    $matchDate = \Carbon\Carbon::parse($match->created_at, 'UTC')->setTimezone('Asia/Manila');
                    $isMatchWin = $match->result === 'win';
                    $matchNumber = $multiplayerHistory->total() - $multiplayerHistory->firstItem() + 1 - $loop->index;
                  @endphp
                  <li class="multiplayer-history-entry {{ $isMatchWin ? 'is-win' : 'is-loss' }}">
                    <span class="multiplayer-history-icon" aria-hidden="true">
                      <i class="fas {{ $isMatchWin ? 'fa-trophy' : 'fa-shield-alt' }}"></i>
                    </span>
                    <span class="multiplayer-history-copy">
                      <span class="multiplayer-history-result-line">
                        <span class="multiplayer-history-result">{{ $isMatchWin ? 'VICTORY' : 'DEFEAT' }}</span>
                        <span class="multiplayer-history-number">MATCH {{ str_pad((string) $matchNumber, 2, '0', STR_PAD_LEFT) }}</span>
                      </span>
                      <span class="multiplayer-history-detail">{{ $isMatchWin ? 'You won this match' : 'You lost this match' }}</span>
                    </span>
                    <time class="multiplayer-history-date" datetime="{{ $matchDate->toIso8601String() }}">
                      <span>{{ $matchDate->format('M d, Y') }}</span>
                      <span class="multiplayer-history-time">{{ $matchDate->format('g:i A') }}</span>
                    </time>
                  </li>
                @endforeach
              </ol>
              @if($multiplayerHistory->hasPages())
                <nav class="student-pagination" aria-label="Match history pagination">
                  <span>Showing {{ $multiplayerHistory->firstItem() }}–{{ $multiplayerHistory->lastItem() }} of {{ $multiplayerHistory->total() }} matches</span>
                  <div class="student-pagination-controls">
                    @if($multiplayerHistory->onFirstPage())
                      <span class="pagination-link is-disabled" aria-disabled="true">Previous</span>
                    @else
                      <a class="pagination-link" href="{{ $multiplayerHistory->previousPageUrl() }}">Previous</a>
                    @endif
                    <span>Page {{ $multiplayerHistory->currentPage() }} of {{ $multiplayerHistory->lastPage() }}</span>
                    @if($multiplayerHistory->hasMorePages())
                      <a class="pagination-link" href="{{ $multiplayerHistory->nextPageUrl() }}">Next</a>
                    @else
                      <span class="pagination-link is-disabled" aria-disabled="true">Next</span>
                    @endif
                  </div>
                </nav>
              @endif
            @else
              <div class="multiplayer-history-empty">
                <span class="multiplayer-history-empty-icon"><i class="fas fa-flag-checkered" aria-hidden="true"></i></span>
                <div>
                  <div class="multiplayer-history-empty-title">
                    {{ $multiplayerWins > 0 ? 'Your arena history starts here' : 'Ready for your first match?' }}
                  </div>
                  <p class="multiplayer-history-empty-copy">
                    @if($multiplayerWins > 0)
                      Your trophy points were saved without individual match details, so earlier matches can't be listed. New results will appear here.
                    @else
                      Play a multiplayer match and your wins and defeats will be recorded here.
                    @endif
                  </p>
                </div>
              </div>
            @endif
          </div>
        </div>

        <div class="panel">
          <div class="corner-bl"></div><div class="corner-br"></div>
          <div class="panel-title">📈 SCORE PROGRESS</div>
          <form class="leaderboard-filter-row" method="GET" action="{{ route('student.dashboard') }}">
            <input type="hidden" name="section" value="grades">
            <input type="hidden" name="subject" value="{{ $selectedGradeSubject }}">
            <input type="hidden" name="type" value="{{ $selectedGradeType }}">
            <label class="leaderboard-filter-label" for="trendSubjectFilter">SUBJECT</label>
            <select class="leaderboard-filter-select" id="trendSubjectFilter" name="trend_subject">
              @forelse($trendSubjects as $subject)
                <option value="{{ $subject }}" {{ $selectedTrendSubject === $subject ? 'selected' : '' }}>{{ strtoupper($subject) }}</option>
              @empty
                <option value="">No quiz or exam scores</option>
              @endforelse
            </select>
            <button type="submit" class="leaderboard-load-button" {{ $trendSubjects->isEmpty() ? 'disabled' : '' }}>UPDATE CHART</button>
          </form>

          @if($scoreTrend->isNotEmpty())
            @php
              $trendPolyline = $trendChartPoints->map(fn ($point) => $point['x'] . ',' . $point['y'])->implode(' ');
            @endphp
            <div class="score-trend-summary" role="status" aria-live="polite">
              <span class="score-trend-indicator {{ $trendChange === null ? '' : ($trendChange > 0 ? 'is-up' : ($trendChange < 0 ? 'is-down' : '')) }}" aria-hidden="true">
                {{ $trendChange === null ? '•' : ($trendChange > 0 ? '↗' : ($trendChange < 0 ? '↘' : '→')) }}
              </span>
              <div class="score-trend-copy">
                <div class="score-trend-result">
                  @if($trendChange === null)
                    Need another result to show your progress
                  @elseif($trendChange > 0)
                    Improved by {{ number_format($trendChange, 2) }} percentage points
                  @elseif($trendChange < 0)
                    Down {{ number_format(abs($trendChange), 2) }} percentage points
                  @else
                    No change from your previous result
                  @endif
                </div>
                <p class="score-trend-caption">
                  @if($trendChange !== null)
                    Comparing your latest {{ strtolower($scoreTrend->last()->type) }} with the previous quiz or exam in {{ strtoupper($selectedTrendSubject) }}.
                  @else
                    Your next quiz or exam in {{ strtoupper($selectedTrendSubject) }} will be compared with this score.
                  @endif
                  The chart shows your {{ $scoreTrend->count() }} most recent results.
                </p>
              </div>
            </div>
            <div class="score-trend-chart-scroll">
              <svg class="score-trend-chart" viewBox="0 0 800 238" role="img" aria-labelledby="studentScoreTrendTitle studentScoreTrendDescription">
                <title id="studentScoreTrendTitle">{{ strtoupper($selectedTrendSubject) }} quiz and exam score trend</title>
                <desc id="studentScoreTrendDescription">A line chart showing the percentage of correct answers for recent quizzes and exams, from oldest to newest.</desc>
                @foreach([100, 75, 50, 25, 0] as $tick)
                  @php $tickY = 190 - ($tick * 1.6); @endphp
                  <line class="score-trend-grid" x1="56" y1="{{ $tickY }}" x2="770" y2="{{ $tickY }}" />
                  <text class="score-trend-axis-label" x="48" y="{{ $tickY + 4 }}" text-anchor="end">{{ $tick }}%</text>
                @endforeach
                @if($scoreTrend->count() > 1)
                  <polyline class="score-trend-line" points="{{ $trendPolyline }}" />
                @endif
                @foreach($trendChartPoints as $point)
                  <circle class="score-trend-point {{ $point['type'] === 'EXAM' ? 'score-trend-point--exam' : 'score-trend-point--quiz' }}" cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="6">
                    <title>{{ $point['type'] }} · {{ $point['label'] }} · {{ number_format($point['percent'], 2) }}% · Q{{ $point['quarter'] }} / #{{ $point['sequence'] }}</title>
                  </circle>
                  <text class="score-trend-date-label" x="{{ $point['x'] }}" y="218" text-anchor="middle">{{ $point['label'] }}</text>
                @endforeach
              </svg>
            </div>
            <div class="score-trend-legend" aria-hidden="true">
              <span><i class="legend-quiz"></i>QUIZ</span>
              <span><i class="legend-exam"></i>EXAM</span>
            </div>
          @else
            <p class="dashboard-empty-state">Quiz and exam results for this subject will appear here after you complete one.</p>
          @endif

          <div class="panel-title">🏆 MY GRADES</div>
          <form class="leaderboard-filter-row" method="GET" action="{{ route('student.dashboard') }}">
            <input type="hidden" name="section" value="grades">
            <input type="hidden" name="trend_subject" value="{{ $selectedTrendSubject }}">
            <label class="leaderboard-filter-label" for="gradeSubjectFilter">SUBJECT</label>
            <select class="leaderboard-filter-select" id="gradeSubjectFilter" name="subject">
              <option value="">All subjects</option>
              @foreach($gradeSubjects as $subject)
                <option value="{{ $subject }}" {{ $selectedGradeSubject === $subject ? 'selected' : '' }}>{{ strtoupper($subject) }}</option>
              @endforeach
            </select>
            <label class="leaderboard-filter-label" for="gradeTypeFilter">TYPE</label>
            <select class="leaderboard-filter-select" id="gradeTypeFilter" name="type">
              <option value="">All types</option>
              <option value="quiz" {{ $selectedGradeType === 'quiz' ? 'selected' : '' }}>QUIZ</option>
              <option value="exam" {{ $selectedGradeType === 'exam' ? 'selected' : '' }}>EXAM</option>
              <option value="grade" {{ $selectedGradeType === 'grade' ? 'selected' : '' }}>GRADE</option>
            </select>
            <button type="submit" class="leaderboard-load-button">FILTER GRADES</button>
          </form>
          @if($scores->count() > 0)
            <div class="table-scroll"><table class="pixel-table">
              <thead>
                <tr>
                  <th>SUBJECT</th>
                  <th>TYPE</th>
                  <th>QTR / NO.</th>
                  <th>SCORE</th>
                  <th>DATE</th>
                </tr>
              </thead>
              <tbody>
                @foreach($scores as $score)
                  @php
                    $pct = $score->percent;
                    $badgeCls = $pct >= 86 ? 'badge-green' : ($pct >= 75 ? 'badge-yellow' : 'badge-red');
                    $typeColor = $score->type === 'exam' || $score->type === 'grade' ? 'badge-gold' : 'badge-blue';
                  @endphp
                  <tr>
                    <td>{{ strtoupper($score->subject) }}</td>
                    <td><span class="badge {{ $typeColor }}">{{ strtoupper($score->type) }}</span></td>
                    <td>Q{{ $score->quarter }} / #{{ $score->sequence_number }}</td>
                    <td><span class="badge {{ $badgeCls }}">{{ $score->correct }}/{{ $score->total }} ({{ $pct }}%)</span></td>
                    <td style="font-size:14px; color:var(--text-muted);">{{ \Carbon\Carbon::parse($score->created_at)->format('M d, Y') }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table></div>
            @if($scores->hasPages())
              <nav class="student-pagination" aria-label="Grades pagination">
                <span>Showing {{ $scores->firstItem() }}–{{ $scores->lastItem() }} of {{ $scores->total() }} grades</span>
                <div class="student-pagination-controls">
                  @if($scores->onFirstPage())
                    <span class="pagination-link is-disabled" aria-disabled="true">Previous</span>
                  @else
                    <a class="pagination-link" href="{{ $scores->previousPageUrl() }}">Previous</a>
                  @endif
                  <span>Page {{ $scores->currentPage() }} of {{ $scores->lastPage() }}</span>
                  @if($scores->hasMorePages())
                    <a class="pagination-link" href="{{ $scores->nextPageUrl() }}">Next</a>
                  @else
                    <span class="pagination-link is-disabled" aria-disabled="true">Next</span>
                  @endif
                </div>
              </nav>
            @endif
          @else
            <p class="dashboard-empty-state" style="color:var(--text-muted); font-size:18px; text-align:center; padding: 20px;">
              {{ $selectedGradeSubject !== '' || $selectedGradeType !== '' ? 'No grades match these filters.' : 'No grades available yet.' }}
            </p>
          @endif
        </div>
      </section>

      <section id="section-missions" class="section">
        <div class="panel">
          <div class="corner-bl"></div><div class="corner-br"></div>
          <div class="panel-title">DAILY MISSIONS</div>

          <div style="display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:18px;">
            <div>
              <div style="color:var(--text-muted);font-size:11px;letter-spacing:0.12em;">MISSION POINTS</div>
              <div style="color:var(--gold);font-family:'Cinzel',serif;font-size:30px;font-weight:700;">{{ $missionPoints }}</div>
            </div>
            <div style="min-width:160px;padding:12px 16px;border:1px solid rgba(245,200,75,0.28);border-radius:12px;background:rgba(245,200,75,0.08);text-align:center;">
              <div style="color:var(--text-muted);font-size:10px;letter-spacing:0.12em;">DAILY LOGIN STREAK</div>
              <div style="color:#fff;font-size:20px;font-weight:700;">{{ $missionStreak }} day{{ $missionStreak === 1 ? '' : 's' }}</div>
            </div>
          </div>

          <div id="missionFeedback" role="status" aria-live="polite" style="display:none;margin-bottom:12px;padding:10px 12px;border-radius:8px;background:rgba(245,200,75,0.1);color:var(--gold);"></div>

          <div class="mission-grid">
            @foreach($missions as $mission)
              <article data-mission-card="{{ $mission->key }}" style="padding:16px;border:1px solid var(--line);border-radius:14px;background:linear-gradient(135deg,rgba(28,43,77,0.58),rgba(9,16,34,0.78));">
                <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:10px;">
                  <span style="display:grid;place-items:center;width:42px;height:42px;border-radius:50%;background:rgba(245,200,75,0.1);border:1px solid rgba(245,200,75,0.28);color:var(--gold);">
                    <i class="fas {{ $mission->icon }}" aria-hidden="true"></i>
                  </span>
                  <span style="color:var(--gold);font-size:11px;font-weight:700;">+{{ $mission->reward }} XP</span>
                </div>
                <h3 style="margin:14px 0 6px;font-family:'Cinzel',serif;font-size:15px;color:#eff3ff;">{{ $mission->title }}</h3>
                <p style="min-height:38px;margin:0;color:var(--text-muted);font-size:12px;line-height:1.55;">{{ $mission->description }}</p>
                <div style="margin-top:14px;height:7px;overflow:hidden;border-radius:999px;background:#091126;border:1px solid var(--line);">
                  <div style="width:{{ $mission->progress_percent }}%;height:100%;border-radius:inherit;background:{{ $mission->completed ? '#27ae60' : '#f5c84b' }};"></div>
                </div>
                <div style="display:flex;align-items:center;justify-content:space-between;gap:8px;margin-top:8px;">
                  <span style="color:var(--text-dim);font-size:11px;">{{ $mission->progress }} / {{ $mission->target }}</span>
                  @if($mission->claimed)
                    <span style="color:#7ce2ac;font-size:11px;font-weight:700;">CLAIMED</span>
                  @elseif($mission->completed)
                    <button type="button" class="pixel-btn" style="padding:7px 10px;font-size:10px;" data-claim-mission="{{ $mission->key }}">CLAIM</button>
                  @else
                    <span style="color:var(--text-muted);font-size:11px;">IN PROGRESS</span>
                  @endif
                </div>
              </article>
            @endforeach
          </div>

          <div style="margin-top:30px;">
            <div class="panel-title" style="margin-bottom:14px;">CHARACTER UNLOCKS</div>
            <p style="margin:-4px 0 16px;color:var(--text-muted);font-size:13px;">
              Earn mission points to unlock new heroes. {{ $missionPoints }} points earned.
            </p>
            <div class="mission-grid">
              @foreach($characterUnlocks as $character)
                <article style="padding:16px;border:1px solid {{ $character->unlocked ? 'rgba(66,201,139,0.42)' : 'var(--line)' }};border-radius:14px;background:{{ $character->unlocked ? 'linear-gradient(135deg,rgba(39,174,96,0.12),rgba(9,16,34,0.78))' : 'linear-gradient(135deg,rgba(28,43,77,0.42),rgba(9,16,34,0.78))' }};">
                  <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;">
                    <span style="display:grid;place-items:center;width:44px;height:44px;border-radius:50%;background:{{ $character->unlocked ? 'rgba(66,201,139,0.12)' : 'rgba(255,255,255,0.04)' }};border:1px solid {{ $character->unlocked ? 'rgba(66,201,139,0.4)' : 'var(--line)' }};color:{{ $character->unlocked ? '#7ce2ac' : 'var(--text-muted)' }};">
                      <i class="fas {{ $character->icon }}" aria-hidden="true"></i>
                    </span>
                    <span style="font-size:10px;font-weight:700;letter-spacing:0.1em;color:{{ $character->unlocked ? '#7ce2ac' : 'var(--text-muted)' }};">
                      {{ $character->unlocked ? 'UNLOCKED' : 'LOCKED' }}
                    </span>
                  </div>
                  <h3 style="margin:14px 0 6px;font-family:'Cinzel',serif;font-size:16px;color:#eff3ff;">{{ $character->name }}</h3>
                  <p style="min-height:36px;margin:0;color:var(--text-muted);font-size:12px;">{{ $character->description }}</p>
                  <div style="margin-top:14px;height:7px;overflow:hidden;border-radius:999px;background:#091126;border:1px solid var(--line);">
                    <div style="width:{{ $character->progress_percent }}%;height:100%;border-radius:inherit;background:{{ $character->unlocked ? '#42c98b' : '#f5c84b' }};"></div>
                  </div>
                  <div style="margin-top:8px;color:var(--text-dim);font-size:11px;">
                    {{ $missionPoints }} / {{ $character->points_required }} MISSION POINTS
                  </div>
                </article>
              @endforeach
            </div>
          </div>
        </div>
      </section>

      <section id="section-quizbee-history" class="section">
        <div class="panel">
          <div class="corner-bl"></div><div class="corner-br"></div>
          <div class="panel-title">🐝 QUIZBEE HISTORY</div>
          <p style="color:var(--text-muted);font-size:14px;margin-bottom:18px;">Review the questions you answered and their correct answers.</p>
          @unless($quizbeeHistoryAvailable)
            <p class="dashboard-empty-state" style="color:var(--text-muted);font-size:16px;text-align:center;padding:20px;">Quizbee history is temporarily unavailable while the site is being updated. Please try again later.</p>
          @else
          @forelse($quizbeeAttempts as $attemptQuestions)
            @php($firstAnswer = $attemptQuestions->first())
            <details class="quizbee-attempt">
              <summary>SESSION · {{ \Carbon\Carbon::parse($firstAnswer->started_at)->format('M d, Y H:i') }} · {{ $attemptQuestions->count() }} QUESTION(S)</summary>
              @foreach($attemptQuestions as $index => $answer)
                <article class="quizbee-history-question">
                  <strong>{{ $index + 1 }}. {{ strtoupper($answer->subject) }}</strong>
                  <p style="margin-top:6px;">{{ $answer->question }}</p>
                  @if($answer->student_answer_key !== null)
                    <p class="quizbee-history-answer {{ $answer->is_correct ? '' : 'quizbee-history-answer--wrong' }}">
                      <strong>Your answer ({{ $answer->is_correct ? 'correct' : 'incorrect' }}) ({{ $answer->student_answer_key }}):</strong> {{ $answer->student_answer_text }}
                    </p>
                  @endif
                  <p class="quizbee-history-answer"><strong>Correct answer ({{ $answer->correct_answer_key }}):</strong> {{ $answer->correct_answer_text }}</p>
                </article>
              @endforeach
            </details>
          @empty
            <p class="dashboard-empty-state" style="color:var(--text-muted);font-size:16px;text-align:center;padding:20px;">Your answered Quizbee questions will appear here after a session.</p>
          @endforelse
          @endunless
        </div>
      </section>

      <!-- ===== CLASS LEADERBOARD SECTION ===== -->
      <section id="section-leaderboard" class="section">
        <div class="panel">
          <div class="corner-bl"></div><div class="corner-br"></div>
          <div class="panel-title">🏆 CLASS LEADERBOARD</div>
          <p style="color:var(--text-muted);font-size:14px;margin-bottom:18px;">Ranked by average score for the selected subject. Multiplayer wins break score ties.</p>
          <div class="leaderboard-filter-row">
            @php($leaderboardClasses = $leaderboardClasses ?? collect())
            <label class="leaderboard-filter-label" for="studentLeaderboardClass">SECTION</label>
            <select class="leaderboard-filter-select" id="studentLeaderboardClass" {{ $leaderboardClasses->isEmpty() ? 'disabled' : '' }}>
              <option value="">-- Select Section --</option>
              @foreach($leaderboardClasses as $leaderboardClass)
                <option value="{{ $leaderboardClass->id }}">{{ $leaderboardClass->section ?: $leaderboardClass->name }}</option>
              @endforeach
            </select>
            <label class="leaderboard-filter-label" for="studentLeaderboardSubject">SUBJECT</label>
            <select class="leaderboard-filter-select" id="studentLeaderboardSubject">
              <option value="english">English</option>
              <option value="math">Math</option>
              <option value="science">Science</option>
            </select>
            <button type="button" class="leaderboard-load-button" id="studentLeaderboardLoad">
              <i class="fas fa-trophy" aria-hidden="true"></i> LOAD LEADERBOARD
            </button>
          </div>
          <div class="table-scroll">
            <table class="pixel-table" id="studentLeaderboardTable" style="display:none;">
              <thead><tr><th>RANK</th><th>STUDENT</th><th>SCORE AVG.</th><th>MULTIPLAYER WINS</th></tr></thead>
              <tbody id="studentLeaderboardBody"></tbody>
            </table>
          </div>
          <p id="studentLeaderboardStatus" class="dashboard-empty-state" role="status" aria-live="polite" style="color:var(--text-muted);font-size:16px;text-align:center;padding:20px;">
            {{ $leaderboardClasses->isEmpty() ? 'No class section is linked to your account yet.' : 'Select a section and subject, then load the leaderboard.' }}
          </p>
        </div>
      </section>

      <!-- ===== NOTES SECTION ===== -->
      <section id="section-notes" class="section {{ $activeSection === 'notes' ? 'active' : '' }}">
        <div class="panel">
          <div class="corner-bl"></div><div class="corner-br"></div>
          <div class="panel-title">📬 MESSAGE FROM TEACHER</div>
          <p class="notes-feedback" id="notesFeedback" role="status" aria-live="polite"></p>
          @if($notes->count() > 0)
            @foreach($notes as $note)
              <div class="note-card {{ $note->read_at ? '' : 'is-unread' }}" data-note-id="{{ $note->id }}">
                <div class="note-header">
                  <span>FROM: TR. {{ strtoupper($note->teacher_first . ' ' . $note->teacher_last) }}</span>
                  <span>{{ \Carbon\Carbon::parse($note->created_at)->format('M d, Y H:i') }}</span>
                </div>
                <div class="note-body">{{ $note->note }}</div>
                <div class="note-footer">
                  <span class="note-state" data-note-state>{{ $note->read_at ? 'Read' : 'Unread' }}</span>
                  @if(!$note->read_at)
                    <button type="button" class="note-action" data-note-read-button onclick="markTeacherNoteRead(this)">Mark as read</button>
                  @endif
                </div>
              </div>
            @endforeach
            @if($notes->hasPages())
              <nav class="student-pagination" aria-label="Teacher messages pagination">
                <span>Showing {{ $notes->firstItem() }}–{{ $notes->lastItem() }} of {{ $notes->total() }} messages</span>
                <div class="student-pagination-controls">
                  @if($notes->onFirstPage())
                    <span class="pagination-link is-disabled" aria-disabled="true">Previous</span>
                  @else
                    <a class="pagination-link" href="{{ $notes->previousPageUrl() }}">Previous</a>
                  @endif
                  <span>Page {{ $notes->currentPage() }} of {{ $notes->lastPage() }}</span>
                  @if($notes->hasMorePages())
                    <a class="pagination-link" href="{{ $notes->nextPageUrl() }}">Next</a>
                  @else
                    <span class="pagination-link is-disabled" aria-disabled="true">Next</span>
                  @endif
                </div>
              </nav>
            @endif
          @else
            <p class="dashboard-empty-state" style="color:var(--text-muted); font-size:18px; text-align:center; padding: 20px;">You have no messages from teachers.</p>
          @endif
        </div>
      </section>
    </main>
  </div>
</div>

<dialog class="quizbee-dialog" id="quizbeeDialog" aria-labelledby="quizbeeDialogTitle" aria-describedby="quizbeeDialogDescription">
  <form class="quizbee-dialog-content" id="quizbeeCodeForm" data-redeem-url="{{ route('student.quizbee.redeem') }}">
    <h2 class="quizbee-dialog-title" id="quizbeeDialogTitle">ENTER QUIZBEE CODE</h2>
    <p class="quizbee-dialog-description" id="quizbeeDialogDescription">Enter the six-digit code from your teacher to join QuizBee.</p>
    <label for="quizbeeCode" class="sr-only">Six-digit QuizBee code</label>
    <input
      class="quizbee-code-input"
      id="quizbeeCode"
      name="code"
      type="text"
      inputmode="numeric"
      autocomplete="one-time-code"
      pattern="[0-9]{6}"
      maxlength="6"
      required
      aria-describedby="quizbeeCodeError"
    >
    <p class="quizbee-error" id="quizbeeCodeError" role="alert" aria-live="polite"></p>
    <div class="quizbee-dialog-actions">
      <button type="button" class="quizbee-cancel" onclick="closeQuizBeeDialog()">CANCEL</button>
      <button type="submit" class="quizbee-submit" id="quizbeeSubmit">JOIN QUIZBEE</button>
    </div>
  </form>
</dialog>

<dialog class="quizbee-dialog" id="examAccessDialog" aria-labelledby="examAccessDialogTitle" aria-describedby="examAccessDialogDescription">
  <form class="quizbee-dialog-content" id="examAccessForm" data-redeem-url="{{ route('student.exam-code.redeem') }}">
    <h2 class="quizbee-dialog-title" id="examAccessDialogTitle">ENTER EXAM CODE</h2>
    <p class="quizbee-dialog-description" id="examAccessDialogDescription">Enter the 8-digit code from your teacher. It unlocks only the matching exam.</p>
    <label for="examAccessCode" class="sr-only">8-digit exam code</label>
    <input
      class="quizbee-code-input"
      id="examAccessCode"
      name="code"
      type="text"
      inputmode="numeric"
      autocomplete="one-time-code"
      pattern="[0-9]{8}"
      maxlength="8"
      required
      aria-describedby="examAccessCodeError"
    >
    <p class="quizbee-error" id="examAccessCodeError" role="alert" aria-live="polite"></p>
    <div class="quizbee-dialog-actions">
      <button type="button" class="quizbee-cancel" onclick="closeExamAccessDialog()">CANCEL</button>
      <button type="submit" class="quizbee-submit" id="examAccessSubmit">START EXAM</button>
    </div>
  </form>
</dialog>

<dialog class="manual-dialog" id="systemManual" aria-labelledby="studentManualTitle" aria-describedby="studentManualDescription">
  <h2 id="studentManualTitle">STUDENT SYSTEM MANUAL</h2>
  <p id="studentManualDescription">Use the dashboard menu and game cards to access these features.</p>
  <ul>
    <li><strong>Game &amp; Grades:</strong> Open GK Arena, enter a teacher-issued QuizBee or Exam code, or start Gameplay. An exam code unlocks only its matching exam. Use the subject and type filters to review recorded grades.</li>
    <li><strong>QuizBee History:</strong> Review completed QuizBee attempts and their question-and-answer details.</li>
    <li><strong>Leaderboard:</strong> Choose your section and subject, then load the leaderboard to compare scores.</li>
    <li><strong>Teacher Notes:</strong> Read teacher messages, mark messages as read, or use the notification bell to see recent notes.</li>
    <li><strong>Account menu:</strong> View your account details or sign out.</li>
  </ul>
  <button type="button" class="manual-dialog-close" onclick="document.getElementById('systemManual').close()">CLOSE</button>
</dialog>

<script>
const quizbeeDialog = document.getElementById('quizbeeDialog');
const quizbeeCodeInput = document.getElementById('quizbeeCode');
const quizbeeCodeForm = document.getElementById('quizbeeCodeForm');
const quizbeeCodeError = document.getElementById('quizbeeCodeError');
const quizbeeSubmit = document.getElementById('quizbeeSubmit');
let quizbeeTrigger = null;
const examAccessDialog = document.getElementById('examAccessDialog');
const examAccessCodeInput = document.getElementById('examAccessCode');
const examAccessForm = document.getElementById('examAccessForm');
const examAccessCodeError = document.getElementById('examAccessCodeError');
const examAccessSubmit = document.getElementById('examAccessSubmit');
let examAccessTrigger = null;

function enterQuizBee() {
  quizbeeTrigger = document.activeElement;
  quizbeeCodeForm.reset();
  quizbeeCodeError.textContent = '';
  quizbeeDialog.showModal();
  quizbeeCodeInput.focus();
}

function closeQuizBeeDialog() {
  if (quizbeeDialog.open) quizbeeDialog.close();
}

function enterExamAccess() {
  examAccessTrigger = document.activeElement;
  examAccessForm.reset();
  examAccessCodeError.textContent = '';
  examAccessDialog.showModal();
  examAccessCodeInput.focus();
}

function closeExamAccessDialog() {
  if (examAccessDialog.open) examAccessDialog.close();
}

quizbeeDialog.addEventListener('close', () => {
  if (quizbeeTrigger instanceof HTMLElement) quizbeeTrigger.focus();
});
quizbeeDialog.addEventListener('click', event => {
  if (event.target === quizbeeDialog) closeQuizBeeDialog();
});
examAccessDialog.addEventListener('close', () => {
  if (examAccessTrigger instanceof HTMLElement) examAccessTrigger.focus();
});
examAccessDialog.addEventListener('click', event => {
  if (event.target === examAccessDialog) closeExamAccessDialog();
});

quizbeeCodeForm.addEventListener('submit', async event => {
  event.preventDefault();
  const normalizedCode = quizbeeCodeInput.value.trim();
  if (!/^\d{6}$/.test(normalizedCode)) {
    quizbeeCodeError.textContent = 'Please enter a valid six-digit code.';
    quizbeeCodeInput.focus();
    return;
  }

  quizbeeCodeError.textContent = '';
  quizbeeSubmit.disabled = true;

  try {
    const response = await fetch(quizbeeCodeForm.dataset.redeemUrl, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ code: normalizedCode })
    });
    const data = await response.json();

    if (!response.ok || !data.success) {
      quizbeeCodeError.textContent = data.message || 'QuizBee code could not be verified.';
      quizbeeCodeInput.focus();
      return;
    }

    window.location.assign(data.redirect_url);
  } catch (error) {
    console.error('QuizBee code validation failed:', error);
    quizbeeCodeError.textContent = 'Could not verify the code because of a network error. Please try again.';
    quizbeeCodeInput.focus();
  } finally {
    quizbeeSubmit.disabled = false;
  }
});

examAccessForm.addEventListener('submit', async event => {
  event.preventDefault();
  const code = examAccessCodeInput.value.trim();
  if (!/^\d{8}$/.test(code)) {
    examAccessCodeError.textContent = 'Please enter the 8-digit exam code from your teacher.';
    examAccessCodeInput.focus();
    return;
  }

  examAccessCodeError.textContent = '';
  examAccessSubmit.disabled = true;
  try {
    const response = await fetch(examAccessForm.dataset.redeemUrl, {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ code })
    });
    const data = await response.json();
    if (!response.ok || !data.success) {
      examAccessCodeError.textContent = data.message || 'Exam code could not be verified.';
      examAccessCodeInput.focus();
      return;
    }

    window.location.assign(data.redirect_url);
  } catch (error) {
    console.error('Exam code validation failed:', error);
    examAccessCodeError.textContent = 'Could not verify the code because of a network error. Please try again.';
    examAccessCodeInput.focus();
  } finally {
    examAccessSubmit.disabled = false;
  }
});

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
  closeHeaderMenus();
  document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
  document.getElementById('section-' + id).classList.add('active');
  btn.classList.add('active');
}

document.querySelectorAll('[data-claim-mission]').forEach(button => {
  button.addEventListener('click', async () => {
    const key = button.dataset.claimMission;
    const feedback = document.getElementById('missionFeedback');
    button.disabled = true;
    feedback.style.display = 'block';
    feedback.textContent = 'Claiming reward...';

    try {
      const response = await fetch(`/student/missions/${encodeURIComponent(key)}/claim`, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
      });
      const data = await response.json();
      if (!response.ok || !data.success) {
        throw new Error(data.message || 'Could not claim mission reward.');
      }

      feedback.textContent = data.message;
      const card = document.querySelector(`[data-mission-card="${key}"]`);
      const claimControl = card?.querySelector('[data-claim-mission]');
      if (claimControl) {
        claimControl.outerHTML = '<span style="color:#7ce2ac;font-size:11px;font-weight:700;">CLAIMED</span>';
      }
      window.location.reload();
    } catch (error) {
      feedback.textContent = error.message;
      button.disabled = false;
    }
  });
});

document.getElementById('studentLeaderboardLoad')?.addEventListener('click', loadStudentLeaderboard);

async function loadStudentLeaderboard() {
  const classId = document.getElementById('studentLeaderboardClass').value;
  const subject = document.getElementById('studentLeaderboardSubject').value;
  const status = document.getElementById('studentLeaderboardStatus');
  const table = document.getElementById('studentLeaderboardTable');
  const tbody = document.getElementById('studentLeaderboardBody');

  if (!classId) {
    status.textContent = 'Select a section to view its leaderboard.';
    status.style.display = 'block';
    table.style.display = 'none';
    return;
  }

  status.textContent = 'Loading leaderboard...';
  status.style.display = 'block';
  table.style.display = 'none';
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
        student.average_percent === null ? 'No score' : `${Number(student.average_percent).toFixed(2)}%`
      ].forEach(value => {
        const cell = document.createElement('td');
        cell.textContent = value;
        row.appendChild(cell);
      });
      const winsCell = document.createElement('td');
      if (student.multiplayer_tier) {
        const trophy = document.createElement('span');
        trophy.className = `leaderboard-trophy tier-${student.multiplayer_tier}`;
        trophy.setAttribute('aria-label', `${student.multiplayer_tier} multiplayer trophy`);
        const icon = document.createElement('i');
        icon.className = 'fas fa-trophy';
        icon.setAttribute('aria-hidden', 'true');
        trophy.append(icon, document.createTextNode(student.multiplayer_tier));
        winsCell.appendChild(trophy);
      }
      winsCell.appendChild(document.createTextNode(String(student.multiplayer_wins)));
      row.appendChild(winsCell);
      tbody.appendChild(row);
    });
    table.style.display = 'table';
    status.textContent = data.students.length ? '' : 'No students are currently assigned to this section.';
    status.style.display = data.students.length ? 'none' : 'block';
  } catch (error) {
    console.error('Student leaderboard loading failed:', error);
    status.textContent = error.message || 'Could not load the leaderboard.';
    status.style.display = 'block';
  }
}

function toggleHeaderMenu(popoverId, button) {
  const popover = document.getElementById(popoverId);
  const shouldOpen = popover.hidden;
  closeHeaderMenus();
  popover.hidden = !shouldOpen;
  button.setAttribute('aria-expanded', String(shouldOpen));
}

function closeHeaderMenus() {
  document.querySelectorAll('.header-popover').forEach(popover => {
    popover.hidden = true;
  });
  document.querySelectorAll('.header-icon-btn, .profile-toggle').forEach(button => {
    button.setAttribute('aria-expanded', 'false');
  });
}

document.addEventListener('click', event => {
  if (!event.target.closest('.header-menu')) closeHeaderMenus();
});

document.addEventListener('keydown', event => {
  if (event.key === 'Escape') closeHeaderMenus();
});

async function postNoteRead(url) {
  const response = await fetch(url, {
    method: 'POST',
    headers: {
      'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
      'Accept': 'application/json',
    },
  });
  const result = await response.json();
  if (!response.ok || !result.success) {
    throw new Error(result.message || 'Unable to update message status.');
  }
  return result;
}

function updateUnreadCount(count) {
  const bell = document.getElementById('notificationToggle');
  const countText = count > 99 ? '99+' : String(count);
  let badge = document.getElementById('notificationCount');

  if (count > 0 && !badge) {
    badge = document.createElement('span');
    badge.className = 'notification-count';
    badge.id = 'notificationCount';
    badge.setAttribute('aria-hidden', 'true');
    bell.appendChild(badge);
  }
  if (badge) {
    if (count === 0) {
      badge.remove();
    } else {
      badge.textContent = countText;
    }
  }

  bell.setAttribute('aria-label', count > 0
    ? `Notifications, ${count} unread teacher ${count === 1 ? 'message' : 'messages'}`
    : 'Notifications');
  document.getElementById('notificationSummary').textContent =
    `${count} unread ${count === 1 ? 'message' : 'messages'}`;

  const markAllButton = document.getElementById('markAllNotesRead');
  if (markAllButton) markAllButton.hidden = count === 0;
}

function markNoteElementsRead(noteId) {
  document.querySelectorAll('[data-note-id]').forEach(item => {
    if (item.dataset.noteId !== String(noteId)) return;
    item.classList.remove('is-unread');
    const state = item.querySelector('[data-note-state]');
    if (state) state.textContent = 'Read';
    const action = item.querySelector('[data-note-read-button]');
    if (action) action.remove();
  });
}

function showNoteActionError(message) {
  document.getElementById('notificationFeedback').textContent = message;
  document.getElementById('notesFeedback').textContent = message;
}

async function markTeacherNoteRead(button) {
  const noteId = button.closest('[data-note-id]').dataset.noteId;
  button.disabled = true;
  try {
    const result = await postNoteRead(document.getElementById('notificationPopover').dataset.noteReadUrl + '/' + encodeURIComponent(noteId) + '/read');
    markNoteElementsRead(noteId);
    updateUnreadCount(result.unread_count);
    showNoteActionError('');
  } catch (error) {
    showNoteActionError(error.message);
    button.disabled = false;
  }
}

async function markAllTeacherNotesRead(button) {
  button.disabled = true;
  try {
    const result = await postNoteRead(document.getElementById('notificationPopover').dataset.readAllUrl);
    document.querySelectorAll('[data-note-id]').forEach(item => {
      item.classList.remove('is-unread');
      const state = item.querySelector('[data-note-state]');
      if (state) state.textContent = 'Read';
      const action = item.querySelector('[data-note-read-button]');
      if (action) action.remove();
    });
    updateUnreadCount(result.unread_count);
    showNoteActionError('');
  } catch (error) {
    showNoteActionError(error.message);
    button.disabled = false;
  }
}

</script>
</body>
</html>
