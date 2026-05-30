<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tâches — SecureCompliance</title>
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
            --orange:    #ea580c;
            --orange-lt: #fff7ed;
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
        .sidebar-head { padding: 22px 20px 18px; border-bottom: 1px solid rgba(255,255,255,0.06); }
        .brand { display: flex; align-items: center; gap: 11px; text-decoration: none; }
        .brand-ico {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 18px rgba(37,99,235,0.35); flex-shrink: 0;
        }
        .brand-name { font-size: 0.92rem; font-weight: 800; color: #f8fafc; letter-spacing: -0.02em; line-height: 1.1; }
        .brand-name small { display: block; font-size: 0.67rem; font-weight: 500; color: #475569; margin-top: 2px; letter-spacing: 0.04em; text-transform: uppercase; }
        .sidebar-nav { flex: 1; padding: 18px 12px; overflow-y: auto; }
        .nav-section-label { font-size: 0.63rem; font-weight: 700; color: #334155; text-transform: uppercase; letter-spacing: 0.1em; padding: 0 8px; margin-bottom: 8px; margin-top: 18px; }
        .nav-section-label:first-child { margin-top: 0; }
        .nav-link { display: flex; align-items: center; gap: 10px; padding: 9px 10px; border-radius: var(--r-sm); color: #94a3b8; text-decoration: none; font-size: 0.84rem; font-weight: 600; margin-bottom: 2px; transition: background 0.15s, color 0.15s; }
        .nav-link svg { flex-shrink: 0; }
        .nav-link:hover { background: rgba(255,255,255,0.06); color: #cbd5e1; }
        .nav-link.active { background: rgba(37,99,235,0.2); color: #93c5fd; border: 1px solid rgba(37,99,235,0.25); }
        .nav-badge { margin-left: auto; background: var(--red); color: #fff; font-size: 0.6rem; font-weight: 700; padding: 2px 6px; border-radius: 20px; font-family: 'JetBrains Mono', monospace; }
        .sidebar-foot { padding: 14px 12px 16px; border-top: 1px solid rgba(255,255,255,0.05); }
        .user-block { display: flex; align-items: center; gap: 10px; padding: 10px; background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06); border-radius: var(--r-sm); text-decoration: none; transition: background 0.2s; margin-bottom: 8px; }
        .user-block:hover { background: rgba(255,255,255,0.07); }
        .user-av { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, rgba(37,99,235,0.4), rgba(124,58,237,0.3)); border: 1px solid rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; font-family: 'JetBrains Mono', monospace; font-size: 0.62rem; font-weight: 700; color: #93c5fd; flex-shrink: 0; }
        .user-name { font-size: 0.82rem; font-weight: 700; color: #f1f5f9; }
        .user-role { font-size: 0.65rem; color: #475569; margin-top: 1px; text-transform: uppercase; letter-spacing: 0.06em; }
        .logout-btn { width: 100%; display: flex; align-items: center; justify-content: center; gap: 7px; padding: 9px 14px; background: rgba(220,38,38,0.1); border: 1px solid rgba(220,38,38,0.18); border-radius: var(--r-sm); color: #fca5a5; font-size: 0.8rem; font-weight: 700; cursor: pointer; font-family: inherit; transition: background 0.2s, border-color 0.2s; }
        .logout-btn:hover { background: rgba(220,38,38,0.18); border-color: rgba(220,38,38,0.35); }

        /* ── CONTENT ── */
        .content { margin-left: var(--sidebar-w); width: calc(100% - var(--sidebar-w)); min-height: 100vh; }

        /* ── TOPBAR ── */
        .topbar { position: sticky; top: 0; z-index: 50; background: rgba(240,244,249,0.92); backdrop-filter: blur(16px); border-bottom: 1px solid var(--border); height: 58px; display: flex; align-items: center; padding: 0 28px; gap: 14px; }
        .topbar-title { font-size: 0.9rem; font-weight: 800; color: var(--text); }
        .topbar-spacer { flex: 1; }
        .topbar-time { font-family: 'JetBrains Mono', monospace; font-size: 0.72rem; color: var(--faint); background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 5px 11px; }
        .live-dot { display: inline-block; width: 7px; height: 7px; border-radius: 50%; background: #22c55e; box-shadow: 0 0 0 2px rgba(34,197,94,0.25); animation: pulse 2s infinite; vertical-align: middle; margin-right: 6px; }
        @keyframes pulse { 0%,100%{box-shadow:0 0 0 2px rgba(34,197,94,0.25)} 50%{box-shadow:0 0 0 5px rgba(34,197,94,0.1)} }

        /* ── PAGE BODY ── */
        .page-body { padding: 28px 28px 72px; }

        /* ── PAGE HEADER ── */
        .page-header { display: flex; align-items: flex-start; justify-content: space-between; margin-bottom: 26px; }
        .page-eyebrow { font-family: 'JetBrains Mono', monospace; font-size: 0.65rem; font-weight: 600; color: var(--violet); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 5px; }
        .page-h1 { font-size: 1.65rem; font-weight: 800; color: var(--text); letter-spacing: -0.03em; line-height: 1.15; }
        .page-sub { margin-top: 5px; font-size: 0.82rem; color: var(--muted); font-weight: 500; }

        /* ── NOTIFS ── */
        .notif { display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: var(--r); font-size: 0.85rem; font-weight: 600; margin-bottom: 20px; }
        .notif-success { background: var(--green-lt); border: 1px solid rgba(22,163,74,0.2); color: var(--green); }

        /* ── STAT ROW ── */
        .stat-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 24px; }
        @media(max-width:900px){ .stat-row { grid-template-columns: repeat(2,1fr); } }
        .stat-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--r); padding: 18px 18px 14px; box-shadow: var(--shadow-sm); display: flex; align-items: center; gap: 14px; position: relative; overflow: hidden; }
        .stat-accent { position: absolute; top: 0; left: 0; bottom: 0; width: 3px; }
        .s-blue .stat-accent  { background: var(--accent); }
        .s-amber .stat-accent { background: var(--amber); }
        .s-red .stat-accent   { background: var(--red); }
        .s-green .stat-accent { background: var(--green); }
        .s-violet .stat-accent{ background: var(--violet); }
        .stat-ico { width: 38px; height: 38px; border-radius: 10px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; }
        .s-blue .stat-ico  { background: var(--accent-lt); }
        .s-amber .stat-ico { background: var(--amber-lt); }
        .s-red .stat-ico   { background: var(--red-lt); }
        .s-green .stat-ico { background: var(--green-lt); }
        .s-violet .stat-ico{ background: var(--violet-lt); }
        .stat-num { font-size: 1.55rem; font-weight: 800; color: var(--text); line-height: 1; }
        .stat-lbl { font-size: 0.72rem; color: var(--muted); font-weight: 600; margin-top: 3px; }

        /* ── PENDING VALIDATION BANNER ── */
        .validation-banner {
            display: flex; align-items: center; justify-content: space-between;
            gap: 16px; padding: 16px 20px; border-radius: var(--r);
            background: var(--amber-lt); border: 1px solid rgba(217,119,6,0.25);
            margin-bottom: 24px;
        }
        .vb-left { display: flex; align-items: center; gap: 12px; }
        .vb-ico { width: 36px; height: 36px; border-radius: 10px; background: rgba(217,119,6,0.12); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .vb-title { font-size: 0.88rem; font-weight: 800; color: #92400e; }
        .vb-sub { font-size: 0.76rem; color: #b45309; margin-top: 2px; }
        .btn-amber { display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: var(--r-sm); background: var(--amber); color: #fff; font-size: 0.82rem; font-weight: 700; text-decoration: none; transition: background 0.15s; white-space: nowrap; }
        .btn-amber:hover { background: #b45309; }

        /* ── TABLE CARD ── */
        .table-card { background: var(--surface); border: 1px solid var(--border); border-radius: var(--r); box-shadow: var(--shadow); overflow: hidden; }

        /* ── TOOLBAR ── */
        .toolbar { display: flex; align-items: center; gap: 12px; padding: 16px 20px; border-bottom: 1px solid var(--border2); flex-wrap: wrap; }
        .search-wrap { position: relative; flex: 1; min-width: 220px; max-width: 340px; }
        .search-icon { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: var(--faint); pointer-events: none; }
        .search-input { width: 100%; padding: 9px 12px 9px 34px; border: 1px solid var(--border); border-radius: var(--r-sm); background: var(--bg); color: var(--text); font-family: inherit; font-size: 0.83rem; outline: none; transition: border-color 0.15s, box-shadow 0.15s; }
        .search-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .filter-group { display: flex; gap: 6px; flex-wrap: wrap; }
        .filter-btn { padding: 7px 13px; border-radius: 8px; border: 1px solid var(--border); background: transparent; color: var(--muted); font-family: inherit; font-size: 0.78rem; font-weight: 600; cursor: pointer; transition: all 0.15s; }
        .filter-btn:hover { background: var(--bg); color: var(--text); }
        .filter-btn.active { background: var(--accent); color: #fff; border-color: var(--accent); }
        .filter-btn.f-amber.active { background: var(--amber); border-color: var(--amber); }
        .filter-btn.f-orange.active { background: var(--orange); border-color: var(--orange); }
        .filter-btn.f-green.active  { background: var(--green);  border-color: var(--green); }
        .filter-btn.f-muted.active  { background: var(--muted);  border-color: var(--muted); }

        /* ── TABLE ── */
        table { width: 100%; border-collapse: collapse; }
        thead { background: var(--bg); }
        th { text-align: left; padding: 11px 18px; font-size: 0.7rem; font-weight: 700; color: var(--muted); text-transform: uppercase; letter-spacing: 0.07em; border-bottom: 1px solid var(--border); }
        td { padding: 14px 18px; border-bottom: 1px solid var(--border2); font-size: 0.85rem; vertical-align: middle; }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(240,244,249,0.6); }

        .task-title-link { font-weight: 800; color: var(--text); text-decoration: none; font-size: 0.87rem; display: block; margin-bottom: 4px; transition: color 0.15s; }
        .task-title-link:hover { color: var(--accent); }
        .task-desc { font-size: 0.75rem; color: var(--faint); max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }

        .analysis-link { color: var(--accent); text-decoration: none; font-weight: 600; font-size: 0.83rem; transition: color 0.15s; }
        .analysis-link:hover { color: #1d4ed8; text-decoration: underline; }

        .assignee-cell { display: flex; align-items: center; gap: 8px; }
        .assignee-av { width: 26px; height: 26px; border-radius: 50%; background: linear-gradient(135deg, var(--accent-lt), var(--violet-lt)); border: 1px solid var(--border); display: flex; align-items: center; justify-content: center; font-family: 'JetBrains Mono', monospace; font-size: 0.58rem; font-weight: 700; color: var(--accent); flex-shrink: 0; }
        .assignee-name { font-size: 0.83rem; font-weight: 600; color: var(--text); }

        .date-cell { font-family: 'JetBrains Mono', monospace; font-size: 0.74rem; color: var(--muted); line-height: 1.6; }

        /* ── BADGES ── */
        .badge { display: inline-flex; align-items: center; gap: 5px; padding: 4px 10px; border-radius: 20px; font-size: 0.72rem; font-weight: 700; white-space: nowrap; }
        .b-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }

        /* Priorité */
        .p-critique { background: var(--red-lt);   color: var(--red);   border: 1px solid rgba(220,38,38,0.2); }
        .p-critique .b-dot { background: var(--red); }
        .p-haute    { background: var(--amber-lt); color: var(--amber); border: 1px solid rgba(217,119,6,0.2); }
        .p-haute .b-dot { background: var(--amber); }
        .p-moyenne  { background: var(--accent-lt); color: var(--accent); border: 1px solid rgba(37,99,235,0.2); }
        .p-moyenne .b-dot { background: var(--accent); }
        .p-faible   { background: var(--green-lt); color: var(--green); border: 1px solid rgba(22,163,74,0.2); }
        .p-faible .b-dot { background: var(--green); }

        /* Statut */
        .s-ouverte     { background: var(--accent-lt);  color: var(--accent); border: 1px solid rgba(37,99,235,0.2); }
        .s-ouverte .b-dot { background: var(--accent); }
        .s-en-cours    { background: var(--amber-lt);   color: var(--amber);  border: 1px solid rgba(217,119,6,0.2); }
        .s-en-cours .b-dot { background: var(--amber); }
        .s-en-révision { background: var(--orange-lt);  color: var(--orange); border: 1px solid rgba(234,88,12,0.2); }
        .s-en-révision .b-dot { background: var(--orange); }
        .s-validée     { background: var(--green-lt);   color: var(--green);  border: 1px solid rgba(22,163,74,0.2); }
        .s-validée .b-dot { background: var(--green); }
        .s-rejetée     { background: var(--red-lt);     color: var(--red);    border: 1px solid rgba(220,38,38,0.2); }
        .s-rejetée .b-dot { background: var(--red); }
        .s-fermée      { background: #f8fafc;            color: var(--faint);  border: 1px solid var(--border); }
        .s-fermée .b-dot { background: var(--faint); }

        /* Validation en attente highlight */
        tr.needs-validation td { background: rgba(217,119,6,0.03); }
        .validation-chip { display: inline-flex; align-items: center; gap: 4px; margin-top: 5px; font-size: 0.69rem; font-weight: 700; color: var(--amber); }

        /* View btn */
        .view-btn { display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; border-radius: 8px; border: 1px solid var(--border); background: var(--bg); color: var(--muted); text-decoration: none; font-size: 0.78rem; font-weight: 700; transition: all 0.15s; }
        .view-btn:hover { border-color: var(--accent); color: var(--accent); background: var(--accent-lt); }

        /* ── EMPTY ── */
        .empty-state { padding: 44px; text-align: center; color: var(--faint); }
        .empty-state svg { margin: 0 auto 12px; display: block; color: var(--border); }
        .empty-state p { font-size: 0.84rem; }
        #no-results { display: none; padding: 40px; text-align: center; color: var(--faint); font-size: 0.84rem; }

        /* ── TABLE FOOTER ── */
        .table-footer { padding: 12px 20px; border-top: 1px solid var(--border2); display: flex; align-items: center; background: var(--bg); }
        #count-info { font-size: 0.78rem; color: var(--muted); font-weight: 600; }

        /* ── ANIMS ── */
        .fade-up { opacity:0; transform:translateY(12px); animation:fu 0.4s forwards; }
        @keyframes fu { to{opacity:1;transform:none;} }
        .d1{animation-delay:.04s} .d2{animation-delay:.09s} .d3{animation-delay:.14s}

        /* ── RESPONSIVE ── */
        @media(max-width:850px){
            .sidebar { display:none; }
            .content { margin-left:0; width:100%; }
            .page-body { padding: 20px 16px 60px; }
            th:nth-child(2), td:nth-child(2) { display:none; }
            th:nth-child(6), td:nth-child(6) { display:none; }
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
            </a>
            <a href="{{ route('admin.tasks.index') }}" class="nav-link active">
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
        <div class="topbar">
            <span class="topbar-title">Tâches de révision</span>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </div>

        <div class="page-body">

            @php
                $totalTasks       = $tasks->count();
                $openTasks        = $tasks->whereIn('status', ['ouverte', 'en cours'])->count();
                $reviewTasks      = $tasks->where('status', 'en révision')->count();
                $criticalTasks    = $tasks->where('priority', 'critique')->count();
                $closedTasks      = $tasks->where('status', 'fermée')->count();
            @endphp

            <!-- Page header -->
            <div class="page-header fade-up">
                <div>
                    <div class="page-eyebrow">Supervision · Révision</div>
                    <h1 class="page-h1">Tâches de révision</h1>
                    <p class="page-sub">{{ $totalTasks }} tâche(s) · suivi des corrections et validations analytiques.</p>
                </div>
            </div>

            @if(session('success'))
            <div class="notif notif-success fade-up">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                {{ session('success') }}
            </div>
            @endif

            <!-- Stat cards -->
            <div class="stat-row fade-up d1">
                <div class="stat-card s-blue">
                    <div class="stat-accent"></div>
                    <div class="stat-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#2563eb" stroke-width="1.8" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    </div>
                    <div>
                        <p class="stat-num">{{ $totalTasks }}</p>
                        <p class="stat-lbl">Total tâches</p>
                    </div>
                </div>
                <div class="stat-card s-amber">
                    <div class="stat-accent"></div>
                    <div class="stat-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#d97706" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    </div>
                    <div>
                        <p class="stat-num">{{ $openTasks }}</p>
                        <p class="stat-lbl">Ouvertes / en cours</p>
                    </div>
                </div>
                <div class="stat-card s-violet">
                    <div class="stat-accent"></div>
                    <div class="stat-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#7c3aed" stroke-width="1.8" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </div>
                    <div>
                        <p class="stat-num">{{ $reviewTasks }}</p>
                        <p class="stat-lbl">En révision</p>
                    </div>
                </div>
                <div class="stat-card s-red">
                    <div class="stat-accent"></div>
                    <div class="stat-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#dc2626" stroke-width="1.8" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                    </div>
                    <div>
                        <p class="stat-num">{{ $criticalTasks }}</p>
                        <p class="stat-lbl">Priorité critique</p>
                    </div>
                </div>
            </div>

            <!-- Table card -->
            <div class="table-card fade-up d3">

                <!-- Toolbar -->
                <div class="toolbar">
                    <div class="search-wrap">
                        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" id="searchInput" class="search-input" placeholder="Rechercher une tâche ou une analyse…">
                    </div>
                    <div class="filter-group">
                        <button class="filter-btn active"    onclick="filterStatus('tous',this)">Toutes</button>
                        <button class="filter-btn f-blue"    onclick="filterStatus('ouverte',this)">Ouvertes</button>
                        <button class="filter-btn f-amber"   onclick="filterStatus('en cours',this)">En cours</button>
                        <button class="filter-btn f-orange"  onclick="filterStatus('en révision',this)">En révision</button>
                        <button class="filter-btn f-muted"   onclick="filterStatus('fermée',this)">Fermées</button>
                    </div>
                </div>

                <!-- Table -->
                <table>
                    <thead>
                        <tr>
                            <th>Tâche</th>
                            <th>Analyse liée</th>
                            <th>Assignée à</th>
                            <th>Priorité</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="tasksBody">
                        @forelse($tasks as $task)
                            @php
                                $statusSlug = 's-' . str_replace([' ', 'é'], ['-', 'e'], strtolower($task->status));
                                $needsValidation = false;
                            @endphp
                            <tr class="{{ $needsValidation ? 'needs-validation' : '' }}"
                                data-status="{{ $task->status }}"
                                data-search="{{ strtolower($task->title . ' ' . ($task->analysis->title ?? '') . ' ' . ($task->assignedUser->name ?? '')) }}">

                                <td>
                                    <a href="{{ route('admin.tasks.show', $task) }}" class="task-title-link">
                                        {{ $task->title }}
                                    </a>
                                    <div class="task-desc">{{ $task->description }}</div>
                                    
                                </td>

                                <td>
                                    @if($task->analysis)
                                        <a href="{{ route('admin.analyses.show', $task->analysis) }}" class="analysis-link">
                                            {{ Str::limit($task->analysis->title, 38) }}
                                        </a>
                                    @else
                                        <span style="color:var(--faint);">Analyse supprimée</span>
                                    @endif
                                </td>

                                <td>
                                    @if($task->assignedUser)
                                        <div class="assignee-cell">
                                            <div class="assignee-av">{{ strtoupper(substr($task->assignedUser->name, 0, 2)) }}</div>
                                            <span class="assignee-name">{{ $task->assignedUser->name }}</span>
                                        </div>
                                    @else
                                        <span style="color:var(--faint);">Non assignée</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="badge p-{{ $task->priority }}">
                                        <span class="b-dot"></span>{{ ucfirst($task->priority) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge {{ $statusSlug }}">
                                        <span class="b-dot"></span>{{ ucfirst($task->status) }}
                                    </span>
                                </td>

                                <td class="date-cell">
                                    {{ $task->created_at->format('d/m/Y') }}<br>
                                    {{ $task->created_at->format('H:i') }}
                                </td>

                                <td>
                                    <a href="{{ route('admin.tasks.show', $task) }}" class="view-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                        Voir
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7">
                                    <div class="empty-state">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                        <p>Aucune tâche de révision créée.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div id="no-results">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 10px;display:block;"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    Aucune tâche ne correspond à votre recherche.
                </div>

                <div class="table-footer">
                    <span id="count-info"></span>
                </div>
            </div>

        </div><!-- /page-body -->
    </main>
</div>

<script>
    let activeStatus = 'tous';

    function filterStatus(status, btn) {
        activeStatus = status;
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        applyFilters();
    }

    document.getElementById('searchInput').addEventListener('input', applyFilters);

    function applyFilters() {
        const q    = document.getElementById('searchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('#tasksBody tr[data-status]');
        let visible = 0;

        rows.forEach(row => {
            const s = row.dataset.status || '';
            const t = row.dataset.search || '';
            const matchStatus = activeStatus === 'tous' || s === activeStatus;
            const matchSearch = !q || t.includes(q);
            const show = matchStatus && matchSearch;
            row.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        document.getElementById('no-results').style.display = visible === 0 ? 'block' : 'none';
        document.getElementById('count-info').textContent =
            visible + ' tâche' + (visible > 1 ? 's' : '') + ' affichée' + (visible > 1 ? 's' : '');
    }

    applyFilters();
</script>
</body>
</html>