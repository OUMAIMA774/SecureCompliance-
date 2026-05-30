<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Nouvelle analyse — SecureCompliance</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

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
            background:var(--bg);
            color:var(--text);
            min-height:100vh;
            -webkit-font-smoothing:antialiased;
        }

        .layout{display:flex;min-height:100vh}

        /* ── SIDEBAR (identique à l'index) ────────────────────── */
        .sidebar{
            width:var(--sidebar-w);
            background:var(--sidebar-bg);
            position:fixed;
            top:0;bottom:0;left:0;
            display:flex;flex-direction:column;
            z-index:100;
        }

        .sidebar-head{
            padding:22px 20px 18px;
            border-bottom:1px solid rgba(255,255,255,.06);
        }

        .brand{
            display:flex;align-items:center;gap:11px;
            text-decoration:none;
        }

        .brand-ico{
            width:36px;height:36px;border-radius:10px;
            background:linear-gradient(135deg,#2563eb,#1e40af);
            display:flex;align-items:center;justify-content:center;
            box-shadow:0 0 18px rgba(37,99,235,.35);
        }

        .brand-name{
            font-size:.92rem;font-weight:800;color:#f8fafc;line-height:1.1;
        }

        .brand-name small{
            display:block;font-size:.67rem;color:#475569;
            margin-top:2px;text-transform:uppercase;letter-spacing:.04em;
        }

        .sidebar-nav{flex:1;padding:18px 12px;overflow-y:auto}

        .nav-section-label{
            font-size:.63rem;font-weight:700;color:#334155;
            text-transform:uppercase;letter-spacing:.1em;
            padding:0 8px;margin-bottom:8px;
        }

        .nav-link{
            display:flex;align-items:center;gap:10px;
            padding:9px 10px;border-radius:var(--r-sm);
            color:#94a3b8;text-decoration:none;
            font-size:.84rem;font-weight:600;margin-bottom:2px;transition:.15s;
        }

        .nav-link:hover{background:rgba(255,255,255,.06);color:#cbd5e1}

        .nav-link.active{
            background:rgba(37,99,235,.2);color:#93c5fd;
            border:1px solid rgba(37,99,235,.25);
        }

        .sidebar-foot{
            padding:14px 12px 16px;
            border-top:1px solid rgba(255,255,255,.05);
        }

        .user-block{
            display:flex;align-items:center;gap:10px;padding:10px;
            background:rgba(255,255,255,.04);
            border:1px solid rgba(255,255,255,.06);
            border-radius:var(--r-sm);text-decoration:none;margin-bottom:8px;
        }

        .user-av{
            width:32px;height:32px;border-radius:50%;
            background:linear-gradient(135deg,rgba(37,99,235,.4),rgba(124,58,237,.3));
            display:flex;align-items:center;justify-content:center;
            font-family:'JetBrains Mono',monospace;
            font-size:.62rem;font-weight:700;color:#93c5fd;
        }

        .user-name{font-size:.82rem;font-weight:700;color:#f1f5f9}
        .user-role{font-size:.65rem;color:#475569;text-transform:uppercase;letter-spacing:.06em}

        .logout-btn{
            width:100%;display:flex;align-items:center;justify-content:center;
            gap:8px;padding:10px 14px;border-radius:10px;
            background:rgba(220,38,38,.1);border:1px solid rgba(220,38,38,.18);
            color:#fca5a5;font-size:.8rem;font-weight:700;cursor:pointer;
            font-family:inherit;
        }

        .logout-btn svg{width:14px;height:14px}

        /* ── CONTENT ──────────────────────────────────────────── */
        .content{
            margin-left:var(--sidebar-w);
            width:calc(100% - var(--sidebar-w));
            min-height:100vh;
        }

        .topbar{
            position:sticky;top:0;z-index:50;height:58px;
            padding:0 28px;display:flex;align-items:center;gap:14px;
            background:rgba(240,244,249,.92);
            backdrop-filter:blur(16px);
            border-bottom:1px solid var(--border);
        }

        .topbar-title{font-size:.9rem;font-weight:800}
        .topbar-spacer{flex:1}

        .topbar-time{
            font-family:'JetBrains Mono',monospace;
            font-size:.72rem;color:var(--faint);
            background:var(--surface);border:1px solid var(--border);
            border-radius:8px;padding:5px 11px;
        }

        .live-dot{
            display:inline-block;width:7px;height:7px;border-radius:50%;
            background:#22c55e;box-shadow:0 0 0 2px rgba(34,197,94,.25);
            margin-right:6px;
        }

        /* ── PAGE BODY ────────────────────────────────────────── */
        .page-body{padding:28px 28px 72px}

        .page-header{
            display:flex;align-items:flex-start;
            justify-content:space-between;gap:20px;margin-bottom:24px;
        }

        .page-eyebrow{
            font-family:'JetBrains Mono',monospace;
            font-size:.65rem;font-weight:700;color:var(--accent);
            letter-spacing:.1em;text-transform:uppercase;margin-bottom:6px;
        }

        .page-h1{font-size:1.75rem;font-weight:800;letter-spacing:-.03em}

        .page-sub{margin-top:6px;color:var(--muted);font-size:.84rem;font-weight:500}

        .back-btn{
            display:inline-flex;align-items:center;gap:8px;
            padding:10px 15px;border-radius:var(--r-sm);
            background:var(--surface);color:var(--muted);
            text-decoration:none;font-size:.82rem;font-weight:800;
            border:1px solid var(--border);
            box-shadow:0 8px 20px rgba(15,29,53,.05);
        }

        .back-btn:hover{color:var(--text);border-color:var(--accent)}

        /* ── FORM LAYOUT (2 colonnes) ─────────────────────────── */
        .form-grid{
            display:grid;
            grid-template-columns:1fr 340px;
            gap:20px;
            align-items:start;
        }

        /* ── CARDS (même style que table-card de l'index) ─────── */
        .card{
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:var(--r);
            box-shadow:var(--shadow);
            overflow:hidden;
        }

        .card-header{
            padding:16px 20px;
            border-bottom:1px solid var(--border2);
            display:flex;align-items:center;gap:10px;
        }

        .card-header-ico{
            width:32px;height:32px;border-radius:9px;
            background:var(--accent-lt);
            display:flex;align-items:center;justify-content:center;
            color:var(--accent);
        }

        .card-header-ico.green{background:var(--green-lt);color:var(--green)}
        .card-header-ico.amber{background:var(--amber-lt);color:var(--amber)}
        .card-header-ico.violet{background:var(--violet-lt);color:var(--violet)}

        .card-title{font-size:.88rem;font-weight:800;color:var(--text)}
        .card-sub{font-size:.72rem;color:var(--faint);margin-top:1px}

        .card-body{padding:20px}

        /* ── FIELD ────────────────────────────────────────────── */
        .field{margin-bottom:18px}
        .field:last-child{margin-bottom:0}

        .field-label{
            font-size:.68rem;font-weight:800;color:var(--muted);
            text-transform:uppercase;letter-spacing:.07em;
            margin-bottom:7px;display:flex;align-items:center;gap:5px;
        }

        .req{color:var(--red)}

        .form-input{
            width:100%;padding:10px 13px;
            border:1px solid var(--border);border-radius:var(--r-sm);
            background:#fafbfc;font-family:'Plus Jakarta Sans',sans-serif;
            font-size:.84rem;color:var(--text);outline:none;transition:.15s;
        }

        .form-input:focus{
            border-color:var(--accent);background:white;
            box-shadow:0 0 0 3px rgba(37,99,235,.08);
        }

        .form-input::placeholder{color:var(--faint)}

        textarea.form-input{
            resize:vertical;min-height:220px;
            font-family:'JetBrains Mono',monospace;
            font-size:.8rem;line-height:1.7;
            padding-bottom:30px;
        }

        .field-hint{
            margin-top:5px;font-size:.72rem;
            color:var(--faint);font-weight:500;
        }

        /* ── TYPE GRID (4 cards) ──────────────────────────────── */
        .type-grid{
            display:grid;
            grid-template-columns:repeat(2,1fr);
            gap:8px;
        }

        .type-card{
            border:1.5px solid var(--border);border-radius:var(--r-sm);
            padding:12px 10px;cursor:pointer;
            display:flex;flex-direction:column;align-items:center;
            text-align:center;gap:7px;
            background:#fafbfc;transition:.15s;
            position:relative;user-select:none;
        }

        .type-card:hover{border-color:var(--accent);background:var(--accent-lt)}

        .type-card.selected{
            border-color:var(--accent);background:var(--accent-lt);
            box-shadow:0 0 0 3px rgba(37,99,235,.08);
        }

        .type-card input[type="radio"]{
            position:absolute;opacity:0;pointer-events:none;
        }

        .type-ico{
            width:36px;height:36px;border-radius:10px;
            background:#e8edf5;
            display:flex;align-items:center;justify-content:center;
            font-size:1.1rem;transition:.15s;
        }

        .type-card.selected .type-ico{
            background:var(--accent);
            box-shadow:0 4px 12px rgba(37,99,235,.3);
        }

        .type-name{font-size:.76rem;font-weight:800;color:var(--text)}
        .type-desc{font-size:.66rem;color:var(--faint);font-weight:500;line-height:1.3}

        /* ── TEXTAREA WRAPPER ─────────────────────────────────── */
        .textarea-wrap{position:relative}

        .char-count{
            position:absolute;bottom:9px;right:10px;
            font-family:'JetBrains Mono',monospace;
            font-size:.63rem;color:var(--faint);
            background:rgba(255,255,255,.9);
            padding:2px 7px;border-radius:5px;pointer-events:none;
        }

        /* ── DROP ZONE ────────────────────────────────────────── */
        .drop-zone{
            border:2px dashed var(--border);border-radius:var(--r-sm);
            padding:36px 16px;text-align:center;cursor:pointer;
            background:#fafbfc;transition:.15s;
        }

        .drop-zone:hover,.drop-zone.drag-over{
            border-color:var(--accent);background:var(--accent-lt);
        }

        .dz-icon{font-size:2.2rem;margin-bottom:8px;line-height:1}
        .dz-title{font-size:.84rem;font-weight:700;color:var(--text);margin-bottom:4px}
        .dz-sub{font-size:.72rem;color:var(--faint)}

        .file-preview-inner{
            display:flex;align-items:center;gap:12px;
            background:var(--accent-lt);border:1px solid #bfdbfe;
            border-radius:var(--r-sm);padding:12px 14px;margin-top:10px;
        }

        .file-icon-big{font-size:1.6rem}
        .file-name{font-size:.84rem;font-weight:800;color:#1d4ed8}
        .file-size{font-size:.72rem;color:var(--muted);margin-top:1px}

        .file-remove{
            margin-left:auto;font-size:.72rem;color:var(--red);
            font-weight:700;background:none;border:none;
            cursor:pointer;font-family:inherit;
            padding:3px 8px;border-radius:6px;
        }

        .file-remove:hover{background:var(--red-lt)}

        /* ── SIDEBAR RIGHT — CARDS ────────────────────────────── */
        .info-card{
            background:var(--surface);border:1px solid var(--border);
            border-radius:var(--r);box-shadow:var(--shadow);
            overflow:hidden;
        }

        .info-card + .info-card{margin-top:14px}

        .info-card-head{
            padding:13px 16px;
            border-bottom:1px solid var(--border2);
            display:flex;align-items:center;gap:9px;
        }

        .info-card-head-ico{
            width:28px;height:28px;border-radius:8px;
            display:flex;align-items:center;justify-content:center;
            font-size:.85rem;
        }

        .info-card-title{font-size:.8rem;font-weight:800;color:var(--text)}

        .info-card-body{padding:14px 16px}

        .process-steps{display:flex;flex-direction:column;gap:10px}

        .process-step{
            display:flex;align-items:flex-start;gap:10px;
        }

        .step-num{
            width:22px;height:22px;border-radius:50%;
            background:linear-gradient(135deg,var(--accent),#1e40af);
            color:white;font-size:.62rem;font-weight:800;
            display:flex;align-items:center;justify-content:center;
            flex-shrink:0;margin-top:1px;
            font-family:'JetBrains Mono',monospace;
        }

        .step-text{font-size:.78rem;color:var(--muted);font-weight:500;line-height:1.5}
        .step-text strong{color:var(--text);font-weight:700}

        .tip-list{display:flex;flex-direction:column;gap:8px}

        .tip-item{
            display:flex;align-items:flex-start;gap:9px;
            font-size:.76rem;color:var(--muted);font-weight:500;line-height:1.5;
        }

        .tip-dot{
            width:18px;height:18px;border-radius:50%;
            background:var(--green-lt);color:var(--green);
            font-size:.58rem;font-weight:800;
            display:flex;align-items:center;justify-content:center;
            flex-shrink:0;margin-top:1px;
        }

        .ia-badge{
            display:flex;align-items:center;gap:8px;
            background:linear-gradient(135deg,#0d1626,#1a2f5e);
            border-radius:var(--r-sm);padding:12px 14px;
            margin-bottom:0;
        }

        .ia-badge-ico{font-size:1.3rem}

        .ia-badge-text{font-size:.76rem;color:#93c5fd;font-weight:600;line-height:1.5}

        /* ── ERROR ────────────────────────────────────────────── */
        .error-box{
            background:var(--red-lt);border:1px solid #fecaca;
            border-radius:var(--r-sm);padding:13px 16px;
            margin-bottom:18px;
        }

        .error-box strong{
            font-size:.8rem;color:#991b1b;display:block;margin-bottom:5px;
        }

        .error-box li{
            font-size:.78rem;color:var(--red);font-weight:500;
            list-style:none;padding:1px 0;
        }

        /* ── FORM ACTIONS ─────────────────────────────────────── */
        .form-actions{
            display:flex;justify-content:flex-end;align-items:center;
            gap:10px;padding:16px 20px;
            border-top:1px solid var(--border2);
            background:#fafbfc;
        }

        .btn-cancel{
            display:inline-flex;align-items:center;gap:7px;
            padding:10px 16px;border-radius:var(--r-sm);
            background:var(--surface);border:1px solid var(--border);
            color:var(--muted);font-size:.82rem;font-weight:700;
            text-decoration:none;font-family:inherit;cursor:pointer;
            transition:.15s;
        }

        .btn-cancel:hover{border-color:var(--accent);color:var(--text)}

        .btn-submit{
            display:inline-flex;align-items:center;gap:8px;
            padding:10px 20px;border-radius:var(--r-sm);
            background:var(--accent);color:white;
            font-size:.84rem;font-weight:800;
            border:1px solid var(--accent);cursor:pointer;
            font-family:inherit;
            box-shadow:0 8px 20px rgba(37,99,235,.22);
            transition:.15s;
        }

        .btn-submit:hover{background:#1d4ed8}
        .btn-submit:disabled{opacity:.6;cursor:not-allowed}

        /* ── RESPONSIVE ───────────────────────────────────────── */
        @media(max-width:1100px){
            .form-grid{grid-template-columns:1fr}
        }

        @media(max-width:1000px){
            .sidebar{display:none}
            .content{margin-left:0;width:100%}
        }

        @media(max-width:650px){
            .page-body{padding:22px 16px 60px}
            .page-header{flex-direction:column}
            .type-grid{grid-template-columns:repeat(2,1fr)}
        }

        @keyframes spin{to{transform:rotate(360deg)}}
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
            <div class="topbar-title">Nouvelle analyse</div>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </header>

        <section class="page-body">

            <!-- Page header -->
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Analyses IA</div>
                    <h1 class="page-h1">Nouvelle analyse</h1>
                    <p class="page-sub">Soumettez vos données — le module IA génère le score de risque et les recommandations.</p>
                </div>
                <a href="{{ route('analyses.index') }}" class="back-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="15 18 9 12 15 6"/></svg>
                    Retour à la liste
                </a>
            </div>

            <!-- Erreurs de validation -->
            @if ($errors->any())
                <div class="error-box" style="margin-bottom:18px">
                    <strong>Veuillez corriger les erreurs suivantes :</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Grille principale -->
            <div class="form-grid">

                <!-- ── COLONNE GAUCHE : formulaire ───────────────── -->
                <form method="POST" action="{{ route('analyses.store') }}"
                      id="analysisForm" enctype="multipart/form-data">
                    @csrf

                    <!-- Card 1 : Informations générales -->
                    <div class="card" style="margin-bottom:16px">
                        <div class="card-header">
                            <div class="card-header-ico">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                            </div>
                            <div>
                                <div class="card-title">Informations générales</div>
                                <div class="card-sub">Titre et type de données à analyser</div>
                            </div>
                        </div>

                        <div class="card-body">

                            <!-- Titre -->
                            <div class="field">
                                <label class="field-label" for="title">
                                    Titre de l'analyse <span class="req">*</span>
                                </label>
                                <input
                                    type="text"
                                    id="title"
                                    name="title"
                                    value="{{ old('title') }}"
                                    placeholder="Ex : Journal d'accès serveur — 24 mai 2026"
                                    class="form-input"
                                    required
                                    maxlength="255"
                                >
                                <p class="field-hint">Donnez un titre clair pour retrouver facilement cette analyse.</p>
                            </div>

                            <!-- Type de donnée -->
                            <div class="field">
                                <label class="field-label">
                                    Type de donnée <span class="req">*</span>
                                </label>
                                <div class="type-grid">

                                    <label class="type-card" onclick="selectType(this)">
                                        <input type="radio" name="data_type" value="log"
                                               {{ old('data_type') === 'log' ? 'checked' : '' }}>
                                        <div class="type-ico">📋</div>
                                        <div class="type-name">Log de sécurité</div>
                                        <div class="type-desc">Journaux d'accès, erreurs système</div>
                                    </label>

                                    <label class="type-card" onclick="selectType(this)">
                                        <input type="radio" name="data_type" value="incident"
                                               {{ old('data_type') === 'incident' ? 'checked' : '' }}>
                                        <div class="type-ico">🚨</div>
                                        <div class="type-name">Incident</div>
                                        <div class="type-desc">Intrusion ou comportement suspect</div>
                                    </label>

                                    <label class="type-card" onclick="selectType(this)">
                                        <input type="radio" name="data_type" value="texte"
                                               {{ old('data_type') === 'texte' ? 'checked' : '' }}>
                                        <div class="type-ico">📝</div>
                                        <div class="type-name">Texte général</div>
                                        <div class="type-desc">Description ou rapport libre</div>
                                    </label>

                                    <label class="type-card" onclick="selectType(this)">
                                        <input type="radio" name="data_type" value="document"
                                               {{ old('data_type') === 'document' ? 'checked' : '' }}>
                                        <div class="type-ico">📄</div>
                                        <div class="type-name">Document</div>
                                        <div class="type-desc">PDF, DOCX ou fichier TXT</div>
                                    </label>

                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Card 2 : Contenu -->
                    <div class="card">
                        <div class="card-header">
                            <div class="card-header-ico violet">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                            </div>
                            <div>
                                <div class="card-title">Contenu à analyser</div>
                                <div class="card-sub">Texte libre ou fichier selon le type choisi</div>
                            </div>
                        </div>

                        <div class="card-body">

                            <!-- Textarea (log / incident / texte) -->
                            <div id="textareaBlock">
                                <div class="field">
                                    <label class="field-label" for="content">
                                        Contenu <span class="req">*</span>
                                    </label>
                                    <div class="textarea-wrap">
                                        <textarea
                                            id="content"
                                            name="content"
                                            rows="10"
                                            placeholder="Collez ici les logs, la description de l'incident ou le texte à analyser...

Exemple :
[2026-05-24 03:47:21] WARN  Failed login — user: admin — IP: 192.168.1.42
[2026-05-24 03:47:23] WARN  Failed login — user: admin — IP: 192.168.1.42
[2026-05-24 03:47:25] ERROR Brute-force threshold exceeded — IP blocked"
                                            class="form-input"
                                            minlength="10"
                                            oninput="updateCounter(this)"
                                        >{{ old('content') }}</textarea>
                                        <span class="char-count" id="charCounter">0 car.</span>
                                    </div>
                                    <p class="field-hint">Minimum 10 caractères. Plus le contenu est détaillé, plus l'analyse sera précise.</p>
                                </div>
                            </div>

                            <!-- Upload (document uniquement) -->
                            <div id="uploadBlock" style="display:none">
                                <div class="field">
                                    <label class="field-label">
                                        Fichier à analyser <span class="req">*</span>
                                    </label>

                                    <div class="drop-zone" id="dropZone"
                                         onclick="document.getElementById('document').click()"
                                         ondragover="event.preventDefault();this.classList.add('drag-over')"
                                         ondragleave="this.classList.remove('drag-over')"
                                         ondrop="handleDrop(event)">
                                        <div id="dzContent">
                                            <div class="dz-icon">📂</div>
                                            <div class="dz-title">Glissez votre fichier ici</div>
                                            <div class="dz-sub">ou cliquez pour sélectionner — PDF, DOCX, TXT (max 5 Mo)</div>
                                        </div>
                                    </div>

                                    <div id="filePreview" style="display:none">
                                        <div class="file-preview-inner">
                                            <span class="file-icon-big" id="fileIcon">📄</span>
                                            <div>
                                                <div class="file-name" id="fileName"></div>
                                                <div class="file-size" id="fileSize"></div>
                                            </div>
                                            <button type="button" class="file-remove" onclick="clearFile()">✕ Retirer</button>
                                        </div>
                                    </div>

                                    <input type="file" id="document" name="document"
                                           accept=".pdf,.txt,.docx" style="display:none"
                                           onchange="handleFileSelect(this)">

                                    <p class="field-hint">Le texte sera extrait automatiquement puis transmis au module IA.</p>
                                </div>
                            </div>

                        </div>

                        <!-- Actions dans le footer de la card -->
                        <div class="form-actions">
                            <a href="{{ route('analyses.index') }}" class="btn-cancel">
                                Annuler
                            </a>
                            <button type="submit" class="btn-submit" id="submitBtn">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                Lancer l'analyse IA
                            </button>
                        </div>

                    </div>

                </form>

                <!-- ── COLONNE DROITE : infos ─────────────────────── -->
                <div>

                    <!-- Processus IA -->
                    <div class="info-card">
                        <div class="info-card-head">
                            <div class="info-card-head-ico" style="background:var(--violet-lt)">🧠</div>
                            <div class="info-card-title">Comment fonctionne l'analyse ?</div>
                        </div>
                        <div class="info-card-body">
                            <div class="process-steps">
                                <div class="process-step">
                                    <div class="step-num">1</div>
                                    <div class="step-text"><strong>Soumission</strong> — Vous saisissez ou importez vos données.</div>
                                </div>
                                <div class="process-step">
                                    <div class="step-num">2</div>
                                    <div class="step-text"><strong>Prétraitement</strong> — Le système nettoie et structure le contenu.</div>
                                </div>
                                <div class="process-step">
                                    <div class="step-num">3</div>
                                    <div class="step-text"><strong>Analyse IA</strong> — Détection des anomalies et évaluation du risque.</div>
                                </div>
                                <div class="process-step">
                                    <div class="step-num">4</div>
                                    <div class="step-text"><strong>Résultats</strong> — Score, sévérité, conformité et recommandations.</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Conseils -->
                    <div class="info-card" style="margin-top:14px">
                        <div class="info-card-head">
                            <div class="info-card-head-ico" style="background:var(--green-lt)">✅</div>
                            <div class="info-card-title">Conseils pour une bonne analyse</div>
                        </div>
                        <div class="info-card-body">
                            <div class="tip-list">
                                <div class="tip-item">
                                    <div class="tip-dot">✓</div>
                                    Choisissez le type de donnée correspondant au contenu soumis.
                                </div>
                                <div class="tip-item">
                                    <div class="tip-dot">✓</div>
                                    Pour les logs, incluez les horodatages et les adresses IP.
                                </div>
                                <div class="tip-item">
                                    <div class="tip-dot">✓</div>
                                    Pour les incidents, décrivez les actions et le contexte précisément.
                                </div>
                                <div class="tip-item">
                                    <div class="tip-dot">✓</div>
                                    Plus le contenu est complet, plus les recommandations seront pertinentes.
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Badge IA -->
                    <div class="info-card" style="margin-top:14px">
                        <div class="info-card-body" style="padding:14px">
                            <div class="ia-badge">
                                <span class="ia-badge-ico">⚡</span>
                                <div class="ia-badge-text">
                                    Module IA actif — Détection des menaces, score de risque 0–100 et recommandations de sécurité générés automatiquement.
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </section>
    </main>
</div>

<script>
    // ── Sélection du type ─────────────────────────────────────
    function selectType(card) {
        document.querySelectorAll('.type-card').forEach(c => c.classList.remove('selected'));
        card.classList.add('selected');
        const radio = card.querySelector('input[type="radio"]');
        radio.checked = true;
        toggleContent(radio.value);
    }

    function toggleContent(type) {
        const tb = document.getElementById('textareaBlock');
        const ub = document.getElementById('uploadBlock');
        const ta = document.getElementById('content');
        const fi = document.getElementById('document');

        if (type === 'document') {
            tb.style.display = 'none';
            ub.style.display = 'block';
            ta.removeAttribute('required');
            fi.setAttribute('required', '');
        } else {
            tb.style.display = 'block';
            ub.style.display = 'none';
            ta.setAttribute('required', '');
            fi.removeAttribute('required');
        }
    }

    // ── Fichier ───────────────────────────────────────────────
    function handleFileSelect(input) {
        if (input.files && input.files[0]) showFile(input.files[0]);
    }

    function handleDrop(event) {
        event.preventDefault();
        document.getElementById('dropZone').classList.remove('drag-over');
        const file = event.dataTransfer.files[0];
        if (!file) return;
        const ext = file.name.split('.').pop().toLowerCase();
        if (!['pdf','txt','docx'].includes(ext)) {
            alert('Format non supporté. Utilisez PDF, DOCX ou TXT.'); return;
        }
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('document').files = dt.files;
        showFile(file);
    }

    function showFile(file) {
        const icons = {pdf:'📕',txt:'📃',docx:'📘'};
        const ext = file.name.split('.').pop().toLowerCase();
        document.getElementById('fileIcon').textContent = icons[ext] || '📄';
        document.getElementById('fileName').textContent = file.name;
        document.getElementById('fileSize').textContent = (file.size/1024).toFixed(1) + ' Ko';
        document.getElementById('dzContent').style.display = 'none';
        document.getElementById('dropZone').style.cssText = 'padding:0;border:none;cursor:default;background:none';
        document.getElementById('filePreview').style.display = 'block';
    }

    function clearFile() {
        document.getElementById('document').value = '';
        document.getElementById('dzContent').style.display = 'block';
        document.getElementById('dropZone').style.cssText = '';
        document.getElementById('filePreview').style.display = 'none';
    }

    // ── Compteur caractères ───────────────────────────────────
    function updateCounter(ta) {
        const el = document.getElementById('charCounter');
        el.textContent = ta.value.length + ' car.';
        el.style.color = ta.value.length < 10 ? 'var(--red)' : 'var(--faint)';
    }

    // ── Feedback submit ───────────────────────────────────────
    document.getElementById('analysisForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = `
            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                 style="animation:spin .8s linear infinite">
                <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
            </svg>
            Analyse en cours...
        `;
    });

    // ── Init ──────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', function() {
        const checked = document.querySelector('.type-card input:checked');
        if (checked) {
            checked.closest('.type-card').classList.add('selected');
            toggleContent(checked.value);
        }
        const ta = document.getElementById('content');
        if (ta) updateCounter(ta);
    });
</script>
</body>
</html>