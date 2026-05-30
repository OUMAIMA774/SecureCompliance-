<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Journal d'audit — SecureCompliance</title>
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
        .page-eyebrow { font-family: 'JetBrains Mono', monospace; font-size: 0.65rem; font-weight: 600; color: var(--accent); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 5px; }
        .page-h1 { font-size: 1.7rem; font-weight: 800; color: var(--text); letter-spacing: -0.03em; line-height: 1.15; }
        .page-sub { margin-top: 5px; font-size: 0.83rem; color: var(--muted); font-weight: 500; }

        /* ── KPI GRID ── */
        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 22px; }
        @media(max-width:1100px){ .kpi-grid{grid-template-columns:repeat(2,1fr);} }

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
        .kpi-accent-bar { position: absolute; top: 0; left: 0; right: 0; height: 3px; border-radius: var(--r) var(--r) 0 0; }
        .kpi.c-blue  .kpi-accent-bar { background: linear-gradient(90deg,#2563eb,#1d4ed8); }
        .kpi.c-green .kpi-accent-bar { background: linear-gradient(90deg,#16a34a,#15803d); }
        .kpi.c-amber .kpi-accent-bar { background: linear-gradient(90deg,#d97706,#b45309); }
        .kpi.c-red   .kpi-accent-bar { background: linear-gradient(90deg,#dc2626,#b91c1c); }

        .kpi-ico { width: 36px; height: 36px; border-radius: 9px; display: flex; align-items: center; justify-content: center; margin-bottom: 14px; margin-top: 4px; }
        .kpi.c-blue  .kpi-ico { background: var(--accent-lt); }
        .kpi.c-green .kpi-ico { background: var(--green-lt); }
        .kpi.c-amber .kpi-ico { background: var(--amber-lt); }
        .kpi.c-red   .kpi-ico { background: var(--red-lt); }

        .kpi-label { font-size: 0.7rem; font-weight: 700; color: var(--faint); text-transform: uppercase; letter-spacing: 0.07em; margin-bottom: 5px; }
        .kpi-val { font-size: 2.2rem; font-weight: 800; color: var(--text); letter-spacing: -0.04em; line-height: 1; margin-bottom: 6px; }
        .kpi-sub { font-size: 0.72rem; color: var(--muted); font-weight: 500; }

        /* ── TOOLBAR ── */
        .toolbar {
            display: flex; align-items: center; justify-content: space-between;
            gap: 12px; margin-bottom: 14px; flex-wrap: wrap;
        }
        .toolbar-left { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

        .search-box {
            position: relative;
        }
        .search-box svg { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); pointer-events: none; }
        .search-input {
            width: 300px; max-width: 100%;
            padding: 9px 12px 9px 34px;
            border-radius: var(--r-sm);
            background: var(--surface);
            border: 1px solid var(--border);
            color: var(--text);
            font-size: 0.83rem; font-family: inherit;
            outline: none;
            box-shadow: var(--shadow-sm);
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .search-input::placeholder { color: var(--faint); }
        .search-input:focus { border-color: #93c5fd; box-shadow: 0 0 0 3px rgba(37,99,235,0.08); }

        .filter-group { display: flex; gap: 6px; flex-wrap: wrap; }
        .filter-btn {
            padding: 7px 13px; border-radius: var(--r-sm);
            font-size: 0.77rem; font-weight: 700;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--muted);
            cursor: pointer; font-family: inherit;
            transition: all 0.15s;
            box-shadow: var(--shadow-sm);
        }
        .filter-btn:hover { border-color: #bfdbfe; color: var(--accent); background: var(--accent-lt); }
        .filter-btn.active { background: var(--accent); border-color: var(--accent); color: #fff; box-shadow: 0 2px 8px rgba(37,99,235,0.25); }

        .filter-btn.f-create.active  { background: var(--green);  border-color: var(--green);  box-shadow: 0 2px 8px rgba(22,163,74,0.25); }
        .filter-btn.f-update.active  { background: var(--amber);  border-color: var(--amber);  box-shadow: 0 2px 8px rgba(217,119,6,0.25); }
        .filter-btn.f-delete.active  { background: var(--red);    border-color: var(--red);    box-shadow: 0 2px 8px rgba(220,38,38,0.25); }
        .filter-btn.f-info.active    { background: var(--violet); border-color: var(--violet); box-shadow: 0 2px 8px rgba(124,58,237,0.25); }

        .results-count {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.72rem; color: var(--faint);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 5px 11px;
            margin-left: auto;
            box-shadow: var(--shadow-sm);
        }

        /* ── TABLE CARD ── */
        .table-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        table { width: 100%; border-collapse: collapse; }

        thead tr { background: #f8fafd; }
        th {
            text-align: left;
            font-size: 0.68rem; font-weight: 800;
            color: var(--faint);
            text-transform: uppercase; letter-spacing: 0.08em;
            padding: 12px 18px;
            border-bottom: 1px solid var(--border);
            white-space: nowrap;
        }
        th:first-child { padding-left: 20px; }

        td {
            padding: 14px 18px;
            border-bottom: 1px solid var(--border2);
            font-size: 0.845rem;
            vertical-align: middle;
        }
        td:first-child { padding-left: 20px; }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr { transition: background 0.12s; }
        tbody tr:hover { background: #f8fafd; }

        /* ── EVENT CELL ── */
        .event-cell { display: flex; align-items: flex-start; gap: 13px; }

        .event-ico {
            width: 36px; height: 36px; border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; margin-top: 1px;
        }
        .event-ico.t-create { background: var(--green-lt);  border: 1px solid #bbf7d0; }
        .event-ico.t-update { background: var(--amber-lt);  border: 1px solid #fde68a; }
        .event-ico.t-delete { background: var(--red-lt);    border: 1px solid #fecaca; }
        .event-ico.t-info   { background: var(--violet-lt); border: 1px solid #ddd6fe; }

        .event-action { font-size: 0.86rem; font-weight: 800; color: var(--text); margin-bottom: 3px; }
        .event-desc { font-size: 0.78rem; color: var(--muted); line-height: 1.5; max-width: 480px; }

        /* ── TYPE BADGE ── */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 20px;
            font-size: 0.67rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: 0.05em;
            white-space: nowrap;
            border: 1px solid transparent;
        }
        .badge-dot { width: 5px; height: 5px; border-radius: 50%; flex-shrink: 0; }

        .badge.t-create { background: var(--green-lt);  color: #14532d; border-color: #bbf7d0; }
        .badge.t-create .badge-dot { background: var(--green); }
        .badge.t-update { background: var(--amber-lt);  color: #78350f; border-color: #fde68a; }
        .badge.t-update .badge-dot { background: var(--amber); }
        .badge.t-delete { background: var(--red-lt);    color: #7f1d1d; border-color: #fecaca; }
        .badge.t-delete .badge-dot { background: var(--red); }
        .badge.t-info   { background: var(--violet-lt); color: #4c1d95; border-color: #ddd6fe; }
        .badge.t-info   .badge-dot { background: var(--violet); }

        /* ── USER PILL ── */
        .user-pill { display: inline-flex; align-items: center; gap: 8px; }
        .mini-av {
            width: 28px; height: 28px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.6rem; font-weight: 700; flex-shrink: 0;
        }
        .av-analyst { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .av-admin   { background: var(--violet-lt); color: #4c1d95; border: 1px solid #ddd6fe; }
        .av-system  { background: #f1f5f9; color: #475569; border: 1px solid var(--border); }

        .user-name-text { font-size: 0.82rem; font-weight: 700; color: var(--text); }
        .user-role-text { font-size: 0.68rem; color: var(--muted); }

        /* ── DATE CELL ── */
        .date-cell {}
        .date-main { font-family: 'JetBrains Mono', monospace; font-size: 0.76rem; font-weight: 600; color: var(--text); }
        .date-time { font-family: 'JetBrains Mono', monospace; font-size: 0.68rem; color: var(--faint); margin-top: 2px; }

        /* ── EMPTY STATE ── */
        .empty-row td { padding: 48px 20px; }
        .empty-inner { text-align: center; }
        .empty-inner svg { margin: 0 auto 12px; display: block; opacity: 0.3; }
        .empty-inner p { color: var(--faint); font-size: 0.85rem; }

        /* ── PAGINATION AREA ── */
        .table-foot {
            display: flex; align-items: center; justify-content: space-between;
            padding: 12px 20px;
            border-top: 1px solid var(--border2);
            background: #f8fafd;
        }
        .foot-count { font-size: 0.75rem; color: var(--muted); font-weight: 600; }
        .foot-count span { font-weight: 800; color: var(--text); }

        /* ── FADE ANIMATIONS ── */
        .fade-up { animation: fadeUp 0.4s ease both; }
        .d1 { animation-delay: 0.05s; }
        .d2 { animation-delay: 0.10s; }
        .d3 { animation-delay: 0.15s; }
        @keyframes fadeUp { from { opacity:0; transform:translateY(10px); } to { opacity:1; transform:translateY(0); } }

        @media(max-width: 640px) {
            .sidebar { display: none; }
            .content { margin-left: 0; width: 100%; }
            .page-body { padding: 20px 16px 60px; }
            .search-input { width: 100%; }
            th:nth-child(3), td:nth-child(3),
            th:nth-child(4), td:nth-child(4) { display: none; }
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
            <a href="{{ route('admin.tasks.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Tâches
            </a>
            <a href="{{ route('admin.audit-logs.index') }}" class="nav-link active">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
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
            <span class="topbar-title">Journal d'audit</span>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </div>

        <div class="page-body">

            <!-- Page Header -->
            <div class="page-header fade-up">
                <div>
                    <div class="page-eyebrow">
    Traçabilité · Sécurité
</div>
                    <h1 class="page-h1">Journal d'audit</h1>
                    <p class="page-sub">Historique complet des actions effectuées sur la plateforme.</p>
                </div>
            </div>

            <!-- KPIs -->
            <div class="kpi-grid fade-up d1">

                <div class="kpi c-blue">
                    <div class="kpi-accent-bar"></div>
                    <div class="kpi-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#2563eb" stroke-width="1.8" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                    </div>
                    <p class="kpi-label">Total événements</p>
                    <p class="kpi-val">{{ $totalLogs }}</p>
                    <p class="kpi-sub">Tous types confondus</p>
                </div>

                <div class="kpi c-green">
                    <div class="kpi-accent-bar"></div>
                    <div class="kpi-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#16a34a" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>
                    </div>
                    <p class="kpi-label">Créations</p>
                    <p class="kpi-val">{{ $createLogs }}</p>
                    <p class="kpi-sub">Nouveaux enregistrements</p>
                </div>

                <div class="kpi c-amber">
                    <div class="kpi-accent-bar"></div>
                    <div class="kpi-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#d97706" stroke-width="1.8" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                    </div>
                    <p class="kpi-label">Modifications</p>
                    <p class="kpi-val">{{ $updateLogs }}</p>
                    <p class="kpi-sub">Mises à jour</p>
                </div>

                <div class="kpi c-red">
                    <div class="kpi-accent-bar"></div>
                    <div class="kpi-ico">
                        <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#dc2626" stroke-width="1.8" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                    </div>
                    <p class="kpi-label">Suppressions</p>
                    <p class="kpi-val">{{ $deleteLogs }}</p>
                    <p class="kpi-sub">Données supprimées</p>
                </div>

            </div>

            <!-- Toolbar -->
            <div class="toolbar fade-up d2">
                <div class="toolbar-left">
                    <div class="search-box">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#94a3b8" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <input type="text" id="searchInput" class="search-input" placeholder="Rechercher par action, utilisateur...">
                    </div>

                    <div class="filter-group">
                        <button class="filter-btn active"     onclick="filterLogs('tous', this)">Tous</button>
                        <button class="filter-btn f-create"   onclick="filterLogs('create', this)">Créations</button>
                        <button class="filter-btn f-update"   onclick="filterLogs('update', this)">Modifications</button>
                        <button class="filter-btn f-delete"   onclick="filterLogs('delete', this)">Suppressions</button>
                        <button class="filter-btn f-info"     onclick="filterLogs('info', this)">Informations</button>
                    </div>
                </div>

                <div class="results-count" id="resultsCount">
                    <span id="visibleCount">{{ $totalLogs }}</span> résultat{{ $totalLogs > 1 ? 's' : '' }}
                </div>
            </div>

            <!-- Table -->
            <div class="table-card fade-up d3">
                <table>
                    <thead>
                        <tr>
                            <th>Événement</th>
                            <th>Type</th>
                            <th>Utilisateur</th>
                            <th>Date &amp; heure</th>
                        </tr>
                    </thead>
                    <tbody id="logsBody">

                        @forelse($logs as $log)
                            @php
                                $actionText = strtolower($log->action ?? '');

                                if (str_contains($actionText, 'cré') || str_contains($actionText, 'create') || str_contains($actionText, 'ajout')) {
                                    $type      = 'create';
                                    $typeLabel = 'Création';
                                    $icoSvg    = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="16"/><line x1="8" y1="12" x2="16" y2="12"/></svg>';
                                } elseif (str_contains($actionText, 'modifi') || str_contains($actionText, 'update') || str_contains($actionText, 'mis à jour')) {
                                    $type      = 'update';
                                    $typeLabel = 'Modification';
                                    $icoSvg    = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>';
                                } elseif (str_contains($actionText, 'suppri') || str_contains($actionText, 'delete')) {
                                    $type      = 'delete';
                                    $typeLabel = 'Suppression';
                                    $icoSvg    = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6M14 11v6"/></svg>';
                                } else {
                                    $type      = 'info';
                                    $typeLabel = 'Information';
                                    $icoSvg    = '<svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="#7c3aed" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>';
                                }

                                $userName = $log->user->name ?? 'Système';
                                $userRole = strtolower($log->user->role ?? 'system');
                                $avClass  = match($userRole) {
                                    'admin'      => 'av-admin',
                                    'analyste'   => 'av-analyst',
                                    default      => 'av-system',
                                };
                                $initials = strtoupper(substr($userName, 0, 2));
                            @endphp

                            <tr data-type="{{ $type }}"
                                data-search="{{ strtolower(($log->action ?? '') . ' ' . ($log->description ?? '') . ' ' . $userName) }}">

                                <td>
                                    <div class="event-cell">
                                        <div class="event-ico t-{{ $type }}">{!! $icoSvg !!}</div>
                                        <div>
                                            <div class="event-action">{{ $log->action }}</div>
                                            <div class="event-desc">{{ $log->description ?? 'Aucune description disponible.' }}</div>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="badge t-{{ $type }}">
                                        <span class="badge-dot"></span>
                                        {{ $typeLabel }}
                                    </span>
                                </td>

                                <td>
                                    <div class="user-pill">
                                        <div class="mini-av {{ $avClass }}">{{ $initials }}</div>
                                        <div>
                                            <div class="user-name-text">{{ $userName }}</div>
                                            @if($log->user)
                                                <div class="user-role-text">{{ ucfirst($log->user->role ?? '') }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <div class="date-main">{{ $log->created_at->format('d/m/Y') }}</div>
                                    <div class="date-time">{{ $log->created_at->format('H:i:s') }}</div>
                                </td>

                            </tr>

                        @empty
                            <tr class="empty-row">
                                <td colspan="4">
                                    <div class="empty-inner">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="none" stroke="#94a3b8" stroke-width="1.5" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                        <p>Aucun événement d'audit enregistré.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>

                <!-- Empty search state -->
                <div id="noResults" style="display:none; padding: 40px 20px; text-align:center;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" stroke="#94a3b8" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 10px;display:block;opacity:.35"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                    <p style="color:var(--faint);font-size:.84rem;">Aucun événement ne correspond à votre recherche.</p>
                </div>

                <!-- Table footer -->
                <div class="table-foot">
                    <span class="foot-count">
                        <span id="footCount">{{ $totalLogs }}</span> événement{{ $totalLogs > 1 ? 's' : '' }} au total
                    </span>
                </div>
            </div>

        </div><!-- end page-body -->
    </main>
</div>

<script>
    let activeType = 'tous';

    function filterLogs(type, btn) {
        activeType = type;
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        applyFilters();
    }

    document.getElementById('searchInput').addEventListener('input', applyFilters);

    function applyFilters() {
        const query = document.getElementById('searchInput').value.toLowerCase().trim();
        const rows  = document.querySelectorAll('#logsBody tr');
        let visible = 0;

        rows.forEach(row => {
            const type   = row.dataset.type   || '';
            const search = row.dataset.search || '';
            const matchType   = activeType === 'tous' || type === activeType;
            const matchSearch = !query || search.includes(query);

            if (matchType && matchSearch) {
                row.style.display = '';
                visible++;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('noResults').style.display    = visible === 0 ? 'block' : 'none';
        document.getElementById('visibleCount').textContent   = visible;
        document.getElementById('footCount').textContent      = visible;
    }
</script>
</body>
</html>