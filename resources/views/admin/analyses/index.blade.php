<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Analyses — SecureCompliance</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">  

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        :root {
            --sidebar-w: 256px;
            --bg:#f0f4f9;
            --surface:#ffffff;
            --border:#e2e8f2;
            --border2:#eef1f7;
--shadow-sm:0 1px 2px rgba(15,29,53,.06);
            --text:#0f1d35;
            --muted:#64748b;
            --faint:#94a3b8;
            --sidebar-bg:#0d1626;
            --accent:#2563eb;
            --accent-lt:#eff6ff;
            --green:#16a34a;
            --green-lt:#f0fdf4;
            --red:#dc2626;
            --red-lt:#fef2f2;
            --amber:#d97706;
            --amber-lt:#fffbeb;
            --violet:#7c3aed;
            --violet-lt:#f5f3ff;
            --r:16px;
            --r-sm:10px;
            --shadow:0 1px 3px rgba(15,29,53,.06),0 8px 24px rgba(15,29,53,.05);
        }

        *{box-sizing:border-box;margin:0;padding:0}
        body{
    font-family:'Plus Jakarta Sans',sans-serif;
    background:var(--bg);
    color:var(--text);
    min-height:100vh;
    -webkit-font-smoothing:antialiased;
}

        .layout{display:flex;min-height:100vh}

        .sidebar{
    width:var(--sidebar-w);
    background:var(--sidebar-bg);
    position:fixed;
    top:0;
    bottom:0;
    left:0;
    display:flex;
    flex-direction:column;
    z-index:100;
    border-right:1px solid rgba(255,255,255,.04);
}

        .sidebar-head{
            padding:22px 20px 18px;
            border-bottom:1px solid rgba(255,255,255,.06);
        }

        .brand{
            display:flex;
            align-items:center;
            gap:11px;
            text-decoration:none;
        }

        .brand-ico{
            width:36px;
            height:36px;
            border-radius:10px;
            background:linear-gradient(135deg,#2563eb,#1e40af);
            display:flex;
            align-items:center;
            justify-content:center;
            box-shadow:0 0 18px rgba(37,99,235,.35);
        }

        .brand-name{
            font-size:.92rem;
            font-weight:800;
            color:#f8fafc;
            line-height:1.1;
        }

        .brand-name small{
            display:block;
            font-size:.67rem;
            color:#475569;
            margin-top:2px;
            text-transform:uppercase;
            letter-spacing:.04em;
        }

        .sidebar-nav{
    flex:1;
    padding:18px 12px;
    overflow-y:auto;
}

        .nav-section-label{
            font-size:.63rem;
            font-weight:700;
            color:#334155;
            text-transform:uppercase;
            letter-spacing:.1em;
            padding:0 8px;
            margin-bottom:8px;
        }

        .nav-link{
            display:flex;
            align-items:center;
            gap:10px;
            padding:9px 10px;
            border-radius:var(--r-sm);
            color:#94a3b8;
            text-decoration:none;
            font-size:.84rem;
            font-weight:600;
            margin-bottom:2px;
            transition:.15s;
        }

        .nav-link:hover{
            background:rgba(255,255,255,.06);
            color:#cbd5e1;
        }

        .nav-link.active{
            background:rgba(37,99,235,.2);
            color:#93c5fd;
            border:1px solid rgba(37,99,235,.25);
        }

        .sidebar-foot{
            padding:14px 12px 16px;
            border-top:1px solid rgba(255,255,255,.05);
        }

        .user-block{
            display:flex;
            align-items:center;
            gap:10px;
            padding:10px;
            background:rgba(255,255,255,.04);
            border:1px solid rgba(255,255,255,.06);
            border-radius:var(--r-sm);
            text-decoration:none;
            margin-bottom:8px;
        }
.user-block:hover{
    background:rgba(255,255,255,.07);
}
        .user-av{
            width:32px;
            height:32px;
            border-radius:50%;
            background:linear-gradient(135deg,rgba(37,99,235,.4),rgba(124,58,237,.3));
            display:flex;
            align-items:center;
            justify-content:center;
            color:#93c5fd;
            font-family:'JetBrains Mono',monospace;
            font-size:.62rem;
            font-weight:700;
        }

        .user-name{font-size:.82rem;font-weight:700;color:#f1f5f9}
        .user-role{font-size:.65rem;color:#475569;text-transform:uppercase;letter-spacing:.06em}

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
.live-dot{
    display:inline-block;
    width:7px;
    height:7px;
    border-radius:50%;
    background:#22c55e;
    box-shadow:0 0 0 2px rgba(34,197,94,.25);
    animation:pulse 2s infinite;
    vertical-align:middle;
    margin-right:6px;
}

@keyframes pulse{
    0%,100%{box-shadow:0 0 0 2px rgba(34,197,94,.25)}
    50%{box-shadow:0 0 0 5px rgba(34,197,94,.1)}
}

        .content{
            margin-left:var(--sidebar-w);
            width:calc(100% - var(--sidebar-w));
            min-height:100vh;
        }

        .topbar{
            position:sticky;
            top:0;
            z-index:50;
            height:58px;
            padding:0 28px;
            display:flex;
            align-items:center;
            gap:14px;
            background:rgba(240,244,249,.9);
            backdrop-filter:blur(16px);
            border-bottom:1px solid var(--border);
        }

        .topbar-title{
            font-size:.92rem;
            font-weight:800;
        }

        .topbar-spacer{flex:1}

        .topbar-time{
            font-family:'JetBrains Mono',monospace;
            font-size:.72rem;
            color:var(--faint);
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:8px;
            padding:5px 11px;
        }

        .page-body{
            padding:28px 28px 72px;
        }

        .page-header{
            display:flex;
            justify-content:space-between;
            align-items:flex-start;
            gap:20px;
            margin-bottom:24px;
        }

        .page-eyebrow{
            font-family:'JetBrains Mono',monospace;
            font-size:.65rem;
            font-weight:600;
            color:var(--accent);
            letter-spacing:.1em;
            text-transform:uppercase;
            margin-bottom:5px;
        }

        .page-h1{
            font-size:1.7rem;
            font-weight:800;
            letter-spacing:-.03em;
        }

        .page-sub{
            margin-top:5px;
            color:var(--muted);
            font-size:.83rem;
            font-weight:500;
        }

        .back-btn{
            padding:9px 14px;
            border-radius:10px;
            background:var(--surface);
            border:1px solid var(--border);
            color:var(--muted);
            text-decoration:none;
            font-size:.82rem;
            font-weight:700;
            box-shadow:var(--shadow);
        }

        .kpi-grid{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:14px;
            margin-bottom:22px;
        }

        .kpi{
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:var(--r);
            padding:18px;
            box-shadow:var(--shadow);
            position:relative;
            overflow:hidden;
        }

        .kpi::before{
            content:"";
            position:absolute;
            top:0;
            left:0;
            right:0;
            height:3px;
        }

        .kpi.blue::before{background:#2563eb}
        .kpi.green::before{background:#16a34a}
        .kpi.red::before{background:#dc2626}
        .kpi.amber::before{background:#d97706}

        .kpi-label{
            font-size:.7rem;
            color:var(--muted);
            font-weight:800;
            text-transform:uppercase;
            letter-spacing:.07em;
            margin-bottom:8px;
        }

        .kpi-value{
            font-size:1.9rem;
            font-weight:800;
            line-height:1;
        }

        .kpi-sub{
            margin-top:6px;
            color:var(--faint);
            font-size:.74rem;
            font-family:'JetBrains Mono',monospace;
        }

        .toolbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:14px;
            margin-bottom:14px;
            flex-wrap:wrap;
        }

        .search-box{
            position:relative;
            width:360px;
            max-width:100%;
        }

        .search-box svg{
            position:absolute;
            top:50%;
            left:12px;
            transform:translateY(-50%);
            color:var(--faint);
        }

        .search-box input{
            width:100%;
            padding:10px 12px 10px 38px;
            border-radius:12px;
            border:1px solid var(--border);
            background:var(--surface);
            color:var(--text);
            font-family:inherit;
            font-size:.84rem;
            outline:none;
            box-shadow:var(--shadow);
        }

        .filter-wrap{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        }

        .filter-btn{
            padding:8px 13px;
            border-radius:10px;
            border:1px solid var(--border);
            background:var(--surface);
            color:var(--muted);
            font-family:inherit;
            font-size:.78rem;
            font-weight:700;
            cursor:pointer;
        }

        .filter-btn.active{
            background:var(--accent);
            color:white;
            border-color:var(--accent);
        }

        .table-card{
    background:var(--surface);
    border:1px solid var(--border);
    border-radius:var(--r);
    box-shadow:var(--shadow);
    overflow-x:auto;
}

        table{
    width:100%;
    border-collapse:collapse;
    table-layout:fixed;
}
th:last-child,
td:last-child{
    width:110px;
    text-align:center;
}

th:nth-child(1),
td:nth-child(1){
    width:240px;
}

th:nth-child(2),
td:nth-child(2){
    width:180px;
}

th:nth-child(5),
td:nth-child(5){
    width:130px;
}

.title-main{
    overflow:hidden;
    text-overflow:ellipsis;
    white-space:nowrap;
    max-width:220px;
}

        thead{
            background:#f8fafc;
            border-bottom:1px solid var(--border);
        }

        th{
            padding:13px 16px;
            text-align:left;
            font-size:.68rem;
            color:var(--muted);
            text-transform:uppercase;
            letter-spacing:.07em;
            font-weight:800;
            white-space:nowrap;
        }

        td{
            padding:14px 16px;
            border-bottom:1px solid #eef2f7;
            font-size:.84rem;
            vertical-align:middle;
        }

        tbody tr:hover{
            background:#f8fafc;
        }

        .title-main{
            font-weight:800;
            color:var(--text);
            max-width:240px;
            overflow:hidden;
            text-overflow:ellipsis;
            white-space:nowrap;
        }

        .title-sub{
            margin-top:3px;
            font-size:.7rem;
            color:var(--faint);
            font-family:'JetBrains Mono',monospace;
        }

        .user-cell{
            display:flex;
            align-items:center;
            gap:9px;
        }

        .mini-avatar{
            width:30px;
            height:30px;
            border-radius:50%;
            background:var(--accent-lt);
            color:var(--accent);
            border:1px solid #dbeafe;
            display:flex;
            align-items:center;
            justify-content:center;
            font-family:'JetBrains Mono',monospace;
            font-size:.68rem;
            font-weight:800;
        }

        .type-badge{
            display:inline-flex;
            padding:4px 9px;
            border-radius:8px;
            background:#eff6ff;
            color:#1d4ed8;
            font-size:.68rem;
            font-weight:800;
            font-family:'JetBrains Mono',monospace;
        }

        .badge{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:4px 10px;
            border-radius:999px;
            font-size:.72rem;
            font-weight:800;
            white-space:nowrap;
        }

        .dot{
            width:6px;
            height:6px;
            border-radius:50%;
        }

        .sev-critique{background:var(--red-lt);color:#991b1b}
        .sev-eleve{background:var(--amber-lt);color:#92400e}
        .sev-moyen{background:#fff7ed;color:#c2410c}
        .sev-faible{background:var(--green-lt);color:#166534}
        .sev-none{background:#f1f5f9;color:#64748b}

        .score-wrap{
            display:flex;
            align-items:center;
            gap:9px;
        }

        .score-track{
            width:70px;
            height:7px;
            background:#e5eaf2;
            border-radius:999px;
            overflow:hidden;
        }

        .score-fill{
            height:100%;
            border-radius:999px;
        }

        .score-num{
            font-family:'JetBrains Mono',monospace;
            font-weight:800;
            font-size:.78rem;
        }

        .compliance{
            font-size:.75rem;
            font-weight:800;
            color:var(--muted);
        }

        .alert-count{
            display:inline-flex;
            min-width:24px;
            height:24px;
            align-items:center;
            justify-content:center;
            border-radius:999px;
            font-family:'JetBrains Mono',monospace;
            font-size:.72rem;
            font-weight:800;
        }

        .alert-count.has{
            background:var(--red-lt);
            color:#991b1b;
        }

        .alert-count.none{
            background:#f1f5f9;
            color:#94a3b8;
        }

        .detail-btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:7px 11px;
            border-radius:9px;
            background:#eff6ff;
            color:#1d4ed8;
            text-decoration:none;
            font-size:.75rem;
            font-weight:800;
            border:1px solid #dbeafe;
        }

        .detail-btn:hover{
            background:#dbeafe;
        }

        .empty{
            padding:50px 20px;
            text-align:center;
            color:var(--faint);
            font-weight:600;
        }

        #noResults{
            display:none;
            padding:34px;
            text-align:center;
            color:var(--faint);
            font-weight:700;
        }

        @media(max-width:950px){
            .sidebar{display:none}
            .content{margin-left:0;width:100%}
            .kpi-grid{grid-template-columns:repeat(2,1fr)}
            .page-header{flex-direction:column}
            th:nth-child(6),td:nth-child(6),
            th:nth-child(8),td:nth-child(8){display:none}
        }

        @media(max-width:650px){
            .kpi-grid{grid-template-columns:1fr}
            .page-body{padding:22px 16px 60px}
            table{min-width:900px}
            .table-card{overflow-x:auto}
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="sidebar-head">
            <a href="{{ route('admin.dashboard') }}" class="brand">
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

    <main class="content">
        <header class="topbar">
    <div class="topbar-title">Gestion des analyses</div>
    <div class="topbar-spacer"></div>
    <div class="topbar-time">
        <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
    </div>
</header>

        <section class="page-body">

            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Supervision IA</div>
                    <h1 class="page-h1">Toutes les analyses</h1>
                    <p class="page-sub">Vue complète des analyses soumises, scores de risque, conformité et alertes.</p>
                </div>

            </div>

            <div class="kpi-grid">
                <div class="kpi blue">
                    <div class="kpi-label">Total analyses</div>
                    <div class="kpi-value">{{ $totalAnalyses }}</div>
                    <div class="kpi-sub">toutes périodes</div>
                </div>

                <div class="kpi green">
                    <div class="kpi-label">Analyses traitées</div>
                    <div class="kpi-value">{{ $totalTraitees }}</div>
                    <div class="kpi-sub">{{ $totalAnalyses > 0 ? round($totalTraitees / $totalAnalyses * 100) : 0 }}% du total</div>
                </div>

                <div class="kpi red">
                    <div class="kpi-label">Alertes générées</div>
                    <div class="kpi-value">{{ $totalAlertes }}</div>
                    <div class="kpi-sub">alertes détectées</div>
                </div>

                <div class="kpi amber">
                    <div class="kpi-label">Score moyen</div>
                    <div class="kpi-value">{{ $scoreMoyen ? round($scoreMoyen) : '—' }}</div>
                    <div class="kpi-sub">risque global / 100</div>
                </div>
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" id="searchInput" placeholder="Rechercher par titre ou utilisateur...">
                </div>

                <div class="filter-wrap">
                    <button class="filter-btn active" onclick="filterSeverity('tous', this)">Toutes</button>
                    <button class="filter-btn" onclick="filterSeverity('critique', this)">Critique</button>
                    <button class="filter-btn" onclick="filterSeverity('eleve', this)">Élevé</button>
                    <button class="filter-btn" onclick="filterSeverity('moyen', this)">Moyen</button>
                    <button class="filter-btn" onclick="filterSeverity('faible', this)">Faible</button>
                </div>
            </div>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Analyse</th>
                            <th>Utilisateur</th>
                            <th>Type</th>
                            <th>Sévérité</th>
                            <th>Score</th>
                            <th>Conformité</th>
                            <th>Alertes</th>
                            <th>Date</th>
                            <th>Détail</th>
                        </tr>
                    </thead>

                    <tbody id="analysesBody">
                        @forelse($analyses as $analysis)
                            @php
                                $severityOriginal = strtolower(trim($analysis->result->severity ?? ''));

                                $sev = match($severityOriginal) {
                                    'critique', 'critical' => 'critique',
                                    'élevé', 'élevée', 'eleve', 'elevee', 'high' => 'eleve',
                                    'moyen', 'moyenne', 'medium' => 'moyen',
                                    'faible', 'low' => 'faible',
                                    default => 'none',
                                };

                                $score = $analysis->result->risk_score ?? null;

                                $scoreColor = '#16a34a';
                                if($score !== null && $score >= 70) {
                                    $scoreColor = '#dc2626';
                                } elseif($score !== null && $score >= 40) {
                                    $scoreColor = '#d97706';
                                }

                                $alertCount = $analysis->result ? $analysis->result->alerts->count() : 0;
                                $compliance = $analysis->result->compliance_status ?? '—';

                                $severityLabel = match($sev) {
                                    'critique' => 'Critique',
                                    'eleve' => 'Élevé',
                                    'moyen' => 'Moyen',
                                    'faible' => 'Faible',
                                    default => 'Non traité',
                                };

                                $dotColor = match($sev) {
                                    'critique' => '#dc2626',
                                    'eleve' => '#d97706',
                                    'moyen' => '#f97316',
                                    'faible' => '#16a34a',
                                    default => '#94a3b8',
                                };
                            @endphp

                            <tr
                                data-sev="{{ $sev }}"
                                data-title="{{ strtolower($analysis->title) }}"
                                data-user="{{ strtolower($analysis->user->name ?? '') }}"
                            >
                                <td>
                                    <div class="title-main" title="{{ $analysis->title }}">
                                        {{ $analysis->title }}
                                    </div>
                                    <div class="title-sub">
                                        {{ $analysis->result ? 'Traitée' : 'En attente' }}
                                    </div>
                                </td>

                                <td>
                                    <div class="user-cell">
                                        <div class="mini-avatar">
                                            {{ strtoupper(substr($analysis->user->name ?? 'S', 0, 2)) }}
                                        </div>
                                        <span>{{ $analysis->user->name ?? 'Utilisateur supprimé' }}</span>
                                    </div>
                                </td>

                                <td>
                                    <span class="type-badge">
                                        {{ $analysis->data_type ?? '—' }}
                                    </span>
                                </td>

                                <td>
                                    <span class="badge sev-{{ $sev }}">
                                        <span class="dot" style="background:{{ $dotColor }}"></span>
                                        {{ $severityLabel }}
                                    </span>
                                </td>

                                <td>
                                    @if($score !== null)
                                        <div class="score-wrap">
                                            <div class="score-track">
                                                <div class="score-fill" style="width:{{ $score }}%;background:{{ $scoreColor }}"></div>
                                            </div>
                                            <span class="score-num" style="color:{{ $scoreColor }}">{{ $score }}</span>
                                        </div>
                                    @else
                                        <span style="color:var(--faint)">—</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="compliance">{{ $compliance }}</span>
                                </td>

                                <td>
                                    <span class="alert-count {{ $alertCount > 0 ? 'has' : 'none' }}">
                                        {{ $alertCount }}
                                    </span>
                                </td>

                                <td>
                                    <span style="font-family:'JetBrains Mono',monospace;font-size:.74rem;color:var(--muted)">
                                        {{ $analysis->created_at ? $analysis->created_at->format('d/m/Y H:i') : '—' }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('admin.analyses.show', $analysis->id) }}" class="detail-btn">
                                        Voir
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="empty">Aucune analyse disponible pour le moment.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div id="noResults">
                    Aucun résultat ne correspond à votre recherche.
                </div>
            </div>

        </section>
    </main>
</div>

<script>
    let currentSeverity = 'tous';

    function filterSeverity(severity, button) {
        currentSeverity = severity;

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.classList.remove('active');
        });

        button.classList.add('active');

        applyFilters();
    }

    document.getElementById('searchInput').addEventListener('input', applyFilters);

    function applyFilters() {
        const search = document.getElementById('searchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('#analysesBody tr[data-sev]');
        let visibleCount = 0;

        rows.forEach(row => {
            const sev = row.dataset.sev;
            const title = row.dataset.title || '';
            const user = row.dataset.user || '';

            const matchSeverity = currentSeverity === 'tous' || sev === currentSeverity;
            const matchSearch = title.includes(search) || user.includes(search);

            if (matchSeverity && matchSearch) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('noResults').style.display = visibleCount === 0 && rows.length > 0 ? 'block' : 'none';
    }
</script>

</body>
</html>