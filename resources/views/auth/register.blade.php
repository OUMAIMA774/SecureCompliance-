<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription — SecureCompliance</title>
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

        /* PRICING MINI CARD */

        .mini-pricing{
            background:rgba(255,255,255,0.07);
            border:1px solid rgba(255,255,255,0.15);
            border-radius:22px;
            padding:24px;
            backdrop-filter:blur(10px);
            margin-bottom:20px;
        }

        .mini-pricing-header{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:16px;
        }

        .mini-pricing-name{
            color:white;
            font-weight:700;
            font-size:16px;
        }

        .mini-pricing-badge{
            background:rgba(255,255,255,0.15);
            border:1px solid rgba(255,255,255,0.2);
            border-radius:999px;
            padding:5px 12px;
            color:rgba(255,255,255,0.85);
            font-size:12px;
            font-weight:600;
        }

        .mini-pricing-price{
            color:white;
            font-size:32px;
            font-weight:800;
            margin-bottom:16px;
            letter-spacing:-1px;
        }

        .mini-pricing-price span{
            font-size:15px;
            font-weight:500;
            color:rgba(255,255,255,0.55);
        }

        .mini-pricing-items{
            display:flex;
            flex-direction:column;
            gap:10px;
        }

        .mini-pricing-item{
            display:flex;
            align-items:center;
            gap:10px;
            color:rgba(255,255,255,0.75);
            font-size:14px;
        }

        .mini-check{
            width:20px;
            height:20px;
            border-radius:50%;
            background:rgba(34,197,94,0.2);
            border:1px solid rgba(34,197,94,0.35);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:11px;
            flex-shrink:0;
            color:#86efac;
        }

        .trust-row{
            display:flex;
            gap:12px;
        }

        .trust-pill{
            display:flex;
            align-items:center;
            gap:7px;
            background:rgba(255,255,255,0.07);
            border:1px solid rgba(255,255,255,0.12);
            border-radius:999px;
            padding:8px 14px;
            color:rgba(255,255,255,0.7);
            font-size:12px;
            font-weight:500;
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
            overflow-y:auto;
        }

        .form-container{
            width:100%;
            max-width:460px;
            padding:10px 0;
        }

        .form-back{
            display:inline-flex;
            align-items:center;
            gap:8px;
            color:#64748b;
            font-size:14px;
            font-weight:500;
            margin-bottom:32px;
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
            margin-bottom:32px;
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
            margin-bottom:18px;
            box-shadow:0 8px 24px rgba(15,23,42,0.06);
        }

        .form-header h1{
            font-size:32px;
            font-weight:800;
            letter-spacing:-1.5px;
            margin-bottom:8px;
        }

        .form-header p{
            color:#64748b;
            font-size:15px;
            line-height:1.7;
        }

        /* FORM GRID */

        .form-row{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:16px;
        }

        .form-group{
            margin-bottom:18px;
        }

        .form-group label{
            display:block;
            font-size:14px;
            font-weight:600;
            color:#334155;
            margin-bottom:7px;
        }

        .form-group input,
        .form-group select{
            width:100%;
            padding:14px 18px;
            border-radius:14px;
            border:1.5px solid #e2e8f0;
            background:white;
            font-family:'Inter',sans-serif;
            font-size:15px;
            color:#0f172a;
            outline:none;
            transition:0.2s;
            box-shadow:0 4px 12px rgba(15,23,42,0.04);
            appearance:none;
        }

        .form-group input:focus,
        .form-group select:focus{
            border-color:#2563eb;
            box-shadow:0 0 0 4px rgba(37,99,235,0.1);
        }

        .form-group input::placeholder{
            color:#94a3b8;
        }

        /* PASSWORD STRENGTH */

        .pwd-strength{
            margin-top:8px;
            display:flex;
            gap:5px;
            align-items:center;
        }

        .pwd-bar{
            height:4px;
            flex:1;
            border-radius:999px;
            background:#e2e8f0;
            transition:0.3s;
        }

        .pwd-bar.active-weak{ background:#ef4444; }
        .pwd-bar.active-medium{ background:#f59e0b; }
        .pwd-bar.active-strong{ background:#22c55e; }

        .pwd-label{
            font-size:12px;
            color:#94a3b8;
            margin-left:6px;
            min-width:50px;
        }

        /* TERMS */

        .terms-wrap{
            display:flex;
            align-items:flex-start;
            gap:10px;
            margin-bottom:24px;
        }

        .terms-wrap input[type="checkbox"]{
            width:18px;
            height:18px;
            border-radius:5px;
            accent-color:#2563eb;
            cursor:pointer;
            margin-top:2px;
            flex-shrink:0;
        }

        .terms-wrap span{
            font-size:14px;
            color:#64748b;
            line-height:1.6;
        }

        .terms-wrap a{
            color:#2563eb;
            font-weight:600;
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
            margin:24px 0;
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

        .login-link{
            text-align:center;
            font-size:15px;
            color:#64748b;
        }

        .login-link a{
            color:#2563eb;
            font-weight:700;
            text-decoration:none;
        }

        .login-link a:hover{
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
            margin-bottom:20px;
            display:flex;
            align-items:center;
            gap:10px;
        }

        .error-message svg{
            width:18px;
            height:18px;
            flex-shrink:0;
        }

        .field-error{
            font-size:12px;
            color:#ef4444;
            margin-top:6px;
            display:flex;
            align-items:center;
            gap:5px;
        }

        /* FREE TRIAL BANNER */

        .trial-banner{
            background:linear-gradient(135deg,#eff6ff,#ede9fe);
            border:1px solid #c7d2fe;
            border-radius:14px;
            padding:14px 18px;
            display:flex;
            align-items:center;
            gap:12px;
            margin-bottom:24px;
        }

        .trial-banner-icon{
            width:38px;
            height:38px;
            border-radius:10px;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:18px;
            flex-shrink:0;
        }

        .trial-banner-text{
            font-size:14px;
            color:#334155;
            line-height:1.5;
        }

        .trial-banner-text strong{
            color:#1e3a8a;
            font-weight:700;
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
            .form-row{
                grid-template-columns:1fr;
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
                Rejoignez<br>
                340+ équipes.
            </h2>

            <p>
                Commencez votre essai gratuit de 14 jours.
                Aucune carte bancaire requise.
            </p>

            <!-- MINI PRICING CARD -->

            <div class="mini-pricing">

                <div class="mini-pricing-header">
                    <div class="mini-pricing-name">Plan Pro — Essai gratuit</div>
                    <div class="mini-pricing-badge">14 jours</div>
                </div>

                <div class="mini-pricing-price">
                    0€ <span>puis 49€/mois</span>
                </div>

                <div class="mini-pricing-items">

                    <div class="mini-pricing-item">
                        <div class="mini-check">✓</div>
                        Jusqu'à 20 utilisateurs
                    </div>

                    <div class="mini-pricing-item">
                        <div class="mini-check">✓</div>
                        Analyses illimitées
                    </div>

                    <div class="mini-pricing-item">
                        <div class="mini-check">✓</div>
                        Rapports RGPD & ISO 27001
                    </div>

                    <div class="mini-pricing-item">
                        <div class="mini-check">✓</div>
                        Support prioritaire inclus
                    </div>

                </div>

            </div>

            <!-- TRUST PILLS -->

            <div class="trust-row">
                <div class="trust-pill">🔒 Chiffrement AES-256</div>
                <div class="trust-pill">✅ ISO 27001</div>
                <div class="trust-pill">🇪🇺 RGPD</div>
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

            <div class="trial-banner">
                <div class="trial-banner-icon">🎁</div>
                <div class="trial-banner-text">
                    <strong>Essai gratuit 14 jours</strong> — Accès complet au plan Pro, sans engagement ni carte bancaire.
                </div>
            </div>

            <div class="form-header">

                <div class="form-badge">
                    ✨ Inscription gratuite
                </div>

                <h1>Créer un compte</h1>

                <p>Remplissez le formulaire ci-dessous pour démarrer.</p>

            </div>

            @if ($errors->any())
                <div class="error-message">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">

                @csrf

                <!-- NAME ROW -->

                <div class="form-row">

                    <div class="form-group">
                        <label for="first_name">Prénom</label>
                        <input
                            type="text"
                            id="first_name"
                            name="first_name"
                            value="{{ old('first_name') }}"
                            placeholder="Jean"
                            required
                            autofocus
                        >
                        @error('first_name')
                            <div class="field-error">⚠ {{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="last_name">Nom</label>
                        <input
                            type="text"
                            id="last_name"
                            name="last_name"
                            value="{{ old('last_name') }}"
                            placeholder="Dupont"
                            required
                        >
                        @error('last_name')
                            <div class="field-error">⚠ {{ $message }}</div>
                        @enderror
                    </div>

                </div>

                <!-- NAME FIELD (combined, if your User model uses 'name') -->

                <div class="form-group" style="display:none;">
                    <input type="hidden" name="name" id="name_combined">
                </div>

                <div class="form-group">
                    <label for="email">Adresse email professionnelle</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="jean.dupont@entreprise.com"
                        required
                        autocomplete="email"
                    >
                    @error('email')
                        <div class="field-error">⚠ {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="company">Entreprise <span style="color:#94a3b8;font-weight:400;">(optionnel)</span></label>
                    <input
                        type="text"
                        id="company"
                        name="company"
                        value="{{ old('company') }}"
                        placeholder="Nom de votre entreprise"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimum 8 caractères"
                        required
                        autocomplete="new-password"
                        oninput="updateStrength(this.value)"
                    >
                    <div class="pwd-strength">
                        <div class="pwd-bar" id="bar1"></div>
                        <div class="pwd-bar" id="bar2"></div>
                        <div class="pwd-bar" id="bar3"></div>
                        <span class="pwd-label" id="pwd-label"></span>
                    </div>
                    @error('password')
                        <div class="field-error">⚠ {{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmer le mot de passe</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="••••••••••"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <div class="terms-wrap">
                    <input type="checkbox" name="terms" id="terms" required>
                    <span>
                        J'accepte les
                        <a href="#">conditions d'utilisation</a>
                        et la
                        <a href="#">politique de confidentialité</a>
                        de SecureCompliance.
                    </span>
                </div>

                <button type="submit" class="btn-submit">
                    Créer mon compte gratuitement
                </button>

            </form>

            <div class="divider">
                <hr>
                <span>Déjà un compte ?</span>
                <hr>
            </div>

            <p class="login-link">
                <a href="{{ route('login') }}">← Se connecter</a>
            </p>

        </div>

    </div>

</div>

<script>
    // Combine first + last name into 'name' field for Laravel default auth
    document.querySelector('form').addEventListener('submit', function(){
        const first = document.getElementById('first_name').value.trim();
        const last  = document.getElementById('last_name').value.trim();
        document.getElementById('name_combined').value = first + ' ' + last;
        document.getElementById('name_combined').name = 'name';
        document.getElementById('name_combined').style.display = '';
    });

    // Password strength indicator
    function updateStrength(val){
        const b1 = document.getElementById('bar1');
        const b2 = document.getElementById('bar2');
        const b3 = document.getElementById('bar3');
        const lbl = document.getElementById('pwd-label');

        // Reset
        [b1,b2,b3].forEach(b => b.className = 'pwd-bar');

        if(val.length === 0){
            lbl.textContent = '';
            return;
        }

        const hasUpper  = /[A-Z]/.test(val);
        const hasNum    = /[0-9]/.test(val);
        const hasSymbol = /[^A-Za-z0-9]/.test(val);
        const score = (val.length >= 8 ? 1 : 0)
                    + (hasUpper ? 1 : 0)
                    + (hasNum   ? 1 : 0)
                    + (hasSymbol? 1 : 0);

        if(score <= 1){
            b1.classList.add('active-weak');
            lbl.textContent = 'Faible';
            lbl.style.color = '#ef4444';
        } else if(score <= 2){
            b1.classList.add('active-medium');
            b2.classList.add('active-medium');
            lbl.textContent = 'Moyen';
            lbl.style.color = '#f59e0b';
        } else {
            b1.classList.add('active-strong');
            b2.classList.add('active-strong');
            b3.classList.add('active-strong');
            lbl.textContent = 'Fort';
            lbl.style.color = '#22c55e';
        }
    }
</script>

</body>
</html>