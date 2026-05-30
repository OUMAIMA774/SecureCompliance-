<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Créer une tâche — SecureCompliance   </title>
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
            --surface2:  #f8fafc;
            --border:    #e2e8f2;
            --border2:   #eef1f7;
            --text:      #0f1d35;
            --muted:     #64748b;
            --faint:     #94a3b8;

            --sidebar-bg: #0d1626;
            --sidebar2:   #141f35;

            --indigo:    #2563eb;
            --indigo-lt: #eff6ff;
            --indigo-gl: #dbeafe;
            --green:     #16a34a;
            --green-lt:  #f0fdf4;
            --red:       #dc2626;
            --red-lt:    #fef2f2;
            --amber:     #d97706;
            --amber-lt:  #fffbeb;
            --violet:    #7c3aed;
            --violet-lt: #f5f3ff;

            --r:    16px;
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

        /* ─── LAYOUT ─── */
        .layout { display: flex; min-height: 100vh; }

        /* ─── SIDEBAR ─── */
        .sidebar {
            width: var(--sidebar-w);
            background: var(--sidebar-bg);
            border-right: 1px solid rgba(255,255,255,0.04);
            position: fixed; top: 0; bottom: 0; left: 0;
            display: flex; flex-direction: column;
            z-index: 100;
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
            box-shadow: 0 0 18px rgba(37,99,235,0.35);
            flex-shrink: 0;
        }
        .brand-name {
            font-size: 0.9rem; font-weight: 800; color: #f8fafc; line-height: 1.1; letter-spacing: -0.02em;
        }
        .brand-name small {
            display: block; font-size: 0.65rem; font-weight: 500;
            color: #475569; margin-top: 2px; text-transform: uppercase; letter-spacing: 0.06em;
        }
        .sidebar-nav { flex: 1; padding: 18px 12px; overflow-y: auto; }
        .nav-label {
            font-size: 0.63rem; font-weight: 700; color: #334155;
            text-transform: uppercase; letter-spacing: 0.12em;
            padding: 0 8px; margin-bottom: 8px; margin-top: 18px;
        }
        .nav-label:first-child { margin-top: 0; }
        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 9px 10px; border-radius: var(--r-sm);
            color: #94a3b8; text-decoration: none;
            font-size: 0.84rem; font-weight: 600;
            margin-bottom: 2px;
            transition: background 0.15s, color 0.15s;
        }
        .nav-link svg { flex-shrink: 0; opacity: 0.7; }
        .nav-link:hover { background: rgba(255,255,255,0.06); color: #cbd5e1; }
        .nav-link.active {
            background: rgba(37,99,235,0.2);
            color: #93c5fd;
            border: 1px solid rgba(37,99,235,0.25);
        }
        .nav-link.active svg { opacity: 1; }
        .nav-badge {
            margin-left: auto;
            background: var(--red); color: #fff;
            font-size: 0.6rem; font-weight: 800;
            padding: 2px 7px; border-radius: 20px;
            font-family: 'JetBrains Mono', monospace;
        }
        .sidebar-foot {
            padding: 14px 12px 18px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        .user-block {
            display: flex; align-items: center; gap: 10px;
            padding: 10px; border-radius: var(--r-sm);
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06);
            text-decoration: none; margin-bottom: 8px;
            transition: background 0.15s;
        }
        .user-block:hover { background: rgba(255,255,255,0.07); }
        .user-av {
            width: 32px; height: 32px; border-radius: 50%;
            background: linear-gradient(135deg, rgba(37,99,235,0.4), rgba(124,58,237,0.3));
            border: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; justify-content: center;
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.62rem; font-weight: 700; color: #93c5fd;
            flex-shrink: 0;
        }
        .user-name { font-size: .82rem; font-weight: 700; color: #f1f5f9; }
        .user-role { font-size: .65rem; color: #475569; margin-top: 1px; text-transform: uppercase; letter-spacing: .06em; }
        .logout-btn { width: 100%; display: flex; align-items: center; justify-content: center; gap: 7px; padding: 9px 14px; background: rgba(220,38,38,0.1); border: 1px solid rgba(220,38,38,0.18); border-radius: var(--r-sm); color: #fca5a5; font-size: 0.8rem; font-weight: 700; cursor: pointer; font-family: inherit; transition: background 0.2s, border-color 0.2s; }
        .logout-btn:hover { background: rgba(220,38,38,0.18); border-color: rgba(220,38,38,0.35); }


        /* ─── MAIN ─── */
        .content {
            margin-left: var(--sidebar-w);
            width: calc(100% - var(--sidebar-w));
            min-height: 100vh;
        }

        /* ─── TOPBAR ─── */
        .topbar {
            position: sticky; top: 0; z-index: 50;
            background: rgba(240,244,249,0.9);
            backdrop-filter: blur(16px);
            border-bottom: 1px solid var(--border);
            height: 58px;
            display: flex; align-items: center;
            padding: 0 28px; gap: 14px;
        }
        .topbar-back {
            display: flex; align-items: center; gap: 6px;
            font-size: 0.8rem; font-weight: 700; color: var(--muted);
            text-decoration: none; padding: 5px 10px;
            border-radius: 8px;
            border: 1px solid var(--border);
            background: var(--surface);
            transition: color 0.15s, border-color 0.15s;
        }
        .topbar-back:hover { color: var(--indigo); border-color: var(--indigo-gl); }
        .topbar-title { font-size: 0.9rem; font-weight: 800; color: var(--text); }
        .topbar-spacer { flex: 1; }
        .topbar-date {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.72rem; color: var(--muted);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 8px; padding: 5px 12px;
        }
        .live-dot {
            display: inline-block; width: 7px; height: 7px;
            border-radius: 50%; background: #10b981;
            box-shadow: 0 0 0 2px rgba(16,185,129,0.25);
            animation: pulse 2s infinite;
            vertical-align: middle; margin-right: 6px;
        }
        @keyframes pulse {
            0%,100% { box-shadow: 0 0 0 2px rgba(16,185,129,0.25); }
            50%      { box-shadow: 0 0 0 5px rgba(16,185,129,0.08); }
        }

        /* ─── PAGE BODY ─── */
        .page-body { padding: 32px 28px 72px; }

        /* ─── PAGE HEADER ─── */
        .page-eyebrow {
            font-family: 'JetBrains Mono', monospace;
            font-size: 0.63rem; font-weight: 500;
            color: var(--indigo); letter-spacing: 0.1em;
            text-transform: uppercase; margin-bottom: 6px;
        }
        .page-h1 {
            font-size: 1.55rem; font-weight: 800;
            color: var(--text); letter-spacing: -0.03em; line-height: 1.15;
        }
        .page-sub { margin-top: 5px; font-size: 0.83rem; color: var(--muted); font-weight: 500; }
        .page-header {
            display: flex; align-items: flex-start; justify-content: space-between;
            margin-bottom: 28px;
        }

        /* ─── FORM GRID ─── */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 340px;
            gap: 20px;
            align-items: start;
        }
        @media (max-width: 1000px) {
            .form-grid { grid-template-columns: 1fr; }
        }

        /* ─── CARD ─── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r);
            box-shadow: var(--shadow);
            overflow: hidden;
        }
        .card-hd {
            display: flex; align-items: center; gap: 12px;
            padding: 16px 20px;
            border-bottom: 1px solid var(--border2);
        }
        .card-hd-ico {
            width: 34px; height: 34px; border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .card-hd-ico.indigo { background: var(--indigo-lt); color: var(--indigo); }
        .card-hd-ico.red    { background: var(--red-lt);    color: var(--red);    }
        .card-hd-ico.amber  { background: var(--amber-lt);  color: var(--amber);  }
        .card-title  { font-size: 0.92rem; font-weight: 800; color: var(--text); }
        .card-subtitle { font-size: 0.72rem; color: var(--muted); margin-top: 2px; }
        .card-body { padding: 20px; }

        /* ─── ANALYSE BOX ─── */
        .analysis-context {
            display: flex; align-items: flex-start; gap: 12px;
            padding: 14px 16px;
            background: var(--indigo-lt);
            border: 1px solid var(--indigo-gl);
            border-radius: var(--r-sm);
            margin-bottom: 22px;
        }
        .analysis-context-ico {
            width: 32px; height: 32px; border-radius: 8px;
            background: var(--indigo); color: #fff;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; margin-top: 1px;
        }
        .analysis-context-label {
            font-size: 0.65rem; font-weight: 700; color: var(--indigo);
            text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 3px;
        }
        .analysis-context-title {
            font-size: 0.88rem; font-weight: 700; color: #1e3a8a;
        }
        .analysis-context-meta {
            font-size: 0.72rem; color: #3b82f6; margin-top: 3px;
            font-family: 'JetBrains Mono', monospace;
        }

        /* ─── FORM ELEMENTS ─── */
        .field { margin-bottom: 18px; }
        .field:last-child { margin-bottom: 0; }

        label {
            display: block; margin-bottom: 6px;
            font-size: 0.78rem; font-weight: 700; color: var(--text);
        }
        label .req {
            color: var(--red); margin-left: 2px; font-size: 0.7rem;
        }
        label .hint {
            font-weight: 500; color: var(--faint); font-size: 0.72rem; margin-left: 4px;
        }

        input[type="text"],
        select,
        textarea {
            width: 100%;
            background: var(--surface2);
            color: var(--text);
            border: 1px solid var(--border);
            border-radius: var(--r-sm);
            padding: 10px 13px;
            font-size: 0.85rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: border-color 0.15s, box-shadow 0.15s, background 0.15s;
            outline: none;
            -webkit-appearance: none;
        }
        input[type="text"]:focus,
        select:focus,
        textarea:focus {
            border-color: var(--indigo);
            background: var(--surface);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.12);
        }
        input[type="text"]::placeholder,
        textarea::placeholder { color: var(--faint); }

        select {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 32px;
            cursor: pointer;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
            line-height: 1.6;
        }

        /* readonly field */
        .field-readonly {
            width: 100%;
            background: var(--bg);
            color: var(--muted);
            border: 1px solid var(--border2);
            border-radius: var(--r-sm);
            padding: 10px 13px;
            font-size: 0.85rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            display: flex; align-items: center; gap: 8px;
        }
        .field-readonly svg { flex-shrink: 0; opacity: 0.6; }

        /* error */
        .field-error {
            display: block; margin-top: 5px;
            font-size: 0.73rem; color: var(--red); font-weight: 600;
        }
        input.is-error, select.is-error, textarea.is-error {
            border-color: var(--red);
            box-shadow: 0 0 0 3px rgba(220,38,38,0.1);
        }

        /* two-col row */
        .field-row {
            display: grid; grid-template-columns: 1fr 1fr; gap: 14px;
            margin-bottom: 18px;
        }
        .field-row .field { margin-bottom: 0; }

        /* ─── CHARACTER COUNT ─── */
        .char-wrap { position: relative; }
        .char-count {
            position: absolute; bottom: 10px; right: 10px;
            font-size: 0.65rem; font-family: 'JetBrains Mono', monospace;
            color: var(--faint); pointer-events: none;
        }
        .char-count.warn { color: var(--amber); }
        .char-count.over { color: var(--red); }

        /* ─── PRIORITY BADGES (selector) ─── */
        .priority-group {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 8px;
        }
        .priority-opt { position: relative; }
        .priority-opt input[type="radio"] {
            position: absolute; opacity: 0; width: 0; height: 0;
        }
        .priority-opt label {
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            gap: 4px; padding: 10px 6px;
            background: var(--surface2); border: 1.5px solid var(--border);
            border-radius: var(--r-sm);
            font-size: 0.72rem; font-weight: 700;
            cursor: pointer; transition: all 0.15s;
            text-align: center; margin-bottom: 0;
            color: var(--muted);
        }
        .priority-opt label .p-dot {
            width: 9px; height: 9px; border-radius: 50%;
        }
        .priority-opt input:checked + label {
            background: var(--surface); border-width: 2px;
            box-shadow: var(--shadow-sm);
        }
        .priority-opt.p-faible   input:checked + label { border-color: #10b981; color: #065f46; background: #f0fdf4; }
        .priority-opt.p-moyenne  input:checked + label { border-color: #3b82f6; color: #1e3a8a; background: #eff6ff; }
        .priority-opt.p-haute    input:checked + label { border-color: #f59e0b; color: #78350f; background: #fffbeb; }
        .priority-opt.p-critique input:checked + label { border-color: #ef4444; color: #7f1d1d; background: var(--red-lt); }

        .p-dot.faible   { background: #10b981; }
        .p-dot.moyenne  { background: #3b82f6; }
        .p-dot.haute    { background: #f59e0b; }
        .p-dot.critique { background: #ef4444; }

        /* ─── FORM ACTIONS ─── */
        .form-actions {
            display: flex; align-items: center; gap: 10px;
            padding-top: 20px;
            border-top: 1px solid var(--border2);
            margin-top: 24px;
        }
        .btn-primary {
            display: inline-flex; align-items: center; gap: 7px;
            padding: 11px 22px; border-radius: var(--r-sm);
            background: var(--indigo); color: #fff;
            border: none; font-size: 0.85rem; font-weight: 700;
            font-family: inherit; cursor: pointer;
            transition: background 0.2s, transform 0.1s, box-shadow 0.2s;
            box-shadow: 0 2px 8px rgba(37,99,235,0.3);
        }
        .btn-primary:hover { background: #1d4ed8; box-shadow: 0 4px 16px rgba(37,99,235,0.38); }
        .btn-primary:active { transform: scale(0.98); }

        .btn-cancel {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 11px 16px; border-radius: var(--r-sm);
            background: transparent; color: var(--muted);
            border: 1px solid var(--border);
            font-size: 0.85rem; font-weight: 700;
            font-family: inherit; text-decoration: none;
            transition: background 0.15s, color 0.15s;
        }
        .btn-cancel:hover { background: var(--bg); color: var(--text); }

        /* ─── SIDE PANEL ─── */
        .side-stack { display: flex; flex-direction: column; gap: 14px; }

        /* info card rows */
        .info-row {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 11px 0;
            border-bottom: 1px solid var(--border2);
            font-size: 0.82rem;
        }
        .info-row:last-child { border-bottom: none; padding-bottom: 0; }
        .info-row-ico {
            width: 28px; height: 28px; border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; margin-top: 1px;
        }
        .info-row-label { font-size: 0.68rem; font-weight: 700; color: var(--faint); text-transform: uppercase; letter-spacing: 0.06em; margin-bottom: 2px; }
        .info-row-val   { font-weight: 700; color: var(--text); }

        /* tip card */
        .tip-list { padding: 16px; display: flex; flex-direction: column; gap: 10px; }
        .tip-item {
            display: flex; align-items: flex-start; gap: 9px;
            font-size: 0.78rem; color: var(--muted); line-height: 1.5;
        }
        .tip-num {
            width: 20px; height: 20px; border-radius: 50%;
            background: var(--indigo-lt); color: var(--indigo);
            font-size: 0.62rem; font-weight: 800;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; margin-top: 1px;
            font-family: 'JetBrains Mono', monospace;
        }

        /* priority legend in side */
        .prio-legend { padding: 14px 16px; display: flex; flex-direction: column; gap: 8px; }
        .prio-leg-row {
            display: flex; align-items: center; gap: 9px;
            font-size: 0.78rem;
        }
        .prio-leg-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; }
        .prio-leg-name { font-weight: 700; color: var(--text); width: 66px; }
        .prio-leg-desc { color: var(--muted); font-size: 0.73rem; }

        /* ─── ALERT VALIDATION ─── */
        .validation-msg {
            display: none;
            padding: 12px 14px;
            background: var(--red-lt);
            border: 1px solid #fecaca;
            border-radius: var(--r-sm);
            margin-bottom: 18px;
            font-size: 0.8rem; color: #7f1d1d; font-weight: 600;
        }
        .validation-msg.show { display: flex; align-items: flex-start; gap: 9px; }

        /* ─── ANIMATIONS ─── */
        .fade-up {
            opacity: 0; transform: translateY(14px);
            animation: fadeUp 0.4s ease forwards;
        }
        .d1 { animation-delay: 0.05s; }
        .d2 { animation-delay: 0.10s; }
        .d3 { animation-delay: 0.15s; }
        .d4 { animation-delay: 0.20s; }
        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        /* ─── ERRORS (Laravel) ─── */
        .error-box {
            display: flex; align-items: flex-start; gap: 10px;
            padding: 13px 16px;
            background: var(--red-lt);
            border: 1px solid #fecaca;
            border-radius: var(--r-sm);
            margin-bottom: 20px;
            font-size: 0.8rem; color: #7f1d1d;
        }
        .error-box ul { margin: 0; padding-left: 16px; }
        .error-box li { margin-top: 3px; font-weight: 600; }

        /* ─── SUCCESS BANNER ─── */
        .success-banner {
            display: flex; align-items: center; gap: 10px;
            padding: 12px 16px;
            background: var(--green-lt);
            border: 1px solid #bbf7d0;
            border-radius: var(--r-sm);
            margin-bottom: 20px;
            font-size: 0.8rem; font-weight: 600; color: #14532d;
        }

        /* ─── DIVIDER ─── */
        .divider { border: none; border-top: 1px solid var(--border); margin: 0; }
    </style>
</head>

<body>
<div class="layout">

    <!-- ══════════ SIDEBAR ══════════ -->
    <aside class="sidebar">
        <div class="sidebar-head">
            <a href="{{ route('auditor.dashboard') }}" class="brand">
                <div class="brand-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" stroke="#fff" stroke-width="2.2" viewBox="0 0 24 24">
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

    <!-- ══════════ MAIN ══════════ -->
    <main class="content">

        <!-- TOPBAR -->
        <div class="topbar">
            <a href="{{ route('auditor.analyses.show', $analysis) }}" class="topbar-back">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                Retour à l'analyse
            </a>
            <span style="color:var(--border); font-size:0.9rem; font-weight:300;">/</span>
            <span class="topbar-title">Nouvelle tâche de révision</span>
            <div class="topbar-spacer"></div>
            <div class="topbar-date"><span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}</div>
        </div>

        <!-- PAGE BODY -->
        <div class="page-body">

            <!-- Page header -->
            <div class="page-header fade-up">
                <div>
                    <div class="page-eyebrow">Tâches de révision</div>
                    <h1 class="page-h1">Créer une tâche de révision</h1>
                    <p class="page-sub">Signalez un problème lié à une analyse pour le transmettre à l'analyste concerné.</p>
                </div>
            </div>

            {{-- ── FLASH MESSAGES ── --}}
            @if (session('success'))
                <div class="success-banner fade-up d1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="error-box fade-up d1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:2px"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <div>
                        <strong>Veuillez corriger les erreurs suivantes :</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- ── FORM + SIDE ── -->
            <form method="POST" action="{{ route('auditor.tasks.store', $analysis) }}" id="taskForm" novalidate>
                @csrf

                <div class="form-grid">

                    <!-- ── LEFT: MAIN FORM ── -->
                    <div>

                        <!-- Analyse concernée -->
                        <div class="card fade-up d1" style="margin-bottom:16px;">
                            <div class="card-hd">
                                <div class="card-hd-ico indigo">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Analyse concernée</div>
                                    <div class="card-subtitle">Analyse à laquelle cette tâche est rattachée</div>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="analysis-context">
                                    <div class="analysis-context-ico">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                                    </div>
                                    <div>
                                        <div class="analysis-context-label">Analyse #{{ $analysis->id }}</div>
                                        <div class="analysis-context-title">{{ $analysis->title }}</div>
                                        <div class="analysis-context-meta">
                                            Analyste : {{ $analysis->user->name ?? 'Utilisateur supprimé' }}
                                            &nbsp;·&nbsp;
                                            {{ $analysis->created_at->format('d/m/Y') }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Détails de la tâche -->
                        <div class="card fade-up d2">
                            <div class="card-hd">
                                <div class="card-hd-ico red">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Détails du problème</div>
                                    <div class="card-subtitle">Renseignez les informations sur la tâche à créer</div>
                                </div>
                            </div>
                            <div class="card-body">

                                <!-- Titre -->
                                <div class="field">
                                    <label for="title">
                                        Titre de la tâche <span class="req">*</span>
                                        <span class="hint">— Soyez précis et concis</span>
                                    </label>
                                    <input
                                        type="text"
                                        id="title"
                                        name="title"
                                        value="{{ old('title') }}"
                                        placeholder="Ex : Réviser le score de risque — faux positif détecté"
                                        maxlength="255"
                                        class="{{ $errors->has('title') ? 'is-error' : '' }}"
                                        required
                                    >
                                    @error('title')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Type + Priorité -->
                                <div class="field-row">
                                    <div class="field">
                                        <label for="issue_type">
                                            Type de problème <span class="req">*</span>
                                        </label>
                                        <select
                                            id="issue_type"
                                            name="issue_type"
                                            class="{{ $errors->has('issue_type') ? 'is-error' : '' }}"
                                            required
                                        >
                                            <option value="" disabled {{ old('issue_type') ? '' : 'selected' }}>Choisir un type…</option>
                                            @foreach([
                                                "Erreur d'analyse",
                                                "Faux positif",
                                                "Faux négatif",
                                                "Non-conformité douteuse",
                                                "Bug système",
                                                "Autre"
                                            ] as $type)
                                                <option value="{{ $type }}" {{ old('issue_type') === $type ? 'selected' : '' }}>
                                                    {{ $type }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('issue_type')
                                            <span class="field-error">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="field">
                                        <label for="assigned_display">
                                            Assignée à
                                        </label>
                                        <div class="field-readonly" id="assigned_display">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                            {{ $analysis->user->name ?? 'Utilisateur supprimé' }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Priorité (radio cards) -->
                                <div class="field">
                                    <label>Niveau de priorité <span class="req">*</span></label>
                                    <div class="priority-group">
                                        @foreach([
                                            ['faible',   'Faible',   'Risque mineur, peut attendre'],
                                            ['moyenne',  'Moyenne',  'À traiter dans les délais normaux'],
                                            ['haute',    'Haute',    'Traitement urgent recommandé'],
                                            ['critique', 'Critique', 'Blocage — action immédiate requise'],
                                        ] as [$val, $label, $desc])
                                            <div class="priority-opt p-{{ $val }}">
                                                <input
                                                    type="radio"
                                                    id="prio_{{ $val }}"
                                                    name="priority"
                                                    value="{{ $val }}"
                                                    {{ old('priority', 'moyenne') === $val ? 'checked' : '' }}
                                                >
                                                <label for="prio_{{ $val }}" title="{{ $desc }}">
                                                    <span class="p-dot {{ $val }}"></span>
                                                    {{ $label }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                    @error('priority')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <hr class="divider" style="margin: 20px 0;">

                                <!-- Description -->
                                <div class="field">
                                    <label for="description">
                                        Description du problème <span class="req">*</span>
                                        <span class="hint">— Minimum 10 caractères</span>
                                    </label>
                                    <div class="char-wrap">
                                        <textarea
                                            id="description"
                                            name="description"
                                            placeholder="Décrivez précisément le problème détecté : contexte, données concernées, impact potentiel sur la conformité…"
                                            minlength="10"
                                            maxlength="2000"
                                            class="{{ $errors->has('description') ? 'is-error' : '' }}"
                                            required
                                        >{{ old('description') }}</textarea>
                                        <span class="char-count" id="charCount">0 / 2000</span>
                                    </div>
                                    @error('description')
                                        <span class="field-error">{{ $message }}</span>
                                    @enderror
                                </div>

                                <!-- Actions -->
                                <div class="form-actions">
                                    <button type="submit" class="btn-primary" id="submitBtn">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                                        Créer la tâche
                                    </button>
                                    <a href="{{ route('auditor.analyses.show', $analysis) }}" class="btn-cancel">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                                        Annuler
                                    </a>
                                </div>

                            </div>
                        </div>
                    </div><!-- /left -->

                    <!-- ── RIGHT: SIDE PANEL ── -->
                    <div class="side-stack">

                        <!-- Info analyse -->
                        <div class="card fade-up d2">
                            <div class="card-hd">
                                <div class="card-hd-ico indigo">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Informations</div>
                                </div>
                            </div>
                            <div class="card-body" style="padding: 4px 16px 14px;">

                                <div class="info-row">
                                    <div class="info-row-ico" style="background:var(--indigo-lt);color:var(--indigo);">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    </div>
                                    <div>
                                        <div class="info-row-label">Analyste assigné</div>
                                        <div class="info-row-val">{{ $analysis->user->name ?? '—' }}</div>
                                    </div>
                                </div>

                                <div class="info-row">
                                    <div class="info-row-ico" style="background:var(--green-lt);color:var(--green);">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                                    </div>
                                    <div>
                                        <div class="info-row-label">Date d'analyse</div>
                                        <div class="info-row-val">{{ $analysis->created_at->format('d/m/Y') }}</div>
                                    </div>
                                </div>

                                

                                <div class="info-row">
                                    <div class="info-row-ico" style="background:var(--amber-lt);color:var(--amber);">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                    </div>
                                    <div>
                                        <div class="info-row-label">Statut initial</div>
                                        <div class="info-row-val" style="color:#065f46; font-size:0.78rem;">
                                            <span style="display:inline-flex;align-items:center;gap:5px;background:var(--green-lt);border:1px solid #bbf7d0;padding:2px 9px;border-radius:20px;">
                                                <span style="width:6px;height:6px;border-radius:50%;background:#16a34a;display:inline-block;"></span>
                                                Ouverte
                                            </span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Priorités légende -->
                        <div class="card fade-up d3">
                            <div class="card-hd">
                                <div class="card-hd-ico amber">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Guide des priorités</div>
                                </div>
                            </div>
                            <div class="prio-legend">
                                <div class="prio-leg-row">
                                    <span class="prio-leg-dot" style="background:#10b981;"></span>
                                    <span class="prio-leg-name">Faible</span>
                                    <span class="prio-leg-desc">Risque mineur, sans urgence</span>
                                </div>
                                <div class="prio-leg-row">
                                    <span class="prio-leg-dot" style="background:#3b82f6;"></span>
                                    <span class="prio-leg-name">Moyenne</span>
                                    <span class="prio-leg-desc">Délais normaux de traitement</span>
                                </div>
                                <div class="prio-leg-row">
                                    <span class="prio-leg-dot" style="background:#f59e0b;"></span>
                                    <span class="prio-leg-name">Haute</span>
                                    <span class="prio-leg-desc">Traitement urgent recommandé</span>
                                </div>
                                <div class="prio-leg-row">
                                    <span class="prio-leg-dot" style="background:#ef4444;"></span>
                                    <span class="prio-leg-name">Critique</span>
                                    <span class="prio-leg-desc">Action immédiate requise</span>
                                </div>
                            </div>
                        </div>

                        <!-- Conseils -->
                        <div class="card fade-up d4">
                            <div class="card-hd">
                                <div class="card-hd-ico" style="background:var(--surface2);color:var(--muted);">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                                </div>
                                <div>
                                    <div class="card-title">Bonnes pratiques</div>
                                </div>
                            </div>
                            <div class="tip-list">
                                <div class="tip-item">
                                    <span class="tip-num">1</span>
                                    <span>Donnez un titre <strong>explicite</strong> qui résume immédiatement le problème.</span>
                                </div>
                                <div class="tip-item">
                                    <span class="tip-num">2</span>
                                    <span>Choisissez le type qui correspond le mieux à la nature du problème détecté.</span>
                                </div>
                                <div class="tip-item">
                                    <span class="tip-num">3</span>
                                    <span>Dans la description, précisez le <strong>contexte</strong>, les données impactées et l'impact sur la conformité.</span>
                                </div>
                                <div class="tip-item">
                                    <span class="tip-num">4</span>
                                    <span>Réservez la priorité <strong>Critique</strong> aux seuls cas bloquants pour la production.</span>
                                </div>
                            </div>
                        </div>

                    </div><!-- /side -->

                </div><!-- /form-grid -->
            </form>

        </div><!-- /page-body -->
    </main>
</div>

<script>
    // ── Character counter ──
    const textarea   = document.getElementById('description');
    const charCount  = document.getElementById('charCount');
    const MAX        = 2000;

    function updateCount() {
        const len = textarea.value.length;
        charCount.textContent = len + ' / ' + MAX;
        charCount.className = 'char-count' + (len > MAX * 0.9 ? (len >= MAX ? ' over' : ' warn') : '');
    }
    textarea.addEventListener('input', updateCount);
    updateCount(); // init for old() value

    // ── Submit loading state ──
    document.getElementById('taskForm').addEventListener('submit', function () {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" style="animation:spin .8s linear infinite">
                <line x1="12" y1="2" x2="12" y2="6"/><line x1="12" y1="18" x2="12" y2="22"/>
                <line x1="4.93" y1="4.93" x2="7.76" y2="7.76"/><line x1="16.24" y1="16.24" x2="19.07" y2="19.07"/>
                <line x1="2" y1="12" x2="6" y2="12"/><line x1="18" y1="12" x2="22" y2="12"/>
                <line x1="4.93" y1="19.07" x2="7.76" y2="16.24"/><line x1="16.24" y1="7.76" x2="19.07" y2="4.93"/>
            </svg>
            Envoi en cours…
        `;
    });
</script>
<style>
    @keyframes spin { to { transform: rotate(360deg); } }
</style>

</body>
</html>