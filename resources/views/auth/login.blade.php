<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion — SecureCompliance</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{
            font-family:'Inter',sans-serif;
            background:#f8fbff;
            color:#0f172a;
            min-height:100vh;
            overflow-x:hidden;
        }

        .page{
            min-height:100vh;
            display:grid;
            grid-template-columns:1fr 1fr;
            background:
                radial-gradient(circle at top left, rgba(99,102,241,0.14), transparent 35%),
                radial-gradient(circle at bottom right, rgba(14,165,233,0.12), transparent 35%),
                #f8fbff;
        }

        /* LEFT PANEL */

        .left-panel{
            display:flex;
            flex-direction:column;
            justify-content:space-between;
            padding:48px 56px;
            background:linear-gradient(145deg,#1e1b4b,#1e3a8a,#0c4a6e);
            position:relative;
            overflow:hidden;
        }

        .left-panel::before{
            content:'';
            position:absolute;
            width:500px;
            height:500px;
            border-radius:50%;
            background:rgba(99,102,241,0.15);
            top:-150px;
            right:-150px;
        }

        .left-panel::after{
            content:'';
            position:absolute;
            width:350px;
            height:350px;
            border-radius:50%;
            background:rgba(14,165,233,0.12);
            bottom:-100px;
            left:-100px;
        }

        .left-logo{
            display:flex;
            align-items:center;
            gap:12px;
            font-size:20px;
            font-weight:800;
            color:white;
            position:relative;
            z-index:2;
        }

        .left-logo-box{
            width:40px;
            height:40px;
            border-radius:12px;
            background:rgba(255,255,255,0.15);
            border:1px solid rgba(255,255,255,0.25);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:18px;
        }

        .left-content{
            position:relative;
            z-index:2;
        }

        .left-content h2{
            font-size:42px;
            font-weight:800;
            color:white;
            line-height:1.1;
            letter-spacing:-2px;
            margin-bottom:18px;
        }

        .left-content p{
            color:rgba(255,255,255,0.65);
            font-size:17px;
            line-height:1.8;
            margin-bottom:40px;
            max-width:400px;
        }

        .left-features{
            display:flex;
            flex-direction:column;
            gap:16px;
        }

        .left-feature{
            display:flex;
            align-items:center;
            gap:14px;
            background:rgba(255,255,255,0.07);
            border:1px solid rgba(255,255,255,0.12);
            border-radius:18px;
            padding:16px 20px;
            backdrop-filter:blur(10px);
        }

        .left-feature-icon{
            width:42px;
            height:42px;
            border-radius:12px;
            background:rgba(255,255,255,0.12);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:20px;
            flex-shrink:0;
        }

        .left-feature-text h4{
            color:white;
            font-size:15px;
            font-weight:600;
            margin-bottom:3px;
        }

        .left-feature-text p{
            color:rgba(255,255,255,0.55);
            font-size:13px;
            margin:0;
            line-height:1.5;
        }

        .left-footer{
            color:rgba(255,255,255,0.4);
            font-size:13px;
            position:relative;
            z-index:2;
        }

        /* RIGHT PANEL */

        .right-panel{
            display:flex;
            align-items:center;
            justify-content:center;
            padding:48px 56px;
        }

        .form-container{
            width:100%;
            max-width:440px;
        }

        .form-back{
            display:inline-flex;
            align-items:center;
            gap:8px;
            color:#64748b;
            font-size:14px;
            font-weight:500;
            margin-bottom:40px;
            text-decoration:none;
            transition:0.2s;
        }

        .form-back:hover{
            color:#2563eb;
        }

        .form-back svg{
            width:16px;
            height:16px;
        }

        .form-header{
            margin-bottom:36px;
        }

        .form-badge{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:8px 16px;
            border-radius:999px;
            background:white;
            border:1px solid #e2e8f0;
            color:#2563eb;
            font-size:13px;
            font-weight:700;
            margin-bottom:20px;
            box-shadow:0 8px 24px rgba(15,23,42,0.06);
        }

        .form-header h1{
            font-size:34px;
            font-weight:800;
            letter-spacing:-1.5px;
            margin-bottom:10px;
        }

        .form-header p{
            color:#64748b;
            font-size:16px;
            line-height:1.7;
        }

        /* FORM */

        .form-group{
            margin-bottom:20px;
        }

        .form-group label{
            display:block;
            font-size:14px;
            font-weight:600;
            color:#334155;
            margin-bottom:8px;
        }

        .form-group input{
            width:100%;
            padding:15px 18px;
            border-radius:14px;
            border:1.5px solid #e2e8f0;
            background:white;
            font-family:'Inter',sans-serif;
            font-size:15px;
            color:#0f172a;
            outline:none;
            transition:0.2s;
            box-shadow:0 4px 12px rgba(15,23,42,0.04);
        }

        .form-group input:focus{
            border-color:#2563eb;
            box-shadow:0 0 0 4px rgba(37,99,235,0.1);
        }

        .form-group input::placeholder{
            color:#94a3b8;
        }

        .form-options{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:28px;
        }

        .checkbox-wrap{
            display:flex;
            align-items:center;
            gap:8px;
            cursor:pointer;
        }

        .checkbox-wrap input[type="checkbox"]{
            width:18px;
            height:18px;
            border-radius:5px;
            accent-color:#2563eb;
            cursor:pointer;
        }

        .checkbox-wrap span{
            font-size:14px;
            color:#64748b;
        }

        .forgot-link{
            font-size:14px;
            color:#2563eb;
            font-weight:600;
        }

        .forgot-link:hover{
            text-decoration:underline;
        }

        .btn-submit{
            width:100%;
            padding:17px;
            border-radius:14px;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
            font-family:'Inter',sans-serif;
            font-size:16px;
            font-weight:700;
            border:none;
            cursor:pointer;
            box-shadow:0 20px 40px rgba(37,99,235,0.3);
            transition:0.3s;
            letter-spacing:0.2px;
        }

        .btn-submit:hover{
            transform:translateY(-2px);
            box-shadow:0 28px 50px rgba(37,99,235,0.35);
        }

        .btn-submit:active{
            transform:translateY(0);
        }

        .divider{
            display:flex;
            align-items:center;
            gap:14px;
            margin:26px 0;
        }

        .divider hr{
            flex:1;
            border:none;
            border-top:1px solid #e2e8f0;
        }

        .divider span{
            color:#94a3b8;
            font-size:13px;
            font-weight:500;
            white-space:nowrap;
        }

        .register-link{
            text-align:center;
            font-size:15px;
            color:#64748b;
        }

        .register-link a{
            color:#2563eb;
            font-weight:700;
            text-decoration:none;
        }

        .register-link a:hover{
            text-decoration:underline;
        }

        /* ERROR MESSAGES */

        .error-message{
            background:#fef2f2;
            border:1px solid #fecaca;
            border-radius:12px;
            padding:14px 18px;
            color:#dc2626;
            font-size:14px;
            margin-bottom:22px;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .error-message svg{
            width:18px;
            height:18px;
            flex-shrink:0;
        }

        /* STATUS BADGE */

        .status-bar{
            display:flex;
            align-items:center;
            gap:10px;
            padding:12px 18px;
            background:rgba(34,197,94,0.08);
            border:1px solid rgba(34,197,94,0.2);
            border-radius:12px;
            margin-bottom:24px;
        }

        .status-dot{
            width:8px;
            height:8px;
            border-radius:50%;
            background:#22c55e;
            animation:pulse-dot 2s infinite;
        }

        .status-bar span{
            font-size:13px;
            color:#15803d;
            font-weight:600;
        }

        @keyframes pulse-dot{
            0%,100%{ opacity:1; transform:scale(1); }
            50%{ opacity:0.6; transform:scale(0.8); }
        }

        /* RESPONSIVE */

        @media(max-width:900px){
            .page{
                grid-template-columns:1fr;
            }
            .left-panel{
                display:none;
            }
            .right-panel{
                padding:40px 24px;
                align-items:flex-start;
                padding-top:60px;
            }
            .form-container{
                max-width:100%;
            }
        }

    </style>
</head>

<body>

<div class="page">

    <!-- LEFT PANEL -->

    <div class="left-panel">

        <div class="left-logo">
            <div class="left-logo-box">✦</div>
            SecureCompliance
        </div>

        <div class="left-content">

            <h2>
                Bienvenue<br>
                de retour.
            </h2>

            <p>
                Connectez-vous pour accéder à votre tableau de bord
                et piloter votre conformité en temps réel.
            </p>

            <div class="left-features">

                <div class="left-feature">
                    <div class="left-feature-icon">🛡️</div>
                    <div class="left-feature-text">
                        <h4>Sécurité renforcée</h4>
                        <p>Chiffrement AES-256 & TLS 1.3</p>
                    </div>
                </div>

                <div class="left-feature">
                    <div class="left-feature-icon">📊</div>
                    <div class="left-feature-text">
                        <h4>Dashboard temps réel</h4>
                        <p>Tous vos incidents centralisés</p>
                    </div>
                </div>

                <div class="left-feature">
                    <div class="left-feature-icon">✅</div>
                    <div class="left-feature-text">
                        <h4>Conformité automatisée</h4>
                        <p>RGPD, ISO 27001 & NIS2</p>
                    </div>
                </div>

            </div>

        </div>

        <div class="left-footer">
            © {{ date('Y') }} SecureCompliance — Tous droits réservés.
        </div>

    </div>

    <!-- RIGHT PANEL -->

    <div class="right-panel">

        <div class="form-container">

            <a href="{{ url('/') }}" class="form-back">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Retour à l'accueil
            </a>

            <div class="status-bar">
                <div class="status-dot"></div>
                <span>Tous les systèmes sont opérationnels</span>
            </div>

            <div class="form-header">

                <div class="form-badge">
                    🔐 Connexion sécurisée
                </div>

                <h1>Connexion</h1>

                <p>Entrez vos identifiants pour accéder à votre espace.</p>

            </div>

            @if ($errors->any())
                <div class="error-message">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">

                @csrf

                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="votre@email.com"
                        required
                        autofocus
                        autocomplete="email"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="••••••••••"
                        required
                        autocomplete="current-password"
                    >
                </div>

                <div class="form-options">

                    <label class="checkbox-wrap">
                        <input type="checkbox" name="remember">
                        <span>Se souvenir de moi</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-link">
                            Mot de passe oublié ?
                        </a>
                    @endif

                </div>

                <button type="submit" class="btn-submit">
                    Se connecter
                </button>

            </form>

            @if (Route::has('register'))
                <div class="divider">
                    <hr>
                    <span>Pas encore de compte ?</span>
                    <hr>
                </div>

                <p class="register-link">
                    <a href="{{ route('register') }}">Créer un compte gratuitement →</a>
                </p>
            @endif

        </div>

    </div>

</div>

</body>
</html>