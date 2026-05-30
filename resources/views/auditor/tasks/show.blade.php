<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail tâche — SecureCompliance  </title>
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

        .chip-ouverte  { background: var(--accent-lt); color: #1e40af; border-color: #bfdbfe; }
        .chip-ouverte  .chip-dot { background: var(--accent); }
        .chip-encours  { background: var(--amber-lt);  color: #92400e; border-color: #fde68a; }
        .chip-encours  .chip-dot { background: var(--amber); }
        .chip-revision { background: var(--orange-lt); color: #9a3412; border-color: #fed7aa; }
        .chip-revision .chip-dot { background: var(--orange); }
        .chip-fermee   { background: var(--green-lt);  color: #14532d; border-color: #bbf7d0; }
        .chip-fermee   .chip-dot { background: var(--green); }

        .chip-haute    { background: var(--red-lt);    color: #7f1d1d; border-color: #fecaca; }
        .chip-moyenne  { background: var(--amber-lt);  color: #92400e; border-color: #fde68a; }
        .chip-faible   { background: var(--green-lt);  color: #14532d; border-color: #bbf7d0; }
        .chip-critique { background: #fdf2f8;           color: #831843; border-color: #f9a8d4; }
        .chip-user     { background: var(--violet-lt); color: #4c1d95; border-color: #ddd6fe; }

        /* ── ALERT FLASH ── */
        .flash-success {
            display: flex; align-items: center; gap: 10px;
            padding: 13px 16px; margin-bottom: 20px;
            border-radius: var(--r-sm);
            background: var(--green-lt); border: 1px solid #bbf7d0;
            color: var(--green); font-size: .84rem; font-weight: 700;
        }
        .flash-error {
            display: flex; align-items: center; gap: 10px;
            padding: 13px 16px; margin-bottom: 20px;
            border-radius: var(--r-sm);
            background: var(--red-lt); border: 1px solid #fecaca;
            color: var(--red); font-size: .84rem; font-weight: 700;
        }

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
        .ico-red    { background: var(--red-lt); }
        .ico-orange { background: var(--orange-lt); }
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

        /* ── DECISION ZONE ── */
        .decision-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        @media (max-width: 700px) { .decision-grid { grid-template-columns: 1fr; } }

        .decision-card {
            background: var(--bg); border: 1px solid var(--border2);
            border-radius: var(--r-sm); padding: 18px;
        }
        .decision-title { font-size: .88rem; font-weight: 800; color: var(--text); margin-bottom: 6px; }
        .decision-desc  { font-size: .78rem; color: var(--muted); line-height: 1.6; margin-bottom: 14px; }

        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            padding: 10px 18px; border-radius: var(--r-sm);
            font-size: .82rem; font-weight: 800; font-family: inherit;
            border: 1px solid transparent; cursor: pointer; transition: opacity .15s, transform .1s;
            text-decoration: none;
        }
        .btn:hover { opacity: .88; transform: translateY(-1px); }
        .btn-green { background: var(--green); color: #fff; border-color: #15803d; }
        .btn-red   { background: var(--red);   color: #fff; border-color: #b91c1c; }
        .btn-full  { width: 100%; }

        .form-textarea {
            width: 100%; margin-bottom: 10px;
            background: var(--surface); color: var(--text);
            border: 1px solid var(--border); border-radius: var(--r-sm);
            padding: 12px 14px; min-height: 100px; font-size: .84rem;
            font-family: inherit; line-height: 1.6; resize: vertical; outline: none;
            transition: border-color .15s;
        }
        .form-textarea:focus { border-color: var(--red); }
        .form-error { color: var(--red); font-size: .72rem; font-weight: 700; margin-bottom: 8px; }

        /* ── FEEDBACK BLOCK ── */
        .feedback-block {
            background: var(--amber-lt); border: 1px solid #fde68a;
            border-radius: var(--r-sm); padding: 16px 18px;
            color: #92400e; font-size: .875rem; line-height: 1.75; white-space: pre-line;
        }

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
            <a href="{{ route('auditor.dashboard') }}" class="brand">
                <div class="brand-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#fff" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <div class="brand-name">
                    SecureCompliance
                    <small>Espace Auditeur</small>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
           

            <a href="{{ route('auditor.dashboard') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Tableau de bord
            </a>
            <a href="{{ route('auditor.analyses.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Analyses
            </a>
            <a href="{{ route('auditor.alerts.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                Alertes
            </a>
            <a href="{{ route('auditor.tasks.index') }}" class="nav-link active">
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
            <span class="topbar-title">Détail de la tâche</span>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </div>

        <div class="page-body">

            {{-- Flash messages --}}
            @if(session('success'))
                <div class="flash-success fade-up">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            @php
                $statusMap = [
                    'ouverte'    => ['class' => 'chip-ouverte',  'label' => 'Ouverte'],
                    'en cours'   => ['class' => 'chip-encours',  'label' => 'En cours'],
                    'en révision'=> ['class' => 'chip-revision', 'label' => 'En révision'],
                    'fermée'     => ['class' => 'chip-fermee',   'label' => 'Fermée'],
                ];
                $statusInfo = $statusMap[$task->status] ?? ['class' => 'chip-ouverte', 'label' => ucfirst($task->status)];

                $priorityMap = [
                    'haute'    => ['class' => 'chip-haute',    'label' => 'Priorité haute'],
                    'moyenne'  => ['class' => 'chip-moyenne',  'label' => 'Priorité moyenne'],
                    'faible'   => ['class' => 'chip-faible',   'label' => 'Priorité faible'],
                    'critique' => ['class' => 'chip-critique', 'label' => 'Critique'],
                ];
                $priorityInfo = $priorityMap[$task->priority] ?? ['class' => 'chip-moyenne', 'label' => ucfirst($task->priority)];
            @endphp

            {{-- En-tête de page --}}
            <div class="page-header fade-up d1">
                <div class="page-eyebrow">Tâche · Consultation auditeur</div>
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
                                <a href="{{ route('auditor.analyses.show', $task->analysis) }}" class="analysis-ref">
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

                    {{-- Description de la tâche --}}
                    <div class="card fade-up d2">
                        <div class="card-hd">
                            <div class="card-hd-left">
                                <div class="card-hd-ico ico-amber">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#d97706" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Description de la tâche</div>
                                    <div class="card-subtitle">Problème identifié par l'auditeur</div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="text-block">{{ $task->description }}</div>
                        </div>
                    </div>

                    {{-- Réponse de l'analyste (conditionnelle) --}}
                    @if($task->analyst_response)
                        <div class="card fade-up d3">
                            <div class="card-hd">
                                <div class="card-hd-left">
                                    <div class="card-hd-ico ico-blue">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                    </div>
                                    <div>
                                        <div class="card-title">Réponse de l'analyste</div>
                                        <div class="card-subtitle">Correction transmise par l'analyste assigné</div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="text-block">{{ $task->analyst_response }}</div>
                            </div>
                        </div>
                    @endif

                    {{-- Commentaire de renvoi précédent (conditionnel) --}}
                    @if($task->admin_feedback)
                        <div class="card fade-up d3">
                            <div class="card-hd">
                                <div class="card-hd-left">
                                    <div class="card-hd-ico ico-orange">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#ea580c" stroke-width="2" viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                    </div>
                                    <div>
                                        <div class="card-title">Commentaire de renvoi précédent</div>
                                        <div class="card-subtitle">Retour auditeur lors du dernier renvoi</div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="feedback-block">{{ $task->admin_feedback }}</div>
                            </div>
                        </div>
                    @endif

                    {{-- Zone de décision (visible uniquement si statut = en révision) --}}
                    @if($task->status === 'en révision')
                        <div class="card fade-up d4">
                            <div class="card-hd">
                                <div class="card-hd-left">
                                    <div class="card-hd-ico ico-violet">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#7c3aed" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                    </div>
                                    <div>
                                        <div class="card-title">Décision auditeur</div>
                                        <div class="card-subtitle">Validez ou renvoyez la correction à l'analyste</div>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="decision-grid">

                                    {{-- Accepter --}}
                                    <div class="decision-card">
                                        <div class="decision-title">✓ Correction acceptée</div>
                                        <div class="decision-desc">
                                            La correction est suffisante. La tâche sera fermée et ne sera plus affichée comme active.
                                        </div>
                                        <form method="POST" action="{{ route('auditor.tasks.close', $task) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-green btn-full">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                                Terminer la tâche
                                            </button>
                                        </form>
                                    </div>

                                    {{-- Renvoyer --}}
                                    <div class="decision-card">
                                        <div class="decision-title">✕ Correction insuffisante</div>
                                        <div class="decision-desc">
                                            Ajoutez un commentaire clair. La tâche sera renvoyée à l'analyste pour un nouveau traitement.
                                        </div>
                                        <form method="POST" action="{{ route('auditor.tasks.return', $task) }}">
                                            @csrf
                                            @method('PATCH')
                                            <textarea
                                                name="admin_feedback"
                                                class="form-textarea"
                                                placeholder="Expliquez ce qui manque ou ce qui doit être corrigé..."
                                                required>{{ old('admin_feedback') }}</textarea>
                                            @error('admin_feedback')
                                                <div class="form-error">{{ $message }}</div>
                                            @enderror
                                            <button type="submit" class="btn btn-red btn-full">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-3.96"/></svg>
                                                Renvoyer à l'analyste
                                            </button>
                                        </form>
                                    </div>

                                </div>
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
                            @if($task->issue_type ?? false)
                                <div class="meta-row">
                                    <span class="meta-label">Type</span>
                                    <span class="meta-val">{{ $task->issue_type }}</span>
                                </div>
                            @endif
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
                        </div>
                    </div>

                    {{-- Résumé de traitement --}}
<div class="card fade-up d2">
    <div class="card-hd">
        <div class="card-hd-left">
            <div class="card-hd-ico ico-green">
                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M9 11l3 3L22 4"/>
                    <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                </svg>
            </div>
            <div>
                <div class="card-title">Résumé de traitement</div>
                <div class="card-subtitle">Suivi de la révision</div>
            </div>
        </div>
    </div>

    @php
        $etatValidation = match ($task->status) {
            'ouverte' => 'En attente de traitement',
            'en cours' => 'Traitement en cours',
            'en révision' => 'En attente de validation',
            'fermée' => 'Tâche validée',
            default => 'Non défini',
        };

        $etatColor = match ($task->status) {
            'en révision', 'fermée' => 'var(--green)',
            'en cours' => 'var(--amber)',
            default => 'var(--faint)',
        };
    @endphp

    <div class="meta-list">

        <div class="meta-row">
            <span class="meta-label">Réponse analyste</span>
            <span class="meta-val" style="color:{{ $task->analyst_response ? 'var(--green)' : 'var(--faint)' }}">
                {{ $task->analyst_response ? 'Disponible' : 'Non envoyée' }}
            </span>
        </div>

        <div class="meta-row">
            <span class="meta-label">Nombre de renvois</span>
            <span class="meta-val">
                {{ $returnCount }}
            </span>
        </div>

        <div class="meta-row">
            <span class="meta-label">État de validation</span>
            <span class="meta-val" style="color:{{ $etatColor }}">
                {{ $etatValidation }}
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
                                <div class="activity-text">Tâche <strong>créée</strong> par l'auditeur</div>
                                <div class="activity-time">{{ $task->created_at->format('d/m/Y') }}</div>
                            </div>
                            @if($task->status === 'en cours')
                                <div class="activity-entry">
                                    <div class="activity-dot" style="background:var(--amber)"></div>
                                    <div class="activity-text">Tâche <strong>en cours</strong> de traitement</div>
                                    <div class="activity-time">{{ $task->updated_at->format('d/m/Y') }}</div>
                                </div>
                            @endif
                            @if($task->analyst_response)
                                <div class="activity-entry">
                                    <div class="activity-dot" style="background:#3b82f6"></div>
                                    <div class="activity-text">Réponse <strong>soumise</strong> par l'analyste</div>
                                    <div class="activity-time">{{ $task->updated_at->format('d/m/Y') }}</div>
                                </div>
                            @endif
                            @if($task->status === 'en révision')
                                <div class="activity-entry">
                                    <div class="activity-dot" style="background:var(--orange)"></div>
                                    <div class="activity-text">En attente de <strong>validation auditeur</strong></div>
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
                            @if($task->status === 'fermée')
                                <div class="activity-entry">
                                    <div class="activity-dot" style="background:var(--green)"></div>
                                    <div class="activity-text">Tâche <strong>fermée</strong> par l'auditeur</div>
                                    <div class="activity-time">{{ $task->updated_at->format('d/m/Y') }}</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Retour --}}
                    <a href="{{ route('auditor.tasks.index') }}" class="back-link">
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