<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Utilisateurs — SecureCompliance</title>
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

        /* ── LAYOUT ── */
        .layout { display: flex; min-height: 100vh; }

        /* ── SIDEBAR ── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            position: fixed; top: 0; bottom: 0; left: 0;
            display: flex; flex-direction: column;
            z-index: 100;
            border-right: 1px solid rgba(255,255,255,0.04);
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
            box-shadow: 0 0 18px rgba(37,99,235,0.35); flex-shrink: 0;
        }
        .brand-name {
            font-size: 0.92rem; font-weight: 800; color: #f8fafc;
            letter-spacing: -0.02em; line-height: 1.1;
        }
        .brand-name small {
            display: block; font-size: 0.67rem; font-weight: 500;
            color: #475569; margin-top: 2px; letter-spacing: 0.04em;
            text-transform: uppercase;
        }
        .sidebar-nav { flex: 1; padding: 18px 12px; overflow-y: auto; }
        .nav-section-label {
            font-size: 0.63rem; font-weight: 700; color: #334155;
            text-transform: uppercase; letter-spacing: 0.1em;
            padding: 0 8px; margin-bottom: 8px; margin-top: 18px;
        }
        .nav-section-label:first-child { margin-top: 0; }
        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: var(--r-sm);
            color: #94a3b8; text-decoration: none;
            font-size: 0.84rem; font-weight: 600;
            margin-bottom: 2px;
            transition: background 0.15s, color 0.15s;
        }
        .nav-link svg { flex-shrink: 0; }
        .nav-link:hover { background: rgba(255,255,255,0.06); color: #cbd5e1; }
        .nav-link.active {
            background: rgba(37,99,235,0.2); color: #93c5fd;
            border: 1px solid rgba(37,99,235,0.25);
        }
        .nav-badge {
            margin-left: auto; background: var(--red); color: #fff;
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
            padding: 10px; background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06); border-radius: var(--r-sm);
            text-decoration: none; transition: background 0.2s; margin-bottom: 8px;
        }
        .user-block:hover { background: rgba(255,255,255,0.07); }
        .user-av {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, rgba(37,99,235,0.4), rgba(124,58,237,0.3));
            border: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.62rem; font-weight: 700; color: #93c5fd; flex-shrink: 0;
        }
        .user-name { font-size: 0.82rem; font-weight: 700; color: #f1f5f9; }
        .user-role { font-size: 0.65rem; color: #475569; margin-top: 1px; text-transform: uppercase; letter-spacing: 0.06em; }
        .logout-btn {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 7px;
            padding: 9px 14px; background: rgba(220,38,38,0.1);
            border: 1px solid rgba(220,38,38,0.18); border-radius: var(--r-sm);
            color: #fca5a5; font-size: 0.8rem; font-weight: 700;
            cursor: pointer; font-family: inherit; transition: background 0.2s, border-color 0.2s;
        }
        .logout-btn:hover { background: rgba(220,38,38,0.18); border-color: rgba(220,38,38,0.35); }

        /* ── CONTENT ── */
        .content { margin-left: var(--sidebar-w); width: calc(100% - var(--sidebar-w)); min-height: 100vh; }

        /* ── TOPBAR ── */
        .topbar {
            position: sticky; top: 0; z-index: 50;
            background: rgba(240,244,249,0.92); backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            height: 58px; display: flex; align-items: center;
            padding: 0 28px; gap: 14px;
        }
        .topbar-title { font-size: 0.9rem; font-weight: 800; color: var(--text); }
        .topbar-crumb { font-size: 0.82rem; color: var(--faint); }
        .topbar-crumb a { color: var(--accent); text-decoration: none; font-weight: 600; }
        .topbar-crumb a:hover { text-decoration: underline; }
        .topbar-spacer { flex: 1; }
        .topbar-time {
            font-family: 'JetBrains Mono', monospace; font-size: 0.72rem;
            color: var(--faint); background: var(--surface);
            border: 1px solid var(--border); border-radius: 8px; padding: 5px 11px;
        }
        .live-dot {
            display: inline-block; width: 7px; height: 7px; border-radius: 50%;
            background: #22c55e; box-shadow: 0 0 0 2px rgba(34,197,94,0.25);
            animation: pulse 2s infinite; vertical-align: middle; margin-right: 6px;
        }
        @keyframes pulse { 0%,100%{box-shadow:0 0 0 2px rgba(34,197,94,0.25)} 50%{box-shadow:0 0 0 5px rgba(34,197,94,0.1)} }

        /* ── PAGE BODY ── */
        .page-body { padding: 28px 28px 72px; }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            margin-bottom: 26px;
        }
        .page-eyebrow {
            font-family: 'JetBrains Mono', monospace; font-size: 0.65rem; font-weight: 600;
            color: var(--accent); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 5px;
        }
        .page-h1 { font-size: 1.65rem; font-weight: 800; color: var(--text); letter-spacing: -0.03em; line-height: 1.15; }
        .page-sub { margin-top: 5px; font-size: 0.82rem; color: var(--muted); font-weight: 500; }

        /* ── NOTIFICATIONS ── */
        .notif {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px; border-radius: var(--r);
            font-size: 0.85rem; font-weight: 600; margin-bottom: 20px;
        }
        .notif-success { background: var(--green-lt); border: 1px solid rgba(22,163,74,0.2); color: var(--green); }
        .notif-error   { background: var(--red-lt);   border: 1px solid rgba(220,38,38,0.2); color: var(--red); }

        /* ── STAT CARDS ── */
        .stat-row {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px;
            margin-bottom: 24px;
        }
        @media(max-width:900px){ .stat-row { grid-template-columns: repeat(2,1fr); } }
        .stat-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--r); padding: 18px 16px;
            box-shadow: var(--shadow-sm);
            display: flex; align-items: center; gap: 14px;
            position: relative; overflow: hidden;
        }
        .stat-card::before {
            content: ''; position: absolute; left: 0; top: 0; bottom: 0;
            width: 3px; border-radius: 0;
        }
        .stat-card.s-blue::before  { background: var(--accent); }
        .stat-card.s-red::before   { background: var(--red); }
        .stat-card.s-green::before { background: var(--green); }
        .stat-card.s-amber::before { background: var(--amber); }
        .stat-ico {
            width: 40px; height: 40px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .s-blue  .stat-ico { background: var(--accent-lt); }
        .s-red   .stat-ico { background: var(--red-lt); }
        .s-green .stat-ico { background: var(--green-lt); }
        .s-amber .stat-ico { background: var(--amber-lt); }
        .stat-info {}
        .stat-num { font-size: 1.8rem; font-weight: 800; color: var(--text); line-height: 1; letter-spacing: -0.03em; }
        .stat-lbl { font-size: 0.72rem; font-weight: 600; color: var(--muted); text-transform: uppercase; letter-spacing: 0.07em; margin-top: 3px; }

        /* ── TABLE CARD ── */
        .table-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--r);
    box-shadow: var(--shadow);
    overflow-x: auto;
}

        /* ── TOOLBAR ── */
        .toolbar {
            display: flex; align-items: center; justify-content: space-between; gap: 12px;
            padding: 14px 18px; border-bottom: 1px solid var(--border2); flex-wrap: wrap;
        }
        .search-wrap { position: relative; flex: 1; max-width: 320px; }
        .search-icon { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--faint); pointer-events: none; }
        .search-input {
            width: 100%; padding: 8px 12px 8px 36px;
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--r-sm); color: var(--text);
            font-size: 0.83rem; font-family: inherit; outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .search-input::placeholder { color: var(--faint); }
        .search-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .filter-group { display: flex; gap: 6px; flex-wrap: wrap; }
        .filter-btn {
            padding: 7px 13px; border-radius: var(--r-sm);
            font-size: 0.78rem; font-weight: 700;
            border: 1px solid var(--border); background: var(--bg);
            color: var(--muted); cursor: pointer; font-family: inherit;
            transition: all 0.18s;
        }
        .filter-btn:hover { background: var(--surface); color: var(--text); border-color: #c9d4e3; }
        .filter-btn.active { background: var(--surface); color: var(--text); border-color: #c9d4e3; box-shadow: var(--shadow-sm); }
        .filter-btn.active[data-role="admin"]    { background: var(--red-lt);    color: var(--red);    border-color: rgba(220,38,38,0.25); }
        .filter-btn.active[data-role="analyste"] { background: var(--green-lt);  color: var(--green);  border-color: rgba(22,163,74,0.25); }
        .filter-btn.active[data-role="auditeur"] { background: var(--amber-lt);  color: var(--amber);  border-color: rgba(217,119,6,0.25); }

        /* ── TABLE ── */
        table { width: 100%; border-collapse: collapse; }
        thead tr { background: var(--bg); border-bottom: 1px solid var(--border); }
        th {
            padding: 11px 18px; font-size: 0.68rem; font-weight: 700;
            color: var(--faint); text-transform: uppercase; letter-spacing: 0.07em;
            text-align: left; white-space: nowrap;
        }
        tbody tr { border-bottom: 1px solid var(--border2); transition: background 0.12s; }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f8fafd; }
        tbody tr.is-me { opacity: 0.55; }
        td { padding: 13px 18px; font-size: 0.85rem; vertical-align: middle; }

        /* ── USER CELL ── */
        .user-cell { display: flex; align-items: center; gap: 11px; }
        .av {
            width: 36px; height: 36px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.65rem; font-weight: 700; flex-shrink: 0;
        }
        .av-admin    { background: var(--red-lt);    color: var(--red);   border: 1px solid rgba(220,38,38,0.2); }
        .av-analyste { background: var(--green-lt);  color: var(--green); border: 1px solid rgba(22,163,74,0.2); }
        .av-auditeur { background: var(--amber-lt);  color: var(--amber); border: 1px solid rgba(217,119,6,0.2); }
        .u-name { font-size: 0.86rem; font-weight: 700; color: var(--text); }
        .you-chip {
            display: inline-flex; align-items: center;
            padding: 1px 7px; border-radius: 20px; margin-left: 6px;
            font-size: 0.6rem; font-weight: 700;
            font-family: 'JetBrains Mono', monospace;
            background: var(--accent-lt); color: var(--accent);
            border: 1px solid rgba(37,99,235,0.2);
            text-transform: uppercase; letter-spacing: 0.06em;
        }
        .u-email { font-size: 0.75rem; color: var(--muted); margin-top: 1px; }

        /* ── ROLE BADGE ── */
        .role-badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 20px;
            font-size: 0.72rem; font-weight: 700;
        }
        .rb-dot { width: 6px; height: 6px; border-radius: 50%; }
        .rb-admin    { background: var(--red-lt);   color: var(--red);   border: 1px solid rgba(220,38,38,0.2); }
        .rb-analyste { background: var(--green-lt); color: var(--green); border: 1px solid rgba(22,163,74,0.2); }
        .rb-auditeur { background: var(--amber-lt); color: var(--amber); border: 1px solid rgba(217,119,6,0.2); }

        /* ── DATE ── */
        .date-cell { font-family: 'JetBrains Mono', monospace; font-size: 0.75rem; color: var(--muted); }

        /* ── ROLE FORM ── */
        .role-form { display: flex; align-items: center; gap: 7px; }
        .role-select {
            padding: 6px 10px; border-radius: var(--r-sm);
            font-size: 0.8rem; background: var(--bg);
            border: 1px solid var(--border); color: var(--text);
            font-family: inherit; cursor: pointer; outline: none;
            transition: border-color 0.2s;
        }
        .role-select:focus { border-color: var(--accent); }
        .apply-btn {
            padding: 6px 12px; border-radius: var(--r-sm);
            font-size: 0.77rem; font-weight: 700;
            background: var(--accent-lt); border: 1px solid rgba(37,99,235,0.25);
            color: var(--accent); cursor: pointer; font-family: inherit;
            transition: all 0.18s;
        }
        .apply-btn:hover { background: rgba(37,99,235,0.12); }
        .protected-txt { font-size: 0.78rem; color: var(--faint); font-style: italic; }

        /* ── DELETE BTN ── */
        .delete-btn {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 6px 12px; border-radius: var(--r-sm);
            font-size: 0.77rem; font-weight: 700;
            background: var(--red-lt); border: 1px solid rgba(220,38,38,0.2);
            color: var(--red); cursor: pointer; font-family: inherit;
            transition: all 0.18s;
        }
        .delete-btn:hover { background: rgba(220,38,38,0.12); border-color: rgba(220,38,38,0.35); }

        /* ── EMPTY / NO RESULTS ── */
        .empty-state { padding: 52px 20px; text-align: center; color: var(--faint); }
        .empty-state svg { margin: 0 auto 12px; display: block; opacity: 0.35; }
        .empty-state p { font-size: 0.85rem; }
        #no-results { display: none; padding: 42px 20px; text-align: center; color: var(--faint); }
        #no-results svg { margin: 0 auto 10px; display: block; opacity: 0.3; }
        #no-results p { font-size: 0.83rem; }

        /* ── PAGINATION / TABLE FOOTER ── */
        .table-footer {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 18px; border-top: 1px solid var(--border2);
            font-size: 0.76rem; color: var(--muted);
        }
        #count-info { font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; color: var(--faint); }

        /* ── MODAL ── */
        .modal-overlay {
            display: none; position: fixed; inset: 0; z-index: 999;
            background: rgba(15,29,53,0.5); backdrop-filter: blur(6px);
            align-items: center; justify-content: center;
        }
        .modal-overlay.open { display: flex; }
        .modal-box {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: 20px; padding: 32px 28px;
            max-width: 420px; width: 90%;
            text-align: center;
            box-shadow: 0 20px 60px rgba(15,29,53,0.2);
            animation: modal-in 0.2s ease;
        }
        @keyframes modal-in { from{opacity:0;transform:scale(0.96) translateY(8px)} to{opacity:1;transform:none} }
        .modal-ico {
            width: 52px; height: 52px; border-radius: 50%;
            background: var(--red-lt); border: 1px solid rgba(220,38,38,0.2);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
        }
        .modal-title { font-size: 1.1rem; font-weight: 800; color: var(--text); margin-bottom: 8px; }
        .modal-msg { font-size: 0.84rem; color: var(--muted); margin-bottom: 26px; line-height: 1.6; }
        .modal-uname { color: var(--red); font-weight: 700; }
        .modal-actions { display: flex; gap: 10px; justify-content: center; }
        .modal-cancel {
            padding: 10px 22px; border-radius: var(--r-sm);
            font-size: 0.85rem; font-weight: 700;
            background: var(--bg); border: 1px solid var(--border);
            color: var(--muted); cursor: pointer; font-family: inherit;
            transition: all 0.18s;
        }
        .modal-cancel:hover { background: var(--border); color: var(--text); }
        .modal-confirm {
            padding: 10px 22px; border-radius: var(--r-sm);
            font-size: 0.85rem; font-weight: 700;
            background: var(--red); border: 1px solid var(--red);
            color: #fff; cursor: pointer; font-family: inherit;
            transition: all 0.18s;
        }
        .modal-confirm:hover { background: #b91c1c; }

        /* ── FADE IN ── */
        .fade-up { opacity:0; transform:translateY(12px); animation:fu 0.4s forwards; }
        @keyframes fu { to{opacity:1;transform:none;} }
        .d1{animation-delay:.04s} .d2{animation-delay:.09s} .d3{animation-delay:.14s} .d4{animation-delay:.2s}

        /* ── RESPONSIVE ── */
        @media(max-width:850px){
            .sidebar { display:none; }
            .content { margin-left:0; width:100%; }
            .page-body { padding: 20px 16px 60px; }
            th:nth-child(4), td:nth-child(4) { display:none; }
        }
    </style>
</head>
<body>
<div class="layout">

    <!-- ══════════ SIDEBAR ══════════ -->
    <aside class="sidebar">
        <div class="sidebar-head">
            <a href="{{ route('admin.dashboard') }}" class="brand">
                <div class="brand-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#fff" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <div class="brand-name">SecureCompliance<small>Admin Console</small></div>
            </a>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Tableau de bord
            </a>
            <a href="{{ route('admin.users.index') }}" class="nav-link active">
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
            </a>
            <a href="{{ route('admin.tasks.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Tâches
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

    <!-- ══════════ CONTENT ══════════ -->
    <main class="content">

                <!-- Topbar -->
                <header class="topbar">
            <div class="topbar-title">Gestion des utilisateurs</div>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </header>

        <div class="page-body">

            <!-- Page header -->
            <div class="page-header fade-up">
    <div>
        <div class="page-eyebrow">Administration</div>
        <h1 class="page-h1">Gestion des utilisateurs</h1>
        <p class="page-sub">
            {{ $users->count() }} compte(s) enregistré(s) · rôles, accès et suppressions.
        </p>
    </div>
</div>

            <!-- Notifications -->
            @if(session('success'))
            <div class="notif notif-success fade-up">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                {{ session('success') }}
            </div>
            @endif
            @if(session('error'))
            <div class="notif notif-error fade-up">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                {{ session('error') }}
            </div>
            @endif

            <!-- Stat cards -->
            <div class="stat-row fade-up d1">
                <div class="stat-card s-blue">
                    <div class="stat-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#2563eb" stroke-width="1.8" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    </div>
                    <div class="stat-info">
                        <p class="stat-num">{{ $users->count() }}</p>
                        <p class="stat-lbl">Total utilisateurs</p>
                    </div>
                </div>
                <div class="stat-card s-red">
                    <div class="stat-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#dc2626" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    </div>
                    <div class="stat-info">
                        <p class="stat-num">{{ $users->where('role','admin')->count() }}</p>
                        <p class="stat-lbl">Administrateurs</p>
                    </div>
                </div>
                <div class="stat-card s-green">
                    <div class="stat-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#16a34a" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                    </div>
                    <div class="stat-info">
                        <p class="stat-num">{{ $users->where('role','analyste')->count() }}</p>
                        <p class="stat-lbl">Analystes</p>
                    </div>
                </div>
                <div class="stat-card s-amber">
                    <div class="stat-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#d97706" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div class="stat-info">
                        <p class="stat-num">{{ $users->where('role','auditeur')->count() }}</p>
                        <p class="stat-lbl">Auditeurs</p>
                    </div>
                </div>
            </div>

            <!-- Table card -->
            <div class="table-card fade-up d2">

                <!-- Toolbar -->
                <div class="toolbar">
                    <div class="search-wrap">
                        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" id="searchInput" class="search-input" placeholder="Rechercher par nom ou email…">
                    </div>
                    <div class="filter-group">
                        <button class="filter-btn active" data-role="tous"     onclick="filterRole('tous',this)">Tous</button>
                        <button class="filter-btn"        data-role="admin"    onclick="filterRole('admin',this)">Admin</button>
                        <button class="filter-btn"        data-role="analyste" onclick="filterRole('analyste',this)">Analyste</button>
                        <button class="filter-btn"        data-role="auditeur" onclick="filterRole('auditeur',this)">Auditeur</button>
                    </div>
                </div>

                <!-- Table -->
                <table>
                    <thead>
                        <tr>
                            <th>Utilisateur</th>
                            <th>Rôle actuel</th>
                            <th>Inscrit le</th>
                            <th>Modifier le rôle</th>
                            <th>Supprimer</th>
                        </tr>
                    </thead>
                    <tbody id="usersBody">
                        @forelse($users as $user)
                        @php $isMe = $user->id === auth()->id(); @endphp
                        <tr class="{{ $isMe ? 'is-me' : '' }}"
                            data-role="{{ $user->role }}"
                            data-name="{{ strtolower($user->name) }}"
                            data-email="{{ strtolower($user->email) }}">

                            <!-- Utilisateur -->
                            <td>
                                <div class="user-cell">
                                    <div class="av av-{{ $user->role }}">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <div class="u-name">
                                            {{ $user->name }}
                                            @if($isMe)<span class="you-chip">Vous</span>@endif
                                        </div>
                                        <div class="u-email">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Rôle badge -->
                            <td>
                                @php $dotColor = $user->role === 'admin' ? '#dc2626' : ($user->role === 'auditeur' ? '#d97706' : '#16a34a'); @endphp
                                <span class="role-badge rb-{{ $user->role }}">
                                    <span class="rb-dot" style="background:{{ $dotColor }};"></span>
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <!-- Date -->
                            <td class="date-cell">{{ $user->created_at->format('d/m/Y') }}</td>

                            <!-- Modifier rôle -->
                            <td>
                                @if(!$isMe)
                                <form method="POST" action="{{ route('admin.users.updateRole', $user) }}" class="role-form">
                                    @csrf @method('PATCH')
                                    <select name="role" class="role-select">
                                        <option value="admin"    {{ $user->role == 'admin'    ? 'selected' : '' }}>Admin</option>
                                        <option value="analyste" {{ $user->role == 'analyste' ? 'selected' : '' }}>Analyste</option>
                                        <option value="auditeur" {{ $user->role == 'auditeur' ? 'selected' : '' }}>Auditeur</option>
                                    </select>
                                    <button type="submit" class="apply-btn">Appliquer</button>
                                </form>
                                @else
                                <span class="protected-txt">— protégé</span>
                                @endif
                            </td>

                            <!-- Supprimer -->
                            <td>
                                @if(!$isMe)
                                <button class="delete-btn"
                                    onclick="openModal({{ $user->id }}, '{{ addslashes($user->name) }}', '{{ route('admin.users.destroy', $user) }}')">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
                                    Supprimer
                                </button>
                                @else
                                <span class="protected-txt">—</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    <p>Aucun utilisateur enregistré.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>

                <!-- No results -->
                <div id="no-results">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <p>Aucun utilisateur ne correspond à votre recherche.</p>
                </div>

                <!-- Footer -->
                <div class="table-footer">
                    <span id="count-info"></span>
                </div>
            </div>

        </div><!-- /page-body -->
    </main>
</div>

<!-- ══════════ MODAL SUPPRESSION ══════════ -->
<div class="modal-overlay" id="deleteModal">
    <div class="modal-box">
        <div class="modal-ico">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6M9 6V4h6v2"/></svg>
        </div>
        <h2 class="modal-title">Confirmer la suppression</h2>
        <p class="modal-msg">
            Vous allez supprimer le compte de <span class="modal-uname" id="modalUserName"></span>.<br>
            Cette action est <strong style="color:var(--red)">irréversible</strong> et supprimera toutes ses données associées.
        </p>
        <div class="modal-actions">
            <button class="modal-cancel" onclick="closeModal()">Annuler</button>
            <form id="deleteForm" method="POST" style="margin:0;">
                @csrf @method('DELETE')
                <button type="submit" class="modal-confirm">Oui, supprimer</button>
            </form>
        </div>
    </div>
</div>

<script>
    /* ── Modal ── */
    function openModal(id, name, url) {
        document.getElementById('modalUserName').textContent = name;
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteModal').classList.add('open');
    }
    function closeModal() {
        document.getElementById('deleteModal').classList.remove('open');
    }
    document.getElementById('deleteModal').addEventListener('click', e => {
        if (e.target === document.getElementById('deleteModal')) closeModal();
    });

    /* ── Filtres + recherche ── */
    let activeRole = 'tous';

    function filterRole(role, btn) {
        activeRole = role;
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        applyFilters();
    }

    document.getElementById('searchInput').addEventListener('input', applyFilters);

    function applyFilters() {
        const q    = document.getElementById('searchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('#usersBody tr[data-role]');
        let visible = 0;
        rows.forEach(r => {
            const matchRole   = activeRole === 'tous' || r.dataset.role === activeRole;
            const matchSearch = !q || r.dataset.name.includes(q) || r.dataset.email.includes(q);
            const show = matchRole && matchSearch;
            r.style.display = show ? '' : 'none';
            if (show) visible++;
        });
        document.getElementById('no-results').style.display = visible === 0 ? 'block' : 'none';
        document.getElementById('count-info').textContent =
            visible + ' utilisateur' + (visible > 1 ? 's' : '') + ' affiché' + (visible > 1 ? 's' : '');
    }

    /* Init count */
    applyFilters();
</script>
</body>
</html>