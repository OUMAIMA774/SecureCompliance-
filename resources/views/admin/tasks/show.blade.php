<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail tâche — SecureCompliance</title>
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
        .nav-section-label { font-size: .63rem; font-weight: 700; color: #334155; text-transform: uppercase; letter-spacing: .1em; padding: 0 8px; margin-bottom: 8px; }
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
        .logout-btn {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 7px;
            padding: 9px 14px; border-radius: var(--r-sm);
            background: rgba(220,38,38,.1); border: 1px solid rgba(220,38,38,.18);
            color: #fca5a5; font-size: .8rem; font-weight: 700;
            cursor: pointer; font-family: inherit; transition: background .2s, border-color .2s;
        }
        .logout-btn:hover { background: rgba(220,38,38,.18); border-color: rgba(220,38,38,.35); }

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

        .chip-open     { background: var(--accent-lt); color: #1e40af; border-color: #bfdbfe; }
        .chip-open     .chip-dot { background: var(--accent); }
        .chip-pending  { background: var(--amber-lt);  color: #92400e; border-color: #fde68a; }
        .chip-pending  .chip-dot { background: var(--amber); }
        .chip-closed   { background: var(--green-lt);  color: #14532d; border-color: #bbf7d0; }
        .chip-closed   .chip-dot { background: var(--green); }
        .chip-rejected { background: var(--red-lt);    color: #7f1d1d; border-color: #fecaca; }
        .chip-rejected .chip-dot { background: var(--red); }
        .chip-high     { background: var(--red-lt);    color: #7f1d1d; border-color: #fecaca; }
        .chip-medium   { background: var(--amber-lt);  color: #92400e; border-color: #fde68a; }
        .chip-low      { background: var(--green-lt);  color: #14532d; border-color: #bbf7d0; }
        .chip-user     { background: var(--violet-lt); color: #4c1d95; border-color: #ddd6fe; }
        .chip-count    { background: var(--accent-lt); color: #1e40af; border-color: #bfdbfe; }

        /* ── GRID ── */
        .detail-grid { display: grid; grid-template-columns: 1fr 300px; gap: 18px; align-items: start; }
        @media (max-width: 960px) { .detail-grid { grid-template-columns: 1fr; } }

        /* ── CARD ── */
        .card {
            background: var(--surface); border: 1px solid var(--border);
            border-radius: var(--r); box-shadow: var(--shadow);
            overflow: hidden; margin-bottom: 16px;
        }
        .card:last-child { margin-bottom: 0; }

        .card-hd {
            display: flex; align-items: center; justify-content: space-between;
            padding: 14px 18px; border-bottom: 1px solid var(--border2);
        }
        .card-hd-left { display: flex; align-items: center; gap: 10px; }
        .card-hd-ico {
            width: 30px; height: 30px; border-radius: 8px;
            display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .ico-blue   { background: var(--accent-lt); }
        .ico-amber  { background: var(--amber-lt); }
        .ico-violet { background: var(--violet-lt); }
        .ico-green  { background: var(--green-lt); }
        .ico-slate  { background: #f1f5f9; }

        .card-title    { font-size: .88rem; font-weight: 800; color: var(--text); }
        .card-subtitle { font-size: .72rem; color: var(--muted); margin-top: 2px; }
        .card-body { padding: 18px; }

        /* ── TEXT BLOCK ── */
        .text-block {
            background: var(--bg); border: 1px solid var(--border2);
            border-radius: var(--r-sm); padding: 16px 18px;
            color: var(--text); font-size: .875rem; line-height: 1.75;
            white-space: pre-line; min-height: 80px;
        }
        .text-block-empty { color: var(--faint); font-style: italic; }

        /* ── ANALYSIS LINK ── */
        .analysis-ref {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 14px; background: var(--accent-lt);
            border: 1px solid #bfdbfe; border-radius: var(--r-sm);
            text-decoration: none; transition: background .15s, border-color .15s;
        }
        .analysis-ref:hover { background: #dbeafe; border-color: #93c5fd; }
        .analysis-ref-ico {
            width: 32px; height: 32px; border-radius: 8px;
            background: #dbeafe; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
        }
        .analysis-ref-name { font-size: .85rem; font-weight: 700; color: #1e3a8a; }
        .analysis-ref-sub  { font-size: .70rem; color: #3b82f6; margin-top: 1px; }
        .analysis-ref-arr  { margin-left: auto; color: #3b82f6; }

        /* ── TIMELINE ── */
        .timeline { padding: 4px 0; }
        .tl-item {
            display: flex; gap: 14px; padding: 14px 18px;
            border-bottom: 1px solid var(--border2); transition: background .12s;
        }
        .tl-item:last-child { border-bottom: none; }
        .tl-item:hover { background: #f8fafd; }

        .tl-avatar {
            width: 34px; height: 34px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'JetBrains Mono', monospace; font-size: .60rem; font-weight: 700;
            flex-shrink: 0; margin-top: 1px;
        }
        .tl-av-analyst { background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe; }
        .tl-av-auditor { background: #fef3c7; color: #92400e; border: 1px solid #fde68a; }
        .tl-av-admin   { background: var(--violet-lt); color: #4c1d95; border: 1px solid #ddd6fe; }

        .tl-body { flex: 1; min-width: 0; }
        .tl-meta { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; flex-wrap: wrap; }
        .tl-role { font-size: .72rem; font-weight: 800; color: var(--text); text-transform: capitalize; }
        .tl-name { font-size: .72rem; color: var(--muted); font-weight: 600; }
        .tl-sep  { color: var(--border); }
        .tl-time { font-family: 'JetBrains Mono', monospace; font-size: .62rem; color: var(--faint); margin-left: auto; }
        .tl-message { font-size: .845rem; color: var(--text); line-height: 1.7; white-space: pre-line; }

        /* ── META LIST ── */
        .meta-list { padding: 6px 0; }
        .meta-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 11px 18px; border-bottom: 1px solid var(--border2); gap: 14px;
        }
        .meta-row:last-child { border-bottom: none; }
        .meta-label { font-size: .72rem; font-weight: 700; color: var(--faint); text-transform: uppercase; letter-spacing: .06em; white-space: nowrap; }
        .meta-val   { font-size: .82rem; font-weight: 700; color: var(--text); text-align: right; }
        .meta-mono  { font-family: 'JetBrains Mono', monospace; font-size: .73rem; }

        /* ── ACTIVITY ENTRIES ── */
        .activity-list { padding: 6px 0; }
        .activity-entry {
            display: flex; align-items: center; gap: 10px;
            padding: 10px 18px; border-bottom: 1px solid var(--border2);
        }
        .activity-entry:last-child { border-bottom: none; }
        .activity-dot { width: 6px; height: 6px; border-radius: 50%; flex-shrink: 0; }
        .activity-text { font-size: .78rem; color: var(--muted); flex: 1; }
        .activity-text strong { color: var(--text); font-weight: 700; }
        .activity-time { font-family: 'JetBrains Mono', monospace; font-size: .62rem; color: var(--faint); }

        /* ── BACK LINK ── */
        .back-link {
            display: flex; align-items: center; gap: 8px;
            padding: 11px 16px; background: var(--surface);
            border: 1px solid var(--border); border-radius: var(--r-sm);
            text-decoration: none; font-size: .82rem; font-weight: 700; color: var(--muted);
            box-shadow: var(--shadow-sm); transition: border-color .15s, color .15s;
        }
        .back-link:hover { border-color: var(--accent); color: var(--accent); }

        /* ── EMPTY STATE ── */
        .empty-state { padding: 32px 18px; text-align: center; color: var(--faint); font-size: .82rem; }
        .empty-state svg { margin: 0 auto 10px; display: block; opacity: .3; }

        /* ── ANIMATIONS ── */
        .fade-up { animation: fadeUp .4s ease both; }
        .d1 { animation-delay: .05s; }
        .d2 { animation-delay: .10s; }
        .d3 { animation-delay: .15s; }
        .d4 { animation-delay: .20s; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        @media (max-width: 640px) {
            .sidebar { display: none; }
            .content { margin-left: 0; width: 100%; }
            .page-body { padding: 20px 16px 60px; }
        }
    </style>
</head>
<body>
<div class="layout">

    {{-- ══════════ SIDEBAR ══════════ --}}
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

    {{-- ══════════ CONTENT ══════════ --}}
    <main class="content">

        {{-- Topbar --}}
        <div class="topbar">
            <span class="topbar-title">Détail de la tâche</span>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </div>

        <div class="page-body">

            {{-- Résolution des statuts --}}
            @php
                $statusMap = [
                    'open'     => ['class' => 'chip-open',     'label' => 'Ouverte'],
                    'pending'  => ['class' => 'chip-pending',  'label' => 'En attente'],
                    'closed'   => ['class' => 'chip-closed',   'label' => 'Clôturée'],
                    'rejected' => ['class' => 'chip-rejected', 'label' => 'Rejetée'],
                ];
                $statusInfo = $statusMap[$task->status] ?? ['class' => 'chip-open', 'label' => ucfirst($task->status)];

                $priorityMap = [
                    'high'   => ['class' => 'chip-high',   'label' => 'Priorité haute'],
                    'medium' => ['class' => 'chip-medium', 'label' => 'Priorité moyenne'],
                    'low'    => ['class' => 'chip-low',    'label' => 'Priorité basse'],
                ];
                $priorityInfo = $priorityMap[$task->priority] ?? ['class' => 'chip-medium', 'label' => ucfirst($task->priority)];
            @endphp

            {{-- En-tête de page --}}
            <div class="page-header fade-up d1">
                <div class="page-eyebrow">Tâche · Consultation administrateur</div>
                <h1 class="page-h1">{{ $task->title }}</h1>
                <div class="meta-chips">
                    <span class="chip {{ $statusInfo['class'] }}">
                        <span class="chip-dot"></span>
                        {{ $statusInfo['label'] }}
                    </span>
                    <span class="chip {{ $priorityInfo['class'] }}">
                        {{ $priorityInfo['label'] }}
                    </span>
                    <span class="chip chip-user">
                        {{ $task->assignedUser->name ?? 'Utilisateur supprimé' }}
                    </span>
                </div>
            </div>

            {{-- Grille principale --}}
            <div class="detail-grid">

                {{-- ── Colonne gauche : contenu ── --}}
                <div>

                    {{-- Analyse associée --}}
                    <div class="card fade-up d2">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-blue">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Analyse associée</div>
                                    <div class="card-subtitle">Dossier d'origine de cette tâche</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($task->analysis)
                                <a href="{{ route('admin.analyses.show', $task->analysis) }}" class="analysis-ref">
                                    <div class="analysis-ref-ico">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                    </div>
                                    <div>
                                        <div class="analysis-ref-name">{{ $task->analysis->title }}</div>
                                        <div class="analysis-ref-sub">Voir l'analyse complète →</div>
                                    </div>
                                    <div class="analysis-ref-arr">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="9 18 15 12 9 6"/></svg>
                                    </div>
                                </a>
                            @else
                                <div class="text-block text-block-empty">Analyse supprimée ou non disponible.</div>
                            @endif
                        </div>
                    </div>

                    {{-- Demande initiale --}}
                    <div class="card fade-up d2">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-amber">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Demande initiale</div>
                                    <div class="card-subtitle">Commentaire ou remarque de départ</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="text-block">{{ $task->description }}</div>
                        </div>
                    </div>

                    {{-- Réponse analyste (conditionnelle) --}}
                    @if($task->analyst_response)
                        <div class="card fade-up d3">
                            <div class="card-hd">
                                <div class="card-hd-left">
                                    <div class="card-hd-ico ico-blue">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                    </div>
                                    <div>
                                        <div class="card-title">Réponse de l'analyste</div>
                                        <div class="card-subtitle">Réponse transmise par l'analyste assigné</div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="text-block">{{ $task->analyst_response }}</div>
                            </div>
                        </div>
                    @endif

                    {{-- Commentaire après renvoi (conditionnel) --}}
                    @if($task->admin_feedback)
                        <div class="card fade-up d3">
                            <div class="card-hd">
                                <div class="card-hd-left">
                                    <div class="card-hd-ico ico-violet">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#7c3aed" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                    </div>
                                    <div>
                                        <div class="card-title">Commentaire après renvoi</div>
                                        <div class="card-subtitle">Retour administrateur suite au renvoi</div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="text-block">{{ $task->admin_feedback }}</div>
                            </div>
                        </div>
                    @endif

                    
                </div>{{-- fin colonne gauche --}}

                {{-- ── Colonne droite : méta-infos ── --}}
                <div>

                    {{-- Informations clés --}}
                    <div class="card fade-up d2">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-slate">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                </div>
                                <div class="card-title">Informations</div>
                            </div>
                        </div>
                        <div class="meta-list">
                            <div class="meta-row">
                                <span class="meta-label">Statut</span>
                                <span class="chip {{ $statusInfo['class'] }}" style="font-size:.65rem;">
                                    <span class="chip-dot"></span>{{ $statusInfo['label'] }}
                                </span>
                            </div>
                            <div class="meta-row">
                                <span class="meta-label">Priorité</span>
                                <span class="chip {{ $priorityInfo['class'] }}" style="font-size:.65rem;">{{ $priorityInfo['label'] }}</span>
                            </div>
                            <div class="meta-row">
                                <span class="meta-label">Analyste</span>
                                <span class="meta-val">{{ $task->assignedUser->name ?? '—' }}</span>
                            </div>
                            <div class="meta-row">
                                <span class="meta-label">Créée le</span>
                                <span class="meta-val meta-mono">{{ $task->created_at->format('d/m/Y') }}</span>
                            </div>
                            <div class="meta-row">
                                <span class="meta-label">Mise à jour</span>
                                <span class="meta-val meta-mono">{{ $task->updated_at->format('d/m/Y · H:i') }}</span>
                            </div>
                            @if($task->due_date ?? false)
                                <div class="meta-row">
                                    <span class="meta-label">Échéance</span>
                                    <span class="meta-val meta-mono">{{ \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') }}</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Résumé de traitement --}}
                    <div class="card fade-up d2">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-green">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Résumé de traitement</div>
                                    <div class="card-subtitle">État actuel de la tâche</div>
                                </div>
                            </div>
                        </div>
                        <div class="meta-list">
                            <div class="meta-row">
                                <span class="meta-label">Réponse analyste</span>
                                <span class="meta-val" style="color:{{ $task->analyst_response ? 'var(--green)' : 'var(--faint)' }}">
                                    {{ $task->analyst_response ? 'Disponible' : 'Non envoyée' }}
                                </span>
                            </div>
                            
                            <div class="meta-row">
                                <span class="meta-label">Échanges</span>
                                <span class="meta-val">
                                    {{ $task->comments ? $task->comments->count() : 0 }}
                                    message{{ ($task->comments && $task->comments->count() > 1) ? 's' : '' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Journal d'activité --}}
                    <div class="card fade-up d3">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-slate">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#64748b" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                                </div>
                                <div class="card-title">Activité</div>
                            </div>
                        </div>
                        <div class="activity-list">
                            <div class="activity-entry">
                                <div class="activity-dot" style="background:var(--accent)"></div>
                                <div class="activity-text">Tâche <strong>créée</strong></div>
                                <div class="activity-time">{{ $task->created_at->format('d/m/Y') }}</div>
                            </div>
                            @if($task->analyst_response)
                                <div class="activity-entry">
                                    <div class="activity-dot" style="background:var(--green)"></div>
                                    <div class="activity-text">Réponse <strong>soumise</strong> par l'analyste</div>
                                    <div class="activity-time">{{ $task->updated_at->format('d/m/Y') }}</div>
                                </div>
                            @endif
                            @if($task->admin_feedback)
                                <div class="activity-entry">
                                    <div class="activity-dot" style="background:var(--amber)"></div>
                                    <div class="activity-text">Tâche <strong>renvoyée</strong> avec commentaire</div>
                                    <div class="activity-time">{{ $task->updated_at->format('d/m/Y') }}</div>
                                </div>
                            @endif
                            @if($task->status === 'closed')
                                <div class="activity-entry">
                                    <div class="activity-dot" style="background:var(--green)"></div>
                                    <div class="activity-text">Tâche <strong>clôturée</strong></div>
                                    <div class="activity-time">{{ $task->updated_at->format('d/m/Y') }}</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Retour --}}
                    <a href="{{ route('admin.tasks.index') }}" class="back-link">
                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                        Retour à la liste des tâches
                    </a>

                </div>{{-- fin colonne droite --}}

            </div>{{-- fin detail-grid --}}

        </div>{{-- fin page-body --}}
    </main>

</div>{{-- fin layout --}}
</body>
</html>