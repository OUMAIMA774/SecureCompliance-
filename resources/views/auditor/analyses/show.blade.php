<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail analyse — SecureCompliance </title>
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
            --shadow:    0 1px 3px rgba(15,29,53,.06), 0 8px 24px rgba(15,29,53,.05);
            --shadow-sm: 0 1px 2px rgba(15,29,53,.06);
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
            border-right: 1px solid rgba(255,255,255,.04);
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
            box-shadow: 0 0 18px rgba(37,99,235,.35); flex-shrink: 0;
        }
        .brand-name { font-size: .92rem; font-weight: 800; color: #f8fafc; line-height: 1.1; }
        .brand-name small { display: block; font-size: .67rem; font-weight: 500; color: #475569; margin-top: 2px; letter-spacing: .04em; text-transform: uppercase; }

        .sidebar-nav { flex: 1; padding: 18px 12px; overflow-y: auto; }
        .nav-label {
            font-size: .62rem; font-weight: 700; color: #334155;
            text-transform: uppercase; letter-spacing: .1em;
            padding: 0 10px; margin: 14px 0 6px;
        }
        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: var(--r-sm);
            color: #94a3b8; text-decoration: none;
            font-size: .84rem; font-weight: 600; margin-bottom: 2px;
            transition: background .15s, color .15s;
        }
        .nav-link svg { flex-shrink: 0; }
        .nav-link:hover { background: rgba(255,255,255,.06); color: #cbd5e1; }
        .nav-link.active { background: rgba(37,99,235,.2); color: #93c5fd; border: 1px solid rgba(37,99,235,.25); }

        .sidebar-foot { padding: 14px 12px 16px; border-top: 1px solid rgba(255,255,255,.05); }
        .user-block {
            display: flex; align-items: center; gap: 10px;
            padding: 10px; background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.06); border-radius: var(--r-sm);
            text-decoration: none; margin-bottom: 8px; transition: background .2s;
        }
        .user-block:hover { background: rgba(255,255,255,.07); }
        .user-av {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, rgba(37,99,235,.4), rgba(124,58,237,.3));
            border: 1px solid rgba(255,255,255,.1);
            display: flex; align-items: center; justify-content: center;
            font-family: 'JetBrains Mono', monospace; font-size: .62rem; font-weight: 700; color: #93c5fd; flex-shrink: 0;
        }
        .user-name { font-size: .82rem; font-weight: 700; color: #f1f5f9; }
        .user-role { font-size: .65rem; color: #475569; margin-top: 1px; text-transform: uppercase; letter-spacing: .06em; }
        .logout-btn { width: 100%; display: flex; align-items: center; justify-content: center; gap: 7px; padding: 9px 14px; background: rgba(220,38,38,0.1); border: 1px solid rgba(220,38,38,0.18); border-radius: var(--r-sm); color: #fca5a5; font-size: 0.8rem; font-weight: 700; cursor: pointer; font-family: inherit; transition: background 0.2s, border-color 0.2s; }
        .logout-btn:hover { background: rgba(220,38,38,0.18); border-color: rgba(220,38,38,0.35); }

        /* ── CONTENT ── */
        .content { margin-left: var(--sidebar-w); width: calc(100% - var(--sidebar-w)); min-height: 100vh; }

        /* ── TOPBAR ── */
        .topbar {
            position: sticky; top: 0; z-index: 50;
            background: rgba(240,244,249,.92); backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            height: 58px; display: flex; align-items: center; padding: 0 28px; gap: 14px;
        }
        .topbar-title { font-size: .9rem; font-weight: 800; color: var(--text); }
        .topbar-back {
            display: inline-flex; align-items: center; gap: 6px;
            font-size: .8rem; font-weight: 600; color: var(--muted);
            text-decoration: none; padding: 5px 10px; border-radius: 8px;
            background: var(--surface); border: 1px solid var(--border);
            transition: all .15s;
        }
        .topbar-title{
    font-size:.92rem;
    font-weight:800;
    color:var(--text);
    line-height:1.1;
}

.topbar-breadcrumb{
    margin-top:2px;
    display:flex;
    align-items:center;
    gap:6px;
    font-size:.72rem;
    color:var(--faint);
    font-weight:600;
}

.topbar-breadcrumb a{
    color:var(--accent);
    text-decoration:none;
}

.topbar-breadcrumb a:hover{
    text-decoration:underline;
}

.topbar-breadcrumb span{
    color:var(--faint);
}
        .topbar-back:hover { color: var(--text); border-color: #c8d1de; }
        .topbar-spacer { flex: 1; }
        .topbar-time {
            font-family: 'JetBrains Mono', monospace; font-size: .72rem; color: var(--faint);
            background: var(--surface); border: 1px solid var(--border); border-radius: 8px; padding: 5px 11px;
        }
        .live-dot {
            display: inline-block; width: 7px; height: 7px; border-radius: 50%;
            background: #22c55e; box-shadow: 0 0 0 2px rgba(34,197,94,.25);
            animation: pulse 2s infinite; vertical-align: middle; margin-right: 6px;
        }
        @keyframes pulse {
            0%,100% { box-shadow: 0 0 0 2px rgba(34,197,94,.25); }
            50%      { box-shadow: 0 0 0 5px rgba(34,197,94,.10); }
        }

        /* ── PAGE BODY ── */
        .page-body { padding: 28px 28px 72px; max-width: 1100px; }

        /* ── PAGE HEADER ── */
        .page-header { margin-bottom: 24px; }
        .page-eyebrow {
            font-family: 'JetBrains Mono', monospace; font-size: .65rem; font-weight: 600;
            color: var(--accent); letter-spacing: .1em; text-transform: uppercase; margin-bottom: 6px;
        }
        .page-h1 { font-size: 1.65rem; font-weight: 800; color: var(--text); letter-spacing: -.03em; line-height: 1.2; margin-bottom: 14px; }
        .meta-chips { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }

        /* ── CHIPS ── */
        .chip {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 10px; border-radius: 20px;
            font-size: .68rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: .05em;
            border: 1px solid transparent;
        }
        .chip-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }

        .chip-pending  { background: var(--amber-lt);  color: #92400e; border-color: #fde68a; }
        .chip-pending  .chip-dot { background: var(--amber); }
        .chip-done     { background: var(--green-lt);  color: #14532d; border-color: #bbf7d0; }
        .chip-done     .chip-dot { background: var(--green); }
        .chip-error    { background: var(--red-lt);    color: #7f1d1d; border-color: #fecaca; }
        .chip-error    .chip-dot { background: var(--red); }

        .chip-red      { background: var(--red-lt);    color: #7f1d1d; border-color: #fecaca; }
        .chip-amber    { background: var(--amber-lt);  color: #92400e; border-color: #fde68a; }
        .chip-green    { background: var(--green-lt);  color: #14532d; border-color: #bbf7d0; }
        .chip-blue     { background: var(--accent-lt); color: #1e40af; border-color: #bfdbfe; }
        .chip-violet   { background: var(--violet-lt); color: #4c1d95; border-color: #ddd6fe; }
        .chip-user     { background: var(--violet-lt); color: #4c1d95; border-color: #ddd6fe; }

        /* ── FLASH ── */
        .flash-success {
            display: flex; align-items: center; gap: 10px;
            padding: 13px 16px; margin-bottom: 20px;
            border-radius: var(--r-sm);
            background: var(--green-lt); border: 1px solid #bbf7d0;
            color: var(--green); font-size: .84rem; font-weight: 700;
        }

        /* ── GRID ── */
        .detail-grid { display: grid; grid-template-columns: 1fr 300px; gap: 18px; align-items: start; }
        @media (max-width: 960px) { .detail-grid { grid-template-columns: 1fr; } }

        /* ── CARD ── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
            box-shadow: var(--shadow);
            margin-bottom: 16px;
            overflow: hidden;
        }
        .card-hd {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border2);
            display: flex; align-items: center; justify-content: space-between;
        }
        .card-hd-left { display: flex; align-items: center; gap: 12px; }
        .card-hd-ico {
            width: 34px; height: 34px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .ico-blue   { background: #dbeafe; }
        .ico-red    { background: #fee2e2; }
        .ico-green  { background: #dcfce7; }
        .ico-amber  { background: #fef9c3; }
        .ico-violet { background: #ede9fe; }
        .ico-orange { background: #ffedd5; }

        .card-title { font-size: .88rem; font-weight: 700; color: var(--text); }
        .card-subtitle { font-size: .73rem; color: var(--muted); margin-top: 1px; }
        .card-body { padding: 20px; }

        /* ── METRIC CARDS ── */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
            margin-bottom: 20px;
        }
        @media (max-width: 800px) { .metrics-grid { grid-template-columns: repeat(2, 1fr); } }

        .metric-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
            box-shadow: var(--shadow-sm);
            padding: 18px 18px 16px;
            position: relative;
            overflow: hidden;
        }
        .metric-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; height: 3px;
            border-radius: 2px 2px 0 0;
        }
        .metric-card.mc-red::after    { background: linear-gradient(90deg, #dc2626, #f87171); }
        .metric-card.mc-amber::after  { background: linear-gradient(90deg, #d97706, #fbbf24); }
        .metric-card.mc-green::after  { background: linear-gradient(90deg, #16a34a, #4ade80); }
        .metric-card.mc-blue::after   { background: linear-gradient(90deg, #2563eb, #60a5fa); }
        .metric-card.mc-violet::after { background: linear-gradient(90deg, #7c3aed, #a78bfa); }

        .metric-label {
            font-size: .67rem; font-weight: 700; color: var(--faint);
            text-transform: uppercase; letter-spacing: .08em; margin-bottom: 10px;
        }
        .metric-value {
            font-size: 1.7rem; font-weight: 800; color: var(--text);
            letter-spacing: -.03em; line-height: 1;
        }
        .metric-value.score-red   { color: #dc2626; }
        .metric-value.score-amber { color: #d97706; }
        .metric-value.score-green { color: #16a34a; }
        .metric-sub {
            font-size: .73rem; color: var(--muted); margin-top: 5px;
        }

        /* Score bar */
        .score-bar-wrap { margin-top: 10px; height: 5px; background: #f1f5f9; border-radius: 10px; overflow: hidden; }
        .score-bar-fill { height: 100%; border-radius: 10px; transition: width .6s ease; }

        /* ── TEXT BLOCKS ── */
        .text-block {
            font-size: .875rem; color: #334155;
            line-height: 1.75; padding: 16px;
            background: #f8fafc;
            border: 1px solid var(--border2);
            border-radius: var(--r-sm);
        }
        .code-block {
            font-family: 'JetBrains Mono', monospace;
            font-size: .78rem; color: #334155;
            line-height: 1.7; padding: 16px;
            background: #f8fafc;
            border: 1px solid var(--border2);
            border-radius: var(--r-sm);
            white-space: pre-wrap;
            overflow-y: auto; max-height: 260px;
        }
        .reco-block {
            font-size: .875rem; color: #1e40af;
            line-height: 1.75; padding: 16px;
            background: var(--accent-lt);
            border: 1px solid #bfdbfe;
            border-radius: var(--r-sm);
        }

        /* ── SOURCE BADGE ── */
        .source-badge {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 5px 12px; border-radius: 20px;
            background: #f1f5f9; border: 1px solid var(--border);
            font-family: 'JetBrains Mono', monospace;
            font-size: .72rem; font-weight: 600; color: var(--muted);
        }

        /* ── ALERTS TABLE ── */
        .alerts-list { }
        .alert-row {
            display: flex; align-items: flex-start; gap: 14px;
            padding: 14px 20px;
            border-bottom: 1px solid var(--border2);
            transition: background .1s;
        }
        .alert-row:last-child { border-bottom: none; }
        .alert-row:hover { background: #fafbfd; }
        .alert-row.unresolved { border-left: 3px solid #fca5a5; padding-left: 17px; }
        .alert-row.resolved   { border-left: 3px solid #86efac; padding-left: 17px; }

        .alert-ico {
            width: 30px; height: 30px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px;
        }
        .alert-ico.red   { background: #fee2e2; color: #dc2626; }
        .alert-ico.green { background: #dcfce7; color: #16a34a; }
        .alert-ico svg   { width: 14px; height: 14px; }

        .alert-body { flex: 1; min-width: 0; }
        .alert-msg { font-size: .875rem; font-weight: 600; color: var(--text); margin-bottom: 3px; }
        .alert-meta { font-size: .72rem; color: var(--faint); }
        .alert-lvl { display: inline-block; padding: 2px 7px; border-radius: 4px; font-weight: 700; font-size: .65rem; text-transform: uppercase; letter-spacing: .05em; }
        .alert-lvl.critical { background: #fce7f3; color: #831843; }
        .alert-lvl.high     { background: #fee2e2; color: #7f1d1d; }
        .alert-lvl.medium   { background: #fef9c3; color: #78350f; }
        .alert-lvl.low      { background: #dcfce7; color: #14532d; }

        .empty-state {
            text-align: center; padding: 40px 20px;
            color: var(--faint);
        }
        .empty-state svg { width: 36px; height: 36px; margin: 0 auto 10px; display: block; opacity: .2; }
        .empty-state p { font-size: .84rem; font-weight: 500; }

        /* ── SIDEBAR INFO PANEL ── */
        .info-row {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 13px 20px;
            border-bottom: 1px solid var(--border2);
        }
        .info-row:last-child { border-bottom: none; }
        .info-ico {
            width: 28px; height: 28px; border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; margin-top: 1px;
        }
        .info-label { font-size: .7rem; font-weight: 600; color: var(--faint); margin-bottom: 3px; text-transform: uppercase; letter-spacing: .05em; }
        .info-value { font-size: .84rem; font-weight: 600; color: var(--text); }

        /* ── CTA CARD ── */
        .cta-card {
            background: linear-gradient(135deg, #1e3a8a, #1e40af);
            border: 1px solid #2563eb;
            border-radius: var(--r);
            padding: 20px;
            margin-bottom: 16px;
        }
        .cta-title { font-size: .88rem; font-weight: 800; color: #fff; margin-bottom: 4px; }
        .cta-desc { font-size: .76rem; color: #93c5fd; margin-bottom: 14px; line-height: 1.5; }
        .btn-cta {
            display: flex; align-items: center; justify-content: center; gap: 7px;
            width: 100%; padding: 10px 16px; border-radius: var(--r-sm);
            background: #fff; color: #1e40af;
            font-size: .82rem; font-weight: 800; text-decoration: none;
            transition: background .15s, transform .1s;
            border: none; cursor: pointer; font-family: inherit;
        }
        .btn-cta:hover { background: #eff6ff; transform: translateY(-1px); }

        /* ── TIMELINE (file source) ── */
        .timeline-item {
            display: flex; gap: 12px; padding: 12px 20px;
            border-bottom: 1px solid var(--border2);
        }
        .timeline-item:last-child { border-bottom: none; }
        .tl-dot {
            width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0;
            margin-top: 6px; border: 2px solid;
        }
        .tl-time { font-family: 'JetBrains Mono', monospace; font-size: .68rem; color: var(--faint); white-space: nowrap; margin-top: 2px; }
        .tl-text { font-size: .82rem; color: var(--muted); flex: 1; }
        .tl-text strong { color: var(--text); font-weight: 700; }

        /* ── ANIM ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fade-up { animation: fadeUp .3s ease both; }
        .d1 { animation-delay: .05s; }
        .d2 { animation-delay: .10s; }
        .d3 { animation-delay: .15s; }
        .d4 { animation-delay: .20s; }
        .d5 { animation-delay: .25s; }
        .btn-return{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 16px;
    border-radius:12px;
    background:#ffffff;
    border:1px solid #e2e8f0;
    color:#0f172a;
    font-size:.82rem;
    font-weight:700;
    text-decoration:none;
    box-shadow:0 1px 3px rgba(15,23,42,.05);
    transition:.2s;
}

.btn-return:hover{
    background:#f8fafc;
    border-color:#cbd5e1;
}
    </style>
</head>
<body>

@php
    $result = $analysis->result;

    /* ── Score couleur ── */
    $scoreClass = 'score-green';
    $scoreMc    = 'mc-green';
    $scoreBar   = '#16a34a';
    if ($result && $result->risk_score >= 70) { $scoreClass = 'score-red';   $scoreMc = 'mc-red';   $scoreBar = '#dc2626'; }
    elseif ($result && $result->risk_score >= 40) { $scoreClass = 'score-amber'; $scoreMc = 'mc-amber'; $scoreBar = '#d97706'; }

    /* ── Sévérité ── */
    $severityChip = match($result->severity ?? '') {
        'critique' => 'chip-red',
        'élevée'   => 'chip-red',
        'haute'    => 'chip-red',
        'moyenne'  => 'chip-amber',
        default    => 'chip-green',
    };

    /* ── Conformité ── */
    $complianceChip  = match($result->compliance_status ?? '') {
        'non_conforme' => 'chip-red',
        'conforme'     => 'chip-green',
        default        => 'chip-amber',
    };
    $complianceLabel = match($result->compliance_status ?? '') {
        'non_conforme' => 'Non conforme',
        'conforme'     => 'Conforme',
        default        => 'À vérifier',
    };

    /* ── Statut analyse ── */
    $statusChip = match($analysis->status ?? '') {
        'completed', 'terminée' => 'chip-done',
        'pending', 'en attente' => 'chip-pending',
        'error', 'erreur'       => 'chip-error',
        default                 => 'chip-pending',
    };

    /* ── Alertes ── */
    $alertsTotal    = $result ? $result->alerts->count() : 0;
    $alertsUnresolved = $result ? $result->alerts->where('is_resolved', false)->count() : 0;
    $alertsMc = $alertsUnresolved > 0 ? 'mc-red' : 'mc-green';

    /* ── Initiales user ── */
    $initials = collect(explode(' ', Auth::user()->name))->map(fn($w) => strtoupper($w[0] ?? ''))->take(2)->join('');
@endphp

<div class="layout">

    {{-- ══════════ SIDEBAR ══════════ --}}
    <aside class="sidebar">
        <div class="sidebar-head">
            <a href="{{ route('auditor.dashboard') }}" class="brand">
                <div class="brand-ico">
                    <svg width="18" height="18" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <div class="brand-name">
                    SecureCompliance
                    <small>Auditeur</small>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
           

            <a href="{{ route('auditor.dashboard') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Tableau de bord
            </a>
            <a href="{{ route('auditor.analyses.index') }}" class="nav-link active">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Analyses
            </a>
            <a href="{{ route('auditor.alerts.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                Alertes
            </a>
            <a href="{{ route('auditor.tasks.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                 Tâches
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

    {{-- ══════════ CONTENT ══════════ --}}
    <main class="content">

        {{-- Topbar --}}
<div class="topbar">

    <div>
        <div class="topbar-title">
            Détail de l'analyse
        </div>

        <div class="topbar-breadcrumb">
            <a href="{{ route('auditor.analyses.index') }}">
                Analyses
            </a>

            <span>/</span>

            <span>
                {{ \Illuminate\Support\Str::limit($analysis->title, 40) }}
            </span>
        </div>
    </div>

    <div class="topbar-spacer"></div>

    <div class="topbar-time">
        <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
    </div>

</div>

        <div class="page-body">

            {{-- Flash --}}
            @if(session('success'))
                <div class="flash-success fade-up">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- En-tête --}}
            <div class="page-header fade-up d1">

    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:20px;flex-wrap:wrap;">

        <div>
            <div class="page-eyebrow">
                Analyse · Consultation auditeur
            </div>

            <h1 class="page-h1">
                {{ $analysis->title }}
            </h1>

            <div class="meta-chips">
                <span class="chip {{ $statusChip }}">
                    <span class="chip-dot"></span>
                    {{ ucfirst($analysis->status) }}
                </span>

                <span class="chip chip-user">
                    {{ $analysis->user->name ?? '—' }}
                </span>

                @if($result)
                    <span class="chip {{ $severityChip }}">
                        Sévérité : {{ ucfirst($result->severity ?? '—') }}
                    </span>

                    <span class="chip {{ $complianceChip }}">
                        {{ $complianceLabel }}
                    </span>
                @endif

                <span class="chip chip-blue">
                    {{ ucfirst($analysis->data_type) }}
                </span>
            </div>
        </div>

        <a href="{{ route('auditor.analyses.index') }}" class="btn-return">
            ← Retour aux analyses
        </a>

    </div>

</div>

            {{-- ── MÉTRIQUES ── --}}
            @if($result)
            <div class="metrics-grid fade-up d2">

                {{-- Score de risque --}}
                <div class="metric-card {{ $scoreMc }}">
                    <div class="metric-label">Score de risque</div>
                    <div class="metric-value {{ $scoreClass }}">
                        {{ $result->risk_score }}<span style="font-size:.9rem;font-weight:500;color:var(--faint)">/100</span>
                    </div>
                    <div class="score-bar-wrap">
                        <div class="score-bar-fill" style="width:{{ $result->risk_score }}%; background:{{ $scoreBar }};"></div>
                    </div>
                </div>

                {{-- Sévérité --}}
                <div class="metric-card {{ match($result->severity ?? '') { 'critique','élevée','haute' => 'mc-red', 'moyenne' => 'mc-amber', default => 'mc-green' } }}">
                    <div class="metric-label">Sévérité</div>
                    <div style="margin-top:10px;">
                        <span class="chip {{ $severityChip }}">
                            <span class="chip-dot"></span>
                            {{ ucfirst($result->severity ?? '—') }}
                        </span>
                    </div>
                    <div class="metric-sub">Niveau de gravité détecté</div>
                </div>

                {{-- Conformité --}}
                <div class="metric-card {{ $result->compliance_status === 'conforme' ? 'mc-green' : ($result->compliance_status === 'non_conforme' ? 'mc-red' : 'mc-amber') }}">
                    <div class="metric-label">Conformité</div>
                    <div style="margin-top:10px;">
                        <span class="chip {{ $complianceChip }}">
                            <span class="chip-dot"></span>
                            {{ $complianceLabel }}
                        </span>
                    </div>
                    <div class="metric-sub">Statut réglementaire</div>
                </div>

                {{-- Alertes --}}
                <div class="metric-card {{ $alertsMc }}">
                    <div class="metric-label">Alertes actives</div>
                    <div class="metric-value {{ $alertsUnresolved > 0 ? 'score-red' : 'score-green' }}">
                        {{ $alertsUnresolved }}
                    </div>
                    <div class="metric-sub">sur {{ $alertsTotal }} alerte(s) au total</div>
                </div>

            </div>
            @endif

            {{-- ── GRILLE PRINCIPALE ── --}}
            <div class="detail-grid">

                {{-- ── Colonne gauche ── --}}
                <div>

                    {{-- Contenu analysé --}}
                    <div class="card fade-up d2">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-blue">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Contenu analysé</div>
                                    <div class="card-subtitle">Texte ou données soumises à l'IA</div>
                                </div>
                            </div>
                            @if($analysis->file_path)
                                <span class="source-badge">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/></svg>
                                    Fichier joint
                                </span>
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="code-block">{{ $analysis->content }}</div>
                        </div>
                    </div>

                    {{-- Recommandation --}}
                    @if($result && $result->recommendation)
                    <div class="card fade-up d3">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-blue">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Recommandation IA</div>
                                    <div class="card-subtitle">Action corrective suggérée</div>
                                </div>
                            </div>
                            @if($result->source)
                                <span class="source-badge">{{ ucfirst($result->source) }}</span>
                            @endif
                        </div>
                        <div class="card-body">
                            <div class="reco-block">{{ $result->recommendation }}</div>
                        </div>
                    </div>
                    @endif

                    {{-- Type d'incident --}}
                    @if($result && $result->incident_type)
                    <div class="card fade-up d3">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-amber">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Type d'incident</div>
                                    <div class="card-subtitle">Classification par l'IA</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="text-block">{{ $result->incident_type }}</div>
                        </div>
                    </div>
                    @endif

                    {{-- Alertes --}}
                    @if($result)
                    <div class="card fade-up d4">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-red">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Alertes de sécurité</div>
                                    <div class="card-subtitle">Détectées lors de l'analyse — lecture seule</div>
                                </div>
                            </div>
                            <span class="chip {{ $alertsUnresolved > 0 ? 'chip-red' : 'chip-green' }}">
                                <span class="chip-dot"></span>
                                {{ $alertsUnresolved }} non résolue(s)
                            </span>
                        </div>

                        <div class="alerts-list">
                            @forelse($result->alerts as $alert)
                                @php
                                    $lvlClass = match(strtolower($alert->level ?? '')) {
                                        'critique', 'critical' => 'critical',
                                        'élevé', 'haute', 'high' => 'high',
                                        'moyen', 'medium', 'moyenne' => 'medium',
                                        default => 'low',
                                    };
                                @endphp
                                <div class="alert-row {{ $alert->is_resolved ? 'resolved' : 'unresolved' }}">
                                    <div class="alert-ico {{ $alert->is_resolved ? 'green' : 'red' }}">
                                        @if($alert->is_resolved)
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                                        @else
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        @endif
                                    </div>
                                    <div class="alert-body">
                                        <div class="alert-msg">{{ $alert->message }}</div>
                                        <div class="alert-meta">
                                            <span class="alert-lvl {{ $lvlClass }}">{{ ucfirst($alert->level) }}</span>
                                            &nbsp;·&nbsp;{{ $alert->created_at->format('d/m/Y à H:i') }}
                                        </div>
                                    </div>
                                    @if($alert->is_resolved)
                                        <span class="chip chip-green" style="flex-shrink:0; font-size:.65rem;">✓ Résolue</span>
                                    @else
                                        <span class="chip chip-red" style="flex-shrink:0; font-size:.65rem;">⚠ Active</span>
                                    @endif
                                </div>
                            @empty
                                <div class="empty-state">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    <p>Aucune alerte pour cette analyse</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                    @endif

                    {{-- Aucun résultat --}}
                    @if(!$result)
                    <div class="card fade-up d2">
                        <div class="card-body">
                            <div class="empty-state">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                <p>L'analyse n'a pas encore produit de résultat.</p>
                            </div>
                        </div>
                    </div>
                    @endif

                </div>

                {{-- ── Colonne droite ── --}}
                <div>

                    {{-- CTA créer tâche --}}
                    <div class="cta-card fade-up d1">
                        <div class="cta-title">Correction requise ?</div>
                        <div class="cta-desc">Créez une tâche et assignez-la à un analyste pour traitement.</div>
                        <a href="{{ route('auditor.tasks.create', $analysis) }}" class="btn-cta">
                            <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                            Créer une tâche
                        </a>
                    </div>

                    {{-- Informations générales --}}
                    <div class="card fade-up d2">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-violet">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#7c3aed" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Informations</div>
                                </div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-ico" style="background:#ede9fe;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="#7c3aed" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </div>
                            <div>
                                <div class="info-label">Soumis par</div>
                                <div class="info-value">{{ $analysis->user->name ?? '—' }}</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-ico" style="background:#dbeafe;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                            </div>
                            <div>
                                <div class="info-label">Type de données</div>
                                <div class="info-value">{{ ucfirst($analysis->data_type) }}</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-ico" style="background:#fef9c3;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </div>
                            <div>
                                <div class="info-label">Date de création</div>
                                <div class="info-value">{{ $analysis->created_at->format('d/m/Y') }}</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-ico" style="background:#f0fdf4;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <div class="info-label">Heure</div>
                                <div class="info-value" style="font-family:'JetBrains Mono',monospace; font-size:.82rem;">{{ $analysis->created_at->format('H:i:ss') }}</div>
                            </div>
                        </div>

                        @if($result && $result->source)
                        <div class="info-row">
                            <div class="info-ico" style="background:#f5f3ff;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="#7c3aed" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            </div>
                            <div>
                                <div class="info-label">Source IA</div>
                                <div class="info-value">{{ ucfirst($result->source) }}</div>
                            </div>
                        </div>
                        @endif

                        <div class="info-row">
    <div class="info-ico" style="background:#fef2f2;">
        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24">
            <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
            <line x1="12" y1="9" x2="12" y2="13"/>
            <line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
    </div>
    <div>
        <div class="info-label">Alertes détectées</div>
        <div class="info-value">
            {{ $alertsTotal }}
        </div>
    </div>
</div>

                    </div>

                    {{-- Tâches liées --}}
                    @if($analysis->reviewTasks->count() > 0)
                    <div class="card fade-up d3">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-green">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Tâches liées</div>
                                    <div class="card-subtitle">{{ $analysis->reviewTasks->count() }} tâche(s)</div>
                                </div>
                            </div>
                        </div>

                        @foreach($analysis->reviewTasks->take(5) as $task)
                        @php
                            $tChip = match($task->status ?? '') {
                                'fermée'      => 'chip-green',
                                'en révision' => 'chip-violet',
                                'en cours'    => 'chip-amber',
                                default       => 'chip-blue',
                            };
                        @endphp
                        <div class="timeline-item">
                            <div>
                                <div style="font-size:.82rem; font-weight:700; color:var(--text); margin-bottom:3px;">
                                    <a href="{{ route('auditor.tasks.show', $task) }}" style="color:var(--accent); text-decoration:none;">
                                        {{ Str::limit($task->title, 38) }}
                                    </a>
                                </div>
                                <div style="display:flex; align-items:center; gap:6px; flex-wrap:wrap;">
                                    <span class="chip {{ $tChip }}" style="font-size:.63rem; padding:2px 8px;">{{ ucfirst($task->status) }}</span>
                                    <span style="font-size:.68rem; color:var(--faint);">{{ $task->created_at->format('d/m/Y') }}</span>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        @if($analysis->reviewTasks->count() > 5)
                        <div style="padding:12px 20px; border-top:1px solid var(--border2);">
                            <a href="{{ route('auditor.tasks.index') }}" style="font-size:.78rem; color:var(--accent); font-weight:700; text-decoration:none;">
                                Voir toutes les tâches →
                            </a>
                        </div>
                        @endif
                    </div>
                    @endif

                </div>
            </div>

        </div>
    </main>
</div>

</body>
</html>