<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail de la tâche — SecureCompliance</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        :root{
            --sidebar-w:256px;--bg:#f0f4f9;--surface:#fff;--border:#e2e8f2;--border2:#eef1f7;
            --text:#0f1d35;--muted:#64748b;--faint:#94a3b8;--sidebar-bg:#0d1626;
            --accent:#2563eb;--accent-lt:#eff6ff;--green:#16a34a;--green-lt:#f0fdf4;
            --red:#dc2626;--red-lt:#fef2f2;--amber:#d97706;--amber-lt:#fffbeb;
            --violet:#7c3aed;--violet-lt:#f5f3ff;--orange:#ea580c;--orange-lt:#fff7ed;
            --r:16px;--r-sm:10px;
            --shadow:0 1px 3px rgba(15,29,53,.06),0 8px 24px rgba(15,29,53,.05);
            --shadow-sm:0 1px 2px rgba(15,29,53,.06);
        }
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh;-webkit-font-smoothing:antialiased}
        .layout{display:flex;min-height:100vh}

        /* ── SIDEBAR ── */
        .sidebar{width:var(--sidebar-w);background:var(--sidebar-bg);position:fixed;inset:0 auto 0 0;display:flex;flex-direction:column;z-index:100;border-right:1px solid rgba(255,255,255,.04)}
        .sidebar-head{padding:22px 20px 18px;border-bottom:1px solid rgba(255,255,255,.06)}
        .brand{display:flex;align-items:center;gap:11px;text-decoration:none}
        .brand-ico{width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#2563eb,#1e40af);display:flex;align-items:center;justify-content:center;box-shadow:0 0 18px rgba(37,99,235,.35);flex-shrink:0}
        .brand-name{font-size:.92rem;font-weight:800;color:#f8fafc;line-height:1.1}
        .brand-name small{display:block;font-size:.67rem;font-weight:500;color:#475569;margin-top:2px;letter-spacing:.04em;text-transform:uppercase}
        .sidebar-nav{flex:1;padding:18px 12px;overflow-y:auto}
        .nav-label{font-size:.62rem;font-weight:700;color:#334155;text-transform:uppercase;letter-spacing:.1em;padding:0 10px;margin:14px 0 6px}
        .nav-link{display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:var(--r-sm);color:#94a3b8;text-decoration:none;font-size:.84rem;font-weight:600;margin-bottom:2px;transition:background .15s,color .15s}
        .nav-link svg{flex-shrink:0}
        .nav-link:hover{background:rgba(255,255,255,.06);color:#cbd5e1}
        .nav-link.active{background:rgba(37,99,235,.2);color:#93c5fd;border:1px solid rgba(37,99,235,.25)}
        .nav-pill{margin-left:auto;min-width:22px;height:20px;padding:0 7px;border-radius:999px;background:rgba(37,99,235,.25);color:#93c5fd;font-family:'JetBrains Mono',monospace;font-size:.62rem;font-weight:800;display:flex;align-items:center;justify-content:center}
        .sidebar-foot{padding:14px 12px 16px;border-top:1px solid rgba(255,255,255,.05)}
        .user-block{display:flex;align-items:center;gap:10px;padding:10px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06);border-radius:var(--r-sm);text-decoration:none;margin-bottom:8px;transition:background .2s}
        .user-block:hover{background:rgba(255,255,255,.07)}
        .user-av{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,rgba(37,99,235,.4),rgba(124,58,237,.3));border:1px solid rgba(255,255,255,.1);display:flex;align-items:center;justify-content:center;font-family:'JetBrains Mono',monospace;font-size:.62rem;font-weight:700;color:#93c5fd;flex-shrink:0}
        .user-name{font-size:.82rem;font-weight:700;color:#f1f5f9}
        .user-role{font-size:.65rem;color:#475569;margin-top:1px;text-transform:uppercase;letter-spacing:.06em}
        .logout-btn{width:100%;display:flex;align-items:center;justify-content:center;gap:7px;padding:9px 14px;background:rgba(220,38,38,.1);border:1px solid rgba(220,38,38,.18);border-radius:var(--r-sm);color:#fca5a5;font-size:.8rem;font-weight:700;cursor:pointer;font-family:inherit;transition:background .2s,border-color .2s}
        .logout-btn:hover{background:rgba(220,38,38,.18);border-color:rgba(220,38,38,.35)}

        /* ── CONTENT ── */
        .content{margin-left:var(--sidebar-w);width:calc(100% - var(--sidebar-w));min-height:100vh}

        /* ── TOPBAR ── */
        .topbar{position:sticky;top:0;z-index:50;background:rgba(240,244,249,.92);backdrop-filter:blur(16px);border-bottom:1px solid var(--border);height:58px;display:flex;align-items:center;padding:0 28px;gap:14px}
        .topbar-title{font-size:.92rem;font-weight:800;color:var(--text);line-height:1.1}
        .topbar-breadcrumb{margin-top:2px;display:flex;align-items:center;gap:6px;font-size:.72rem;color:var(--faint);font-weight:600}
        .topbar-breadcrumb a{color:var(--accent);text-decoration:none}
        .topbar-breadcrumb a:hover{text-decoration:underline}
        .topbar-spacer{flex:1}
        .topbar-time{font-family:'JetBrains Mono',monospace;font-size:.72rem;color:var(--faint);background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:5px 11px}
        .live-dot{display:inline-block;width:7px;height:7px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 2px rgba(34,197,94,.25);animation:pulse 2s infinite;vertical-align:middle;margin-right:6px}
        @keyframes pulse{0%,100%{box-shadow:0 0 0 2px rgba(34,197,94,.25)}50%{box-shadow:0 0 0 5px rgba(34,197,94,.10)}}

        /* ── PAGE ── */
        .page-body{padding:28px 28px 72px;max-width:1100px}
        .page-eyebrow{font-family:'JetBrains Mono',monospace;font-size:.65rem;font-weight:600;color:var(--accent);letter-spacing:.1em;text-transform:uppercase;margin-bottom:6px}
        .page-h1{font-size:1.65rem;font-weight:800;color:var(--text);letter-spacing:-.03em;line-height:1.2;margin-bottom:14px}

        /* ── CHIPS ── */
        .chip{display:inline-flex;align-items:center;gap:5px;padding:4px 10px;border-radius:20px;font-size:.68rem;font-weight:800;text-transform:uppercase;letter-spacing:.05em;border:1px solid transparent}
        .chip-dot{width:6px;height:6px;border-radius:50%;flex-shrink:0}
        .chip-blue{background:var(--accent-lt);color:#1e40af;border-color:#bfdbfe}
        .chip-amber{background:var(--amber-lt);color:#92400e;border-color:#fde68a}
        .chip-violet{background:var(--violet-lt);color:#4c1d95;border-color:#ddd6fe}
        .chip-green{background:var(--green-lt);color:#14532d;border-color:#bbf7d0}
        .chip-red{background:var(--red-lt);color:#7f1d1d;border-color:#fecaca}
        .chip-orange{background:var(--orange-lt);color:#7c2d12;border-color:#fed7aa}
        .chip-blue .chip-dot{background:var(--accent)}
        .chip-amber .chip-dot{background:var(--amber)}
        .chip-violet .chip-dot{background:var(--violet)}
        .chip-green .chip-dot{background:var(--green)}
        .chip-red .chip-dot{background:var(--red)}
        .chip-orange .chip-dot{background:var(--orange)}

        /* ── METRIC CARDS ── */
        .metrics-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:20px}
        @media(max-width:800px){.metrics-grid{grid-template-columns:repeat(2,1fr)}}
        .metric-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow-sm);padding:18px 18px 16px;position:relative;overflow:hidden}
        .metric-card::after{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-radius:2px 2px 0 0}
        .mc-blue::after{background:linear-gradient(90deg,#2563eb,#60a5fa)}
        .mc-amber::after{background:linear-gradient(90deg,#d97706,#fbbf24)}
        .mc-green::after{background:linear-gradient(90deg,#16a34a,#4ade80)}
        .mc-violet::after{background:linear-gradient(90deg,#7c3aed,#a78bfa)}
        .mc-orange::after{background:linear-gradient(90deg,#ea580c,#fb923c)}
        .metric-label{font-size:.67rem;font-weight:700;color:var(--faint);text-transform:uppercase;letter-spacing:.08em;margin-bottom:10px}
        .metric-value{font-size:1.6rem;font-weight:800;color:var(--text);letter-spacing:-.03em;line-height:1}
        .metric-sub{font-size:.72rem;color:var(--muted);margin-top:5px}

        /* ── LAYOUT GRID ── */
        .detail-grid{display:grid;grid-template-columns:1fr 300px;gap:18px;align-items:start}
        @media(max-width:960px){.detail-grid{grid-template-columns:1fr}}

        /* ── CARD ── */
        .card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow);margin-bottom:16px;overflow:hidden}
        .card-hd{padding:16px 20px;border-bottom:1px solid var(--border2);display:flex;align-items:center;justify-content:space-between;gap:12px}
        .card-hd-left{display:flex;align-items:center;gap:12px}
        .card-hd-ico{width:34px;height:34px;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .ico-blue{background:#dbeafe}
        .ico-amber{background:#fef9c3}
        .ico-green{background:#dcfce7}
        .ico-red{background:#fee2e2}
        .ico-violet{background:#ede9fe}
        .ico-orange{background:#ffedd5}
        .card-title{font-size:.88rem;font-weight:700;color:var(--text)}
        .card-subtitle{font-size:.73rem;color:var(--muted);margin-top:1px}
        .card-body{padding:20px}

        /* ── FLASH ── */
        .flash-success{display:flex;align-items:center;gap:10px;padding:13px 16px;margin-bottom:20px;border-radius:var(--r-sm);background:var(--green-lt);border:1px solid #bbf7d0;color:var(--green);font-size:.84rem;font-weight:700}

        /* ── HEADER TASK ── */
        .task-id-badge{font-family:'JetBrains Mono',monospace;font-size:.65rem;font-weight:700;color:var(--accent);letter-spacing:.12em;text-transform:uppercase;background:var(--accent-lt);border:1px solid #bfdbfe;padding:3px 9px;border-radius:6px;display:inline-block;margin-bottom:12px}
        .meta-chips{display:flex;flex-wrap:wrap;gap:8px;align-items:center}

        /* ── TEXT BLOCKS ── */
        .text-block{font-size:.875rem;color:#334155;line-height:1.75;padding:16px;background:#f8fafc;border:1px solid var(--border2);border-radius:var(--r-sm);white-space:pre-wrap}
        .text-block-orange{font-size:.875rem;color:#7c2d12;line-height:1.75;padding:16px;background:var(--orange-lt);border:1px solid #fed7aa;border-radius:var(--r-sm);white-space:pre-wrap}
        .text-block-amber{font-size:.875rem;color:#78350f;line-height:1.75;padding:16px;background:var(--amber-lt);border:1px solid #fde68a;border-radius:var(--r-sm);white-space:pre-wrap}
        .text-block-blue{font-size:.875rem;color:#1e40af;line-height:1.75;padding:16px;background:var(--accent-lt);border:1px solid #bfdbfe;border-radius:var(--r-sm);white-space:pre-wrap}
        .text-block-green{font-size:.875rem;color:#166534;line-height:1.75;padding:16px;background:var(--green-lt);border:1px solid #bbf7d0;border-radius:var(--r-sm);white-space:pre-wrap}

        /* ── FORM ── */
        .form-label{display:block;font-size:.8rem;font-weight:700;color:var(--text);margin-bottom:8px}
        .form-hint{font-size:.74rem;color:var(--muted);margin-bottom:10px;line-height:1.5}
        .form-textarea{width:100%;padding:13px 15px;border:1.5px solid var(--border);border-radius:var(--r-sm);font-family:'Plus Jakarta Sans',sans-serif;font-size:.84rem;color:var(--text);background:var(--bg);resize:vertical;transition:border-color .15s,box-shadow .15s;outline:none;line-height:1.6}
        .form-textarea:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(37,99,235,.12);background:var(--surface)}
        .form-textarea::placeholder{color:var(--faint)}
        .form-error{font-size:.75rem;color:var(--red);margin-top:5px;font-weight:600}

        /* ── BUTTONS ── */
        .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 20px;border-radius:var(--r-sm);font-size:.84rem;font-weight:700;cursor:pointer;border:none;font-family:inherit;text-decoration:none;transition:background .2s,box-shadow .2s,transform .1s}
        .btn:active{transform:translateY(1px)}
        .btn-primary{background:var(--accent);color:#fff;box-shadow:0 1px 3px rgba(37,99,235,.3)}
        .btn-primary:hover{background:#1d4ed8;box-shadow:0 4px 14px rgba(37,99,235,.4)}
        .btn-success{background:var(--green);color:#fff;box-shadow:0 1px 3px rgba(22,163,74,.3)}
        .btn-success:hover{background:#15803d;box-shadow:0 4px 14px rgba(22,163,74,.4)}
        .btn-return{display:inline-flex;align-items:center;gap:8px;padding:9px 14px;border-radius:var(--r-sm);background:var(--surface);border:1px solid var(--border);color:var(--text);font-size:.82rem;font-weight:700;text-decoration:none;box-shadow:0 1px 3px rgba(15,23,42,.05);transition:.2s}
        .btn-return:hover{background:#f8fafc;border-color:#cbd5e1}

        /* ── INFO PANEL (sidebar) ── */
        .info-row{display:flex;align-items:flex-start;gap:12px;padding:13px 20px;border-bottom:1px solid var(--border2)}
        .info-row:last-child{border-bottom:none}
        .info-ico{width:28px;height:28px;border-radius:7px;display:flex;align-items:center;justify-content:center;flex-shrink:0;margin-top:1px}
        .info-label{font-size:.7rem;font-weight:600;color:var(--faint);margin-bottom:3px;text-transform:uppercase;letter-spacing:.05em}
        .info-value{font-size:.84rem;font-weight:600;color:var(--text)}

        /* ── STATUS BANNERS ── */
        .banner{display:flex;align-items:flex-start;gap:14px;padding:18px 20px;border-radius:var(--r);margin-bottom:16px}
        .banner.blue{background:var(--accent-lt);border:1px solid #bfdbfe}
        .banner.green{background:var(--green-lt);border:1px solid #bbf7d0}
        .banner-ico{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .banner.blue  .banner-ico{background:#dbeafe;color:var(--accent)}
        .banner.green .banner-ico{background:#dcfce7;color:var(--green)}
        .banner-title{font-size:.9rem;font-weight:800;margin-bottom:4px}
        .banner.blue  .banner-title{color:#1e40af}
        .banner.green .banner-title{color:#166534}
        .banner-sub{font-size:.79rem;line-height:1.55}
        .banner.blue  .banner-sub{color:#3b82f6}
        .banner.green .banner-sub{color:#16a34a}

        /* ── TIMELINE COMMENTS ── */
        .timeline{display:flex;flex-direction:column;gap:0}
        .tl-item{display:flex;gap:12px;padding:14px 20px;border-bottom:1px solid var(--border2);position:relative}
        .tl-item:last-child{border-bottom:none}
        .tl-dot{width:30px;height:30px;border-radius:50%;flex-shrink:0;display:flex;align-items:center;justify-content:center;margin-top:2px}
        .tl-dot.analyst{background:#eff6ff;border:1.5px solid #bfdbfe;color:var(--accent)}
        .tl-dot.auditor{background:#f5f3ff;border:1.5px solid #ddd6fe;color:var(--violet)}
        .tl-body{flex:1}
        .tl-meta{display:flex;align-items:center;gap:8px;margin-bottom:6px;flex-wrap:wrap}
        .tl-role{font-size:.7rem;font-weight:800;text-transform:uppercase;letter-spacing:.06em}
        .tl-role.analyst{color:var(--accent)}
        .tl-role.auditor{color:var(--violet)}
        .tl-date{font-family:'JetBrains Mono',monospace;font-size:.67rem;color:var(--faint);margin-left:auto}
        .tl-msg{font-size:.84rem;color:var(--text);line-height:1.65;white-space:pre-wrap}

        /* ── CTA CARD ── */
        .cta-card{background:linear-gradient(135deg,#1e3a8a,#1e40af);border:1px solid #2563eb;border-radius:var(--r);padding:20px;margin-bottom:16px}
        .cta-title{font-size:.88rem;font-weight:800;color:#fff;margin-bottom:4px}
        .cta-desc{font-size:.76rem;color:#93c5fd;margin-bottom:14px;line-height:1.5}
        .btn-cta{display:flex;align-items:center;justify-content:center;gap:7px;width:100%;padding:10px 16px;border-radius:var(--r-sm);background:#fff;color:#1e40af;font-size:.82rem;font-weight:800;text-decoration:none;border:none;cursor:pointer;font-family:inherit;transition:background .15s,transform .1s}
        .btn-cta:hover{background:#eff6ff;transform:translateY(-1px)}

        /* ── ANIM ── */
        @keyframes fadeUp{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:translateY(0)}}
        .fade-up{animation:fadeUp .3s ease both}
        .d1{animation-delay:.05s}.d2{animation-delay:.10s}.d3{animation-delay:.15s}.d4{animation-delay:.20s}.d5{animation-delay:.25s}

        /* ── DIVIDER ── */
        .section-divider{display:flex;align-items:center;gap:12px;margin:4px 0 18px}
        .section-divider-line{flex:1;height:1px;background:var(--border2)}
        .section-divider-label{font-family:'JetBrains Mono',monospace;font-size:.63rem;font-weight:700;color:var(--faint);text-transform:uppercase;letter-spacing:.08em}

        @media(max-width:1000px){.sidebar{display:none}.content{margin-left:0;width:100%}}
    </style>
</head>

@php
    $isReturned = $task->status === 'en cours' && !empty($task->admin_feedback);
    $backRoute  = $isReturned ? route('analyst.tasks.returned') : route('analyst.tasks.index');

    $priorityChip = match(strtolower($task->priority ?? '')) {
        'haute'   => 'chip-red',
        'moyenne' => 'chip-amber',
        default   => 'chip-green',
    };

    $statusChip = match($task->status ?? '') {
        'ouverte'     => 'chip-blue',
        'en cours'    => 'chip-amber',
        'en révision' => 'chip-violet',
        'validée'     => 'chip-green',
        'fermée'      => 'chip-green',
        default       => 'chip-blue',
    };

    $statusMc = match($task->status ?? '') {
        'ouverte'     => 'mc-blue',
        'en cours'    => 'mc-amber',
        'en révision' => 'mc-violet',
        'validée'     => 'mc-green',
        'fermée'      => 'mc-green',
        default       => 'mc-blue',
    };

    $priorityMc = match(strtolower($task->priority ?? '')) {
        'haute'   => 'mc-orange',
        'moyenne' => 'mc-amber',
        default   => 'mc-green',
    };
@endphp

<body>
<div class="layout">

    {{-- ══════════════════ SIDEBAR ══════════════════ --}}
    <aside class="sidebar">
        <div class="sidebar-head">
            <a href="{{ route('dashboard') }}" class="brand">
                <div class="brand-ico">
                    <svg width="18" height="18" fill="none" stroke="#fff" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <div class="brand-name">SecureCompliance<small>Analyst Console</small></div>
            </a>
        </div>

        <nav class="sidebar-nav">
            <p class="nav-label">Navigation</p>

            <a href="{{ route('dashboard') }}" class="nav-link">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Tableau de bord
            </a>

            <a href="{{ route('analyst.tasks.index') }}" class="nav-link active">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Mes tâches
            </a>

            <a href="{{ route('analyses.index') }}" class="nav-link">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Analyses
            </a>

            <a href="{{ route('analyst.alerts.index') }}" class="nav-link">
                <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                Alertes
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
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    {{-- ══════════════════ CONTENT ══════════════════ --}}
    <main class="content">

        {{-- TOPBAR --}}
        <div class="topbar">
            <div>
                <div class="topbar-title">Détail de la tâche</div>
                <div class="topbar-breadcrumb">
                    <a href="{{ $backRoute }}">{{ $isReturned ? 'Tâches renvoyées' : 'Mes tâches' }}</a>
                    <span>/</span>
                    <span>{{ \Illuminate\Support\Str::limit($task->title, 45) }}</span>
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
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- ── PAGE HEADER ── --}}
            <div class="fade-up d1" style="display:flex;justify-content:space-between;align-items:flex-start;gap:20px;flex-wrap:wrap;margin-bottom:24px">
                <div>
                    <div class="page-eyebrow">Tâche de révision · Analyste</div>
                    <h1 class="page-h1">{{ $task->title }}</h1>
                    <div class="meta-chips">

                        

                        @if($isReturned)
                            <span class="chip chip-orange">
                                <span class="chip-dot"></span>
                                Correction demandée
                            </span>
                        @endif
                    </div>
                </div>
                <a href="{{ $backRoute }}" class="btn-return">
                    ← {{ $isReturned ? 'Retour aux renvoyées' : 'Retour aux tâches' }}
                </a>
            </div>

            {{-- ── METRIC CARDS ── --}}
            <div class="metrics-grid fade-up d2">
                <div class="metric-card {{ $priorityMc }}">
                    <div class="metric-label">Priorité</div>
                    <div style="margin-top:10px">
                        <span class="chip {{ $priorityChip }}">
                            <span class="chip-dot"></span>{{ ucfirst($task->priority) }}
                        </span>
                    </div>
                    <div class="metric-sub">Niveau assigné par l'auditeur</div>
                </div>

                <div class="metric-card {{ $statusMc }}">
                    <div class="metric-label">Statut</div>
                    <div style="margin-top:10px">
                        <span class="chip {{ $statusChip }}">
                            <span class="chip-dot"></span>{{ ucfirst($task->status) }}
                        </span>
                    </div>
                    <div class="metric-sub">État actuel du traitement</div>
                </div>

                <div class="metric-card mc-violet">
                    <div class="metric-label">Assignée par</div>
                    <div class="metric-value" style="font-size:1rem;margin-top:8px">{{ $task->creator->name ?? '—' }}</div>
                    <div class="metric-sub">{{ $task->created_at->format('d/m/Y à H:i') }}</div>
                </div>

                <div class="metric-card mc-blue">
                    <div class="metric-label">Mise à jour</div>
                    <div class="metric-value" style="font-size:1rem;margin-top:8px">{{ $task->updated_at->diffForHumans() }}</div>
                    <div class="metric-sub">{{ $task->updated_at->format('d/m/Y à H:i') }}</div>
                </div>
            </div>

            {{-- ── MAIN GRID ── --}}
            <div class="detail-grid">

                {{-- ════ COLONNE GAUCHE ════ --}}
                <div>

                    {{-- Analyse concernée --}}
                    <div class="card fade-up d2">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-blue">
                                    <svg width="14" height="14" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Analyse concernée</div>
                                    <div class="card-subtitle">Données sources de cette tâche</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($task->analysis)
                                <a href="{{ route('analyses.show', $task->analysis) }}"
                                   style="display:flex;align-items:center;gap:14px;padding:16px;background:var(--accent-lt);border:1px solid #bfdbfe;border-radius:var(--r-sm);text-decoration:none;transition:.15s"
                                   onmouseover="this.style.background='#dbeafe'" onmouseout="this.style.background='var(--accent-lt)'">
                                    <div style="width:40px;height:40px;border-radius:10px;background:linear-gradient(135deg,#2563eb,#1e40af);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        <svg width="16" height="16" fill="none" stroke="#fff" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                    </div>
                                    <div>
                                        <div style="font-size:.88rem;font-weight:700;color:var(--accent)">{{ $task->analysis->title }}</div>
                                        <div style="font-size:.72rem;color:var(--muted);margin-top:2px">Cliquer pour consulter le détail complet →</div>
                                    </div>
                                </a>
                            @else
                                <p style="font-size:.84rem;color:var(--faint)">Analyse supprimée ou introuvable.</p>
                            @endif
                        </div>
                    </div>

                    {{-- Commentaire de l'auditeur --}}
                    <div class="card fade-up d3">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                @if($isReturned)
                                    <div class="card-hd-ico ico-orange">
                                        <svg width="14" height="14" fill="none" stroke="#ea580c" stroke-width="2" viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-4.95"/></svg>
                                    </div>
                                    <div>
                                        <div class="card-title">Tâche renvoyée pour correction</div>
                                        <div class="card-subtitle">Commentaire de l'auditeur + demande initiale</div>
                                    </div>
                                @else
                                    <div class="card-hd-ico ico-amber">
                                        <svg width="14" height="14" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                    </div>
                                    <div>
                                        <div class="card-title">Demande de l'auditeur</div>
                                        <div class="card-subtitle">Instructions à traiter</div>
                                    </div>
                                @endif
                            </div>
                            @if($isReturned)
                                <span class="chip chip-orange" style="font-size:.63rem"><span class="chip-dot"></span>Renvoyée</span>
                            @endif
                        </div>
                        <div class="card-body" style="display:flex;flex-direction:column;gap:12px">
                            @if($isReturned)
                                <div>
                                    <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#ea580c;margin-bottom:8px;display:flex;align-items:center;gap:6px">
                                        <svg width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-4.95"/></svg>
                                        Dernier commentaire de renvoi
                                    </div>
                                    <div class="text-block-orange">{{ $task->admin_feedback }}</div>
                                </div>
                                <div>
                                    <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:var(--muted);margin-bottom:8px">Demande initiale</div>
                                    <div class="text-block">{{ $task->description }}</div>
                                </div>
                            @else
                                <div class="text-block-amber">{{ $task->description }}</div>
                            @endif
                        </div>
                    </div>

                    {{-- Dernière réponse envoyée --}}
                    @if($task->analyst_response)
                        <div class="card fade-up d3">
                            <div class="card-hd">
                                <div class="card-hd-left">
                                    <div class="card-hd-ico ico-green">
                                        <svg width="14" height="14" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                    </div>
                                    <div>
                                        <div class="card-title">Dernière réponse envoyée</div>
                                        <div class="card-subtitle">Votre réponse transmise à l'auditeur</div>
                                    </div>
                                </div>
                                <span class="chip chip-green" style="font-size:.63px"><span class="chip-dot"></span>Soumise</span>
                            </div>
                            <div class="card-body">
                                <div class="text-block-green">{{ $task->analyst_response }}</div>
                            </div>
                        </div>
                    @endif

                    {{-- ════ ACTIONS SELON STATUT ════ --}}

                    @if($task->status === 'ouverte')
                        <div class="section-divider">
                            <div class="section-divider-line"></div>
                            <span class="section-divider-label">Action requise</span>
                            <div class="section-divider-line"></div>
                        </div>

                        <div class="card fade-up d4">
                            <div class="card-hd">
                                <div class="card-hd-left">
                                    <div class="card-hd-ico ico-blue">
                                        <svg width="14" height="14" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                    </div>
                                    <div>
                                        <div class="card-title">Commencer le traitement</div>
                                        <div class="card-subtitle">La tâche passera en statut "En cours"</div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <p style="font-size:.84rem;color:var(--muted);margin-bottom:18px;line-height:1.65">
                                    Cette tâche vous a été assignée et attend d'être prise en charge.
                                    Cliquez ci-dessous pour commencer votre analyse et informer l'auditeur que vous traitez cette demande.
                                </p>
                                <form method="POST" action="{{ route('analyst.tasks.start', $task) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-primary">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polygon points="5 3 19 12 5 21 5 3"/></svg>
                                        Commencer le traitement
                                    </button>
                                </form>
                            </div>
                        </div>

                    @elseif($task->status === 'en cours')
                        <div class="section-divider">
                            <div class="section-divider-line"></div>
                            <span class="section-divider-label">{{ $isReturned ? 'Nouvelle correction' : 'Votre réponse' }}</span>
                            <div class="section-divider-line"></div>
                        </div>

                        <div class="card fade-up d4">
                            <div class="card-hd">
                                <div class="card-hd-left">
                                    <div class="card-hd-ico ico-{{ $isReturned ? 'orange' : 'green' }}">
                                        <svg width="14" height="14" fill="none" stroke="{{ $isReturned ? '#ea580c' : '#16a34a' }}" stroke-width="2" viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                    </div>
                                    <div>
                                        <div class="card-title">{{ $isReturned ? 'Nouvelle réponse analyste' : 'Réponse analyste' }}</div>
                                        <div class="card-subtitle">{{ $isReturned ? 'Expliquez la correction supplémentaire' : 'Décrivez les actions correctives effectuées' }}</div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                @if($isReturned)
                                    <div class="text-block-orange" style="margin-bottom:18px;font-size:.8rem">
                                        <strong style="display:block;margin-bottom:4px">⚠ Rappel :</strong>
                                        L'auditeur a renvoyé cette tâche pour correction. Prenez en compte son commentaire ci-dessus avant de soumettre votre nouvelle réponse.
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('analyst.tasks.submit', $task) }}">
                                    @csrf
                                    @method('PATCH')

                                    <div style="margin-bottom:18px">
                                        <label class="form-label">Votre commentaire pour l'auditeur</label>
                                        <p class="form-hint">
                                            {{ $isReturned
                                                ? 'Décrivez précisément la correction supplémentaire effectuée suite au renvoi.'
                                                : 'Décrivez les actions correctives mises en place, les vérifications effectuées et les conclusions.' }}
                                        </p>
                                        <textarea
                                            name="analyst_response"
                                            rows="8"
                                            required
                                            class="form-textarea"
                                            placeholder="{{ $isReturned ? 'Ex : Suite au renvoi, j\'ai vérifié... la correction effectuée est...' : 'Ex : J\'ai vérifié les mesures de protection contre... Les actions effectuées sont...' }}"
                                        >{{ old('analyst_response') }}</textarea>
                                        @error('analyst_response')
                                            <p class="form-error">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-success">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                                        Envoyer en révision
                                    </button>
                                </form>
                            </div>
                        </div>

                    @elseif($task->status === 'en révision')
                        <div class="banner blue fade-up d4">
                            <div class="banner-ico">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                            </div>
                            <div>
                                <div class="banner-title">En cours de révision par l'auditeur</div>
                                <div class="banner-sub">Votre réponse a été transmise. En attente de validation ou de retour de l'auditeur.</div>
                            </div>
                        </div>

                    @elseif($task->status === 'validée')
                        <div class="banner green fade-up d4">
                            <div class="banner-ico">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                            </div>
                            <div>
                                <div class="banner-title">Tâche validée par l'auditeur</div>
                                <div class="banner-sub">Votre réponse a été approuvée. En attente de clôture définitive.</div>
                            </div>
                        </div>

                    @elseif($task->status === 'fermée')
                        <div class="banner green fade-up d4">
                            <div class="banner-ico">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            </div>
                            <div>
                                <div class="banner-title">Tâche validée et clôturée</div>
                                <div class="banner-sub">Cette tâche a été validée et clôturée définitivement par l'auditeur. Aucune action supplémentaire requise.</div>
                            </div>
                        </div>
                    @endif

                </div>{{-- /colonne gauche --}}

                {{-- ════ COLONNE DROITE ════ --}}
                <div>

                    {{-- CTA analyse --}}
                    

                    {{-- Informations tâche --}}
                    <div class="card fade-up d2">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-violet">
                                    <svg width="14" height="14" fill="none" stroke="#7c3aed" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                </div>
                                <div><div class="card-title">Informations</div></div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-ico" style="background:#ede9fe">
                                <svg width="13" height="13" fill="none" stroke="#7c3aed" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </div>
                            <div>
                                <div class="info-label">Assignée par</div>
                                <div class="info-value">{{ $task->creator->name ?? '—' }}</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-ico" style="background:#fef9c3">
                                <svg width="13" height="13" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                            </div>
                            <div>
                                <div class="info-label">Créée le</div>
                                <div class="info-value">{{ $task->created_at->format('d/m/Y') }}</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-ico" style="background:#f0fdf4">
                                <svg width="13" height="13" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            </div>
                            <div>
                                <div class="info-label">Heure de création</div>
                                <div class="info-value" style="font-family:'JetBrains Mono',monospace;font-size:.82rem">{{ $task->created_at->format('H:i:ss') }}</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-ico" style="background:#dbeafe">
                                <svg width="13" height="13" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><polyline points="23 4 23 10 17 10"/><path d="M20.49 15a9 9 0 1 1-2.12-9.36L23 10"/></svg>
                            </div>
                            <div>
                                <div class="info-label">Dernière mise à jour</div>
                                <div class="info-value">{{ $task->updated_at->format('d/m/Y à H:i') }}</div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="info-ico" style="background:#fee2e2">
                                <svg width="13" height="13" fill="none" stroke="#dc2626" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                            </div>
                            <div>
                                <div class="info-label">Priorité</div>
                                <div class="info-value">{{ ucfirst($task->priority) }}</div>
                            </div>
                        </div>
                    </div>

                    
                     

                </div>{{-- /colonne droite --}}
            </div>{{-- /detail-grid --}}

        </div>{{-- /page-body --}}
    </main>
</div>{{-- /layout --}}
</body>
</html>