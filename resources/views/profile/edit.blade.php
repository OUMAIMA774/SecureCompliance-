<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon profil — SecureCompliance </title>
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
            letter-spacing:.04em;
            text-transform:uppercase;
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
            max-width:1120px;
        }

        .page-header{
            display:flex;
            align-items:flex-start;
            justify-content:space-between;
            gap:18px;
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
            letter-spacing:-.03em;
            line-height:1.2;
            margin-bottom:7px;
        }

        .page-sub{
            color:var(--muted);
            font-size:.84rem;
            font-weight:500;
        }

        .profile-grid{
            display:grid;
            grid-template-columns:340px 1fr;
            gap:18px;
            align-items:start;
        }

        .profile-card,
        .form-card{
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:var(--r);
            box-shadow:var(--shadow);
            overflow:hidden;
        }

        .profile-card{
            padding:24px;
        }

        .profile-avatar{
            width:76px;
            height:76px;
            border-radius:22px;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            display:flex;
            align-items:center;
            justify-content:center;
            color:white;
            font-family:'JetBrains Mono',monospace;
            font-size:1.25rem;
            font-weight:800;
            box-shadow:0 12px 28px rgba(37,99,235,.25);
            margin-bottom:18px;
        }

        .profile-name{
            font-size:1.15rem;
            font-weight:800;
            color:var(--text);
            margin-bottom:4px;
        }

        .profile-email{
            font-size:.82rem;
            color:var(--muted);
            word-break:break-all;
            margin-bottom:18px;
        }

        .profile-role{
            display:inline-flex;
            align-items:center;
            gap:6px;
            padding:5px 11px;
            border-radius:999px;
            background:var(--accent-lt);
            color:#1e40af;
            border:1px solid #bfdbfe;
            font-size:.68rem;
            font-weight:800;
            text-transform:uppercase;
            letter-spacing:.05em;
        }

        .profile-role-dot{
            width:6px;
            height:6px;
            border-radius:50%;
            background:var(--accent);
        }

        .profile-meta{
            margin-top:22px;
            border-top:1px solid var(--border2);
            padding-top:16px;
        }

        .profile-meta-row{
            display:flex;
            justify-content:space-between;
            gap:12px;
            padding:9px 0;
            border-bottom:1px solid var(--border2);
        }

        .profile-meta-row:last-child{
            border-bottom:0;
        }

        .profile-meta-label{
            font-size:.72rem;
            color:var(--faint);
            font-weight:800;
            text-transform:uppercase;
            letter-spacing:.06em;
        }

        .profile-meta-value{
            font-size:.78rem;
            color:var(--text);
            font-weight:700;
            text-align:right;
        }

        .form-stack{
            display:grid;
            gap:18px;
        }

        .form-card-header{
            padding:15px 18px;
            border-bottom:1px solid var(--border2);
            background:#fbfdff;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .form-card-icon{
            width:32px;
            height:32px;
            border-radius:9px;
            display:flex;
            align-items:center;
            justify-content:center;
            flex-shrink:0;
        }

        .ico-blue{background:var(--accent-lt)}
        .ico-red{background:var(--red-lt)}
        .ico-green{background:var(--green-lt)}

        .form-card-title{
            font-size:.92rem;
            font-weight:800;
            color:var(--text);
        }

        .form-card-sub{
            font-size:.73rem;
            color:var(--muted);
            margin-top:2px;
        }

        .form-card-body{
            padding:20px;
        }

        .form-row{
            margin-bottom:16px;
        }

        .form-row:last-child{
            margin-bottom:0;
        }

        label{
            display:block;
            margin-bottom:7px;
            font-size:.76rem;
            font-weight:800;
            color:var(--muted);
            text-transform:uppercase;
            letter-spacing:.06em;
        }

        input{
            width:100%;
            padding:11px 13px;
            border:1px solid var(--border);
            border-radius:var(--r-sm);
            background:var(--bg);
            color:var(--text);
            font-family:inherit;
            font-size:.88rem;
            outline:none;
            transition:.18s;
        }

        input:focus{
            background:white;
            border-color:var(--accent);
            box-shadow:0 0 0 3px rgba(37,99,235,.1);
        }

        .input-error{
            margin-top:6px;
            font-size:.75rem;
            color:var(--red);
            font-weight:600;
        }

        .success-msg{
            display:inline-flex;
            align-items:center;
            gap:7px;
            padding:8px 11px;
            border-radius:var(--r-sm);
            background:var(--green-lt);
            color:var(--green);
            border:1px solid rgba(22,163,74,.2);
            font-size:.78rem;
            font-weight:800;
            margin-left:10px;
        }

        .btn-row{
            display:flex;
            align-items:center;
            gap:10px;
            flex-wrap:wrap;
            margin-top:18px;
        }

        .primary-btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:7px;
            padding:10px 16px;
            border-radius:var(--r-sm);
            border:1px solid var(--accent);
            background:var(--accent);
            color:white;
            font-size:.82rem;
            font-weight:800;
            cursor:pointer;
            font-family:inherit;
            transition:.18s;
        }

        .primary-btn:hover{
            background:#1d4ed8;
        }

        .danger-btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:7px;
            padding:10px 16px;
            border-radius:var(--r-sm);
            border:1px solid rgba(220,38,38,.25);
            background:var(--red-lt);
            color:var(--red);
            font-size:.82rem;
            font-weight:800;
            cursor:pointer;
            font-family:inherit;
            transition:.18s;
        }

        .danger-btn:hover{
            background:#fee2e2;
            border-color:rgba(220,38,38,.4);
        }

        .hint{
            margin-top:8px;
            font-size:.78rem;
            color:var(--muted);
            line-height:1.6;
        }

        .danger-zone{
            border-color:#fecaca;
        }

        @media(max-width:980px){
            .profile-grid{
                grid-template-columns:1fr;
            }
        }

        @media(max-width:700px){
            .sidebar{display:none}
            .content{margin-left:0;width:100%}
            .page-body{padding:22px 16px 60px}
            .page-header{flex-direction:column}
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
            <p class="nav-section-label">Navigation</p>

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

            <a href="{{ route('admin.tasks.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Tâches
            </a>

            <a href="{{ route('admin.audit-logs.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
                Audit logs
            </a>

            <a href="{{ route('profile.edit') }}" class="nav-link active">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                Mon profil
            </a>
        </nav>

        <div class="sidebar-foot">
            <a href="{{ route('profile.edit') }}" class="user-block">
                <div class="user-av">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <div>
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">{{ ucfirst(Auth::user()->role ?? 'Utilisateur') }}</div>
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
            <div class="topbar-title">Mon profil</div>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </header>

        <section class="page-body">
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Compte utilisateur</div>
                    <h1 class="page-h1">Mon profil</h1>
                    <p class="page-sub">
                        Modifier les informations du compte et gérer les paramètres de sécurité.
                    </p>
                </div>
            </div>

            <div class="profile-grid">

                <aside class="profile-card">
                    <div class="profile-avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>

                    <div class="profile-name">{{ Auth::user()->name }}</div>
                    <div class="profile-email">{{ Auth::user()->email }}</div>

                    <div class="profile-role">
                        <span class="profile-role-dot"></span>
                        {{ ucfirst(Auth::user()->role ?? 'Utilisateur') }}
                    </div>

                    <div class="profile-meta">
                        <div class="profile-meta-row">
                            <span class="profile-meta-label">Compte</span>
                            <span class="profile-meta-value">Actif</span>
                        </div>

                        <div class="profile-meta-row">
                            <span class="profile-meta-label">Créé le</span>
                            <span class="profile-meta-value">
                                {{ Auth::user()->created_at ? Auth::user()->created_at->format('d/m/Y') : '—' }}
                            </span>
                        </div>

                        <div class="profile-meta-row">
                            <span class="profile-meta-label">Mise à jour</span>
                            <span class="profile-meta-value">
                                {{ Auth::user()->updated_at ? Auth::user()->updated_at->format('d/m/Y') : '—' }}
                            </span>
                        </div>
                    </div>
                </aside>

                <div class="form-stack">

                    <div class="form-card">
                        <div class="form-card-header">
                            <div class="form-card-icon ico-blue">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </div>
                            <div>
                                <div class="form-card-title">Informations personnelles</div>
                                <div class="form-card-sub">Nom, adresse email et informations de connexion</div>
                            </div>
                        </div>

                        <div class="form-card-body">
                            @include('profile.partials.update-profile-information-form')
                        </div>
                    </div>

                    <div class="form-card">
                        <div class="form-card-header">
                            <div class="form-card-icon ico-green">
                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="#16a34a" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </div>
                            <div>
                                <div class="form-card-title">Sécurité du compte</div>
                                <div class="form-card-sub">Mettre à jour le mot de passe administrateur</div>
                            </div>
                        </div>

                        <div class="form-card-body">
                            @include('profile.partials.update-password-form')
                        </div>
                    </div>

                    

                </div>
        </section>
    </main>
</div>
</body>
</html>