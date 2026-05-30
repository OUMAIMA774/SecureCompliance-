<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alertes — SecureCompliance </title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @php
        $totalAlerts    = $criticalAnalyses->sum(fn($a) => $a->result ? $a->result->alerts->count() : 0);
        $activeAlerts   = $criticalAnalyses->sum(fn($a) => $a->result ? $a->result->alerts->where('is_resolved', false)->count() : 0);
        $resolvedAlerts = $criticalAnalyses->sum(fn($a) => $a->result ? $a->result->alerts->where('is_resolved', true)->count() : 0);
        $critiquesCount = $criticalAnalyses->filter(fn($a) => strtolower($a->result->severity ?? '') === 'critique')->count();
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
            --shadow: 0 1px 3px rgba(15,29,53,.06), 0 8px 24px rgba(15,29,53,.05);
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
        }
        .sidebar-head {
            padding: 22px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .brand { display: flex; align-items: center; gap: 11px; text-decoration: none; }
        .brand-ico {
            width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 0 18px rgba(37,99,235,.35);
        }
        .brand-name { font-size: .92rem; font-weight: 800; color: #f8fafc; line-height: 1.1; }
        .brand-name small {
            display: block; font-size: .67rem; color: #475569;
            margin-top: 2px; text-transform: uppercase; letter-spacing: .04em;
        }
        .sidebar-nav { flex: 1; padding: 18px 12px; overflow-y: auto; }
        .nav-section-label {
            font-size: .63rem; font-weight: 700; color: #334155;
            text-transform: uppercase; letter-spacing: .1em;
            padding: 0 8px; margin-bottom: 8px;
        }
        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: var(--r-sm);
            color: #94a3b8; text-decoration: none;
            font-size: .84rem; font-weight: 600; margin-bottom: 2px;
            transition: .15s;
        }
        .nav-link:hover { background: rgba(255,255,255,.06); color: #cbd5e1; }
        .nav-link.active {
            background: rgba(37,99,235,.2); color: #93c5fd;
            border: 1px solid rgba(37,99,235,.25);
        }
        .sidebar-foot {
            padding: 14px 12px 16px;
            border-top: 1px solid rgba(255,255,255,.05);
        }
        .user-block {
            display: flex; align-items: center; gap: 10px;
            padding: 10px;
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.06);
            border-radius: var(--r-sm);
            text-decoration: none; margin-bottom: 8px;
        }
        .user-av {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, rgba(37,99,235,.4), rgba(124,58,237,.3));
            display: flex; align-items: center; justify-content: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: .62rem; font-weight: 700; color: #93c5fd;
        }
        .user-name { font-size: .82rem; font-weight: 700; color: #f1f5f9; }
        .user-role { font-size: .65rem; color: #475569; text-transform: uppercase; letter-spacing: .06em; }
        .logout-btn {
            width: 100%; display: flex; align-items: center;
            justify-content: center; gap: 8px;
            padding: 10px 14px; border-radius: 10px;
            background: rgba(220,38,38,.1);
            border: 1px solid rgba(220,38,38,.18);
            color: #fca5a5; font-size: .8rem; font-weight: 700;
            cursor: pointer; font-family: inherit;
        }
        .logout-btn svg { width: 14px; height: 14px; }

        /* ── CONTENT ── */
        .content {
            margin-left: var(--sidebar-w);
            width: calc(100% - var(--sidebar-w));
            min-height: 100vh;
        }
        .topbar {
            position: sticky; top: 0; z-index: 50;
            height: 58px; padding: 0 28px;
            display: flex; align-items: center; gap: 14px;
            background: rgba(240,244,249,.92);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
        }
        .topbar-title { font-size: .9rem; font-weight: 800; }
        .topbar-spacer { flex: 1; }
        .topbar-time {
            font-family: 'JetBrains Mono', monospace;
            font-size: .72rem; color: var(--faint);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px; padding: 5px 11px;
        }
        .live-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #22c55e;
    box-shadow: 0 0 0 2px rgba(34,197,94,.25);
    margin-right: 6px;
    animation: pulse 2s infinite;
}
        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 2px rgba(239,68,68,.25); }
            50%       { box-shadow: 0 0 0 5px rgba(239,68,68,.1); }
        }

        .page-body { padding: 28px 28px 72px; }

        .page-header {
            display: flex; align-items: flex-start;
            justify-content: space-between;
            gap: 20px; margin-bottom: 24px;
        }
        .page-eyebrow {
            font-family: 'JetBrains Mono', monospace;
            font-size: .65rem; font-weight: 700; color: var(--red);
            letter-spacing: .1em; text-transform: uppercase; margin-bottom: 6px;
        }
        .page-h1 { font-size: 1.75rem; font-weight: 800; letter-spacing: -.03em; }
        .page-sub { margin-top: 6px; color: var(--muted); font-size: .84rem; font-weight: 500; }

        /* ── KPI GRID ── */
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px; margin-bottom: 20px;
        }
        .kpi {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--r); padding: 18px;
            box-shadow: var(--shadow); position: relative; overflow: hidden;
        }
        .kpi::before {
            content: ""; position: absolute;
            top: 0; left: 0; right: 0; height: 3px;
        }
        .kpi.blue::before  { background: var(--accent); }
        .kpi.green::before { background: var(--green); }
        .kpi.red::before   { background: var(--red); }
        .kpi.amber::before { background: var(--amber); }
        .kpi-label {
            font-size: .7rem; color: var(--muted); font-weight: 800;
            text-transform: uppercase; letter-spacing: .07em;
        }
        .kpi-value { margin-top: 12px; font-size: 2rem; font-weight: 800; line-height: 1; }
        .kpi-sub { margin-top: 6px; color: var(--faint); font-size: .74rem; }

        /* ── TOOLBAR ── */
        .toolbar {
            display: flex; align-items: center;
            justify-content: space-between;
            gap: 14px; margin-bottom: 14px; flex-wrap: wrap;
        }
        .search-box { position: relative; width: 360px; max-width: 100%; }
        .search-box svg {
            position: absolute; top: 50%; left: 12px;
            transform: translateY(-50%); color: var(--faint);
        }
        .search-box input {
            width: 100%; padding: 10px 12px 10px 38px;
            border-radius: 12px; border: 1px solid var(--border);
            background: var(--surface); font-family: inherit;
            font-size: .84rem; outline: none; box-shadow: var(--shadow);
        }
        .filters { display: flex; gap: 8px; flex-wrap: wrap; }
        .filter-btn {
            padding: 8px 13px; border-radius: 10px;
            border: 1px solid var(--border); background: var(--surface);
            color: var(--muted); font-family: inherit;
            font-size: .78rem; font-weight: 800; cursor: pointer;
        }
        .filter-btn.active { background: var(--red); color: white; border-color: var(--red); }

        /* ── ALERT CARDS ── */
        .alerts-list { display: flex; flex-direction: column; gap: 14px; }

        .alert-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: box-shadow .2s;
        }
        .alert-card:hover { box-shadow: 0 4px 20px rgba(15,29,53,.1); }

        .alert-card-header {
            display: flex; align-items: center;
            justify-content: space-between;
            padding: 16px 20px; gap: 16px;
        }
        .alert-card-left { display: flex; align-items: center; gap: 14px; min-width: 0; }

        /* severity icon circle */
        .sev-icon {
            width: 40px; height: 40px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .sev-icon.critique { background: #fef2f2; }
        .sev-icon.eleve    { background: #fffbeb; }
        .sev-icon.moyen    { background: #eff6ff; }
        .sev-icon.faible   { background: #f0fdf4; }

        .alert-card-meta { min-width: 0; }
        .alert-card-title {
            font-size: .9rem; font-weight: 800;
            white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .alert-card-sub {
            margin-top: 3px; font-size: .73rem;
            color: var(--faint); font-family: 'JetBrains Mono', monospace;
        }

        .alert-card-right {
            display: flex; align-items: center;
            gap: 16px; flex-shrink: 0;
        }
        .score-block { text-align: right; }
        .score-label { font-size: .65rem; color: var(--faint); font-weight: 700; text-transform: uppercase; letter-spacing: .06em; }
        .score-val {
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.4rem; font-weight: 800; line-height: 1.1;
        }
        .score-val.high   { color: var(--red); }
        .score-val.medium { color: var(--amber); }
        .score-val.low    { color: var(--green); }

        .badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 4px 10px; border-radius: 999px;
            font-size: .72rem; font-weight: 800; white-space: nowrap;
        }
        .badge-dot { width: 6px; height: 6px; border-radius: 50%; }
        .badge-red    { background: var(--red-lt);   color: #991b1b; }
        .badge-amber  { background: var(--amber-lt); color: #92400e; }
        .badge-blue   { background: var(--accent-lt);color: #1e40af; }
        .badge-green  { background: var(--green-lt); color: #166534; }
        .badge-gray   { background: #f1f5f9;          color: #64748b; }

        .view-btn {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 8px 14px; border-radius: var(--r-sm);
            background: var(--accent); color: white;
            text-decoration: none; font-size: .78rem; font-weight: 800;
            border: 1px solid var(--accent);
            box-shadow: 0 4px 14px rgba(37,99,235,.2);
            transition: background .15s;
        }
        .view-btn:hover { background: #1d4ed8; }

        /* alerts sub-panel */
        .alert-items {
            border-top: 1px solid var(--border2);
            background: #fff9f9;
            padding: 12px 20px;
            display: flex; flex-direction: column; gap: 8px;
        }
        .alert-item {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 9px 13px;
            background: var(--surface);
            border: 1px solid #fecaca;
            border-radius: var(--r-sm);
        }
        .alert-item-icon { flex-shrink: 0; margin-top: 1px; }
        .alert-item-msg {
            font-size: .81rem; color: #7f1d1d; line-height: 1.45;
        }

        /* recommendation sub-panel */
        .reco-panel {
            border-top: 1px solid var(--border2);
            background: #f8faff;
            padding: 10px 20px;
            display: flex; align-items: flex-start; gap: 10px;
        }
        .reco-panel-icon { flex-shrink: 0; margin-top: 2px; }
        .reco-text { font-size: .80rem; color: #1e3a8a; line-height: 1.5; }

        /* separator label inside alerts list */
        .alerts-section-label {
            font-size: .7rem; font-weight: 800;
            color: var(--muted); text-transform: uppercase;
            letter-spacing: .08em; margin-bottom: 2px;
        }

        /* empty state */
        .empty-state {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
            box-shadow: var(--shadow);
            padding: 64px 24px;
            text-align: center;
        }
        .empty-icon {
            width: 56px; height: 56px;
            background: var(--green-lt);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
        }
        .empty-title { font-size: 1rem; font-weight: 800; margin-bottom: 6px; }
        .empty-sub { font-size: .84rem; color: var(--muted); }

        /* no-results row */
        #noResults {
            display: none; padding: 34px;
            text-align: center; color: var(--faint); font-weight: 700;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
        }

        @media (max-width: 1000px) {
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
            .sidebar  { display: none; }
            .content  { margin-left: 0; width: 100%; }
        }
        @media (max-width: 650px) {
            .kpi-grid  { grid-template-columns: 1fr; }
            .page-body { padding: 22px 16px 60px; }
            .page-header { flex-direction: column; }
            .alert-card-right { display: none; }
        }
    </style>
</head>

<body>
<div class="layout">

    <!-- ══ SIDEBAR ══ -->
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

            <a href="{{ route('dashboard') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                    <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                </svg>
                Tableau de bord
            </a>

            <a href="{{ route('analyst.tasks.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
                Mes tâches
            </a>

            <a href="{{ route('analyses.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                </svg>
                Analyses
            </a>

            <a href="{{ route('analyst.alerts.index') }}" class="nav-link active">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                Alertes
            </a>
        </nav>

        <div class="sidebar-foot">
            <a href="{{ route('profile.edit') }}" class="user-block">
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

    <!-- ══ MAIN ══ -->
    <main class="content">
        <header class="topbar">
            <div class="topbar-title">Alertes actives</div>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </header>

        <section class="page-body">

            <!-- Page header -->
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Surveillance IA</div>
                    <h1 class="page-h1">Alertes & incidents</h1>
                    <p class="page-sub">Analyses nécessitant votre attention — alertes actives, scores critiques et recommandations.</p>
                </div>
            </div>

            <!-- KPIs -->
            <div class="kpi-grid">
                <div class="kpi blue">
                    <div class="kpi-label">Analyses concernées</div>
                    <div class="kpi-value">{{ $criticalAnalyses->count() }}</div>
                    <div class="kpi-sub">Avec au moins une alerte</div>
                </div>
                <div class="kpi red">
                    <div class="kpi-label">Alertes actives</div>
                    <div class="kpi-value">{{ $activeAlerts }}</div>
                    <div class="kpi-sub">Non résolues</div>
                </div>
                <div class="kpi amber">
                    <div class="kpi-label">Sévérité critique</div>
                    <div class="kpi-value">{{ $critiquesCount }}</div>
                    <div class="kpi-sub">Analyses critiques</div>
                </div>
                <div class="kpi green">
                    <div class="kpi-label">Résolues</div>
                    <div class="kpi-value">{{ $resolvedAlerts }}</div>
                    <div class="kpi-sub">Alertes clôturées</div>
                </div>
            </div>

            @if($criticalAnalyses->count() > 0)

                <!-- Toolbar -->
                <div class="toolbar">
                    <div class="search-box">
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        <input type="text" id="searchInput" placeholder="Rechercher une analyse ou alerte...">
                    </div>

                    <div class="filters">
                        <button class="filter-btn active" onclick="filterSeverity('tous', this)">Toutes</button>
                        <button class="filter-btn" onclick="filterSeverity('critique', this)">Critique</button>
                        <button class="filter-btn" onclick="filterSeverity('eleve', this)">Élevé</button>
                        <button class="filter-btn" onclick="filterSeverity('moyen', this)">Moyen</button>
                        <button class="filter-btn" onclick="filterSeverity('faible', this)">Faible</button>
                    </div>
                </div>

                <!-- Alert cards -->
                <div class="alerts-list" id="alertsList">
                    @foreach($criticalAnalyses as $analysis)
                        @php
                            $result       = $analysis->result;
                            $score        = $result->risk_score ?? null;
                            $severityRaw  = strtolower($result->severity ?? '');

                            $severityKey  = match($severityRaw) {
                                'critique', 'critical'              => 'critique',
                                'élevé', 'eleve', 'high', 'élevée' => 'eleve',
                                'moyen', 'medium', 'moyenne'        => 'moyen',
                                'faible', 'low'                     => 'faible',
                                default                             => 'faible',
                            };

                            $severityLabel = match($severityKey) {
                                'critique' => 'Critique',
                                'eleve'    => 'Élevé',
                                'moyen'    => 'Moyen',
                                'faible'   => 'Faible',
                            };

                            $badgeClass = match($severityKey) {
                                'critique' => 'badge-red',
                                'eleve'    => 'badge-amber',
                                'moyen'    => 'badge-blue',
                                'faible'   => 'badge-green',
                            };

                            $dotColor = match($severityKey) {
                                'critique' => '#dc2626',
                                'eleve'    => '#d97706',
                                'moyen'    => '#2563eb',
                                'faible'   => '#16a34a',
                            };

                            $scoreClass = 'low';
                            if ($score !== null && $score >= 70) $scoreClass = 'high';
                            elseif ($score !== null && $score >= 40) $scoreClass = 'medium';

                            $unresolved = $result ? $result->alerts->where('is_resolved', false) : collect();
                            $resolved   = $result ? $result->alerts->where('is_resolved', true)  : collect();

                            $iconColor = match($severityKey) {
                                'critique' => '#dc2626',
                                'eleve'    => '#d97706',
                                'moyen'    => '#2563eb',
                                'faible'   => '#16a34a',
                            };
                        @endphp

                        <div class="alert-card"
                             data-severity="{{ $severityKey }}"
                             data-search="{{ strtolower($analysis->title . ' ' . ($result ? $result->alerts->pluck('message')->implode(' ') : '')) }}">

                            <!-- Card header -->
                            <div class="alert-card-header">
                                <div class="alert-card-left">
                                    <!-- severity icon -->
                                    <div class="sev-icon {{ $severityKey }}">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="{{ $iconColor }}" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                                            <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                                        </svg>
                                    </div>

                                    <div class="alert-card-meta">
                                        <div class="alert-card-title">{{ $analysis->title }}</div>
                                        <div class="alert-card-sub">
                                            {{ ucfirst($analysis->data_type ?? '—') }}
                                            · {{ $analysis->created_at ? $analysis->created_at->format('d/m/Y H:i') : '—' }}
                                            · {{ $unresolved->count() }} alerte(s) active(s)
                                        </div>
                                    </div>
                                </div>

                                <div class="alert-card-right">
                                    <!-- severity badge -->
                                    <span class="badge {{ $badgeClass }}">
                                        <span class="badge-dot" style="background:{{ $dotColor }}"></span>
                                        {{ $severityLabel }}
                                    </span>

                                    <!-- risk score -->
                                    @if($score !== null)
                                        <div class="score-block">
                                            <div class="score-label">Score</div>
                                            <div class="score-val {{ $scoreClass }}">{{ $score }}<span style="font-size:.75rem;font-weight:500;color:var(--faint)">/100</span></div>
                                        </div>
                                    @endif

                                    <!-- link -->
                                    <a href="{{ route('analyses.show', $analysis->id) }}" class="view-btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        Voir l'analyse
                                    </a>
                                </div>
                            </div>

                            <!-- Active alert messages -->
                            @if($unresolved->count() > 0)
                                <div class="alert-items">
                                    <div class="alerts-section-label" style="margin-bottom:8px">
                                        Alertes non résolues ({{ $unresolved->count() }})
                                    </div>
                                    @foreach($unresolved as $alert)
                                        <div class="alert-item">
                                            <div class="alert-item-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="#dc2626" viewBox="0 0 20 20">
                                                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                                </svg>
                                            </div>
                                            <p class="alert-item-msg">{{ $alert->message }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <!-- Recommendation -->
                            @if($result && $result->recommendation)
                                <div class="reco-panel">
                                    <div class="reco-panel-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="12" cy="12" r="10"/>
                                            <line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                        </svg>
                                    </div>
                                    <p class="reco-text"><strong>Recommandation :</strong> {{ $result->recommendation }}</p>
                                </div>
                            @endif

                        </div>
                    @endforeach
                </div>

                <div id="noResults">
                    Aucune alerte ne correspond à votre recherche.
                </div>

            @else
                <!-- Empty state -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" fill="none" stroke="#16a34a" stroke-width="1.8" viewBox="0 0 24 24">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                    </div>
                    <div class="empty-title">Aucune alerte active</div>
                    <p class="empty-sub">Toutes vos analyses sont sous contrôle — aucun incident à signaler.</p>
                </div>
            @endif

        </section>
    </main>
</div>

<script>
    let currentSeverity = 'tous';

    function filterSeverity(sev, button) {
        currentSeverity = sev;
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        button.classList.add('active');
        applyFilters();
    }

    document.getElementById('searchInput')?.addEventListener('input', applyFilters);

    function applyFilters() {
        const q    = document.getElementById('searchInput').value.toLowerCase().trim();
        const cards = document.querySelectorAll('#alertsList .alert-card');
        let visible = 0;

        cards.forEach(card => {
            const sev    = card.dataset.severity || '';
            const search = card.dataset.search   || '';

            const matchSev    = currentSeverity === 'tous' || sev === currentSeverity;
            const matchSearch = !q || search.includes(q);

            card.style.display = matchSev && matchSearch ? '' : 'none';
            if (matchSev && matchSearch) visible++;
        });

        const noRes = document.getElementById('noResults');
        if (noRes) noRes.style.display = visible === 0 && cards.length > 0 ? 'block' : 'none';
    }
</script>
</body>
</html>