<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'SiBimbingan') | Portal Skripsi</title>
  <link rel="icon" type="image/jpeg" href="/images/sibimbingan-logo.jpg" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <style>
    :root {
      --canvas: #eef1f7;
      --surface: #ffffff;
      --surface-soft: #f6f8fc;
      --ink: #111827;
      --ink-2: #374151;
      --muted: #7b849b;
      --border: #e6eaf2;
      --primary: #4556f5;
      --primary-dark: #3443db;
      --primary-soft: #eef0ff;
      --dark-card: #12141c;
      --ok-bg: #dcfce7;
      --ok-ink: #15803d;
      --warn-bg: #fef3c7;
      --warn-ink: #b45309;
      --err-bg: #fee2e2;
      --err-ink: #dc2626;
      --r-card: 22px;
      --r-md: 14px;
      --r-sm: 10px;
      --shadow-soft: 0 6px 24px rgba(17, 24, 39, 0.04);
      --shadow-primary: 0 12px 26px rgba(69, 86, 245, 0.28);
    }

    * { box-sizing: border-box; }
    html {
      scrollbar-width: thin;
      scrollbar-color: #c5cde0 #eef1f7;
    }
    ::-webkit-scrollbar {
      width: 6px;
      height: 6px;
    }
    ::-webkit-scrollbar-track {
      background: #eef1f7;
    }
    ::-webkit-scrollbar-thumb {
      background: #c5cde0;
      border-radius: 999px;
    }
    ::-webkit-scrollbar-thumb:hover {
      background: #4556f5;
    }
    body {
      margin: 0;
      background: var(--canvas);
      color: var(--ink);
      font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
      font-size: 13.5px;
      line-height: 1.5;
      -webkit-font-smoothing: antialiased;
    }
    a { color: var(--primary); text-decoration: none; }
    button, input, select, textarea { font-family: inherit; font-size: inherit; }
    button, a[href], select { cursor: pointer; }
    .mono { font-family: "JetBrains Mono", monospace; font-size: 11.5px; color: var(--muted); font-variant-numeric: tabular-nums; }
    .tnum { font-variant-numeric: tabular-nums; }

    /* Floating Bento Shell (DealDeck Reference Layout) */
    .dd-shell {
      min-height: 100vh;
      max-width: 1420px;
      margin: 0 auto;
      padding: 18px;
      display: grid;
      grid-template-columns: 244px minmax(0, 1fr);
      gap: 20px;
      align-items: start;
    }

    /* Floating White Sidebar (Fits 100% in viewport without scrolling) */
    .dd-sidebar {
      position: sticky;
      top: 16px;
      height: calc(100vh - 32px);
      max-height: calc(100vh - 32px);
      background: var(--surface);
      border-radius: var(--r-card);
      padding: 16px 14px 14px;
      box-shadow: var(--shadow-soft);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 10px;
      overflow: hidden;
    }

    .dd-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 2px 6px 10px;
      color: var(--ink);
      font-weight: 800;
      font-size: 16.5px;
      letter-spacing: -0.025em;
    }
    .dd-logo {
      width: 34px;
      height: 34px;
      border-radius: 11px;
      background: linear-gradient(135deg, #4556f5 0%, #6366f1 100%);
      color: #ffffff;
      display: grid;
      place-items: center;
      box-shadow: 0 6px 14px rgba(69, 86, 245, 0.25);
      flex-shrink: 0;
    }

    .dd-nav-label {
      padding: 7px 10px 4px;
      font-size: 10px;
      font-weight: 700;
      letter-spacing: 0.08em;
      text-transform: uppercase;
      color: #9aa3b8;
    }
    .dd-nav-list {
      position: relative;
      display: flex;
      flex-direction: column;
      gap: 3px;
    }
    /* Smooth Sliding Active Pill Indicator */
    .dd-nav-slider {
      position: absolute;
      left: 0;
      right: 0;
      top: 0;
      height: 38px;
      border-radius: 12px;
      background: linear-gradient(135deg, #4d5df7 0%, #3d4de6 100%);
      box-shadow: 0 8px 18px rgba(69, 86, 245, 0.28);
      pointer-events: none;
      z-index: 0;
      opacity: 0;
      transition:
        transform 340ms cubic-bezier(0.22, 1.12, 0.36, 1),
        height 260ms cubic-bezier(0.22, 1, 0.36, 1),
        opacity 180ms ease;
      will-change: transform;
    }
    .dd-nav-slider.is-ready { opacity: 1; }

    .dd-nav-btn {
      position: relative;
      z-index: 1;
      width: 100%;
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8.5px 12px;
      border-radius: 12px;
      border: 0;
      background: transparent;
      color: #5b647a;
      font-size: 13px;
      font-weight: 600;
      text-align: left;
      transition: background-color 150ms ease, color 220ms ease;
    }
    .dd-nav-btn svg { width: 17px; height: 17px; flex-shrink: 0; }
    .dd-nav-btn:hover { background: var(--surface-soft); color: var(--ink); }
    .dd-nav-btn.is-active {
      color: #ffffff;
      background: transparent;
    }
    .dd-nav-btn.is-active:hover {
      background: transparent;
      color: #ffffff;
    }
    /* Fallback highlight when slider isn't present in a nav list (e.g., Tools /api-docs) */
    .dd-nav-list--static .dd-nav-btn.is-active {
      background: linear-gradient(135deg, #4d5df7 0%, #3d4de6 100%);
      box-shadow: 0 8px 18px rgba(69, 86, 245, 0.28);
    }

    /* Bottom Dark Spotlight Card inside Sidebar (Compact, always visible) */
    .dd-spot-card {
      background: radial-gradient(circle at 85% 15%, rgba(69, 86, 245, 0.35), transparent 55%), var(--dark-card);
      color: #f8fafc;
      border-radius: 16px;
      padding: 13px 14px;
      flex-shrink: 0;
    }
    .dd-spot-icon {
      width: 28px;
      height: 28px;
      border-radius: 9px;
      background: rgba(255, 255, 255, 0.12);
      display: grid;
      place-items: center;
      margin-bottom: 7px;
    }
    .dd-spot-card h4 { margin: 0 0 3px; font-size: 13.5px; font-weight: 700; color: #ffffff; }
    .dd-spot-card p { margin: 0 0 10px; font-size: 11px; color: #9ca3af; line-height: 1.4; }
    .dd-spot-btn {
      display: block;
      width: 100%;
      text-align: center;
      padding: 8px 10px;
      border-radius: 10px;
      background: var(--primary);
      color: #ffffff;
      font-size: 12px;
      font-weight: 700;
      transition: background-color 150ms ease;
    }
    .dd-spot-btn:hover { background: var(--primary-dark); }

    /* Main Content Area */
    .dd-main {
      min-width: 0;
      padding-top: 4px;
    }

    /* Top Header */
    .dd-header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      margin-bottom: 18px;
      padding: 0 4px;
    }
    .dd-header h1 {
      margin: 0;
      font-size: 22px;
      font-weight: 800;
      letter-spacing: -0.025em;
      color: var(--ink);
    }
    .dd-date {
      margin: 2px 0 0;
      font-size: 12.5px;
      color: var(--muted);
      font-weight: 500;
    }
    .dd-header-right {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .dd-icon-btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 9px 14px;
      border-radius: 999px;
      background: var(--surface);
      border: 1px solid var(--border);
      color: var(--ink);
      font-size: 12.5px;
      font-weight: 600;
      box-shadow: var(--shadow-soft);
      transition: border-color 150ms ease, transform 150ms ease;
    }
    .dd-icon-btn:hover { border-color: var(--primary); color: var(--primary); transform: translateY(-1px); }

    .dd-profile-pill {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 5px 12px 5px 6px;
      border-radius: 999px;
      background: var(--surface);
      border: 1px solid var(--border);
      box-shadow: var(--shadow-soft);
    }
    .dd-avatar {
      width: 34px;
      height: 34px;
      border-radius: 50%;
      background: linear-gradient(135deg, #4556f5, #818cf8);
      color: #ffffff;
      font-weight: 700;
      font-size: 12.5px;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }
    .dd-user-name { font-size: 13px; font-weight: 700; color: var(--ink); line-height: 1.15; }
    .dd-user-sub { font-size: 11px; color: var(--muted); text-transform: capitalize; }

    /* Asymmetric 2-Column Bento Grid */
    .dd-bento {
      display: grid;
      grid-template-columns: minmax(0, 1.58fr) minmax(0, 0.96fr);
      gap: 18px;
      align-items: start;
    }
    .dd-col { display: flex; flex-direction: column; gap: 18px; min-width: 0; }

    /* 2x2 KPI Bento Cards */
    .dd-kpi-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 16px;
    }
    .dd-kpi {
      background: var(--surface);
      border-radius: var(--r-card);
      padding: 18px 20px;
      box-shadow: var(--shadow-soft);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 14px;
    }
    .dd-kpi--hero {
      background: linear-gradient(135deg, #4d5df7 0%, #3746de 100%);
      color: #ffffff;
      box-shadow: var(--shadow-primary);
    }
    .dd-kpi-top {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }
    .dd-kpi-icon {
      width: 38px;
      height: 38px;
      border-radius: 12px;
      background: var(--surface-soft);
      color: var(--ink);
      display: grid;
      place-items: center;
    }
    .dd-kpi--hero .dd-kpi-icon {
      background: #ffffff;
      color: var(--primary);
    }
    .dd-kpi-label {
      font-size: 12.5px;
      font-weight: 600;
      color: var(--muted);
      margin-bottom: 4px;
    }
    .dd-kpi--hero .dd-kpi-label { color: rgba(255, 255, 255, 0.82); }
    .dd-kpi-bottom {
      display: flex;
      align-items: baseline;
      gap: 10px;
      flex-wrap: wrap;
    }
    .dd-kpi-val {
      font-size: 28px;
      font-weight: 800;
      letter-spacing: -0.03em;
      line-height: 1;
      font-variant-numeric: tabular-nums;
    }
    .dd-kpi-meta {
      font-size: 11.5px;
      color: var(--muted);
      line-height: 1.3;
    }
    .dd-kpi--hero .dd-kpi-meta { color: rgba(255, 255, 255, 0.78); }

    /* Pills */
    .dd-pill {
      display: inline-flex;
      align-items: center;
      padding: 3.5px 9px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      letter-spacing: 0.01em;
      text-transform: capitalize;
    }
    .pill-green { background: #86efac; color: #14532d; }
    .pill-ok { background: var(--ok-bg); color: var(--ok-ink); }
    .pill-warn { background: var(--warn-bg); color: var(--warn-ink); }
    .pill-err { background: var(--err-bg); color: var(--err-ink); }
    .pill-blue { background: var(--primary-soft); color: var(--primary); }
    .pill-muted { background: var(--surface-soft); color: var(--muted); }

    /* White Bento Card */
    .dd-card {
      background: var(--surface);
      border-radius: var(--r-card);
      padding: 20px 22px;
      box-shadow: var(--shadow-soft);
    }
    .dd-card-head {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 14px;
    }
    .dd-card-title { margin: 0; font-size: 16px; font-weight: 700; letter-spacing: -0.015em; color: var(--ink); }
    .dd-card-sub { margin: 2px 0 0; font-size: 12px; color: var(--muted); }

    /* Soft Pill Tabs inside Card (with Sliding White Indicator) */
    .dd-tabs {
      position: relative;
      display: inline-flex;
      gap: 4px;
      padding: 4px;
      border-radius: 12px;
      background: var(--surface-soft);
    }
    .dd-tab-slider {
      position: absolute;
      top: 4px;
      bottom: 4px;
      left: 0;
      border-radius: 9px;
      background: var(--surface);
      box-shadow: 0 2px 6px rgba(17, 24, 39, 0.08);
      pointer-events: none;
      z-index: 0;
      opacity: 0;
      transition:
        transform 300ms cubic-bezier(0.22, 1.1, 0.36, 1),
        width 260ms cubic-bezier(0.22, 1, 0.36, 1),
        opacity 150ms ease;
      will-change: transform, width;
    }
    .dd-tab-slider.is-ready { opacity: 1; }
    .dd-tab {
      position: relative;
      z-index: 1;
      padding: 6px 12px;
      border-radius: 9px;
      border: 0;
      background: transparent;
      color: var(--muted);
      font-size: 12.5px;
      font-weight: 600;
      transition: color 180ms ease;
    }
    .dd-tab.is-active {
      color: var(--ink);
    }
    .tab-panel { display: none; }
    .tab-panel.is-active { display: block; }

    /* Chapter & List Rows */
    .dd-row {
      padding: 12px 14px;
      border-radius: 14px;
      background: var(--surface-soft);
      margin-bottom: 9px;
      transition: background-color 140ms ease;
    }
    .dd-row:last-child { margin-bottom: 0; }
    .dd-row:hover { background: #eef2fa; }
    .dd-row-top {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
    }
    .dd-row-left {
      display: flex;
      align-items: center;
      gap: 11px;
      min-width: 0;
      flex: 1;
    }
    .dd-row-right {
      display: flex;
      align-items: center;
      gap: 8px;
      flex-shrink: 0;
    }
    .dd-rev {
      margin-top: 9px;
      padding: 9px 12px;
      border-radius: 10px;
      background: #fffbeb;
      border: 1px solid #fde68a;
      font-size: 12px;
      color: #92400e;
    }
    .dd-rev.is-resolved {
      background: #ffffff;
      border-color: var(--border);
      color: var(--muted);
    }

    /* Concentric Ring Widget (Right Column) */
    .ring-wrap {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin: 8px 0 16px;
    }
    .ring-stat-num {
      font-size: 30px;
      font-weight: 800;
      letter-spacing: -0.03em;
      color: var(--ink);
      line-height: 1.05;
    }
    .ring-legend {
      display: flex;
      flex-direction: column;
      gap: 10px;
      padding-top: 12px;
      border-top: 1px solid var(--border);
    }
    .ring-legend-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 13px;
      font-weight: 600;
    }
    .ring-dot {
      width: 9px;
      height: 9px;
      border-radius: 50%;
      display: inline-block;
      margin-right: 8px;
    }

    /* Buttons */
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 6px;
      padding: 7.5px 13px;
      border-radius: 10px;
      border: 1px solid var(--border);
      background: var(--surface);
      color: var(--ink);
      font-size: 12.5px;
      font-weight: 600;
    }
    .btn:hover { border-color: var(--primary); color: var(--primary); }
    .btn-primary { background: var(--primary); border-color: var(--primary); color: #ffffff; }
    .btn-primary:hover { background: var(--primary-dark); color: #ffffff; }
    .btn-ok { background: var(--ok-bg); border-color: #86efac; color: var(--ok-ink); }
    .btn-warn { background: var(--warn-bg); border-color: #fde68a; color: var(--warn-ink); }
    .btn-xs { padding: 5px 10px; font-size: 11.5px; border-radius: 8px; }

    /* Slide-Over Drawer */
    .drawer-backdrop {
      position: fixed;
      inset: 0;
      z-index: 60;
      background: rgba(15, 23, 42, 0.35);
      backdrop-filter: blur(3px);
      display: none;
      justify-content: flex-end;
      padding: 14px;
    }
    .drawer-backdrop.is-open { display: flex; }
    .drawer-panel {
      width: min(430px, 100%);
      height: 100%;
      background: var(--surface);
      border-radius: 20px;
      padding: 22px;
      box-shadow: 0 24px 60px rgba(15, 23, 42, 0.2);
      display: flex;
      flex-direction: column;
      gap: 16px;
      overflow-y: auto;
    }
    .drawer-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding-bottom: 12px;
      border-bottom: 1px solid var(--border);
    }
    .drawer-head h3 { margin: 0; font-size: 16px; font-weight: 700; }

    .field { margin-bottom: 12px; }
    .field label { display: block; font-size: 12px; font-weight: 600; color: var(--ink-2); margin-bottom: 5px; }
    .input, select.input, textarea.input {
      width: 100%;
      padding: 9px 12px;
      border-radius: 10px;
      border: 1px solid #d7dce8;
      background: var(--surface-soft);
      color: var(--ink);
      font-size: 13px;
    }
    .input:focus { outline: none; border-color: var(--primary); background: #ffffff; box-shadow: 0 0 0 3px rgba(69, 86, 245, 0.14); }

    .flash { margin-bottom: 16px; padding: 11px 14px; border-radius: 12px; font-size: 13px; font-weight: 600; }
    .flash-ok { background: var(--ok-bg); color: var(--ok-ink); }
    .flash-err { background: var(--err-bg); color: var(--err-ink); }

    table.dd-table { width: 100%; border-collapse: collapse; font-size: 13px; }
    table.dd-table th, table.dd-table td { text-align: left; padding: 11px 10px; border-bottom: 1px solid var(--border); vertical-align: top; }
    table.dd-table th { font-size: 11px; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted); }

    .dd-kpi-grid--4 {
      grid-template-columns: repeat(4, minmax(0, 1fr));
      margin-bottom: 18px;
    }

    .dd-mobile-bar {
      display: none;
    }
    .dd-sidebar-close {
      display: none;
    }
    .dd-mobile-overlay {
      display: none;
    }

    @media (max-width: 1040px) {
      .dd-shell {
        grid-template-columns: 1fr;
        padding: 12px;
        gap: 14px;
      }
      .dd-mobile-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 11px 14px;
        background: var(--surface);
        border-radius: 16px;
        box-shadow: var(--shadow-soft);
        position: sticky;
        top: 10px;
        z-index: 40;
      }
      .dd-mobile-overlay.is-open {
        display: block;
        position: fixed;
        inset: 0;
        z-index: 49;
        background: rgba(15, 23, 42, 0.42);
        backdrop-filter: blur(2px);
      }
      .dd-sidebar {
        position: fixed;
        top: 10px;
        left: 10px;
        bottom: 10px;
        width: min(276px, calc(100vw - 28px));
        min-height: auto;
        z-index: 50;
        transform: translateX(-115%);
        transition: transform 220ms ease;
        overflow-y: auto;
      }
      .dd-sidebar.is-mobile-open {
        transform: translateX(0);
      }
      .dd-sidebar-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 9px;
        border: 1px solid var(--border);
        background: var(--surface-soft);
        color: var(--ink);
        font-weight: 700;
      }
      .dd-bento { grid-template-columns: 1fr; }
      .dd-kpi-grid--4 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }
    @media (max-width: 640px) {
      .dd-kpi-grid,
      .dd-kpi-grid--4 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
      }
      .dd-kpi {
        padding: 13px 14px;
        border-radius: 16px;
        gap: 10px;
      }
      .dd-kpi-icon { width: 32px; height: 32px; border-radius: 10px; }
      .dd-kpi-val { font-size: 22px; }
      .dd-kpi-label { font-size: 11.5px; }
      .dd-header { margin-bottom: 12px; }
      .dd-header h1 { font-size: 19px; }
      .dd-header-right { width: 100%; flex-wrap: wrap; gap: 8px; }
      .dd-icon-btn { flex: 1 1 auto; justify-content: center; padding: 8px 10px; }
      .dd-profile-pill { width: 100%; }
      .dd-card { padding: 16px; border-radius: 18px; }
      .dd-tabs { width: 100%; display: grid; grid-template-columns: repeat(3, 1fr); }
      .dd-tab { text-align: center; padding: 7px 6px; font-size: 12px; }
      .dd-mobile-bar {
        top: 0;
        margin: -12px -12px 2px;
        border-radius: 0 0 16px 16px;
        border-bottom: 1px solid var(--border);
      }
      .dd-row {
        padding: 13px;
      }
      .dd-row-top {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
      }
      .dd-row-left {
        width: 100%;
        align-items: flex-start;
        gap: 8px;
      }
      .dd-row-left > span:first-child {
        width: auto !important;
        min-width: 58px;
        flex-shrink: 0;
        padding-top: 2px;
      }
      .dd-row-left strong,
      .dd-row-left > div {
        min-width: 0;
        flex: 1;
        overflow-wrap: break-word;
        word-break: break-word;
      }
      .dd-row-right {
        width: 100%;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        padding-top: 9px;
        border-top: 1px dashed rgba(148, 163, 184, 0.3);
      }
      .dd-row-right .dd-pill {
        margin-right: auto;
      }
      .ring-wrap {
        flex-direction: row;
        align-items: center;
        justify-content: flex-start;
        gap: 18px;
        margin: 6px 0 14px;
      }
      .ring-wrap svg { width: 112px; height: 112px; flex-shrink: 0; }
      .ring-stat-num { font-size: 26px; }
      table.dd-table { display: block; overflow-x: auto; }
    }
  </style>
</head>
<body>
  @auth
  <div class="dd-mobile-overlay" id="mobileSidebarOverlay"></div>
  <div class="dd-shell">
    <!-- Mobile Sticky Top Bar -->
    <div class="dd-mobile-bar">
      <a href="{{ route('dashboard') }}" class="dd-brand" style="padding:0; font-size:15.5px;">
        <img src="/images/sibimbingan-logo.jpg" alt="Logo SiBimbingan" width="32" height="32" style="width:32px; height:32px; border-radius:9px; object-fit:cover; display:block;" />
        <span>SiBimbingan</span>
      </a>
      <button type="button" class="btn btn-xs" id="mobileMenuToggle" aria-label="Buka menu navigasi">
        Menu &#9776;
      </button>
    </div>

    <!-- Floating White Sidebar -->
    <aside class="dd-sidebar" id="mainSidebar">
      <div>
        <div style="display:flex; align-items:center; justify-content:space-between; gap:8px;">
          <a href="{{ route('dashboard') }}" class="dd-brand">
            <img src="/images/sibimbingan-logo.jpg" alt="Logo SiBimbingan" width="36" height="36" style="width:36px; height:36px; border-radius:11px; object-fit:cover; display:block; box-shadow:0 6px 14px rgba(69,86,245,0.25); flex-shrink:0;" />
            <span>SiBimbingan</span>
          </a>
          <button type="button" class="dd-sidebar-close" id="mobileSidebarClose" aria-label="Tutup menu">&times;</button>
        </div>

        <div class="dd-nav-label">Menu</div>
        <div class="dd-nav-list" id="primaryNavList">
          <div class="dd-nav-slider" id="sidebarSlider" aria-hidden="true"></div>
          @if (auth()->user()->isMahasiswa())
            <button type="button" class="dd-nav-btn is-active" data-view-trigger="overview" data-view-title="Ringkasan Skripsi">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
              <span>Dashboard</span>
            </button>
            <button type="button" class="dd-nav-btn" data-view-trigger="chapters" data-view-title="Progres Per Bab">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
              <span>Progres Bab</span>
            </button>
            <button type="button" class="dd-nav-btn" data-view-trigger="schedules" data-view-title="Jadwal Bimbingan">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
              <span>Jadwal Bimbingan</span>
            </button>
            <button type="button" class="dd-nav-btn" data-view-trigger="logbook" data-view-title="Logbook Digital">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
              <span>Logbook Digital</span>
            </button>
          @elseif (auth()->user()->isDosen())
            <button type="button" class="dd-nav-btn is-active" data-tab-trigger="reviews">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
              <span>Review Bab</span>
            </button>
            <button type="button" class="dd-nav-btn" data-tab-trigger="schedules">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
              <span>Persetujuan Jadwal</span>
            </button>
            <button type="button" class="dd-nav-btn" data-tab-trigger="logs">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
              <span>Paraf Logbook</span>
            </button>
          @else
            <a href="{{ route('dashboard') }}" class="dd-nav-btn is-active">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
              <span>Monitoring Prodi</span>
            </a>
          @endif
        </div>

        <div class="dd-nav-label" style="margin-top:6px;">Tools</div>
        <div class="dd-nav-list dd-nav-list--static">
          <a href="{{ route('api.docs') }}" class="dd-nav-btn {{ request()->routeIs('api.docs') ? 'is-active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
            <span>REST API /v1</span>
          </a>
          <form method="POST" action="{{ route('logout') }}" style="margin:0;">
            @csrf
            <button type="submit" class="dd-nav-btn">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
              <span>Keluar</span>
            </button>
          </form>
        </div>
      </div>

      <!-- Dark Spotlight Card -->
      <div class="dd-spot-card">
        <div class="dd-spot-icon">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
        </div>
        <h4>Kartu Kendali A4</h4>
        <p>Cetak rekap logbook bimbingan yang sudah diverifikasi dosen pembimbing.</p>
        @yield('sidebar-cta')
      </div>
    </aside>

    <!-- Main Workspace -->
    <main class="dd-main">
      <header class="dd-header">
        <div>
          <h1 id="pageHeading">@yield('page-title', 'Dashboard Skripsi')</h1>
          <p class="dd-date">{{ now()->translatedFormat('l, d F Y') }} · S1 Sistem Informasi UIGM</p>
        </div>

        <div class="dd-header-right">
          @yield('header-actions')
          <div class="dd-profile-pill">
            <span class="dd-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
            <div>
              <div class="dd-user-name">{{ auth()->user()->name }}</div>
              <div class="dd-user-sub">{{ auth()->user()->role }} · {{ auth()->user()->nim_nidn }}</div>
            </div>
          </div>
        </div>
      </header>

      @if (session('status'))
        <div class="flash flash-ok" role="status">{{ session('status') }}</div>
      @endif
      @if ($errors->any())
        <div class="flash flash-err" role="alert">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      @endif

      @yield('content')
    </main>
  </div>

  <script>
    (function () {
      const sidebar = document.getElementById('mainSidebar');
      const overlay = document.getElementById('mobileSidebarOverlay');
      const navSlider = document.getElementById('sidebarSlider');
      const primaryNav = document.getElementById('primaryNavList');

      const moveSidebarSlider = (animate = true) => {
        if (!navSlider || !primaryNav) return;
        const activeBtn = primaryNav.querySelector('.dd-nav-btn.is-active');
        if (!activeBtn) {
          navSlider.classList.remove('is-ready');
          return;
        }
        if (!animate) navSlider.style.transition = 'none';
        navSlider.style.height = `${activeBtn.offsetHeight}px`;
        navSlider.style.transform = `translate3d(0, ${activeBtn.offsetTop}px, 0)`;
        navSlider.classList.add('is-ready');
        if (!animate) {
          navSlider.offsetHeight;
          navSlider.style.transition = '';
        }
      };

      const initTabSliders = () => {
        document.querySelectorAll('.dd-tabs').forEach((tabGroup) => {
          let slider = tabGroup.querySelector('.dd-tab-slider');
          if (!slider) {
            slider = document.createElement('div');
            slider.className = 'dd-tab-slider';
            slider.setAttribute('aria-hidden', 'true');
            tabGroup.prepend(slider);
          }
          const activeTab = tabGroup.querySelector('.dd-tab.is-active');
          if (!activeTab) return;
          slider.style.width = `${activeTab.offsetWidth}px`;
          slider.style.transform = `translate3d(${activeTab.offsetLeft}px, 0, 0)`;
          slider.classList.add('is-ready');
        });
      };

      const closeMobileMenu = () => {
        sidebar?.classList.remove('is-mobile-open');
        overlay?.classList.remove('is-open');
      };

      document.getElementById('mobileMenuToggle')?.addEventListener('click', () => {
        sidebar?.classList.add('is-mobile-open');
        overlay?.classList.add('is-open');
        requestAnimationFrame(() => moveSidebarSlider(false));
      });
      document.getElementById('mobileSidebarClose')?.addEventListener('click', closeMobileMenu);
      overlay?.addEventListener('click', closeMobileMenu);

      const switchView = (name, titleText) => {
        if (!name) return;
        document.querySelectorAll('[data-view-panel]').forEach((p) => {
          p.classList.toggle('is-active', p.dataset.viewPanel === name);
        });
        document.querySelectorAll('[data-view-trigger]').forEach((b) => {
          b.classList.toggle('is-active', b.dataset.viewTrigger === name);
        });
        moveSidebarSlider(true);
        const heading = document.getElementById('pageHeading');
        if (heading && titleText) heading.textContent = titleText;
        closeMobileMenu();
        window.scrollTo({ top: 0, behavior: 'smooth' });
      };

      const switchTab = (name) => {
        if (!name) return;
        document.querySelectorAll('[data-tab-panel]').forEach((p) => {
          p.classList.toggle('is-active', p.dataset.tabPanel === name);
        });
        document.querySelectorAll('[data-tab-trigger]').forEach((b) => {
          b.classList.toggle('is-active', b.dataset.tabTrigger === name);
        });
        moveSidebarSlider(true);
        initTabSliders();
        closeMobileMenu();
      };

      requestAnimationFrame(() => {
        moveSidebarSlider(false);
        initTabSliders();
      });
      window.addEventListener('resize', () => {
        moveSidebarSlider(false);
        initTabSliders();
      });

      // Smooth count-up animation for KPI & progress numbers
      const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      const counters = document.querySelectorAll('[data-count-to]');
      if (counters.length && !reducedMotion) {
        const duration = 680;
        const startTime = performance.now();
        const tickCounters = (now) => {
          const progress = Math.min(1, (now - startTime) / duration);
          const eased = 1 - Math.pow(1 - progress, 3);
          counters.forEach((el) => {
            const target = Number(el.dataset.countTo || 0);
            const suffix = el.dataset.countSuffix || '';
            const current = Math.round(target * eased);
            el.textContent = `${current}${suffix}`;
          });
          if (progress < 1) requestAnimationFrame(tickCounters);
        };
        requestAnimationFrame(tickCounters);
      }

      // Smooth SVG ring draw-in animation
      const rings = document.querySelectorAll('[data-ring-offset]');
      if (rings.length && !reducedMotion) {
        rings.forEach((circle) => {
          const total = circle.getAttribute('stroke-dasharray');
          const targetOffset = circle.dataset.ringOffset;
          circle.style.transition = 'none';
          circle.setAttribute('stroke-dashoffset', total);
          requestAnimationFrame(() => {
            requestAnimationFrame(() => {
              circle.style.transition = 'stroke-dashoffset 820ms cubic-bezier(0.22, 1, 0.36, 1)';
              circle.setAttribute('stroke-dashoffset', targetOffset);
            });
          });
        });
      }

      document.addEventListener('click', (e) => {
        const viewBtn = e.target.closest('[data-view-trigger]');
        if (viewBtn) {
          switchView(viewBtn.dataset.viewTrigger, viewBtn.dataset.viewTitle);
          return;
        }

        const tabBtn = e.target.closest('[data-tab-trigger]');
        if (tabBtn) {
          switchTab(tabBtn.dataset.tabTrigger);
          return;
        }

        const openDrawer = e.target.closest('[data-open-drawer]');
        if (openDrawer) {
          const id = openDrawer.dataset.openDrawer;
          const el = document.getElementById(id);
          if (el) {
            if (openDrawer.dataset.chapterAction) {
              const form = el.querySelector('form');
              const title = el.querySelector('[data-drawer-chapter-title]');
              const urlInput = el.querySelector('input[name="document_url"]');
              const noteInput = el.querySelector('input[name="student_note"]');
              if (form) form.action = openDrawer.dataset.chapterAction;
              if (title) title.textContent = openDrawer.dataset.chapterName || 'Ajukan Bab';
              if (urlInput) urlInput.value = openDrawer.dataset.chapterUrl || '';
              if (noteInput) noteInput.value = openDrawer.dataset.chapterNote || '';
            }
            el.classList.add('is-open');
          }
          return;
        }

        const closeDrawer = e.target.closest('[data-close-drawer]');
        if (closeDrawer) {
          closeDrawer.closest('.drawer-backdrop')?.classList.remove('is-open');
          return;
        }

        if (e.target.classList.contains('drawer-backdrop')) {
          e.target.classList.remove('is-open');
        }
      });

      document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
          document.querySelectorAll('.drawer-backdrop.is-open').forEach((d) => d.classList.remove('is-open'));
        }
      });
    })();
  </script>
  @else
    @yield('content')
  @endauth
</body>
</html>
