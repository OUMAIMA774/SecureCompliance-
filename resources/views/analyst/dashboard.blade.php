<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Analyste — SecureCompliance </title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root{
            --sidebar-w:256px;
            --bg:#f0f4f9;
            --surface:#ffffff;
            --border:#e2e8f2;
            --border2:#eef1f7;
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
            --shadow-sm:0 1px 2px rgba(15,29,53,.06);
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
            font-weight:500;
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

        .nav-pill{
            margin-left:auto;
            min-width:22px;
            height:20px;
            padding:0 7px;
            border-radius:999px;
            display:flex;
            align-items:center;
            justify-content:center;
            background:rgba(37,99,235,.25);
            color:#93c5fd;
            font-family:'JetBrains Mono',monospace;
            font-size:.62rem;
            font-weight:800;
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
            font-family:'JetBrains Mono',monospace;
            font-size:.62rem;
            font-weight:700;
            color:#93c5fd;
        }

        .user-name{
            font-size:.82rem;
            font-weight:700;
            color:#f1f5f9;
        }

        .user-role{
            font-size:.65rem;
            color:#475569;
            margin-top:1px;
            text-transform:uppercase;
            letter-spacing:.06em;
        }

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
        }

        .logout-btn:hover{
            background:rgba(220,38,38,.18);
            border-color:rgba(220,38,38,.35);
            color:#fecaca;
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
            background:rgba(240,244,249,.92);
            backdrop-filter:blur(16px);
            border-bottom:1px solid var(--border);
        }

        .topbar-title{
            font-size:.9rem;
            font-weight:800;
            color:var(--text);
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

        .page-body{
            padding:28px 28px 72px;
        }

        .page-header{
            display:flex;
            align-items:flex-start;
            justify-content:space-between;
            gap:20px;
            margin-bottom:24px;
        }

        .page-eyebrow{
            font-family:'JetBrains Mono',monospace;
            font-size:.65rem;
            font-weight:700;
            color:var(--accent);
            letter-spacing:.1em;
            text-transform:uppercase;
            margin-bottom:6px;
        }

        .page-h1{
            font-size:1.75rem;
            font-weight:800;
            color:var(--text);
            letter-spacing:-.03em;
            line-height:1.2;
        }

        .page-sub{
            margin-top:6px;
            color:var(--muted);
            font-size:.84rem;
            font-weight:500;
        }

        .header-card{
            display:flex;
            align-items:center;
            gap:12px;
            padding:12px 14px;
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:var(--r);
            box-shadow:var(--shadow-sm);
        }

        .header-avatar{
            width:42px;
            height:42px;
            border-radius:14px;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-family:'JetBrains Mono',monospace;
            font-size:.78rem;
            font-weight:800;
        }

        .header-name{
            font-size:.86rem;
            font-weight:800;
        }

        .header-role{
            font-size:.7rem;
            color:var(--muted);
            margin-top:2px;
        }

        .notice{
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:14px;
            padding:14px 16px;
            border-radius:var(--r);
            border:1px solid rgba(217,119,6,.22);
            background:var(--amber-lt);
            margin-bottom:18px;
            box-shadow:var(--shadow-sm);
        }

        .notice.green{
            border-color:rgba(22,163,74,.22);
            background:var(--green-lt);
        }

        .notice-title{
            font-size:.84rem;
            font-weight:800;
            color:var(--text);
        }

        .notice-sub{
            margin-top:3px;
            font-size:.75rem;
            color:var(--muted);
        }

        .notice-btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            padding:8px 13px;
            border-radius:var(--r-sm);
            background:var(--amber);
            color:white;
            text-decoration:none;
            font-size:.76rem;
            font-weight:800;
            white-space:nowrap;
        }

        .notice.green .notice-btn{
            background:var(--green);
        }

        .kpi-grid{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:14px;
            margin-bottom:18px;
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

        .kpi.blue::before{background:var(--accent)}
        .kpi.green::before{background:var(--green)}
        .kpi.amber::before{background:var(--amber)}
        .kpi.red::before{background:var(--red)}

        .kpi-top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
        }

        .kpi-label{
            font-size:.7rem;
            color:var(--muted);
            font-weight:800;
            text-transform:uppercase;
            letter-spacing:.07em;
        }

        .kpi-ico{
            width:34px;
            height:34px;
            border-radius:10px;
            display:flex;
            align-items:center;
            justify-content:center;
        }

        .kpi.blue .kpi-ico{background:var(--accent-lt)}
        .kpi.green .kpi-ico{background:var(--green-lt)}
        .kpi.amber .kpi-ico{background:var(--amber-lt)}
        .kpi.red .kpi-ico{background:var(--red-lt)}

        .kpi-value{
            margin-top:14px;
            font-size:2rem;
            font-weight:800;
            letter-spacing:-.04em;
            line-height:1;
        }

        .kpi-sub{
            margin-top:6px;
            color:var(--faint);
            font-size:.74rem;
        }

        .charts-grid{
            display:grid;
            grid-template-columns:1.15fr .85fr;
            gap:18px;
            margin-bottom:18px;
        }

        .chart-card,
        .table-card{
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:var(--r);
            box-shadow:var(--shadow);
            overflow:hidden;
        }

        .card-hd{
            padding:15px 18px;
            border-bottom:1px solid var(--border2);
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:14px;
            background:#fbfdff;
        }

        .card-title{
            font-size:.9rem;
            font-weight:800;
            color:var(--text);
        }

        .card-sub{
            margin-top:2px;
            font-size:.72rem;
            color:var(--muted);
        }

        .chart-body{
            padding:18px;
            height:300px;
        }

        .chart-body.small{
            height:260px;
        }

        .mini-charts{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:18px;
            margin-bottom:18px;
        }

        .lists-grid{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:18px;
        }

        .list-body{
            padding:6px 0;
        }

        .list-row{
            display:flex;
            align-items:center;
            gap:12px;
            padding:13px 18px;
            border-bottom:1px solid var(--border2);
        }

        .list-row:last-child{
            border-bottom:none;
        }

        .row-dot{
            width:8px;
            height:8px;
            border-radius:50%;
            flex-shrink:0;
        }

        .row-main{
            flex:1;
            min-width:0;
        }

        .row-title{
            font-size:.84rem;
            font-weight:800;
            color:var(--text);
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }

        .row-sub{
            margin-top:3px;
            font-size:.72rem;
            color:var(--muted);
            white-space:nowrap;
            overflow:hidden;
            text-overflow:ellipsis;
        }

        .row-chip{
            padding:4px 9px;
            border-radius:999px;
            font-size:.66rem;
            font-weight:800;
            white-space:nowrap;
        }

        .chip-soft-blue{background:var(--accent-lt);color:#1e40af}
        .chip-soft-green{background:var(--green-lt);color:#166534}
        .chip-soft-amber{background:var(--amber-lt);color:#92400e}
        .chip-soft-red{background:var(--red-lt);color:#991b1b}

        .empty{
            padding:30px 18px;
            text-align:center;
            color:var(--faint);
            font-size:.84rem;
            font-weight:600;
        }

        @media(max-width:1100px){
            .kpi-grid{grid-template-columns:repeat(2,1fr)}
            .charts-grid{grid-template-columns:1fr}
            .mini-charts{grid-template-columns:1fr}
            .lists-grid{grid-template-columns:1fr}
        }

        @media(max-width:700px){
            .sidebar{display:none}
            .content{margin-left:0;width:100%}
            .page-body{padding:22px 16px 60px}
            .page-header{flex-direction:column}
            .kpi-grid{grid-template-columns:1fr}
            .notice{flex-direction:column;align-items:flex-start}
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="sidebar-head">
            <a href="{{ route('dashboard') }}" class="brand">
                <div class="brand-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#fff" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <div class="brand-name">
                    SecureCompliance
                    <small>Analyst Console</small>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
            <p class="nav-section-label">Navigation</p>

            <a href="{{ route('dashboard') }}" class="nav-link active">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Tableau de bord
            </a>

            <a href="{{ route('analyst.tasks.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Mes tâches
                @if($assignedTasksCount > 0)
                    <span class="nav-pill">{{ $assignedTasksCount }}</span>
                @endif
            </a>

            <a href="{{ route('analyses.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Analyses
            </a>

            <a href="{{ route('analyst.alerts.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                Alertes
                @if($activeAlerts > 0)
                    <span class="nav-pill">{{ $activeAlerts }}</span>
                @endif
            </a>

           
        </nav>

        <div class="sidebar-foot">
            <a href="{{ route('analyst.profile') }}" class="user-block">
                <div class="user-av">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <div>
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Analyste</div>
                </div>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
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
            <div class="topbar-title">Tableau de bord analyste</div>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </header>

        <section class="page-body">

            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Espace analyste</div>
                    <h1 class="page-h1">Bonjour, {{ Auth::user()->name }}</h1>
                    <p class="page-sub">Suivi des tâches, analyses, alertes et progression de votre activité.</p>
                </div>
            </div>

            @if($assignedTasksCount > 0)
                <div class="notice">
                    <div>
                        <div class="notice-title">{{ $assignedTasksCount }} tâche(s) de révision à traiter</div>
                        <div class="notice-sub">Une correction a été demandée par l’auditeur.</div>
                    </div>
                    <a href="{{ route('analyst.tasks.index') }}" class="notice-btn">Voir les tâches</a>
                </div>
            @endif

            @if($returnedTasksCount > 0)
                <div class="notice">
                    <div>
                        <div class="notice-title">{{ $returnedTasksCount }} tâche(s) renvoyée(s) par l’auditeur</div>
                        <div class="notice-sub">Une correction supplémentaire est demandée.</div>
                    </div>
                    <a href="{{ route('analyst.tasks.returned') }}" class="notice-btn">Corriger</a>
                </div>
            @endif

           @if($closedTasksCount > 0 && $latestClosedTask)
    <div class="notice green">
        <div>
            <div class="notice-title">{{ $closedTasksCount }} tâche(s) clôturée(s)</div>
            <div class="notice-sub">L’auditeur a validé le traitement de certaines tâches.</div>
        </div>

        <form method="POST" action="{{ route('analyst.tasks.acknowledgeClosed', $latestClosedTask->id) }}">
            @csrf
            @method('PATCH')

            <button type="submit"
                    style="border:0;background:transparent;font-size:1.35rem;cursor:pointer;line-height:1;"
                    title="J’ai compris">
                ✅
            </button>
        </form>
    </div>
@endif

            <div class="kpi-grid">
                <div class="kpi blue">
                    <div class="kpi-top">
                        <div class="kpi-label">À traiter</div>
                        <div class="kpi-ico">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                        </div>
                    </div>
                    <div class="kpi-value">{{ $tasksToDoCount }}</div>
                    <div class="kpi-sub">Tâches ouvertes assignées</div>
                </div>

                <div class="kpi amber">
                    <div class="kpi-top">
                        <div class="kpi-label">En cours</div>
                        <div class="kpi-ico">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="6" x2="12" y2="12"/></svg>
                        </div>
                    </div>
                    <div class="kpi-value">{{ $tasksInProgressCount }}</div>
                    <div class="kpi-sub">Traitement en cours</div>
                </div>

                <div class="kpi green">
                    <div class="kpi-top">
                        <div class="kpi-label">Analyses</div>
                        <div class="kpi-ico">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                        </div>
                    </div>
                    <div class="kpi-value">{{ $totalAnalyses }}</div>
                    <div class="kpi-sub">Analyses soumises</div>
                </div>

                <div class="kpi red">
                    <div class="kpi-top">
                        <div class="kpi-label">Alertes</div>
                        <div class="kpi-ico">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/></svg>
                        </div>
                    </div>
                    <div class="kpi-value">{{ $activeAlerts }}</div>
                    <div class="kpi-sub">Alertes non résolues</div>
                </div>
            </div>

            <div class="charts-grid">
                <div class="chart-card">
                    <div class="card-hd">
                        <div>
                            <div class="card-title">Évolution des tâches traitées</div>
                            <div class="card-sub">Réponses soumises par jour sur les 7 derniers jours</div>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="evolutionChart"></canvas>
                    </div>
                </div>

                <div class="chart-card">
                    <div class="card-hd">
                        <div>
                            <div class="card-title">Répartition par statut</div>
                            <div class="card-sub">À traiter, en cours, en révision et clôturées</div>
                        </div>
                    </div>
                    <div class="chart-body">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="mini-charts">
                <div class="chart-card">
                    <div class="card-hd">
                        <div>
                            <div class="card-title">Priorité des tâches</div>
                            <div class="card-sub">Haute, moyenne, basse</div>
                        </div>
                    </div>
                    <div class="chart-body small">
                        <canvas id="priorityChart"></canvas>
                    </div>
                </div>

                <div class="chart-card">
                    <div class="card-hd">
                        <div>
                            <div class="card-title">Analyses par type</div>
                            <div class="card-sub">Typologie des données analysées</div>
                        </div>
                    </div>
                    <div class="chart-body small">
                        <canvas id="typeChart"></canvas>
                    </div>
                </div>

                <div class="chart-card">
                    <div class="card-hd">
                        <div>
                            <div class="card-title">Alertes par sévérité</div>
                            <div class="card-sub">Critique, élevé, moyen, faible</div>
                        </div>
                    </div>
                    <div class="chart-body small">
                        <canvas id="severityChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="lists-grid">
                <div class="table-card">
                    <div class="card-hd">
                        <div>
                            <div class="card-title">Tâches récentes</div>
                            <div class="card-sub">Dernières tâches assignées à votre compte</div>
                        </div>
                    </div>

                    <div class="list-body">
                        @forelse($recentTasks as $task)
                            <div class="list-row">
                                <span class="row-dot" style="background:#2563eb"></span>
                                <div class="row-main">
                                    <div class="row-title">{{ $task->title }}</div>
                                    <div class="row-sub">{{ $task->analysis->title ?? 'Analyse supprimée' }}</div>
                                </div>
                                <span class="row-chip chip-soft-blue">{{ $task->status }}</span>
                            </div>
                        @empty
                            <div class="empty">Aucune tâche récente.</div>
                        @endforelse
                    </div>
                </div>

                <div class="table-card">
                    <div class="card-hd">
                        <div>
                            <div class="card-title">Analyses récentes</div>
                            <div class="card-sub">Dernières analyses soumises</div>
                        </div>
                    </div>

                    <div class="list-body">
                        @forelse($recentAnalyses as $analysis)
                            @php
                                $score = optional($analysis->result)->risk_score;
                                $chipClass = $score >= 70 ? 'chip-soft-red' : ($score >= 40 ? 'chip-soft-amber' : 'chip-soft-green');
                            @endphp

                            <div class="list-row">
                                <span class="row-dot" style="background:#16a34a"></span>
                                <div class="row-main">
                                    <div class="row-title">{{ $analysis->title }}</div>
                                    <div class="row-sub">{{ $analysis->data_type }} · {{ $analysis->created_at->format('d/m/Y H:i') }}</div>
                                </div>
                                <span class="row-chip {{ $chipClass }}">
                                    {{ $score !== null ? $score . '/100' : '—' }}
                                </span>
                            </div>
                        @empty
                            <div class="empty">Aucune analyse récente.</div>
                        @endforelse
                    </div>
                </div>
            </div>

        </section>
    </main>
</div>

<script>
    const chartColors = {
        blue: '#2563eb',
        green: '#16a34a',
        amber: '#d97706',
        red: '#dc2626',
        violet: '#7c3aed',
        slate: '#64748b',
        blueLight: 'rgba(37, 99, 235, .12)',
        greenLight: 'rgba(22, 163, 74, .12)',
        amberLight: 'rgba(217, 119, 6, .12)',
        redLight: 'rgba(220, 38, 38, .12)',
    };

    const chartFont = {
        family: 'Plus Jakarta Sans',
        size: 11,
        weight: 600
    };

    const commonOptions = {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                labels: {
                    usePointStyle: true,
                    pointStyle: 'circle',
                    font: chartFont,
                    color: '#64748b'
                }
            }
        }
    };

    new Chart(document.getElementById('evolutionChart'), {
        type: 'line',
        data: {
            labels: @json($charts['evolution']['labels']),
            datasets: [{
                label: 'Tâches traitées',
                data: @json($charts['evolution']['data']),
                borderColor: chartColors.blue,
                backgroundColor: chartColors.blueLight,
                fill: true,
                tension: .38,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            ...commonOptions,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, color: '#94a3b8', font: chartFont },
                    grid: { color: '#eef1f7' }
                },
                x: {
                    ticks: { color: '#94a3b8', font: chartFont },
                    grid: { display: false }
                }
            }
        }
    });

    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: @json($charts['status']['labels']),
            datasets: [{
                data: @json($charts['status']['data']),
                backgroundColor: [chartColors.blue, chartColors.amber, chartColors.violet, chartColors.green],
                borderWidth: 4,
                borderColor: '#ffffff'
            }]
        },
        options: {
            ...commonOptions,
            cutout: '68%'
        }
    });

    new Chart(document.getElementById('priorityChart'), {
        type: 'bar',
        data: {
            labels: @json($charts['priority']['labels']),
            datasets: [{
                label: 'Tâches',
                data: @json($charts['priority']['data']),
                backgroundColor: [chartColors.red, chartColors.amber, chartColors.green],
                borderRadius: 8
            }]
        },
        options: {
            ...commonOptions,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0, color: '#94a3b8', font: chartFont }, grid: { color: '#eef1f7' } },
                x: { ticks: { color: '#94a3b8', font: chartFont }, grid: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('typeChart'), {
        type: 'bar',
        data: {
            labels: @json($charts['analysisTypes']['labels']),
            datasets: [{
                label: 'Analyses',
                data: @json($charts['analysisTypes']['data']),
                backgroundColor: [chartColors.blue, chartColors.red, chartColors.violet, chartColors.green],
                borderRadius: 8
            }]
        },
        options: {
            ...commonOptions,
            indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, ticks: { precision: 0, color: '#94a3b8', font: chartFont }, grid: { color: '#eef1f7' } },
                y: { ticks: { color: '#94a3b8', font: chartFont }, grid: { display: false } }
            }
        }
    });

    new Chart(document.getElementById('severityChart'), {
        type: 'doughnut',
        data: {
            labels: @json($charts['severity']['labels']),
            datasets: [{
                data: @json($charts['severity']['data']),
                backgroundColor: [chartColors.red, chartColors.amber, chartColors.blue, chartColors.green],
                borderWidth: 4,
                borderColor: '#ffffff'
            }]
        },
        options: {
            ...commonOptions,
            cutout: '65%'
        }
    });
</script>
</body>
</html>