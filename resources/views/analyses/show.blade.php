<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $analysis->title }} — SecureCompliance </title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @php
        $result      = $analysis->result;
        $fromAlerts  = request()->query('from') === 'alerts';

        $severity    = strtolower($result->severity ?? '');
        $compliance  = strtolower($result->compliance_status ?? '');
        $score       = $result->risk_score ?? null;

        /* ── severity ── */
        $sevLabel = match($severity) {
            'faible','low'           => 'Faible',
            'moyen','medium'         => 'Moyen',
            'élevé','eleve','high'   => 'Élevé',
            'critique','critical'    => 'Critique',
            default => $result ? ucfirst($result->severity ?? '—') : '—',
        };
        $sevClass = match($severity) {
            'faible','low'           => 'badge-green',
            'moyen','medium'         => 'badge-blue',
            'élevé','eleve','high'   => 'badge-amber',
            'critique','critical'    => 'badge-red',
            default => 'badge-gray',
        };
        $scoreColor = '#16a34a';
        $scoreBg    = '#f0fdf4';
        if ($score !== null && $score >= 70)      { $scoreColor = '#dc2626'; $scoreBg = '#fef2f2'; }
        elseif ($score !== null && $score >= 40)  { $scoreColor = '#d97706'; $scoreBg = '#fffbeb'; }

        /* ── compliance ── */
        $compLabel = match($compliance) {
            'conforme'      => 'Conforme',
            'à vérifier'    => 'À vérifier',
            'non conforme'  => 'Non conforme',
            default         => $result ? ucfirst($result->compliance_status ?? '—') : '—',
        };
        $compClass = match($compliance) {
            'conforme'      => 'badge-green',
            'à vérifier'    => 'badge-amber',
            'non conforme'  => 'badge-red',
            default         => 'badge-gray',
        };

        /* ── source ── */
        $isGemini = ($result->source ?? '') === 'gemini';
    @endphp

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
        }

        *{box-sizing:border-box;margin:0;padding:0}

        body{
            font-family:'Plus Jakarta Sans',sans-serif;
            background:var(--bg);color:var(--text);
            min-height:100vh;-webkit-font-smoothing:antialiased;
        }

        .layout{display:flex;min-height:100vh}

        /* ── SIDEBAR ──────────────────────────────────────────── */
        .sidebar{
            width:var(--sidebar-w);background:var(--sidebar-bg);
            position:fixed;top:0;bottom:0;left:0;
            display:flex;flex-direction:column;z-index:100;
        }
        .sidebar-head{padding:22px 20px 18px;border-bottom:1px solid rgba(255,255,255,.06)}
        .brand{display:flex;align-items:center;gap:11px;text-decoration:none}
        .brand-ico{
            width:36px;height:36px;border-radius:10px;
            background:linear-gradient(135deg,#2563eb,#1e40af);
            display:flex;align-items:center;justify-content:center;
            box-shadow:0 0 18px rgba(37,99,235,.35);
        }
        .brand-name{font-size:.92rem;font-weight:800;color:#f8fafc;line-height:1.1}
        .brand-name small{display:block;font-size:.67rem;color:#475569;margin-top:2px;text-transform:uppercase;letter-spacing:.04em}
        .sidebar-nav{flex:1;padding:18px 12px;overflow-y:auto}
        .nav-section-label{font-size:.63rem;font-weight:700;color:#334155;text-transform:uppercase;letter-spacing:.1em;padding:0 8px;margin-bottom:8px}
        .nav-link{display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:var(--r-sm);color:#94a3b8;text-decoration:none;font-size:.84rem;font-weight:600;margin-bottom:2px;transition:.15s}
        .nav-link:hover{background:rgba(255,255,255,.06);color:#cbd5e1}
        .nav-link.active{background:rgba(37,99,235,.2);color:#93c5fd;border:1px solid rgba(37,99,235,.25)}
        .sidebar-foot{padding:14px 12px 16px;border-top:1px solid rgba(255,255,255,.05)}
        .user-block{display:flex;align-items:center;gap:10px;padding:10px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06);border-radius:var(--r-sm);text-decoration:none;margin-bottom:8px}
        .user-av{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,rgba(37,99,235,.4),rgba(124,58,237,.3));display:flex;align-items:center;justify-content:center;font-family:'JetBrains Mono',monospace;font-size:.62rem;font-weight:700;color:#93c5fd}
        .user-name{font-size:.82rem;font-weight:700;color:#f1f5f9}
        .user-role{font-size:.65rem;color:#475569;text-transform:uppercase;letter-spacing:.06em}
        .logout-btn{width:100%;display:flex;align-items:center;justify-content:center;gap:8px;padding:10px 14px;border-radius:10px;background:rgba(220,38,38,.1);border:1px solid rgba(220,38,38,.18);color:#fca5a5;font-size:.8rem;font-weight:700;cursor:pointer;font-family:inherit}
        .logout-btn svg{width:14px;height:14px}

        /* ── CONTENT ──────────────────────────────────────────── */
        .content{margin-left:var(--sidebar-w);width:calc(100% - var(--sidebar-w));min-height:100vh}

        .topbar{
            position:sticky;top:0;z-index:50;height:58px;padding:0 28px;
            display:flex;align-items:center;gap:14px;
            background:rgba(240,244,249,.92);backdrop-filter:blur(16px);
            border-bottom:1px solid var(--border);
        }
        .topbar-breadcrumb{display:flex;align-items:center;gap:8px;font-size:.84rem;font-weight:600}
        .topbar-breadcrumb a{color:var(--muted);text-decoration:none}
        .topbar-breadcrumb a:hover{color:var(--accent)}
        .topbar-sep{color:var(--faint)}
        .topbar-current{color:var(--text);max-width:340px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .topbar-spacer{flex:1}
        .topbar-time{font-family:'JetBrains Mono',monospace;font-size:.72rem;color:var(--faint);background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:5px 11px}
        .live-dot{display:inline-block;width:7px;height:7px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 2px rgba(34,197,94,.25);margin-right:6px}

        /* ── PAGE ─────────────────────────────────────────────── */
        .page-body{padding:28px 28px 72px}

        .page-header{display:flex;align-items:flex-start;justify-content:space-between;gap:20px;margin-bottom:24px}
        .page-eyebrow{font-family:'JetBrains Mono',monospace;font-size:.65rem;font-weight:700;color:var(--accent);letter-spacing:.1em;text-transform:uppercase;margin-bottom:6px}
        .page-h1{font-size:1.6rem;font-weight:800;letter-spacing:-.03em;line-height:1.2}
        .page-sub{margin-top:6px;color:var(--muted);font-size:.84rem;font-weight:500;display:flex;align-items:center;gap:10px;flex-wrap:wrap}
        .page-sub-sep{color:var(--border)}

        .back-btn{display:inline-flex;align-items:center;gap:8px;padding:10px 15px;border-radius:var(--r-sm);background:var(--surface);color:var(--muted);text-decoration:none;font-size:.82rem;font-weight:800;border:1px solid var(--border);box-shadow:var(--shadow);white-space:nowrap}
        .back-btn:hover{color:var(--text);border-color:var(--accent)}

        /* ── SUCCESS BANNER ───────────────────────────────────── */
        .success-banner{
            display:flex;align-items:center;gap:12px;
            background:var(--green-lt);border:1px solid #bbf7d0;
            border-radius:var(--r-sm);padding:12px 16px;
            margin-bottom:20px;font-size:.84rem;color:#166534;font-weight:600;
        }

        /* ── KPI GRID (même style que index) ─────────────────── */
        .kpi-grid{
            display:grid;
            grid-template-columns:repeat(5,1fr);
            gap:14px;
            margin-bottom:20px;
        }

        .kpi{
            background:var(--surface);border:1px solid var(--border);
            border-radius:var(--r);padding:18px;
            box-shadow:var(--shadow);position:relative;overflow:hidden;
        }

        .kpi::before{content:"";position:absolute;top:0;left:0;right:0;height:3px}
        .kpi.blue::before{background:var(--accent)}
        .kpi.green::before{background:var(--green)}
        .kpi.red::before{background:var(--red)}
        .kpi.amber::before{background:var(--amber)}
        .kpi.violet::before{background:var(--violet)}

        .kpi-label{font-size:.7rem;color:var(--muted);font-weight:800;text-transform:uppercase;letter-spacing:.07em;margin-bottom:10px}

        .kpi-score{font-size:2.4rem;font-weight:800;line-height:1;font-family:'JetBrains Mono',monospace}

        .score-track{
            width:100%;height:6px;background:#e5eaf2;
            border-radius:999px;overflow:hidden;margin-top:10px;
        }
        .score-fill{height:100%;border-radius:999px;transition:width .6s ease}

        .kpi-sub{margin-top:7px;color:var(--faint);font-size:.72rem}

        /* ── BADGES ───────────────────────────────────────────── */
        .badge{display:inline-flex;align-items:center;gap:6px;padding:5px 12px;border-radius:999px;font-size:.76rem;font-weight:800;white-space:nowrap}
        .badge-green{background:var(--green-lt);color:#166534}
        .badge-amber{background:var(--amber-lt);color:#92400e}
        .badge-red{background:var(--red-lt);color:#991b1b}
        .badge-blue{background:var(--accent-lt);color:#1e40af}
        .badge-gray{background:#f1f5f9;color:#64748b}
        .badge-violet{background:var(--violet-lt);color:#5b21b6}

        .dot{width:7px;height:7px;border-radius:50%;display:inline-block;flex-shrink:0}
        .dot-green{background:var(--green)}
        .dot-amber{background:var(--amber)}
        .dot-red{background:var(--red)}
        .dot-blue{background:var(--accent)}
        .dot-gray{background:var(--faint)}

        /* ── MAIN GRID (2 colonnes) ───────────────────────────── */
        .main-grid{
            display:grid;
            grid-template-columns:1fr 340px;
            gap:18px;
            align-items:start;
        }

        /* ── CARD (même style que table-card) ─────────────────── */
        .card{
            background:var(--surface);border:1px solid var(--border);
            border-radius:var(--r);box-shadow:var(--shadow);
            overflow:hidden;margin-bottom:16px;
        }
        .card:last-child{margin-bottom:0}

        .card-header{
            padding:14px 20px;border-bottom:1px solid var(--border2);
            display:flex;align-items:center;justify-content:space-between;gap:10px;
        }

        .card-header-left{display:flex;align-items:center;gap:10px}

        .card-header-ico{
            width:30px;height:30px;border-radius:8px;
            display:flex;align-items:center;justify-content:center;
        }
        .ico-blue{background:var(--accent-lt);color:var(--accent)}
        .ico-green{background:var(--green-lt);color:var(--green)}
        .ico-red{background:var(--red-lt);color:var(--red)}
        .ico-amber{background:var(--amber-lt);color:var(--amber)}
        .ico-violet{background:var(--violet-lt);color:var(--violet)}

        .card-title{font-size:.84rem;font-weight:800;color:var(--text)}
        .card-sub-text{font-size:.72rem;color:var(--faint);margin-top:1px}

        .card-body{padding:20px}

        /* ── CONTENU PRE ──────────────────────────────────────── */
        .content-pre{
            background:#f8fafc;border:1px solid var(--border2);
            border-radius:var(--r-sm);padding:16px;
            font-family:'JetBrains Mono',monospace;
            font-size:.78rem;line-height:1.75;
            color:#334155;white-space:pre-wrap;
            max-height:280px;overflow-y:auto;
            word-break:break-word;
        }

        /* ── RECOMMANDATION ───────────────────────────────────── */
        .reco-box{
            background:linear-gradient(135deg,#eff6ff,#f5f3ff);
            border:1px solid #c7d2fe;
            border-radius:var(--r-sm);padding:18px;
            font-size:.86rem;line-height:1.8;color:#1e3a8a;
        }

        /* ── ALERTES ──────────────────────────────────────────── */
        .alert-row{
            display:flex;align-items:center;justify-content:space-between;
            gap:14px;padding:14px 20px;
            border-bottom:1px solid var(--border2);
            transition:.15s;
        }

        .alert-row:last-child{border-bottom:none}
        .alert-row.unresolved{background:#fff9f9}
        .alert-row.resolved{background:white}

        .alert-row:hover{background:#f8fafc}

        .alert-left{display:flex;align-items:flex-start;gap:12px}

        .alert-ico{
            width:30px;height:30px;border-radius:50%;
            display:flex;align-items:center;justify-content:center;
            flex-shrink:0;margin-top:1px;
        }

        .alert-ico.ok{background:var(--green-lt)}
        .alert-ico.ko{background:var(--red-lt)}

        .alert-message{font-size:.84rem;font-weight:700;color:var(--text);line-height:1.4}
        .alert-meta{margin-top:3px;font-size:.72rem;color:var(--faint);font-family:'JetBrains Mono',monospace}

        .resolve-btn{
            display:inline-flex;align-items:center;gap:6px;
            padding:6px 12px;border-radius:8px;
            background:var(--red-lt);border:1px solid #fecaca;
            color:var(--red);font-size:.74rem;font-weight:800;
            cursor:pointer;font-family:inherit;
            white-space:nowrap;transition:.15s;
        }

        .resolve-btn:hover{
            background:var(--green-lt);border-color:#bbf7d0;
            color:var(--green);
        }

        .empty-alerts{
            padding:40px 20px;text-align:center;
            color:var(--faint);font-weight:700;font-size:.84rem;
        }

        /* ── SIDEBAR RIGHT ────────────────────────────────────── */
        .meta-row{
            display:flex;align-items:center;justify-content:space-between;
            padding:10px 0;border-bottom:1px solid var(--border2);
            font-size:.8rem;
        }
        .meta-row:last-child{border-bottom:none}
        .meta-key{color:var(--faint);font-weight:600}
        .meta-val{font-weight:700;color:var(--text);text-align:right}
        .meta-val.mono{font-family:'JetBrains Mono',monospace;font-size:.76rem}

        /* ── PENDING STATE ────────────────────────────────────── */
        .pending-box{
            display:flex;flex-direction:column;align-items:center;
            padding:48px 20px;text-align:center;gap:14px;
        }

        .pending-ico{
            width:56px;height:56px;border-radius:50%;
            background:var(--amber-lt);
            display:flex;align-items:center;justify-content:center;
            font-size:1.6rem;
        }

        .pending-title{font-size:.96rem;font-weight:800;color:var(--text)}
        .pending-sub{font-size:.8rem;color:var(--faint);max-width:320px}

        /* ── RESPONSIVE ───────────────────────────────────────── */
        @media(max-width:1100px){.main-grid{grid-template-columns:1fr}}
        @media(max-width:1000px){
            .sidebar{display:none}
            .content{margin-left:0;width:100%}
            .kpi-grid{grid-template-columns:repeat(2,1fr)}
        }
        @media(max-width:650px){
            .page-body{padding:18px 14px 60px}
            .page-header{flex-direction:column;gap:12px}
            .kpi-grid{grid-template-columns:1fr 1fr}
        }
    </style>
</head>

<body>
<div class="layout">

    <!-- ══ SIDEBAR ══════════════════════════════════════════════ -->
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
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Tableau de bord
            </a>

            <a href="{{ route('analyst.tasks.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Mes tâches
            </a>

            <a href="{{ route('analyses.index') }}" class="nav-link active">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Analyses
            </a>

            <a href="{{ route('analyst.alerts.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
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

    <!-- ══ MAIN ════════════════════════════════════════════════ -->
    <main class="content">

        <header class="topbar">
            <div class="topbar-breadcrumb">
                <a href="{{ $fromAlerts ? route('analyst.alerts.index') : route('analyses.index') }}">
                    {{ $fromAlerts ? 'Alertes' : 'Analyses' }}
                </a>
                <span class="topbar-sep">/</span>
                <span class="topbar-current">{{ $analysis->title }}</span>
            </div>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </header>

        <section class="page-body">

            <!-- Page header -->
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Détail analyse</div>
                    <h1 class="page-h1">{{ $analysis->title }}</h1>
                    <div class="page-sub">
                        <span>{{ ucfirst($analysis->data_type ?? '—') }}</span>
                        <span class="page-sub-sep">|</span>
                        <span style="font-family:'JetBrains Mono',monospace;font-size:.78rem">
                            {{ $analysis->created_at ? $analysis->created_at->format('d/m/Y à H:i') : '—' }}
                        </span>
                        <span class="page-sub-sep">|</span>
                        @if($result)
                            <span class="badge badge-green" style="padding:3px 10px;font-size:.7rem">
                                <span class="dot dot-green"></span> Traitée
                            </span>
                        @else
                            <span class="badge badge-amber" style="padding:3px 10px;font-size:.7rem">
                                <span class="dot dot-amber"></span> En attente
                            </span>
                        @endif
                    </div>
                </div>
                <a href="{{ $fromAlerts ? route('analyst.alerts.index') : route('analyses.index') }}" class="back-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                    {{ $fromAlerts ? 'Retour aux alertes' : 'Retour à la liste' }}
                </a>
            </div>

            <!-- Success -->
            @if(session('success'))
                <div class="success-banner">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($result)

                <!-- ── KPI GRID ─────────────────────────────────── -->
                <div class="kpi-grid">

                    <!-- Score -->
                    <div class="kpi {{ $score >= 70 ? 'red' : ($score >= 40 ? 'amber' : 'green') }}">
                        <div class="kpi-label">Score de risque</div>
                        <div class="kpi-score" style="color:{{ $scoreColor }}">
                            {{ $score }}<span style="font-size:1rem;color:var(--faint);font-weight:500">/100</span>
                        </div>
                        <div class="score-track">
                            <div class="score-fill" style="width:{{ $score }}%;background:{{ $scoreColor }}"></div>
                        </div>
                    </div>

                    <!-- Sévérité -->
                    <div class="kpi blue">
                        <div class="kpi-label">Sévérité</div>
                        <div style="margin-top:10px">
                            <span class="badge {{ $sevClass }}">
                                <span class="dot
                                    {{ match($sevClass) {
                                        'badge-green' => 'dot-green',
                                        'badge-amber' => 'dot-amber',
                                        'badge-red'   => 'dot-red',
                                        default       => 'dot-blue'
                                    } }}"></span>
                                {{ $sevLabel }}
                            </span>
                        </div>
                        <div class="kpi-sub">Niveau de danger</div>
                    </div>

                    <!-- Conformité -->
                    <div class="kpi {{ $compClass === 'badge-green' ? 'green' : ($compClass === 'badge-red' ? 'red' : 'amber') }}">
                        <div class="kpi-label">Conformité</div>
                        <div style="margin-top:10px">
                            <span class="badge {{ $compClass }}">{{ $compLabel }}</span>
                        </div>
                        <div class="kpi-sub">Statut réglementaire</div>
                    </div>

                    <!-- Type incident -->
                    <div class="kpi violet">
                        <div class="kpi-label">Type d'incident</div>
                        <div style="margin-top:10px;font-size:.88rem;font-weight:800;color:var(--text);line-height:1.3">
                            {{ $result->incident_type ?? '—' }}
                        </div>
                        <div class="kpi-sub">Catégorie IA</div>
                    </div>

                    <!-- Source -->
                    <div class="kpi {{ $isGemini ? 'violet' : 'blue' }}">
                        <div class="kpi-label">Source analyse</div>
                        <div style="margin-top:10px">
                            @if($isGemini)
                                <span class="badge badge-violet">✨ IA Gemini</span>
                            @else
                                <span class="badge badge-gray">Locale</span>
                            @endif
                        </div>
                        <div class="kpi-sub">Moteur utilisé</div>
                    </div>

                </div>

                <!-- ── MAIN GRID ────────────────────────────────── -->
                <div class="main-grid">

                    <!-- Colonne gauche -->
                    <div>

                        <!-- Contenu analysé -->
                        <div class="card">
                            <div class="card-header">
                                <div class="card-header-left">
                                    <div class="card-header-ico ico-blue">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                    </div>
                                    <div>
                                        <div class="card-title">Contenu analysé</div>
                                        <div class="card-sub-text">Données soumises au module IA</div>
                                    </div>
                                </div>
                                <span class="badge badge-gray" style="font-size:.68rem">
                                    {{ ucfirst($analysis->data_type ?? '—') }}
                                </span>
                            </div>
                            <div class="card-body">
                                <pre class="content-pre">{{ $analysis->content }}</pre>
                            </div>
                        </div>

                        <!-- Recommandation -->
                        @if($result->recommendation)
                            <div class="card">
                                <div class="card-header">
                                    <div class="card-header-left">
                                        <div class="card-header-ico ico-violet">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                        </div>
                                        <div>
                                            <div class="card-title">Recommandation IA</div>
                                            <div class="card-sub-text">Généré automatiquement par le module d'analyse</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="reco-box">{{ $result->recommendation }}</div>
                                </div>
                            </div>
                        @endif

                        <!-- Alertes -->
                        <div class="card">
                            <div class="card-header">
                                <div class="card-header-left">
                                    <div class="card-header-ico ico-red">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                    </div>
                                    <div>
                                        <div class="card-title">Alertes détectées</div>
                                        <div class="card-sub-text">{{ $result->alerts->count() }} alerte(s) — {{ $result->alerts->where('is_resolved', false)->count() }} non résolue(s)</div>
                                    </div>
                                </div>
                                @php $unresolved = $result->alerts->where('is_resolved', false)->count(); @endphp
                                <span class="badge {{ $unresolved > 0 ? 'badge-red' : 'badge-green' }}">
                                    {{ $unresolved > 0 ? $unresolved.' non résolue(s)' : 'Tout résolu' }}
                                </span>
                            </div>

                            @forelse($result->alerts as $alert)
                                <div class="alert-row {{ $alert->is_resolved ? 'resolved' : 'unresolved' }}">

                                    <div class="alert-left">
                                        <div class="alert-ico {{ $alert->is_resolved ? 'ok' : 'ko' }}">
                                            @if($alert->is_resolved)
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#16a34a" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                            @else
                                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#dc2626" stroke-width="2.5" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                            @endif
                                        </div>
                                        <div>
                                            <div class="alert-message">{{ $alert->message }}</div>
                                            <div class="alert-meta">
                                                Niveau : {{ ucfirst($alert->level) }}
                                                @if($alert->is_resolved)
                                                    &nbsp;·&nbsp; Résolue
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    @if($alert->is_resolved)
                                        <span class="badge badge-green" style="font-size:.7rem">✓ Résolue</span>
                                    @elseif(auth()->id() === $analysis->user_id)
                                        <form method="POST"
                                              action="{{ route('analyst.alerts.resolve', $alert) }}?from={{ $fromAlerts ? 'alerts' : 'list' }}"
                                              onsubmit="return confirm('Confirmer la résolution de cette alerte ?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="resolve-btn">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="20 6 9 17 4 12"/></svg>
                                                Marquer résolue
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge badge-red" style="font-size:.7rem">⚠ Non résolue</span>
                                    @endif

                                </div>
                            @empty
                                <div class="empty-alerts">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="none" stroke="#cbd5e1" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 10px"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                    <div>Aucune alerte pour cette analyse.</div>
                                </div>
                            @endforelse

                        </div>

                    </div>

                    <!-- Colonne droite : métadonnées -->
                    <div>

                        <div class="card">
                            <div class="card-header">
                                <div class="card-header-left">
                                    <div class="card-header-ico ico-blue">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    </div>
                                    <div class="card-title">Métadonnées</div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="meta-row">
    <span class="meta-key">Longueur contenu</span>
    <span class="meta-val mono">
        {{ strlen($analysis->content ?? '') }} car.
    </span>
</div>
                                <div class="meta-row">
                                    <span class="meta-key">Date soumission</span>
                                    <span class="meta-val mono">{{ $analysis->created_at ? $analysis->created_at->format('d/m/Y H:i') : '—' }}</span>
                                </div>
                                <div class="meta-row">
                                    <span class="meta-key">Type de donnée</span>
                                    <span class="meta-val">{{ ucfirst($analysis->data_type ?? '—') }}</span>
                                </div>
                                <div class="meta-row">
                                    <span class="meta-key">Statut</span>
                                    <span class="meta-val">
                                        <span class="badge {{ $result ? 'badge-green' : 'badge-amber' }}" style="font-size:.68rem">
                                            {{ $result ? 'Traitée' : 'En attente' }}
                                        </span>
                                    </span>
                                </div>
                                @if($result)
                                <div class="meta-row">
                                    <span class="meta-key">Analysé le</span>
                                    <span class="meta-val mono">{{ $result->generated_at ? \Carbon\Carbon::parse($result->generated_at)->format('d/m/Y H:i') : ($result->created_at ? $result->created_at->format('d/m/Y H:i') : '—') }}</span>
                                </div>
                                <div class="meta-row">
                                    <span class="meta-key">Alertes totales</span>
                                    <span class="meta-val">{{ $result->alerts->count() }}</span>
                                </div>
                                <div class="meta-row">
                                    <span class="meta-key">Non résolues</span>
                                    <span class="meta-val" style="color:{{ $result->alerts->where('is_resolved',false)->count() > 0 ? 'var(--red)' : 'var(--green)' }}">
                                        {{ $result->alerts->where('is_resolved', false)->count() }}
                                    </span>
                                </div>
                                @endif
                            </div>
                        </div>

                        <!-- Action rapide -->
                        

                    </div>
                </div>

            @else

                <!-- Analyse en attente -->
                <div class="card">
                    <div class="pending-box">
                        <div class="pending-ico">⏳</div>
                        <div class="pending-title">Analyse en cours de traitement</div>
                        <div class="pending-sub">Le module IA n'a pas encore produit de résultat pour cette analyse. Revenez dans quelques instants.</div>
                        <a href="{{ route('analyses.index') }}"
                           style="display:inline-flex;align-items:center;gap:8px;padding:10px 18px;border-radius:var(--r-sm);background:var(--accent);color:white;font-size:.84rem;font-weight:800;text-decoration:none;margin-top:6px">
                            Retour à la liste
                        </a>
                    </div>
                </div>

            @endif

        </section>
    </main>
</div>
</body>
</html>