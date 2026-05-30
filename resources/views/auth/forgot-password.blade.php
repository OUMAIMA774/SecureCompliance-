<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié — SecureCompliance</title>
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

        /* STEPS GUIDE */

        .steps-guide{
            display:flex;
            flex-direction:column;
            gap:0;
        }

        .step-guide-item{
            display:flex;
            gap:18px;
            align-items:flex-start;
            position:relative;
        }

        .step-guide-item:not(:last-child)::after{
            content:'';
            position:absolute;
            left:20px;
            top:46px;
            width:2px;
            height:calc(100% - 10px);
            background:rgba(255,255,255,0.15);
        }

        .step-guide-left{
            display:flex;
            flex-direction:column;
            align-items:center;
            flex-shrink:0;
        }

        .step-guide-num{
            width:40px;
            height:40px;
            border-radius:50%;
            background:rgba(255,255,255,0.12);
            border:1px solid rgba(255,255,255,0.2);
            display:flex;
            align-items:center;
            justify-content:center;
            color:white;
            font-size:16px;
            font-weight:700;
            margin-bottom:0;
        }

        .step-guide-body{
            padding:8px 0 28px;
        }

        .step-guide-body h4{
            color:white;
            font-size:15px;
            font-weight:700;
            margin-bottom:5px;
        }

        .step-guide-body p{
            color:rgba(255,255,255,0.55);
            font-size:13px;
            line-height:1.6;
            margin:0;
        }

        /* SECURITY NOTE */

        .security-note{
            display:flex;
            align-items:center;
            gap:12px;
            background:rgba(255,255,255,0.07);
            border:1px solid rgba(255,255,255,0.12);
            border-radius:16px;
            padding:16px 20px;
            margin-top:8px;
        }

        .security-note-icon{
            font-size:22px;
            flex-shrink:0;
        }

        .security-note p{
            color:rgba(255,255,255,0.6);
            font-size:13px;
            line-height:1.6;
            margin:0;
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

        /* ICON CIRCLE */

        .icon-circle{
            width:72px;
            height:72px;
            border-radius:24px;
            background:linear-gradient(135deg,#eff6ff,#ede9fe);
            border:1px solid #c7d2fe;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:34px;
            margin-bottom:28px;
            box-shadow:0 12px 30px rgba(37,99,235,0.12);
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
            margin-bottom:10px;
        }

        .form-header p{
            color:#64748b;
            font-size:15px;
            line-height:1.8;
        }

        /* INFO BOX */

        .info-box{
            background:#eff6ff;
            border:1px solid #bfdbfe;
            border-radius:14px;
            padding:16px 18px;
            display:flex;
            gap:12px;
            align-items:flex-start;
            margin-bottom:26px;
        }

        .info-box-icon{
            font-size:18px;
            flex-shrink:0;
            margin-top:1px;
        }

        .info-box p{
            color:#1e40af;
            font-size:14px;
            line-height:1.7;
        }

        /* FORM */

        .form-group{
            margin-bottom:22px;
        }

        .form-group label{
            display:block;
            font-size:14px;
            font-weight:600;
            color:#334155;
            margin-bottom:8px;
        }

        .input-wrap{
            position:relative;
        }

        .input-wrap svg{
            position:absolute;
            left:16px;
            top:50%;
            transform:translateY(-50%);
            width:18px;
            height:18px;
            color:#94a3b8;
            pointer-events:none;
        }

        .form-group input{
            width:100%;
            padding:15px 18px 15px 46px;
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
            display:flex;
            align-items:center;
            justify-content:center;
            gap:10px;
        }

        .btn-submit:hover{
            transform:translateY(-2px);
            box-shadow:0 28px 50px rgba(37,99,235,0.35);
        }

        .btn-submit:active{
            transform:translateY(0);
        }

        .btn-submit svg{
            width:18px;
            height:18px;
        }

        /* SUCCESS STATE */

        .success-state{
            display:none;
            text-align:center;
            animation:fadeIn 0.4s ease;
        }

        .success-icon{
            width:80px;
            height:80px;
            border-radius:50%;
            background:linear-gradient(135deg,#dcfce7,#bbf7d0);
            border:2px solid #86efac;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:38px;
            margin:0 auto 24px;
            box-shadow:0 16px 40px rgba(34,197,94,0.2);
        }

        .success-state h2{
            font-size:26px;
            font-weight:800;
            letter-spacing:-1px;
            margin-bottom:12px;
        }

        .success-state p{
            color:#64748b;
            font-size:16px;
            line-height:1.8;
            margin-bottom:28px;
        }

        .success-email-pill{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:10px 20px;
            background:#f0fdf4;
            border:1px solid #86efac;
            border-radius:999px;
            color:#15803d;
            font-weight:700;
            font-size:15px;
            margin-bottom:28px;
        }

        .success-note{
            background:#f8fafc;
            border:1px solid #e2e8f0;
            border-radius:14px;
            padding:16px 20px;
            color:#64748b;
            font-size:14px;
            line-height:1.7;
            margin-bottom:28px;
            text-align:left;
        }

        .btn-back-login{
            display:block;
            text-align:center;
            padding:15px;
            border-radius:14px;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
            font-weight:700;
            font-size:15px;
            text-decoration:none;
            box-shadow:0 16px 36px rgba(37,99,235,0.25);
            transition:0.3s;
        }

        .btn-back-login:hover{
            transform:translateY(-2px);
        }

        /* LINKS */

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

        .bottom-links{
            display:flex;
            justify-content:center;
            gap:6px;
            font-size:14px;
            color:#64748b;
        }

        .bottom-links a{
            color:#2563eb;
            font-weight:700;
            text-decoration:none;
        }

        .bottom-links a:hover{
            text-decoration:underline;
        }

        /* ERROR */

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

        /* SUCCESS ALERT FROM LARAVEL */

        .success-alert{
            background:#f0fdf4;
            border:1px solid #86efac;
            border-radius:12px;
            padding:14px 18px;
            color:#15803d;
            font-size:14px;
            margin-bottom:22px;
            display:flex;
            align-items:center;
            gap:10px;
        }

        /* ANIMATION */

        @keyframes fadeIn{
            from{ opacity:0; transform:translateY(12px); }
            to{ opacity:1; transform:translateY(0); }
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
                Récupérez<br>
                votre accès.
            </h2>

            <p>
                Un lien de réinitialisation sécurisé vous sera
                envoyé par email en quelques secondes.
            </p>

            <!-- STEPS GUIDE -->

            <div class="steps-guide">

                <div class="step-guide-item">
                    <div class="step-guide-left">
                        <div class="step-guide-num">1</div>
                    </div>
                    <div class="step-guide-body">
                        <h4>Entrez votre adresse email</h4>
                        <p>Saisissez l'email lié à votre compte SecureCompliance.</p>
                    </div>
                </div>

                <div class="step-guide-item">
                    <div class="step-guide-left">
                        <div class="step-guide-num">2</div>
                    </div>
                    <div class="step-guide-body">
                        <h4>Vérifiez votre boîte mail</h4>
                        <p>Un lien de réinitialisation valable 60 minutes vous sera envoyé.</p>
                    </div>
                </div>

                <div class="step-guide-item">
                    <div class="step-guide-left">
                        <div class="step-guide-num">3</div>
                    </div>
                    <div class="step-guide-body">
                        <h4>Définissez un nouveau mot de passe</h4>
                        <p>Choisissez un mot de passe fort et accédez à votre dashboard.</p>
                    </div>
                </div>

            </div>

            <!-- SECURITY NOTE -->

            <div class="security-note">
                <div class="security-note-icon">🔒</div>
                <p>Le lien de réinitialisation expire après 60 minutes pour protéger votre compte. Vérifiez également vos spams.</p>
            </div>

        </div>

        <div class="left-footer">
            © {{ date('Y') }} SecureCompliance — Tous droits réservés.
        </div>

    </div>

    <!-- RIGHT PANEL -->

    <div class="right-panel">

        <div class="form-container">

            <a href="{{ route('login') }}" class="form-back">
                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Retour à la connexion
            </a>

            <!-- FORM STATE -->

            <div id="form-state">

                <div class="icon-circle">🔑</div>

                <div class="form-header">

                    <div class="form-badge">
                        🔐 Réinitialisation sécurisée
                    </div>

                    <h1>Mot de passe<br>oublié ?</h1>

                    <p>
                        Pas d'inquiétude. Renseignez votre adresse email
                        et nous vous enverrons un lien pour réinitialiser
                        votre mot de passe.
                    </p>

                </div>

                @if (session('status'))
                    <div class="success-alert">
                        ✅ {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="error-message">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="info-box">
                    <div class="info-box-icon">💡</div>
                    <p>
                        Le lien de réinitialisation sera valable pendant
                        <strong>60 minutes</strong>. Pensez à vérifier votre dossier
                        <strong>spams</strong> si vous ne recevez rien.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.email') }}" id="reset-form">

                    @csrf

                    <div class="form-group">
                        <label for="email">Adresse email</label>
                        <div class="input-wrap">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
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
                    </div>

                    <button type="submit" class="btn-submit" id="submit-btn">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        Envoyer le lien de réinitialisation
                    </button>

                </form>

                <div class="divider">
                    <hr>
                    <span>Vous vous souvenez ?</span>
                    <hr>
                </div>

                <div class="bottom-links">
                    <span>Retourner à la</span>
                    <a href="{{ route('login') }}">connexion</a>
                    <span>ou</span>
                    <a href="{{ route('register') }}">créer un compte</a>
                </div>

            </div>

            <!-- SUCCESS STATE (shown via JS after submit) -->

            <div class="success-state" id="success-state">

                <div class="success-icon">📬</div>

                <h2>Email envoyé !</h2>

                <p>
                    Vérifiez votre boîte de réception.
                    Un lien de réinitialisation a été envoyé à :
                </p>

                <div class="success-email-pill">
                    ✉️ <span id="success-email">votre@email.com</span>
                </div>

                <div class="success-note">
                    📌 Le lien est valable <strong>60 minutes</strong>. Si vous ne trouvez
                    pas l'email, vérifiez votre dossier <strong>spams ou courriers
                    indésirables</strong>.
                </div>

                <a href="{{ route('login') }}" class="btn-back-login">
                    Retour à la connexion
                </a>

            </div>

        </div>

    </div>

</div>

<script>
    const form = document.getElementById('reset-form');
    const btn  = document.getElementById('submit-btn');

    if(form){
        form.addEventListener('submit', function(e){

            const emailVal = document.getElementById('email').value.trim();

            if(!emailVal) return;

            // Loading state on button
            btn.disabled = true;
            btn.innerHTML = `
                <svg style="animation:spin 1s linear infinite;width:18px;height:18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                </svg>
                Envoi en cours...
            `;

            // Show success state after short delay (for demo; Laravel will redirect normally)
            setTimeout(function(){
                const email = document.getElementById('email').value.trim();
                document.getElementById('success-email').textContent = email;
                document.getElementById('form-state').style.display  = 'none';
                document.getElementById('success-state').style.display = 'block';
            }, 1800);
        });
    }
</script>

<style>
    @keyframes spin{
        from{ transform:rotate(0deg); }
        to{ transform:rotate(360deg); }
    }
</style>

</body>
</html>