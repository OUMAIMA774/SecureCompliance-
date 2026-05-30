<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administration — SecureCompliance </title>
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
            --border:    #e2e8f2;
            --border2:   #eef1f7;
            --text:      #0f1d35;
            --muted:     #64748b;
            --faint:     #94a3b8;
            --sidebar-bg:#0d1626;
            --sidebar2:  #141f35;
            --accent:    #2563eb;
            --accent-lt: #eff6ff;
            --green:     #16a34a;
            --green-lt:  #f0fdf4;
            --red:       #dc2626;
            --red-lt:    #fef2f2;
            --amber:     #d97706;
            --amber-lt:  #fffbeb;
            --violet:    #7c3aed;
            --violet-lt: #f5f3ff;
            --r:   16px;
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
            position: fixed;
            top: 0; bottom: 0; left: 0;
            display: flex; flex-direction: column;
            padding: 0;
            z-index: 100;
            border-right: 1px solid rgba(255,255,255,0.04);
        }

        .sidebar-head {
            padding: 22px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .brand {
            display: flex; align-items: center; gap: 11px;
            text-decoration: none;
        }
        .brand-ico {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 18px rgba(37,99,235,0.35);
            flex-shrink: 0;
        }
        .brand-name {
            font-size: 0.92rem; font-weight: 800;
            color: #f8fafc; letter-spacing: -0.02em; line-height: 1.1;
        }
        .brand-name small {
            display: block; font-size: 0.67rem; font-weight: 500;
            color: #475569; margin-top: 2px; letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .sidebar-nav { flex: 1; padding: 18px 12px; overflow-y: auto; }

        .nav-section-label {
            font-size: 0.63rem; font-weight: 700;
            color: #334155; text-transform: uppercase;
            letter-spacing: 0.1em; padding: 0 8px;
            margin-bottom: 8px; margin-top: 18px;
        }
        .nav-section-label:first-child { margin-top: 0; }

        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: var(--r-sm);
            color: #94a3b8; text-decoration: none;
            font-size: 0.84rem; font-weight: 600;
            margin-bottom: 2px;
            transition: background 0.15s, color 0.15s;
            position: relative;
        }
        .nav-link svg { flex-shrink: 0; }
        .nav-link:hover { background: rgba(255,255,255,0.06); color: #cbd5e1; }
        .nav-link.active {
            background: rgba(37,99,235,0.2);
            color: #93c5fd;
            border: 1px solid rgba(37,99,235,0.25);
        }
        .nav-link .nav-badge {
            margin-left: auto;
            background: var(--red);
            color: #fff;
            font-size: 0.6rem; font-weight: 700;
            padding: 2px 6px; border-radius: 20px;
            font-family: 'JetBrains Mono', monospace;
        }

        .sidebar-foot {
            padding: 14px 12px 16px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .user-block {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 10px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: var(--r-sm);
            text-decoration: none;
            transition: background 0.2s;
            margin-bottom: 8px;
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
        .user-name { font-size: 0.82rem; font-weight: 700; color: #f1f5f9; }
        .user-role { font-size: 0.65rem; color: #475569; margin-top: 1px; text-transform: uppercase; letter-spacing: 0.06em; }

        .logout-btn {
            width: 100%;
            display: flex; align-items: center; justify-content: center; gap: 7px;
            padding: 9px 14px;
            background: rgba(220,38,38,0.1);
            border: 1px solid rgba(220,38,38,0.18);
            border-radius: var(--r-sm);
            color: #fca5a5;
            font-size: 0.8rem; font-weight: 700;
            cursor: pointer; font-family: inherit;
            transition: background 0.2s, border-color 0.2s;
        }
        .logout-btn:hover { background: rgba(220,38,38,0.18); border-color: rgba(220,38,38,0.35); }

        /* ─── MAIN CONTENT ─── */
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
            padding: 0 28px;
            gap: 14px;
        }
        .topbar-title {
            font-size: 0.92rem; font-weight: 800; color: var(--text);
        }
        .topbar-spacer { flex: 1; }
        .topbar-time {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.72rem; color: var(--faint);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 5px 11px;
        }
        .live-dot {
            display: inline-block; width: 7px; height: 7px;
            border-radius: 50%; background: #22c55e;
            box-shadow: 0 0 0 2px rgba(34,197,94,0.25);
            animation: pulse 2s infinite;
            vertical-align: middle; margin-right: 6px;
        }
        @keyframes pulse { 0%,100%{box-shadow:0 0 0 2px rgba(34,197,94,0.25)} 50%{box-shadow:0 0 0 5px rgba(34,197,94,0.1)} }

        /* ─── PAGE BODY ─── */
        .page-body {
            padding: 28px 28px 72px;
        }

        /* ─── PAGE HEADER ─── */
        .page-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            margin-bottom: 28px;
        }
        .page-eyebrow {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.65rem; font-weight: 600;
            color: var(--accent); letter-spacing: 0.1em;
            text-transform: uppercase; margin-bottom: 5px;
        }
        .page-h1 {
            font-size: 1.7rem; font-weight: 800;
            color: var(--text); letter-spacing: -0.03em; line-height: 1.15;
        }
        .page-sub {
            margin-top: 5px; font-size: 0.83rem; color: var(--muted); font-weight: 500;
        }

        /* ─── KPI GRID ─── */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 14px;
            margin-bottom: 22px;
        }
        @media(max-width:1200px){ .kpi-grid{grid-template-columns:repeat(3,1fr);} }
        @media(max-width:700px){ .kpi-grid{grid-template-columns:repeat(2,1fr);} }

        .kpi {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 20px 18px 16px;
            box-shadow: var(--shadow);
            position: relative; overflow: hidden;
            transition: transform 0.18s, box-shadow 0.18s;
        }
        .kpi:hover { transform: translateY(-3px); box-shadow: 0 4px 20px rgba(15,29,53,0.1); }

        .kpi-accent-bar {
            position: absolute; top: 0; left: 0; right: 0;
            height: 3px; border-radius: var(--r) var(--r) 0 0;
        }
        .kpi.c-blue  .kpi-accent-bar { background: linear-gradient(90deg,#2563eb,#1d4ed8); }
        .kpi.c-green .kpi-accent-bar { background: linear-gradient(90deg,#16a34a,#15803d); }
        .kpi.c-red   .kpi-accent-bar { background: linear-gradient(90deg,#dc2626,#b91c1c); }
        .kpi.c-amber .kpi-accent-bar { background: linear-gradient(90deg,#d97706,#b45309); }
        .kpi.c-violet.kpi-accent-bar { background: linear-gradient(90deg,#7c3aed,#6d28d9); }
        .kpi.c-violet .kpi-accent-bar { background: linear-gradient(90deg,#7c3aed,#6d28d9); }

        .kpi-ico {
            width: 36px; height: 36px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 14px; margin-top: 4px;
        }
        .kpi.c-blue  .kpi-ico { background: var(--accent-lt); }
        .kpi.c-green .kpi-ico { background: var(--green-lt); }
        .kpi.c-red   .kpi-ico { background: var(--red-lt); }
        .kpi.c-amber .kpi-ico { background: var(--amber-lt); }
        .kpi.c-violet .kpi-ico { background: var(--violet-lt); }

        .kpi-label { font-size: 0.7rem; font-weight: 700; color: var(--faint); text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 5px; }
        .kpi-val { font-size: 2.2rem; font-weight: 800; color: var(--text); letter-spacing: -0.04em; line-height: 1; margin-bottom: 12px; }
        .kpi-lnk {
            font-size: 0.76rem; font-weight: 700; text-decoration: none;
            display: inline-flex; align-items: center; gap: 3px;
            transition: gap 0.15s;
        }
        .kpi-lnk:hover { gap: 6px; }
        .kpi.c-blue  .kpi-lnk { color: var(--accent); }
        .kpi.c-green .kpi-lnk { color: var(--green); }
        .kpi.c-red   .kpi-lnk { color: var(--red); }
        .kpi.c-amber .kpi-lnk { color: var(--amber); }
        .kpi.c-violet .kpi-lnk { color: var(--violet); }

        /* ─── ALERT BANNER ─── */
        .alert-banner {
            display: flex; align-items: center; justify-content: space-between; gap: 16px;
            padding: 14px 18px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-radius: var(--r);
            margin-bottom: 22px;
            box-shadow: var(--shadow-sm);
        }
        .alert-banner-left { display: flex; align-items: center; gap: 12px; }
        .alert-banner-ico {
            width: 36px; height: 36px; border-radius: 9px;
            background: #fef3c7; border: 1px solid #fde68a;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .alert-banner-title { font-size: 0.875rem; font-weight: 700; color: #78350f; }
        .alert-banner-sub   { font-size: 0.74rem; color: #92400e; margin-top: 2px; }
        .btn-amber {
            padding: 8px 14px; border-radius: var(--r-sm);
            background: #f59e0b; color: #fff;
            font-size: 0.78rem; font-weight: 700;
            text-decoration: none; white-space: nowrap;
            transition: background 0.2s; font-family: inherit; border: none; cursor: pointer;
        }
        .btn-amber:hover { background: #d97706; }

        /* ─── SECTION HEADER ─── */
        .section-hd {
            display: flex; align-items: baseline; justify-content: space-between;
            margin-bottom: 14px;
        }
        .section-h2 { font-size: 1rem; font-weight: 800; color: var(--text); }
        .section-desc { font-size: 0.78rem; color: var(--muted); margin-top: 2px; }
        .section-lnk { font-size: 0.78rem; font-weight: 700; color: var(--accent); text-decoration: none; }
        .section-lnk:hover { text-decoration: underline; }

        /* ─── DIVIDER ─── */
        .divider { border: none; border-top: 1px solid var(--border); margin: 24px 0; }

        /* ─── CHARTS ─── */
        .charts-row-1 {
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 16px;
            margin-bottom: 16px;
        }
        .charts-row-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 24px;
        }
        @media(max-width:1000px){ .charts-row-1,.charts-row-2{grid-template-columns:1fr;} }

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
        .card-hd-left {}
        .card-title { font-size: 0.9rem; font-weight: 800; color: var(--text); }
        .card-subtitle { font-size: 0.74rem; color: var(--muted); margin-top: 2px; }
        .card-lnk { font-size: 0.76rem; font-weight: 700; color: var(--accent); text-decoration: none; }
        .card-lnk:hover { text-decoration: underline; }
        .chart-body { padding: 18px; }
        .chart-box { height: 260px; position: relative; }
        .chart-box-sm { height: 230px; position: relative; }

        /* ─── BOTTOM TWO-COL ─── */
        .two-col {
            display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 16px;
        }
        @media(max-width:900px){ .two-col{grid-template-columns:1fr;} }

        /* ─── USER / ALERT ROWS ─── */
        .item-row {
            display: flex; align-items: center; gap: 12px;
            padding: 13px 18px;
            border-bottom: 1px solid var(--border2);
            transition: background 0.12s;
        }
        .item-row:last-child { border-bottom: none; }
        .item-row:hover { background: #f8fafd; }

        .av {
            width: 36px; height: 36px; border-radius: 50%;
            background: #dbeafe; color: #1d4ed8;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.72rem; font-weight: 800;
            font-family: 'JetBrains Mono', monospace;
            flex-shrink: 0;
        }
        .item-main { flex: 1; min-width: 0; }
        .item-name {
            font-size: 0.85rem; font-weight: 700; color: var(--text);
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .item-sub {
            font-size: 0.72rem; color: var(--muted); margin-top: 2px;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }

        .badge {
            display: inline-flex; align-items: center;
            padding: 3px 9px; border-radius: 20px;
            font-size: 0.65rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.05em;
            flex-shrink: 0;
        }
        .badge.admin    { background: #fee2e2; color: #991b1b; }
        .badge.analyste { background: #dcfce7; color: #166534; }
        .badge.auditeur { background: #fef3c7; color: #92400e; }
        .badge.resolved { background: #dcfce7; color: #166534; }
        .badge.pending  { background: #fee2e2; color: #991b1b; }

        .alert-bar {
            width: 3px; height: 38px; border-radius: 3px; flex-shrink: 0;
        }

        /* ─── AUDIT LOG ─── */
        .log-row {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 18px;
            border-bottom: 1px solid var(--border2);
            transition: background 0.12s;
        }
        .log-row:last-child { border-bottom: none; }
        .log-row:hover { background: #f8fafd; }
        .log-time {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.66rem; color: var(--faint);
            width: 76px; flex-shrink: 0;
        }
        .log-text { flex: 1; font-size: 0.8rem; color: var(--muted); }
        .log-text strong { color: var(--text); font-weight: 700; }
        .log-tag {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.6rem; font-weight: 700;
            padding: 2px 7px; border-radius: 5px;
            text-transform: uppercase; flex-shrink: 0;
        }
        .log-tag.cr { background: #fee2e2; color: #991b1b; }
        .log-tag.ok { background: #dcfce7; color: #166534; }
        .log-tag.up { background: #fef3c7; color: #92400e; }
        .log-tag.in { background: #dbeafe; color: #1e40af; }

        /* ─── RISK + TASKS BOTTOM ─── */
        .analytics-grid {
            display: grid; grid-template-columns: 1.2fr 1fr; gap: 16px;
        }
        @media(max-width:900px){ .analytics-grid{grid-template-columns:1fr;} }

        .risk-bars-wrap {
            display: flex; align-items: flex-end; gap: 18px;
            padding: 22px 20px 14px;
            height: 200px;
        }
        .risk-col { flex: 1; display: flex; flex-direction: column; align-items: center; height: 100%; justify-content: flex-end; }
        .risk-track {
            width: 100%; max-width: 72px; height: 130px;
            background: #f1f5f9; border-radius: 10px;
            overflow: hidden; border: 1px solid var(--border);
            display: flex; align-items: flex-end;
        }
        .risk-fill { width: 100%; border-radius: 10px 10px 0 0; min-height: 4px; }
        .risk-fill.low   { background: linear-gradient(180deg,#22c55e,#15803d); }
        .risk-fill.med   { background: linear-gradient(180deg,#f59e0b,#b45309); }
        .risk-fill.high  { background: linear-gradient(180deg,#ef4444,#b91c1c); }
        .risk-pct { margin-top: 7px; font-size: 1rem; font-weight: 800; color: var(--text); }
        .risk-lbl { font-size: 0.67rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.06em; margin-top: 2px; }
        .risk-cnt { font-family: 'JetBrains Mono', monospace; font-size: 0.63rem; color: var(--faint); margin-top: 2px; }

        .task-body { padding: 20px; }
        .task-donut-wrap { display: flex; justify-content: center; margin: 14px 0 20px; }
        .task-donut {
            width: 140px; height: 140px; border-radius: 50%;
            background: conic-gradient(#2563eb 0% {{ $tasksProgressPercent }}%, #e2e8f2 {{ $tasksProgressPercent }}% 100%);
            display: flex; align-items: center; justify-content: center;
            position: relative;
        }
        .task-donut::after {
            content:'';
            position: absolute;
            width: 100px; height: 100px; border-radius: 50%;
            background: var(--surface);
            border: 1px solid var(--border);
        }
        .task-donut-inner { position: relative; z-index: 1; text-align: center; }
        .task-val { font-size: 1.75rem; font-weight: 800; color: var(--text); line-height: 1; }
        .task-lbl { font-size: 0.62rem; color: var(--muted); text-transform: uppercase; letter-spacing: 0.07em; margin-top: 2px; }
        .task-legend { display: grid; grid-template-columns: 1fr 1fr; gap: 8px; }
        .task-leg-item {
            display: flex; align-items: center; gap: 8px;
            padding: 8px 10px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: var(--r-sm);
            font-size: 0.77rem; color: var(--muted); font-weight: 600;
        }
        .t-dot { width: 7px; height: 7px; border-radius: 50%; flex-shrink: 0; }
        .t-dot.open  { background: #2563eb; }
        .t-dot.prog  { background: #f59e0b; }
        .t-dot.rev   { background: #f97316; }
        .t-dot.done  { background: #16a34a; }

        /* ─── QUICK ACTIONS ─── */
        .actions-grid {
            display: grid; grid-template-columns: repeat(4,1fr); gap: 12px;
            margin-bottom: 24px;
        }
        @media(max-width:1000px){ .actions-grid{grid-template-columns:repeat(2,1fr);} }
        .action-tile {
            display: flex; flex-direction: column; align-items: flex-start;
            padding: 16px; border-radius: var(--r);
            background: var(--surface);
            border: 1px solid var(--border);
            text-decoration: none;
            box-shadow: var(--shadow-sm);
            transition: transform 0.18s, box-shadow 0.18s, border-color 0.18s;
            position: relative;
        }
        .action-tile:hover { transform: translateY(-3px); box-shadow: 0 6px 20px rgba(15,29,53,0.1); }
        .action-tile.at-blue:hover  { border-color: rgba(37,99,235,0.3); }
        .action-tile.at-green:hover { border-color: rgba(22,163,74,0.3); }
        .action-tile.at-red:hover   { border-color: rgba(220,38,38,0.3); }
        .action-tile.at-amber:hover { border-color: rgba(217,119,6,0.3); }
        .action-ico {
            width: 38px; height: 38px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 13px;
        }
        .at-blue  .action-ico { background: var(--accent-lt); }
        .at-green .action-ico { background: var(--green-lt); }
        .at-red   .action-ico { background: var(--red-lt); }
        .at-amber .action-ico { background: var(--amber-lt); }
        .action-name { font-size: 0.84rem; font-weight: 800; color: var(--text); margin-bottom: 3px; }
        .action-desc { font-size: 0.73rem; color: var(--muted); line-height: 1.4; }
        .action-arrow {
            position: absolute; bottom: 12px; right: 14px;
            font-size: 0.8rem; color: var(--border);
            transition: all 0.18s;
        }
        .action-tile:hover .action-arrow { color: var(--faint); right: 10px; }

        /* ─── EMPTY ─── */
        .empty { padding: 26px; font-size: 0.82rem; color: var(--faint); text-align: center; }

        /* ─── ANIMATIONS ─── */
        .fade-up { opacity:0; transform:translateY(12px); animation:fu 0.42s forwards; }
        @keyframes fu { to{opacity:1;transform:none;} }
        .d1{animation-delay:.04s} .d2{animation-delay:.09s} .d3{animation-delay:.14s}
        .d4{animation-delay:.19s} .d5{animation-delay:.25s} .d6{animation-delay:.32s}

        /* ─── RESPONSIVE ─── */
        @media(max-width:850px){
            .sidebar { display:none; }
            .content { margin-left:0; width:100%; }
        }
    </style>
</head>
<body>
<div class="layout">

    <!-- ════════════ SIDEBAR ════════════ -->
    <aside class="sidebar">
        <div class="sidebar-head">
            <a href="#" class="brand">
                <div class="brand-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#fff" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <div class="brand-name">
                    SecureCompliance
                    <small>Admin Console</small>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
           

            <a href="{{ route('admin.dashboard') }}" class="nav-link active">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Tableau de bord
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Utilisateurs
            </a>
            <a href="{{ route('admin.analyses.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Analyses
            </a>
            <a href="{{ route('admin.alerts.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                Alertes
                @if($alertsCount > 0)
                    <span class="nav-badge">{{ $alertsCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.tasks.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Tâches
                @if(($openTasksCount ?? 0) > 0)
                    <span class="nav-badge">{{ $openTasksCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.audit-logs.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Audit logs
            </a>
        </nav>

        <div class="sidebar-foot">
            <a href="{{ route('profile.edit') }}" class="user-block">
                <div class="user-av">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <div>
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Administrateur</div>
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

    <!-- ════════════ CONTENT ════════════ -->
    <main class="content">

        <!-- Topbar -->
        <div class="topbar">
            <span class="topbar-title">Centre de contrôle</span>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </div>

        <div class="page-body">

            <!-- Page header -->
            <div class="page-header fade-up">
                <div>
                    
                    <div class="page-eyebrow">Espace administrateur</div>
<h1 class="page-h1">Bonjour, {{ Auth::user()->name }}</h1>
<p class="page-sub">Supervision globale des analyses, alertes, utilisateurs et conformité.</p>
                </div>
            </div>

            <!-- KPIs -->
            <div class="kpi-grid fade-up d1">

                <div class="kpi c-blue">
                    <div class="kpi-accent-bar"></div>
                    <div class="kpi-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#2563eb" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <p class="kpi-label">Utilisateurs</p>
                    <p class="kpi-val">{{ $usersCount }}</p>
                    <a href="{{ route('admin.users.index') }}" class="kpi-lnk">Gérer →</a>
                </div>

                <div class="kpi c-green">
                    <div class="kpi-accent-bar"></div>
                    <div class="kpi-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#16a34a" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                    <p class="kpi-label">Analyses</p>
                    <p class="kpi-val">{{ $analysesCount }}</p>
                    <a href="{{ route('admin.analyses.index') }}" class="kpi-lnk">Voir toutes →</a>
                </div>

                <div class="kpi c-red">
                    <div class="kpi-accent-bar"></div>
                    <div class="kpi-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#dc2626" stroke-width="1.8" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                    </div>
                    <p class="kpi-label">Alertes</p>
                    <p class="kpi-val">{{ $alertsCount }}</p>
                    <a href="{{ route('admin.alerts.index') }}" class="kpi-lnk">Superviser →</a>
                </div>

                <div class="kpi c-amber">
                    <div class="kpi-accent-bar"></div>
                    <div class="kpi-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#d97706" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <p class="kpi-label">Audit logs</p>
                    <p class="kpi-val">{{ $auditLogsCount }}</p>
                    <a href="{{ route('admin.audit-logs.index') }}" class="kpi-lnk">Consulter →</a>
                </div>

                <div class="kpi c-violet">
                    <div class="kpi-accent-bar"></div>
                    <div class="kpi-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#7c3aed" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    </div>
                    <p class="kpi-label">Tâches ouvertes</p>
                    <p class="kpi-val">{{ $openTasksCount ?? 0 }}</p>
                    <a href="{{ route('admin.tasks.index') }}" class="kpi-lnk">Consulter →</a>
                </div>

            </div>

        

            <!-- Quick actions -->
            <div class="section-hd fade-up d2">
                <div><h2 class="section-h2">Actions rapides</h2></div>
            </div>
            <div class="actions-grid fade-up d2">
                <a href="{{ route('admin.users.index') }}" class="action-tile at-blue">
                    <div class="action-ico"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#2563eb" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="23" y1="11" x2="17" y2="11"/><line x1="20" y1="8" x2="20" y2="14"/></svg></div>
                    <p class="action-name">Gérer les utilisateurs</p>
                    <p class="action-desc">Créer, modifier ou supprimer des comptes.</p>
                    <span class="action-arrow">→</span>
                </a>
                <a href="{{ route('admin.analyses.index') }}" class="action-tile at-green">
                    <div class="action-ico"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#16a34a" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg></div>
                    <p class="action-name">Superviser les analyses</p>
                    <p class="action-desc">Administrer les résultats d'analyses IA.</p>
                    <span class="action-arrow">→</span>
                </a>
                <a href="{{ route('admin.alerts.index') }}" class="action-tile at-red">
                    <div class="action-ico"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#dc2626" stroke-width="1.8" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
                    <p class="action-name">Gérer les alertes</p>
                    <p class="action-desc">Résoudre et prioriser les alertes actives.</p>
                    <span class="action-arrow">→</span>
                </a>
                <a href="{{ route('admin.audit-logs.index') }}" class="action-tile at-amber">
                    <div class="action-ico"><svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#d97706" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg></div>
                    <p class="action-name">Journal d'audit</p>
                    <p class="action-desc">Traçabilité complète des actions système.</p>
                    <span class="action-arrow">→</span>
                </a>
            </div>

            <hr class="divider">

            <!-- Charts -->
            <div class="section-hd fade-up d3">
                <div>
                    <h2 class="section-h2">Supervision analytique</h2>
                    <p class="section-desc">Vue graphique des données de sécurité et de conformité.</p>
                </div>
            </div>

            <div class="charts-row-1 fade-up d3">
                <div class="card">
                    <div class="card-hd">
                        <div class="card-hd-left">
                            <p class="card-title">Évolution des alertes</p>
                            <p class="card-subtitle">Alertes générées ces 7 derniers jours</p>
                        </div>
                    </div>
                    <div class="chart-body"><div class="chart-box"><canvas id="chartAlerts"></canvas></div></div>
                </div>
                <div class="card">
                    <div class="card-hd">
                        <div class="card-hd-left">
                            <p class="card-title">Répartition conformité</p>
                            <p class="card-subtitle">Conforme, non conforme et à vérifier</p>
                        </div>
                    </div>
                    <div class="chart-body"><div class="chart-box"><canvas id="chartCompliance"></canvas></div></div>
                </div>
            </div>

            <div class="charts-row-2 fade-up d4">
                <div class="card">
                    <div class="card-hd">
                        <div class="card-hd-left">
                            <p class="card-title">Analyses par type</p>
                            <p class="card-subtitle">Logs, incidents, textes et documents</p>
                        </div>
                    </div>
                    <div class="chart-body"><div class="chart-box-sm"><canvas id="chartType"></canvas></div></div>
                </div>
                <div class="card">
                    <div class="card-hd">
                        <div class="card-hd-left">
                            <p class="card-title">Score moyen par type</p>
                            <p class="card-subtitle">Niveau de risque moyen par catégorie</p>
                        </div>
                    </div>
                    <div class="chart-body"><div class="chart-box-sm"><canvas id="chartRiskAvg"></canvas></div></div>
                </div>
            </div>

            <hr class="divider">

            <!-- Users + Alerts -->
            <div class="section-hd fade-up d4">
                <div>
                    <h2 class="section-h2">Activité récente</h2>
                    <p class="section-desc">Derniers utilisateurs inscrits et alertes détectées.</p>
                </div>
            </div>

            <div class="two-col fade-up d4">

                <div class="card">
                    <div class="card-hd">
                        <div class="card-hd-left">
                            <p class="card-title">Utilisateurs récents</p>
                            <p class="card-subtitle">Derniers comptes enregistrés</p>
                        </div>
                        <a href="{{ route('admin.users.index') }}" class="card-lnk">Voir tous →</a>
                    </div>
                    @forelse($recentUsers as $user)
                    <div class="item-row">
                        <div class="av">{{ strtoupper(substr($user->name, 0, 2)) }}</div>
                        <div class="item-main">
                            <p class="item-name">{{ $user->name }}</p>
                            <p class="item-sub">{{ $user->email }}</p>
                        </div>
                        <span class="badge {{ $user->role }}">{{ $user->role }}</span>
                    </div>
                    @empty
                    <div class="empty">Aucun utilisateur enregistré.</div>
                    @endforelse
                </div>

                <div class="card">
                    <div class="card-hd">
                        <div class="card-hd-left">
                            <p class="card-title">Alertes récentes</p>
                            <p class="card-subtitle">Dernières alertes détectées</p>
                        </div>
                        <a href="{{ route('admin.alerts.index') }}" class="card-lnk">Voir toutes →</a>
                    </div>
                    @forelse($recentAlerts as $alert)
                    <div class="item-row">
                        <div class="alert-bar" style="background:{{ $alert->level === 'critique' ? '#dc2626' : ($alert->level === 'élevé' ? '#f59e0b' : '#22c55e') }};"></div>
                        <div class="item-main">
                            <p class="item-name">{{ $alert->message }}</p>
                            <p class="item-sub">{{ $alert->result->analysis->title ?? '—' }} · {{ $alert->created_at->diffForHumans() }}</p>
                        </div>
                        <span class="badge {{ $alert->is_resolved ? 'resolved' : 'pending' }}">
                            {{ $alert->is_resolved ? 'Résolue' : 'En attente' }}
                        </span>
                    </div>
                    @empty
                    <div class="empty">Aucune alerte détectée.</div>
                    @endforelse
                </div>

            </div>

            <!-- Audit log -->
            @if($recentAuditLogs->isNotEmpty())
            <div class="card fade-up d5" style="margin-bottom:24px;">
                <div class="card-hd">
                    <div class="card-hd-left">
                        <p class="card-title">Activité système récente</p>
                        <p class="card-subtitle">Journal des dernières actions importantes</p>
                    </div>
                    <a href="{{ route('admin.audit-logs.index') }}" class="card-lnk">Journal complet →</a>
                </div>
                @foreach($recentAuditLogs as $log)
                @php
                    $a = strtolower($log->action);
                    [$tc,$tl] = str_contains($a,'suppri') ? ['cr','DELETE'] : (str_contains($a,'créé') ? ['ok','CREATE'] : (str_contains($a,'modifi') ? ['up','UPDATE'] : ['in','INFO']));
                @endphp
                <div class="log-row">
                    <span class="log-time">{{ $log->created_at->format('d/m H:i') }}</span>
                    <span class="log-text">{{ $log->action }} — <strong>{{ $log->user->name ?? 'Système' }}</strong></span>
                    <span class="log-tag {{ $tc }}">{{ $tl }}</span>
                </div>
                @endforeach
            </div>
            @endif

            <hr class="divider">

            <!-- Risk + Tasks -->
            <div class="section-hd fade-up d5">
                <div>
                    <h2 class="section-h2">Supervision avancée</h2>
                    <p class="section-desc">Répartition des risques et état des tâches de révision.</p>
                </div>
            </div>

            <div class="analytics-grid fade-up d5">

                <div class="card">
                    <div class="card-hd">
                        <div class="card-hd-left">
                            <p class="card-title">Scores de risque</p>
                            <p class="card-subtitle">Distribution des analyses selon leur niveau de risque</p>
                        </div>
                        <a href="{{ route('admin.analyses.index') }}" class="card-lnk">Voir →</a>
                    </div>
                    <div class="risk-bars-wrap">
                        <div class="risk-col">
                            <div class="risk-track"><div class="risk-fill low" style="height:{{ $riskLowPercent }}%;"></div></div>
                            <p class="risk-pct">{{ $riskLowPercent }}%</p>
                            <p class="risk-lbl">Faible</p>
                            <p class="risk-cnt">{{ $riskLowCount }} analyse(s)</p>
                        </div>
                        <div class="risk-col">
                            <div class="risk-track"><div class="risk-fill med" style="height:{{ $riskMediumPercent }}%;"></div></div>
                            <p class="risk-pct">{{ $riskMediumPercent }}%</p>
                            <p class="risk-lbl">Moyen</p>
                            <p class="risk-cnt">{{ $riskMediumCount }} analyse(s)</p>
                        </div>
                        <div class="risk-col">
                            <div class="risk-track"><div class="risk-fill high" style="height:{{ $riskHighPercent }}%;"></div></div>
                            <p class="risk-pct">{{ $riskHighPercent }}%</p>
                            <p class="risk-lbl">Élevé</p>
                            <p class="risk-cnt">{{ $riskHighCount }} analyse(s)</p>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-hd">
                        <div class="card-hd-left">
                            <p class="card-title">État des tâches</p>
                            <p class="card-subtitle">Avancement global des tâches de révision</p>
                        </div>
                        <a href="{{ route('admin.tasks.index') }}" class="card-lnk">Voir →</a>
                    </div>
                    <div class="task-body">
                        <div class="task-donut-wrap">
                            <div class="task-donut">
                                <div class="task-donut-inner">
                                    <p class="task-val">{{ $tasksProgressPercent }}%</p>
                                    <p class="task-lbl">terminées</p>
                                </div>
                            </div>
                        </div>
                        <div class="task-legend">
                            <div class="task-leg-item"><span class="t-dot open"></span>Ouvertes : {{ $tasksOpenCount }}</div>
                            <div class="task-leg-item"><span class="t-dot prog"></span>En cours : {{ $tasksInProgressCount }}</div>
                            <div class="task-leg-item"><span class="t-dot rev"></span>En révision : {{ $tasksReviewCount }}</div>
                            <div class="task-leg-item"><span class="t-dot done"></span>Terminées : {{ $tasksDoneCount }}</div>
                        </div>
                    </div>
                </div>

            </div>

        </div><!-- /page-body -->
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const grid  = '#e2e8f2';
    const text  = '#64748b';
    const border = '#ffffff';

    new Chart(document.getElementById('chartAlerts'), {
        type: 'line',
        data: {
            labels: @json($alertsTrendLabels),
            datasets: [{
                label: 'Alertes',
                data: @json($alertsTrendData),
                borderColor: '#dc2626',
                backgroundColor: 'rgba(220,38,38,0.08)',
                tension: 0.35, fill: true,
                pointRadius: 4, pointBackgroundColor: '#dc2626', pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { labels: { color: text, font:{size:11} } } },
            scales: {
                x: { ticks:{color:text,font:{size:11}}, grid:{color:grid} },
                y: { beginAtZero:true, ticks:{color:text,precision:0,font:{size:11}}, grid:{color:grid} }
            }
        }
    });

    const dOpts = {
        responsive:true, maintainAspectRatio:false, cutout:'66%',
        plugins:{ legend:{ position:'bottom', labels:{color:text,usePointStyle:true,padding:16,font:{size:11}} } }
    };

    new Chart(document.getElementById('chartCompliance'), {
        type: 'doughnut',
        data: {
            labels: @json($complianceLabels),
            datasets:[{ data:@json($complianceData), backgroundColor:['#16a34a','#dc2626','#f59e0b'], borderColor:border, borderWidth:3 }]
        },
        options: dOpts
    });

    new Chart(document.getElementById('chartType'), {
        type: 'doughnut',
        data: {
            labels: @json($analysisTypeLabels),
            datasets:[{ data:@json($analysisTypeData), backgroundColor:['#2563eb','#dc2626','#f59e0b','#16a34a'], borderColor:border, borderWidth:3 }]
        },
        options: dOpts
    });

    new Chart(document.getElementById('chartRiskAvg'), {
        type: 'bar',
        data: {
            labels: @json($averageRiskLabels),
            datasets:[{
                label:'Score moyen', data:@json($averageRiskData),
                backgroundColor:['#2563eb','#dc2626','#f59e0b','#16a34a'],
                borderRadius:8, borderSkipped:false
            }]
        },
        options: {
            responsive:true, maintainAspectRatio:false,
            plugins:{ legend:{labels:{color:text,font:{size:11}}} },
            scales: {
                x:{ticks:{color:text,font:{size:11}},grid:{display:false}},
                y:{beginAtZero:true,max:100,ticks:{color:text,font:{size:11}},grid:{color:grid}}
            }
        }
    });
</script>
</body>
</html>