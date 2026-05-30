<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Auditeur — SecureCompliance     </title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        :root {
            --sidebar-w: 256px;
            --bg:        #f0f4f9;
            --surface:   #ffffff;
            --surface2:  #f8fafc;
            --border:    #e2e8f2;
            --border2:   #eef1f7;
            --text:      #0f1d35;
            --muted:     #64748b;
            --faint:     #94a3b8;

            --sidebar-bg:#0d1626;
            --sidebar2:  #141f35;

            --indigo:    #2563eb;
            --indigo-lt: #eff6ff;
            --indigo-gl: #dbeafe;
            --green:     #16a34a;
            --green-lt:  #f0fdf4;
            --red:       #dc2626;
            --red-lt:    #fef2f2;
            --amber:     #d97706;
            --amber-lt:  #fffbeb;
            --sky:       #0284c7;
            --sky-lt:    #f0f9ff;
            --violet:    #7c3aed;
            --violet-lt: #f5f3ff;
            --rose:      #e11d48;
            --rose-lt:   #fff1f2;

            --r:    16px;
            --r-sm: 10px;
            --shadow: 0 1px 3px rgba(15,29,53,0.06), 0 8px 24px rgba(15,29,53,0.05);
            --shadow-sm: 0 1px 2px rgba(15,29,53,0.06);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            -webkit-font-smoothing: antialiased;
        }

        /* ─── LAYOUT ─── */
        .layout { display: flex; min-height: 100vh; }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            border-right: 1px solid rgba(255,255,255,0.04);
            position: fixed; top: 0; bottom: 0; left: 0;
            display: flex; flex-direction: column;
            z-index: 100;
        }

        .sidebar-head {
            padding: 22px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .brand { display: flex; align-items: center; gap: 11px; text-decoration: none; }
        .brand-ico {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 18px rgba(37,99,235,0.35);
            flex-shrink: 0;
        }
        .brand-name {
            font-size: 0.9rem; font-weight: 800; color: #f8fafc; line-height: 1.1; letter-spacing: -0.02em;
        }
        .brand-name small {
            display: block; font-size: 0.65rem; font-weight: 500;
            color: #475569; margin-top: 2px; text-transform: uppercase; letter-spacing: 0.06em;
        }

        .sidebar-nav { flex: 1; padding: 18px 12px; overflow-y: auto; }

        .nav-label {
            font-size: 0.63rem; font-weight: 700; color: #334155;
            text-transform: uppercase; letter-spacing: 0.12em;
            padding: 0 8px; margin-bottom: 8px; margin-top: 18px;
        }
        .nav-label:first-child { margin-top: 0; }

        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: var(--r-sm);
            color: #94a3b8; text-decoration: none;
            font-size: 0.84rem; font-weight: 600;
            margin-bottom: 2px;
            transition: background 0.15s, color 0.15s;
        }
        .nav-link svg { flex-shrink: 0; opacity: 0.7; }
        .nav-link:hover { background: rgba(255,255,255,0.06); color: #cbd5e1; }
        .nav-link.active {
            background: rgba(37,99,235,0.2);
            color: #93c5fd;
            border: 1px solid rgba(37,99,235,0.25);
        }
        .nav-link.active svg { opacity: 1; }
        .nav-badge {
            margin-left: auto;
            background: var(--red);
            color: #fff;
            font-size: 0.6rem; font-weight: 800;
            padding: 2px 7px; border-radius: 20px;
            font-family: 'JetBrains Mono', monospace;
        }

        .sidebar-foot {
            padding: 14px 12px 18px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        .user-block {
            display: flex; align-items: center; gap: 10px;
            padding: 10px; border-radius: var(--r-sm);
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06);
            text-decoration: none; margin-bottom: 8px;
            transition: background 0.15s;
        }
        .user-block:hover { background: rgba(255,255,255,0.07); }
        .user-av {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, rgba(37,99,235,0.4), rgba(124,58,237,0.3));
            border: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.62rem; font-weight: 700; color: #93c5fd;
            flex-shrink: 0;
        }
        .user-name { font-size: .82rem; font-weight: 700; color: #f1f5f9; }
        .user-role { font-size: .65rem; color: #475569; margin-top: 1px; text-transform: uppercase; letter-spacing: .06em; }
        .logout-btn { width: 100%; display: flex; align-items: center; justify-content: center; gap: 7px; padding: 9px 14px; background: rgba(220,38,38,0.1); border: 1px solid rgba(220,38,38,0.18); border-radius: var(--r-sm); color: #fca5a5; font-size: 0.8rem; font-weight: 700; cursor: pointer; font-family: inherit; transition: background 0.2s, border-color 0.2s; }
        .logout-btn:hover { background: rgba(220,38,38,0.18); border-color: rgba(220,38,38,0.35); }

        /* ─── MAIN ─── */
        .content {
            margin-left: var(--sidebar-w);
            width: calc(100% - var(--sidebar-w));
            min-height: 100vh;
        }

        /* ─── TOPBAR ─── */
        .topbar {
            position: sticky; top: 0; z-index: 50;
            background: rgba(240,244,249,0.9);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            height: 58px;
            display: flex; align-items: center;
            padding: 0 28px; gap: 14px;
        }
        .topbar-title { font-size: 0.9rem; font-weight: 800; color: var(--text); }
        .topbar-spacer { flex: 1; }
        .topbar-date {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.72rem; color: var(--muted);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px; padding: 5px 12px;
        }
        .live-dot {
            display: inline-block; width: 7px; height: 7px;
            border-radius: 50%; background: #10b981;
            box-shadow: 0 0 0 2px rgba(16,185,129,0.25);
            animation: pulse 2s infinite;
            vertical-align: middle; margin-right: 6px;
        }
        @keyframes pulse {
            0%,100% { box-shadow: 0 0 0 2px rgba(16,185,129,0.25); }
            50%      { box-shadow: 0 0 0 5px rgba(16,185,129,0.08); }
        }

        /* ─── PAGE BODY ─── */
        .page-body { padding: 28px 28px 72px; }

        /* ─── PAGE HEADER ─── */
        .page-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            margin-bottom: 28px;
        }
        .page-eyebrow {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.63rem; font-weight: 500;
            color: var(--indigo); letter-spacing: 0.1em;
            text-transform: uppercase; margin-bottom: 6px;
        }
        .page-h1 {
            font-size: 1.65rem; font-weight: 800;
            color: var(--text); letter-spacing: -0.03em; line-height: 1.15;
        }
        .page-sub { margin-top: 5px; font-size: 0.83rem; color: var(--muted); font-weight: 500; }

        /* ─── ALERT BANNER ─── */
        .alert-banner {
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
            padding: 14px 18px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            box-shadow: var(--shadow-sm);
            border-radius: var(--r); margin-bottom: 24px;
        }
        .alert-banner-left { display: flex; align-items: center; gap: 12px; }
        .alert-banner-ico {
            width: 36px; height: 36px; border-radius: 9px;
            background: #fef3c7;
            border: 1px solid #fde68a;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .alert-banner-title { font-size: 0.875rem; font-weight: 700; color: #78350f; }
        .alert-banner-sub { font-size: 0.74rem; color: #92400e; margin-top: 2px; }
        .btn-amber {
            padding: 8px 16px; border-radius: var(--r-sm);
            background: #f59e0b; border: none;
            color: #fff; font-size: 0.78rem; font-weight: 700;
            text-decoration: none; white-space: nowrap;
            transition: background 0.2s; font-family: inherit;
        }
        .btn-amber:hover { background: #d97706; }

        /* ─── KPI GRID ─── */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px; margin-bottom: 24px;
        }
        @media(max-width:1200px) { .kpi-grid { grid-template-columns: repeat(3,1fr); } }
        @media(max-width:700px)  { .kpi-grid { grid-template-columns: repeat(2,1fr); } }

        .kpi {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r); padding: 20px 18px 16px;
            box-shadow: var(--shadow);
            position: relative; overflow: hidden;
            transition: transform 0.18s, box-shadow 0.18s;
        }
        .kpi:hover { transform: translateY(-3px); box-shadow: 0 4px 20px rgba(15,29,53,0.1); }
        .kpi-top-bar {
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
        }
        .kpi.c-indigo .kpi-top-bar { background: linear-gradient(90deg, #6366f1, #2563eb); }
        .kpi.c-green  .kpi-top-bar { background: linear-gradient(90deg, #10b981, #16a34a); }
        .kpi.c-red    .kpi-top-bar { background: linear-gradient(90deg, #ef4444, #dc2626); }
        .kpi.c-amber  .kpi-top-bar { background: linear-gradient(90deg, #f59e0b, #d97706); }
        .kpi.c-violet .kpi-top-bar { background: linear-gradient(90deg, #8b5cf6, #7c3aed); }

        .kpi-ico {
            width: 36px; height: 36px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 14px; margin-top: 6px;
        }
        .kpi.c-indigo .kpi-ico { background: var(--indigo-lt); color: #2563eb; }
        .kpi.c-green  .kpi-ico { background: var(--green-lt);  color: #16a34a; }
        .kpi.c-red    .kpi-ico { background: var(--red-lt);    color: #dc2626; }
        .kpi.c-amber  .kpi-ico { background: var(--amber-lt);  color: #78350f; }
        .kpi.c-violet .kpi-ico { background: var(--violet-lt); color: #7c3aed; }

        .kpi-label { font-size: 0.68rem; font-weight: 700; color: var(--faint); text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 5px; }
        .kpi-val   { font-size: 2.1rem; font-weight: 800; color: var(--text); letter-spacing: -0.04em; line-height: 1; margin-bottom: 12px; font-family: 'JetBrains Mono', monospace; }
        .kpi-link  {
            font-size: 0.74rem; font-weight: 700; text-decoration: none;
            display: inline-flex; align-items: center; gap: 3px;
            transition: gap 0.15s;
        }
        .kpi-link:hover { gap: 7px; }
        .kpi.c-indigo .kpi-link { color: #2563eb; }
        .kpi.c-green  .kpi-link { color: #16a34a; }
        .kpi.c-red    .kpi-link { color: #dc2626; }
        .kpi.c-amber  .kpi-link { color: #78350f; }
        .kpi.c-violet .kpi-link { color: #7c3aed; }

        /* conformité mini bar */
        .kpi-mini-bar { margin-top: 8px; height: 3px; background: #e2e8f0; border-radius: 2px; overflow: hidden; }
        .kpi-mini-fill { height: 100%; border-radius: 2px; }

        /* ─── SECTION ─── */
        .section-hd {
            display: flex; align-items: baseline; justify-content: space-between;
            margin-bottom: 14px;
        }
        .section-h2 { font-size: 1rem; font-weight: 800; color: var(--text); }
        .section-desc { font-size: 0.78rem; color: #475569; margin-top: 2px; }
        .section-link { font-size: 0.78rem; font-weight: 700; color: var(--indigo); text-decoration: none; }
        .section-link:hover { text-decoration: underline; }

        /* ─── DIVIDER ─── */
        .divider { border: none; border-top: 1px solid var(--border); margin: 26px 0; }

        /* ─── CARD ─── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .card-hd {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 18px;
            border-bottom: 1px solid var(--border2);
        }
        .card-title { font-size: 0.9rem; font-weight: 800; color: var(--text); }
        .card-subtitle { font-size: 0.72rem; color: #475569; margin-top: 2px; }
        .card-link { font-size: 0.74rem; font-weight: 700; color: var(--indigo); text-decoration: none; }
        .card-link:hover { text-decoration: underline; }

        /* ─── CHART GRIDS ─── */
        .charts-row-main {
            display: grid;
            grid-template-columns: 1.6fr 1fr;
            gap: 16px; margin-bottom: 16px;
        }
        .charts-row-secondary {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px; margin-bottom: 16px;
        }
        .charts-row-bottom {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 16px; margin-bottom: 24px;
        }
        @media(max-width:1100px) {
            .charts-row-main,
            .charts-row-secondary { grid-template-columns: 1fr; }
            .charts-row-bottom { grid-template-columns: 1fr 1fr; }
        }

        .chart-body { padding: 18px; }
        .chart-box    { height: 260px; position: relative; }
        .chart-box-sm { height: 230px; position: relative; }
        .chart-box-xs { height: 200px; position: relative; }

        /* ─── SCORE GAUGE ─── */
        .gauge-wrap {
            display: flex; align-items: center; justify-content: center; flex-direction: column;
            padding: 24px 18px;
        }
        .gauge-ring {
            width: 140px; height: 140px; position: relative;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 16px;
        }
        .gauge-ring svg { position: absolute; inset: 0; width: 100%; height: 100%; transform: rotate(-90deg); }
        .gauge-inner { text-align: center; }
        .gauge-val { font-family: 'JetBrains Mono', monospace; font-size: 2.2rem; font-weight: 500; color: var(--text); line-height: 1; }
        .gauge-unit { font-size: 0.68rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.07em; margin-top: 4px; }
        .gauge-legend {
            display: grid; grid-template-columns: 1fr 1fr; gap: 8px; width: 100%;
        }
        .gauge-leg-item {
            display: flex; align-items: center; gap: 8px;
            padding: 8px 10px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: var(--r-sm);
            font-size: 0.76rem; color: var(--muted); font-weight: 600;
        }
        .g-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }

        /* ─── TASKS BREAKDOWN ─── */
        .tasks-list { padding: 18px; display: flex; flex-direction: column; gap: 10px; }
        .task-row-item {
            display: flex; align-items: center; gap: 12px;
        }
        .task-row-label {
            font-size: 0.82rem; color: var(--muted); width: 110px; flex-shrink: 0; font-weight: 600;
        }
        .task-row-bar { flex: 1; height: 7px; background: #e2e8f0; border-radius: 4px; overflow: hidden; }
        .task-row-fill { height: 100%; border-radius: 4px; }
        .task-row-count {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.78rem; color: var(--muted); width: 28px; text-align: right;
        }

        /* ─── TYPE BARS ─── */
        .type-list { padding: 18px; display: flex; flex-direction: column; gap: 11px; }
        .type-row { display: flex; align-items: center; gap: 12px; }
        .type-label { font-size: 0.8rem; color: var(--muted); width: 110px; flex-shrink: 0; font-weight: 600; text-transform: capitalize; }
        .type-bar-bg { flex: 1; height: 6px; background: #e2e8f0; border-radius: 3px; overflow: hidden; }
        .type-fill { height: 100%; border-radius: 3px; background: linear-gradient(90deg, #6366f1, #2563eb); }
        .type-count { font-family: 'JetBrains Mono', monospace; font-size: 0.76rem; color: var(--faint); width: 24px; text-align: right; }

        /* ─── TABLE ─── */
        .analyses-table { width: 100%; border-collapse: collapse; }
        .analyses-table th {
            padding: 11px 16px; text-align: left;
            font-size: 0.68rem; font-weight: 700;
            color: var(--faint); text-transform: uppercase; letter-spacing: 0.07em;
            background: #f8fafd;
            border-bottom: 1px solid var(--border);
        }
        .analyses-table td {
            padding: 13px 16px; font-size: 0.84rem; color: var(--muted);
            border-bottom: 1px solid var(--border2);
        }
        .analyses-table tr:last-child td { border-bottom: none; }
        .analyses-table tr:hover td { background: #f8fafd; color: var(--text); }
        .td-primary { color: var(--text); font-weight: 600; }

        /* ─── BADGES ─── */
        .badge {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 3px 9px; border-radius: 20px;
            font-size: 0.7rem; font-weight: 700;
        }
        .badge-green  { background: var(--green-lt);  color: #16a34a; border: 1px solid rgba(16,185,129,0.2); }
        .badge-red    { background: var(--red-lt);    color: #dc2626; border: 1px solid rgba(239,68,68,0.2); }
        .badge-amber  { background: var(--amber-lt);  color: #78350f; border: 1px solid rgba(245,158,11,0.2); }
        .badge-indigo { background: var(--indigo-lt); color: #93c5fd; border: 1px solid rgba(99,102,241,0.2); }
        .badge-muted  { background: rgba(100,116,139,0.1); color: #64748b; border: 1px solid rgba(100,116,139,0.15); }
        .badge-violet { background: var(--violet-lt); color: #7c3aed; border: 1px solid rgba(139,92,246,0.2); }

        /* ─── SCORE BAR ─── */
        .score-wrap { display: flex; align-items: center; gap: 8px; }
        .score-bar-bg { flex: 1; height: 4px; background: #e2e8f0; border-radius: 2px; overflow: hidden; }
        .score-bar-fill { height: 100%; border-radius: 2px; }
        .score-num { font-family: 'JetBrains Mono', monospace; font-size: 0.78rem; font-weight: 500; width: 28px; text-align: right; }

        /* ─── BTN VOIR ─── */
        .btn-voir {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 11px; border-radius: 7px;
            background: var(--indigo-lt); border: 1px solid rgba(99,102,241,0.22);
            color: #93c5fd; font-size: 0.73rem; font-weight: 700;
            text-decoration: none; transition: all 0.2s; white-space: nowrap;
        }
        .btn-voir:hover { background: rgba(99,102,241,0.22); color: #c7d2fe; }

        /* ─── ALERTS LIST ─── */
        .alert-row {
            display: flex; align-items: center; gap: 12px;
            padding: 13px 18px;
            border-bottom: 1px solid var(--border2);
            transition: background 0.12s;
        }
        .alert-row:last-child { border-bottom: none; }
        .alert-row:hover { background: var(--bg); }
        .alert-bar { width: 3px; height: 36px; border-radius: 3px; flex-shrink: 0; }
        .alert-main { flex: 1; min-width: 0; }
        .alert-msg { font-size: 0.84rem; font-weight: 600; color: var(--text); white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .alert-sub { font-size: 0.72rem; color: #475569; margin-top: 2px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        /* ─── EMPTY ─── */
        .empty { padding: 28px; font-size: 0.82rem; color: var(--faint); text-align: center; }

        /* ─── TWO COL ─── */
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px; }
        @media(max-width:900px) { .two-col { grid-template-columns: 1fr; } }

        /* ─── ANIMATIONS ─── */
        .fade-up { opacity: 0; transform: translateY(14px); animation: fu 0.44s forwards; }
        @keyframes fu { to { opacity: 1; transform: none; } }
        .d1 { animation-delay: .04s; } .d2 { animation-delay: .09s; }
        .d3 { animation-delay: .15s; } .d4 { animation-delay: .21s; }
        .d5 { animation-delay: .28s; } .d6 { animation-delay: .35s; }

        /* ─── RESPONSIVE ─── */
        @media(max-width:860px) {
            .sidebar { display: none; }
            .content { margin-left: 0; width: 100%; }
        }
    </style>
</head>
<body>

<div class="layout">

    <!-- ══════════ SIDEBAR ══════════ -->
    <aside class="sidebar">
        <div class="sidebar-head">
            <a href="#" class="brand">
                <div class="brand-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#fff" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <div class="brand-name">
                    SecureCompliance
                    <small>Espace Auditeur</small>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
           

            <a href="{{ route('auditor.dashboard') }}" class="nav-link active">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Tableau de bord
            </a>
            <a href="{{ route('auditor.analyses.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Analyses
            </a>
            <a href="{{ route('auditor.alerts.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                Alertes
               @if($alertesNonResolues > 0)
            <span class="nav-badge">{{ $alertesNonResolues }}</span>
        @endif
            </a>
            <a href="{{ route('auditor.tasks.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                 Tâches
        @if($tasksPendingValidationCount > 0)
            <span class="nav-badge">{{ $tasksPendingValidationCount }}</span>
        @endif
            </a>
            <a href="{{ route('auditor.audit-logs.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Audit logs
            </a>
        </nav>

         <div class="sidebar-foot">
            <a href="{{ route('profile.edit') }}" class="user-block">
                <div class="user-av">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <div>
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Auditeur</div>
                </div>
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <!-- ══════════ MAIN ══════════ -->
    <main class="content">
        <div class="topbar">
            <span class="topbar-title">Centre d'audit & conformité</span>
            <div class="topbar-spacer"></div>
            <div class="topbar-date"><span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}</div>
        </div>

        <div class="page-body">
            <div class="page-header fade-up">
                <div>
                    <div class="page-eyebrow">Espace auditeur</div>
                    <h1 class="page-h1">Bonjour, {{ Auth::user()->name }}</h1>
                    <p class="page-sub">Supervision de la conformité, des risques, des alertes et des tâches de révision.</p>
                </div>
            </div>

            @if($tasksPendingValidationCount > 0)
            <div class="alert-banner fade-up d1">
                <div class="alert-banner-left">
                    <div class="alert-banner-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#f59e0b" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    </div>
                    <div>
                        <p class="alert-banner-title">{{ $tasksPendingValidationCount }} tâche(s) en attente de vérification</p>
                        <p class="alert-banner-sub">Un analyste a envoyé une correction — votre validation est requise.</p>
                    </div>
                </div>
                <a href="{{ route('auditor.tasks.index') }}" class="btn-amber">Voir les tâches →</a>
            </div>
            @endif

            <!-- KPI Grid -->
            <div class="kpi-grid fade-up d1">
                <div class="kpi c-indigo">
                    <div class="kpi-top-bar"></div>
                    <div class="kpi-ico"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg></div>
                    <p class="kpi-label">Total analyses</p>
                    <p class="kpi-val">{{ $totalAnalyses }}</p>
                    
                </div>

                <div class="kpi c-green">
                    <div class="kpi-top-bar"></div>
                    <div class="kpi-ico"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg></div>
                    <p class="kpi-label">Taux conformité</p>
                    <p class="kpi-val">{{ $tauxConformite }}%</p>
                    <div class="kpi-mini-bar"><div class="kpi-mini-fill" style="width:{{ $tauxConformite }}%; background:{{ $tauxConformite >= 70 ? '#16a34a' : ($tauxConformite >= 40 ? '#d97706' : '#dc2626') }};"></div></div>
                </div>

                <div class="kpi c-red">
                    <div class="kpi-top-bar"></div>
                    <div class="kpi-ico"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
                    <p class="kpi-label">Alertes critiques</p>
                    <p class="kpi-val">{{ $alertesCritiques }}</p>
                   
                </div>

                <div class="kpi c-amber">
                    <div class="kpi-top-bar"></div>
                    <div class="kpi-ico"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg></div>
                    <p class="kpi-label">Alertes en attente</p>
                    <p class="kpi-val">{{ $alertesNonResolues }}</p>
                    
                </div>

                <div class="kpi c-violet">
                    <div class="kpi-top-bar"></div>
                    <div class="kpi-ico"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg></div>
                    <p class="kpi-label">Score risque moyen</p>
                    <p class="kpi-val">{{ $scoreMoyen }}</p>
                    
                </div>
            </div>

            <hr class="divider">

            <div class="section-hd fade-up d2" id="charts-section">
                <div>
                    <h2 class="section-h2">Analyse graphique de conformité</h2>
                    <p class="section-desc">Graphes utiles sans répétition : conformité, sévérité, tâches, alertes et risque moyen.</p>
                </div>
            </div>

            <!-- Ligne 1 -->
            <div class="charts-row-main fade-up d2">
                <div class="card">
                    <div class="card-hd"><div><p class="card-title">Évolution des analyses auditées</p><p class="card-subtitle">Activité de contrôle sur les 30 derniers jours</p></div></div>
                    <div class="chart-body"><div class="chart-box"><canvas id="chartEvolution"></canvas></div></div>
                </div>
                <div class="card">
                    <div class="card-hd"><div><p class="card-title">Répartition conformité</p><p class="card-subtitle">Conforme · Non conforme · À vérifier</p></div></div>
                    <div class="chart-body"><div class="chart-box"><canvas id="chartConformite"></canvas></div></div>
                </div>
            </div>

            <!-- Ligne 2 -->
            <div class="charts-row-secondary fade-up d3">
                <div class="card">
                    <div class="card-hd"><div><p class="card-title">Répartition par sévérité</p><p class="card-subtitle">Faible · Moyen · Élevé · Critique</p></div></div>
                    <div class="chart-body"><div class="chart-box-sm"><canvas id="chartSeverite"></canvas></div></div>
                </div>
                <div class="card">
                    <div class="card-hd"><div><p class="card-title">Tâches de révision par statut</p><p class="card-subtitle">Ouvertes · En cours · En révision · Fermées</p></div><a href="{{ route('auditor.tasks.index') }}" class="card-link">Voir toutes →</a></div>
                    
                    <div class="chart-body"><div class="chart-box-sm"><canvas id="chartTasksStatus"></canvas></div></div>
                </div>
            </div>

            <!-- Ligne 3 -->
            <div class="charts-row-bottom fade-up d4">
                <div class="card">
                    <div class="card-hd"><div><p class="card-title">Score de risque moyen</p><p class="card-subtitle">Niveau global de risque</p></div></div>
                    <div class="gauge-wrap">
                        @php
                            $score = $scoreMoyen;
                            $r = 54;
                            $circ = 2 * M_PI * $r;
                            $offset = $circ - ($score / 100) * $circ;
                            $scoreColor = $score >= 70 ? '#dc2626' : ($score >= 40 ? '#d97706' : '#16a34a');
                        @endphp
                        <div class="gauge-ring">
                            <svg viewBox="0 0 140 140">
                                <circle cx="70" cy="70" r="{{ $r }}" fill="none" stroke="#e2e8f0" stroke-width="12"/>
                                <circle cx="70" cy="70" r="{{ $r }}" fill="none" stroke="{{ $scoreColor }}" stroke-width="12" stroke-dasharray="{{ $circ }}" stroke-dashoffset="{{ $offset }}" stroke-linecap="round"/>
                            </svg>
                            <div class="gauge-inner"><div class="gauge-val" style="color:{{ $scoreColor }}">{{ $scoreMoyen }}</div><div class="gauge-unit">/100</div></div>
                        </div>
                        <div class="gauge-legend">
                            <div class="gauge-leg-item"><span class="g-dot" style="background:#16a34a;"></span>Faible &lt;40</div>
                            <div class="gauge-leg-item"><span class="g-dot" style="background:#d97706;"></span>Moyen 40–70</div>
                            <div class="gauge-leg-item"><span class="g-dot" style="background:#dc2626;"></span>Élevé &gt;70</div>
                            <div class="gauge-leg-item"><span class="g-dot" style="background:#7c3aed;"></span>Critique 90+</div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-hd"><div><p class="card-title">Score moyen par type</p><p class="card-subtitle">Risque moyen par catégorie d'analyse</p></div></div>
                    <div class="chart-body"><div class="chart-box-xs"><canvas id="chartRiskType"></canvas></div></div>
                </div>

                <div class="card">
                    <div class="card-hd"><div><p class="card-title">Alertes non résolues par niveau</p><p class="card-subtitle">Critique · Élevé · Moyen · Faible</p></div></div>
                    <div class="chart-body"><div class="chart-box-xs"><canvas id="chartAlertsLevel"></canvas></div></div>
                </div>
            </div>

            <hr class="divider">

            <div class="section-hd fade-up d4" id="analyses-section">
                <div>
                    <h2 class="section-h2">Dernières analyses</h2>
                    <p class="section-desc">Contrôle rapide du score de risque et de la conformité.</p>
                </div>
            </div>

            <div class="card fade-up d4" style="margin-bottom:24px;">
                @if($analyses->isEmpty())
                    <div class="empty">Aucune analyse disponible.</div>
                @else
                <table class="analyses-table">
                    <thead>
                        <tr><th>Titre</th><th>Type</th><th>Score</th><th>Conformité</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach($analyses->take(8) as $analysis)
                        <tr>
                            <td class="td-primary">{{ Str::limit($analysis->title, 34) }}</td>
                            <td>{{ ucfirst($analysis->data_type ?? '—') }}</td>
                            <td>
                                @if($analysis->result)
                                    @php $sc = $analysis->result->risk_score; @endphp
                                    <div class="score-wrap"><div class="score-bar-bg"><div class="score-bar-fill" style="width:{{ $sc }}%; background:{{ $sc >= 70 ? '#dc2626' : ($sc >= 40 ? '#d97706' : '#16a34a') }}"></div></div><span class="score-num" style="color:{{ $sc >= 70 ? '#dc2626' : ($sc >= 40 ? '#d97706' : '#16a34a') }}">{{ $sc }}</span></div>
                                @else
                                    <span style="color:var(--faint)">—</span>
                                @endif
                            </td>
                            <td>
                                @if($analysis->result)
                                    @if($analysis->result->compliance_status === 'non_conforme')
                                        <span class="badge badge-red">Non conforme</span>
                                    @elseif($analysis->result->compliance_status === 'conforme')
                                        <span class="badge badge-green">Conforme</span>
                                    @else
                                        <span class="badge badge-amber">À vérifier</span>
                                    @endif
                                @else
                                    <span class="badge badge-muted">En attente</span>
                                @endif
                            </td>
                            <td><a href="{{ route('auditor.analyses.show', $analysis->id) }}" class="btn-voir">Voir</a></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>

            <div class="section-hd fade-up d5" id="alertes-section">
                <div>
                    <h2 class="section-h2">Alertes critiques non résolues</h2>
                    <p class="section-desc">Incidents à traiter en priorité.</p>
                </div>
            </div>

            <div class="card fade-up d5" style="margin-bottom:24px;">
                <div class="card-hd"><div><p class="card-title">Liste des alertes critiques</p><p class="card-subtitle">Niveau critique · Non résolues</p></div></div>
                @if($alertesCritiquesList->isEmpty())
                    <div class="empty">✓ Aucune alerte critique en cours.</div>
                @else
                    @foreach($alertesCritiquesList as $alerte)
                    <div class="alert-row">
                        <div class="alert-bar" style="background:#dc2626;"></div>
                        <div class="alert-main">
                            <p class="alert-msg">{{ Str::limit($alerte->message, 70) }}</p>
                            <p class="alert-sub">{{ $alerte->result->analysis->title ?? '—' }} · {{ $alerte->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="badge badge-red">Critique</span>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const GRID = '#e2e8f0';
const TEXT = '#64748b';

const donutOpts = {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '65%',
    plugins: {
        legend: {
            position: 'bottom',
            labels: { color: TEXT, usePointStyle: true, padding: 14, font: { size: 11, family: 'Plus Jakarta Sans' } }
        }
    }
};

new Chart(document.getElementById('chartEvolution'), {
    type: 'line',
    data: {
        labels: @json($evolutionLabels),
        datasets: [{
            label: 'Analyses',
            data: @json($evolutionData),
            borderColor: '#2563eb',
            backgroundColor: 'rgba(37,99,235,0.08)',
            fill: true,
            tension: 0.4,
            pointRadius: 3,
            pointBackgroundColor: '#2563eb'
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { ticks: { color: TEXT, font: { size: 10 }, maxTicksLimit: 10 }, grid: { color: GRID } },
            y: { beginAtZero: true, ticks: { color: TEXT, precision: 0, font: { size: 11 } }, grid: { color: GRID } }
        }
    }
});

new Chart(document.getElementById('chartConformite'), {
    type: 'doughnut',
    data: {
        labels: ['Conforme', 'Non conforme', 'À vérifier'],
        datasets: [{
            data: [{{ $conformes }}, {{ $nonConformes }}, {{ $aVerifier }}],
            backgroundColor: ['rgba(22,163,74,0.8)', 'rgba(220,38,38,0.8)', 'rgba(217,119,6,0.8)'],
            borderColor: ['#16a34a','#dc2626','#d97706'],
            borderWidth: 2
        }]
    },
    options: donutOpts
});

new Chart(document.getElementById('chartSeverite'), {
    type: 'bar',
    data: {
        labels: ['Faible', 'Moyen', 'Élevé', 'Critique'],
        datasets: [{
            data: [{{ $sevFaible }}, {{ $sevMoyen }}, {{ $sevEleve }}, {{ $sevCritique }}],
            backgroundColor: ['rgba(22,163,74,0.7)','rgba(217,119,6,0.7)','rgba(220,38,38,0.7)','rgba(124,58,237,0.7)'],
            borderColor: ['#16a34a','#d97706','#dc2626','#7c3aed'],
            borderWidth: 1.5,
            borderRadius: 8
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { ticks: { color: TEXT, font: { size: 11 } }, grid: { display: false } },
            y: { beginAtZero: true, ticks: { color: TEXT, precision: 0, font: { size: 11 } }, grid: { color: GRID } }
        }
    }
});

new Chart(document.getElementById('chartTasksStatus'), {
    type: 'bar',
    data: {
        labels: ['Ouvertes', 'En cours', 'En révision', 'Fermées'],
        datasets: [{
            label: 'Tâches',
            data: [{{ $tStatOpen }}, {{ $tStatInProg }}, {{ $tStatRev }}, {{ $tStatClosed }}],
            backgroundColor: ['rgba(37,99,235,0.72)','rgba(217,119,6,0.72)','rgba(2,132,199,0.72)','rgba(22,163,74,0.72)'],
            borderColor: ['#2563eb','#d97706','#0284c7','#16a34a'],
            borderWidth: 1.5,
            borderRadius: 8
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, ticks: { color: TEXT, precision: 0, font: { size: 11 } }, grid: { color: GRID } },
            y: { ticks: { color: TEXT, font: { size: 11 } }, grid: { display: false } }
        }
    }
});

new Chart(document.getElementById('chartRiskType'), {
    type: 'bar',
    data: {
        labels: @json($avgRiskLabels),
        datasets: [{
            label: 'Score moyen',
            data: @json($avgRiskData),
            backgroundColor: 'rgba(37,99,235,0.7)',
            borderColor: '#2563eb',
            borderWidth: 1.5,
            borderRadius: 7
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            x: { ticks: { color: TEXT, font: { size: 10 } }, grid: { display: false } },
            y: { beginAtZero: true, max: 100, ticks: { color: TEXT, font: { size: 11 } }, grid: { color: GRID } }
        }
    }
});

new Chart(document.getElementById('chartAlertsLevel'), {
    type: 'doughnut',
    data: {
        labels: @json($alertsLevelLabels),
        datasets: [{
            data: @json($alertsLevelData),
            backgroundColor: ['rgba(220,38,38,0.78)','rgba(217,119,6,0.78)','rgba(37,99,235,0.72)','rgba(22,163,74,0.72)'],
            borderColor: ['#dc2626','#d97706','#2563eb','#16a34a'],
            borderWidth: 2
        }]
    },
    options: donutOpts
});
</script>
</body>
</html>
