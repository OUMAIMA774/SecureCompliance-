<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail analyse — SecureCompliance</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">  

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @php
        $result = $analysis->result;

        $severityOriginal = strtolower(trim(optional($result)->severity ?? ''));
        $sev = match($severityOriginal) {
            'critique', 'critical'                               => 'critique',
            'élevé', 'élevée', 'eleve', 'elevee', 'high'         => 'eleve',
            'moyen', 'moyenne', 'medium'                         => 'moyen',
            'faible', 'low'                                      => 'faible',
            default                                              => '',
        };
        $score = optional($result)->risk_score;
        $scoreColor = $score >= 70 ? '#dc2626' : ($score >= 40 ? '#d97706' : '#16a34a');
        $scoreBg    = $score >= 70 ? '#fef2f2' : ($score >= 40 ? '#fffbeb' : '#f0fdf4');
        $severityLabel = match($sev) {
            'critique' => 'Critique', 'eleve' => 'Élevé',
            'moyen'    => 'Moyen',    'faible' => 'Faible',
            default    => 'Non défini',
        };
        $alertCount = ($result && $result->alerts) ? $result->alerts->count() : 0;
    @endphp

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
            color: #475569; margin-top: 2px; letter-spacing: 0.04em; text-transform: uppercase;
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
            margin-bottom: 2px; transition: background 0.15s, color 0.15s;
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
            display: flex; align-items: center; gap: 10px; padding: 10px;
            background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06);
            border-radius: var(--r-sm); text-decoration: none;
            transition: background 0.2s; margin-bottom: 8px;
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
        .logout-btn{
    width:100%;
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    padding:10px 14px;
    border-radius:10px;
    background:rgba(220,38,38,.1);
    border:1px solid rgba(220,38,38,.18);
    color:#fca5a5;
    font-size:.8rem;
    font-weight:700;
    cursor:pointer;
    font-family:inherit;
    transition:.2s;
}

.logout-btn svg{
    width:14px;
    height:14px;
    flex-shrink:0;
    display:block;
}

.logout-btn:hover{
    background:rgba(220,38,38,.18);
    border-color:rgba(220,38,38,.35);
    color:#fecaca;
}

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

        /* ── NOTIFICATIONS ── */
        .notif {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px; border-radius: var(--r);
            font-size: 0.85rem; font-weight: 600; margin-bottom: 20px;
        }
        .notif-success { background: var(--green-lt); border: 1px solid rgba(22,163,74,0.2); color: var(--green); }

        /* ── PAGE HEADER ── */
        .page-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            margin-bottom: 26px;
        }
        .page-eyebrow {
            font-family: 'JetBrains Mono', monospace; font-size: 0.65rem; font-weight: 600;
            color: var(--accent); letter-spacing: 0.1em; text-transform: uppercase; margin-bottom: 5px;
        }
        .page-h1 { font-size: 1.55rem; font-weight: 800; color: var(--text); letter-spacing: -0.03em; line-height: 1.2; }
        .page-sub { margin-top: 5px; font-size: 0.82rem; color: var(--muted); font-weight: 500; }

        .back-btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 9px 16px; border-radius: var(--r-sm);
            background: var(--surface); border: 1px solid var(--border);
            color: var(--muted); text-decoration: none;
            font-size: 0.82rem; font-weight: 700;
            box-shadow: var(--shadow-sm);
            transition: all 0.15s; white-space: nowrap;
        }
        .back-btn:hover { background: var(--bg); color: var(--text); border-color: var(--accent); }

        /* ── SUMMARY CARD ── */
        .summary-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--r); box-shadow: var(--shadow);
            padding: 24px; margin-bottom: 20px;
        }
        .analysis-title {
            font-size: 1.25rem; font-weight: 800; color: var(--text);
            letter-spacing: -0.02em; margin-bottom: 18px;
        }
        .meta-grid {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px;
        }
        @media(max-width:900px){ .meta-grid { grid-template-columns: repeat(2,1fr); } }
        .meta-item {
            background: var(--bg); border: 1px solid var(--border2);
            border-radius: var(--r-sm); padding: 14px;
        }
        .meta-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.65rem; font-weight: 600;
            color: var(--faint); text-transform: uppercase;
            letter-spacing: 0.08em; margin-bottom: 6px;
        }
        .meta-value {
            color: var(--text); font-size: 0.88rem; font-weight: 700; line-height: 1.5;
        }
        .meta-value .sub { color: var(--muted); font-weight: 500; font-size: 0.8rem; }

        /* ── RISK PANEL ── */
        .risk-panel {
            display: grid; grid-template-columns: 1.4fr 1fr 1fr 1fr;
            gap: 14px; margin-bottom: 20px;
        }
        @media(max-width:900px){ .risk-panel { grid-template-columns: repeat(2,1fr); } }

        .risk-card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--r); padding: 20px;
            box-shadow: var(--shadow-sm); position: relative; overflow: hidden;
        }
        .risk-card-accent {
            position: absolute; top: 0; left: 0; right: 0; height: 3px;
        }
        .risk-label {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.65rem; font-weight: 600;
            color: var(--faint); text-transform: uppercase;
            letter-spacing: 0.08em; margin-bottom: 10px;
        }
        .risk-value {
            font-size: 1.6rem; font-weight: 800; color: var(--text);
            letter-spacing: -0.03em; line-height: 1;
        }
        .score-bar {
            margin-top: 14px; height: 6px;
            background: var(--border); border-radius: 20px; overflow: hidden;
        }
        .score-fill { height: 100%; border-radius: 20px; transition: width 0.8s ease; }

        /* ── BADGE ── */
        .badge {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 5px 12px; border-radius: 20px;
            font-size: 0.78rem; font-weight: 700;
        }
        .b-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }

        .sev-critique { background: var(--red-lt);   color: var(--red);   border: 1px solid rgba(220,38,38,0.2); }
        .sev-critique .b-dot { background: var(--red); }
        .sev-eleve    { background: var(--amber-lt); color: var(--amber); border: 1px solid rgba(217,119,6,0.2); }
        .sev-eleve .b-dot { background: var(--amber); }
        .sev-moyen    { background: #fff7ed; color: #ea580c; border: 1px solid rgba(234,88,12,0.2); }
        .sev-moyen .b-dot { background: #ea580c; }
        .sev-faible   { background: var(--green-lt); color: var(--green); border: 1px solid rgba(22,163,74,0.2); }
        .sev-faible .b-dot { background: var(--green); }

        .compliance-ok      { background: var(--green-lt); color: var(--green); border: 1px solid rgba(22,163,74,0.2); }
        .compliance-nok     { background: var(--red-lt);   color: var(--red);   border: 1px solid rgba(220,38,38,0.2); }
        .compliance-partial { background: var(--amber-lt); color: var(--amber); border: 1px solid rgba(217,119,6,0.2); }

        /* ── CONTENT GRID ── */
        .content-grid {
            display: grid; grid-template-columns: 1.4fr 1fr; gap: 20px;
        }
        @media(max-width:950px){ .content-grid { grid-template-columns: 1fr; } }

        /* ── SECTION CARD ── */
        .section {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--r); box-shadow: var(--shadow-sm);
            overflow: hidden; margin-bottom: 18px;
        }
        .section:last-child { margin-bottom: 0; }
        .section-header {
            padding: 14px 20px; border-bottom: 1px solid var(--border2);
            display: flex; align-items: center; gap: 9px;
        }
        .section-header-ico {
            width: 28px; height: 28px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .ico-blue   { background: var(--accent-lt); }
        .ico-green  { background: var(--green-lt); }
        .ico-red    { background: var(--red-lt); }
        .section-title { font-size: 0.88rem; font-weight: 800; color: var(--text); }
        .section-body { padding: 20px; }

        /* ── CONTENT BOX ── */
        .content-box {
            white-space: pre-wrap; line-height: 1.75;
            color: var(--muted); font-size: 0.875rem;
            font-family: 'JetBrains Mono', monospace;
            background: var(--bg); border: 1px solid var(--border);
            border-radius: var(--r-sm); padding: 18px;
            max-height: 420px; overflow: auto;
        }
        .content-box::-webkit-scrollbar { width: 6px; }
        .content-box::-webkit-scrollbar-track { background: transparent; }
        .content-box::-webkit-scrollbar-thumb { background: var(--border); border-radius: 4px; }

        /* ── RECOMMENDATION ── */
        .recommendation {
            line-height: 1.8; color: var(--text);
            font-size: 0.88rem; font-weight: 500;
        }

        /* ── ALERT ITEMS ── */
        .alert-item {
            padding: 14px 16px; border-radius: var(--r-sm);
            background: var(--red-lt); border: 1px solid rgba(220,38,38,0.15);
            margin-bottom: 10px;
        }
        .alert-item:last-child { margin-bottom: 0; }
        .alert-item-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 7px;
        }
        .alert-item-title { color: var(--red); font-weight: 800; font-size: 0.83rem; }
        .alert-item-status {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.68rem; font-weight: 700;
            padding: 2px 8px; border-radius: 20px;
        }
        .ais-resolved { background: var(--green-lt); color: var(--green); border: 1px solid rgba(22,163,74,0.2); }
        .ais-pending  { background: var(--amber-lt); color: var(--amber); border: 1px solid rgba(217,119,6,0.2); }
        .alert-item-msg { color: var(--muted); font-size: 0.84rem; line-height: 1.6; }

        /* ── EMPTY ── */
        .empty { color: var(--faint); font-size: 0.84rem; text-align: center; padding: 20px 0; }

        /* ── DIVIDER ── */
        .divider { border: none; border-top: 1px solid var(--border); margin: 24px 0; }

        /* ── FADE IN ── */
        .fade-up { opacity:0; transform:translateY(12px); animation:fu 0.4s forwards; }
        @keyframes fu { to{opacity:1;transform:none;} }
        .d1{animation-delay:.04s} .d2{animation-delay:.1s} .d3{animation-delay:.16s} .d4{animation-delay:.22s}

        /* ── RESPONSIVE ── */
        @media(max-width:850px){
            .sidebar { display:none; }
            .content { margin-left:0; width:100%; }
            .page-body { padding: 20px 16px 60px; }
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
            <a href="{{ route('admin.analyses.index') }}" class="nav-link active">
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
        <svg xmlns="http://www.w3.org/2000/svg"
             viewBox="0 0 24 24"
             fill="none"
             stroke="currentColor"
             stroke-width="2.2"
             stroke-linecap="round"
             stroke-linejoin="round">

            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
            <polyline points="16 17 21 12 16 7"/>
            <line x1="21" y1="12" x2="9" y2="12"/>

        </svg>

        Déconnexion
    </button>
</form>
        </div>
    </aside>

    <!-- ══════════ CONTENT ══════════ -->
    <main class="content">

        <!-- Topbar -->
        <div class="topbar">
            <span class="topbar-title">Détail de l'analyse</span>
            <span class="topbar-crumb">
                &nbsp;/&nbsp;<a href="{{ route('admin.analyses.index') }}">Analyses</a>&nbsp;/ {{ Str::limit($analysis->title, 40) }}
            </span>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </div>

        <div class="page-body">

            @if(session('success'))
            <div class="notif notif-success fade-up">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                {{ session('success') }}
            </div>
            @endif

            <!-- Page header -->
            <div class="page-header fade-up">
                <div>
                    <div class="page-eyebrow">Supervision · Analyse</div>
                    <h1 class="page-h1">Détail de l'analyse</h1>
                    <p class="page-sub">Résultat complet, score de risque, recommandation et alertes associées.</p>
                </div>
                <a href="{{ route('admin.analyses.index') }}" class="back-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                    Retour aux analyses
                </a>
            </div>

            <!-- Summary card -->
            <div class="summary-card fade-up d1">
                <div class="analysis-title">{{ $analysis->title }}</div>
                <div class="meta-grid">
                    <div class="meta-item">
                        <div class="meta-label">Utilisateur</div>
                        <div class="meta-value">
                            {{ $analysis->user->name ?? 'Utilisateur supprimé' }}
                            <div class="sub">{{ $analysis->user->email ?? '—' }}</div>
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Type</div>
                        <div class="meta-value">{{ $analysis->data_type ?? '—' }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Statut</div>
                        <div class="meta-value">
                            @if($result)
                                <span class="badge compliance-ok"><span class="b-dot" style="background:#16a34a;"></span>Traitée</span>
                            @else
                                <span class="badge" style="background:#f8fafc;color:var(--muted);border:1px solid var(--border);">En attente</span>
                            @endif
                        </div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Date</div>
                        <div class="meta-value">
                            {{ $analysis->created_at->format('d/m/Y') }}
                            <div class="sub">{{ $analysis->created_at->format('à H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Risk panel -->
            <div class="risk-panel fade-up d2">

                <!-- Score de risque -->
                <div class="risk-card">
                    <div class="risk-card-accent" style="background:{{ $scoreColor }};"></div>
                    <div class="risk-label">Score de risque</div>
                    <div class="risk-value" style="color:{{ $scoreColor }};">
                        {{ $score !== null ? $score . '/100' : '—' }}
                    </div>
                    @if($score !== null)
                    <div class="score-bar">
                        <div class="score-fill" style="width:{{ $score }}%; background:{{ $scoreColor }};"></div>
                    </div>
                    <p style="margin-top:8px;font-size:0.72rem;color:var(--faint);">
                        @if($score >= 70) Risque élevé — action requise
                        @elseif($score >= 40) Risque modéré — surveillance
                        @else Risque faible — conforme
                        @endif
                    </p>
                    @endif
                </div>

                <!-- Sévérité -->
                <div class="risk-card">
                    <div class="risk-card-accent" style="background:{{ $sev === 'critique' ? '#dc2626' : ($sev === 'eleve' ? '#d97706' : ($sev === 'moyen' ? '#ea580c' : '#16a34a')) }};"></div>
                    <div class="risk-label">Sévérité</div>
                    <div class="risk-value" style="font-size:1.1rem;margin-top:6px;">
                        @if($sev)
                            <span class="badge sev-{{ $sev }}">
                                <span class="b-dot"></span>{{ $severityLabel }}
                            </span>
                        @else
                            <span style="color:var(--faint);font-size:1rem;">Non défini</span>
                        @endif
                    </div>
                </div>

                <!-- Conformité -->
                <div class="risk-card">
                    <div class="risk-card-accent" style="background:var(--accent);"></div>
                    <div class="risk-label">Conformité</div>
                    <div class="risk-value" style="font-size:1rem;margin-top:6px;">
                        @php
                            $cs = strtolower(optional($result)->compliance_status ?? '');
                        @endphp
                        @if(str_contains($cs,'conforme') && !str_contains($cs,'non'))
                            <span class="badge compliance-ok"><span class="b-dot" style="background:#16a34a;"></span>Conforme</span>
                        @elseif(str_contains($cs,'non'))
                            <span class="badge compliance-nok"><span class="b-dot" style="background:#dc2626;"></span>Non conforme</span>
                        @elseif($cs)
                            <span class="badge compliance-partial"><span class="b-dot" style="background:#d97706;"></span>{{ optional($result)->compliance_status }}</span>
                        @else
                            <span style="color:var(--faint);font-size:0.9rem;">—</span>
                        @endif
                    </div>
                </div>

                <!-- Alertes -->
                <div class="risk-card">
                    <div class="risk-card-accent" style="background:{{ $alertCount > 0 ? '#dc2626' : '#16a34a' }};"></div>
                    <div class="risk-label">Alertes générées</div>
                    <div class="risk-value" style="color:{{ $alertCount > 0 ? '#dc2626' : '#16a34a' }};">
                        {{ $alertCount }}
                    </div>
                    <p style="margin-top:8px;font-size:0.72rem;color:var(--faint);">
                        {{ $alertCount > 0 ? 'Alerte(s) détectée(s)' : 'Aucune alerte' }}
                    </p>
                </div>

            </div>

            <!-- Content grid -->
            <div class="content-grid fade-up d3">

                <!-- Colonne gauche -->
                <div>
                    <div class="section">
                        <div class="section-header">
                            <div class="section-header-ico ico-blue">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                            </div>
                            <span class="section-title">Contenu analysé</span>
                        </div>
                        <div class="section-body">
                            <div class="content-box">{{ $analysis->content }}</div>
                        </div>
                    </div>
                </div>

                <!-- Colonne droite -->
                <div>
                    <div class="section">
                        <div class="section-header">
                            <div class="section-header-ico ico-green">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                            </div>
                            <span class="section-title">Recommandation IA</span>
                        </div>
                        <div class="section-body">
                            @if($result && $result->recommendation)
                                <div class="recommendation">{{ $result->recommendation }}</div>
                            @else
                                <p class="empty">Aucune recommandation disponible.</p>
                            @endif
                        </div>
                    </div>

                    <div class="section">
                        <div class="section-header">
                            <div class="section-header-ico ico-red">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            </div>
                            <span class="section-title">Alertes associées</span>
                            @if($alertCount > 0)
                                <span style="margin-left:auto;background:var(--red-lt);color:var(--red);border:1px solid rgba(220,38,38,0.2);padding:2px 8px;border-radius:20px;font-size:0.7rem;font-weight:700;">
                                    {{ $alertCount }}
                                </span>
                            @endif
                        </div>
                        <div class="section-body">
                            @if($result && $alertCount > 0)
                                @foreach($result->alerts as $alert)
                                    <div class="alert-item">
                                        <div class="alert-item-header">
                                            <div class="alert-item-title">
                                                Alerte {{ ucfirst($alert->severity ?? 'critique') }}
                                            </div>
                                            <span class="alert-item-status {{ !empty($alert->is_resolved) ? 'ais-resolved' : 'ais-pending' }}">
                                                {{ !empty($alert->is_resolved) ? '✓ Résolue' : '⏳ Ouverte' }}
                                            </span>
                                        </div>
                                        <div class="alert-item-msg">{{ $alert->message ?? 'Aucun message.' }}</div>
                                    </div>
                                @endforeach
                            @else
                                <p class="empty">Aucune alerte générée pour cette analyse.</p>
                            @endif
                        </div>
                    </div>
                </div>

            </div><!-- /content-grid -->

        </div><!-- /page-body -->
    </main>
</div>
</body>
</html>