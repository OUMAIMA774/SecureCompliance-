<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SecureCompliance</title>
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
            overflow-x:hidden;
        }

        html{
            scroll-behavior:smooth;
        }

        a{
            text-decoration:none;
            color:inherit;
        }

        .page{
            min-height:100vh;
            background:
            radial-gradient(circle at top left, rgba(99,102,241,0.18), transparent 30%),
            radial-gradient(circle at top right, rgba(14,165,233,0.16), transparent 30%),
            #f8fbff;
        }

        /* NAVBAR */

        .navbar{
            width:100%;
            padding:24px 8%;
            display:flex;
            justify-content:space-between;
            align-items:center;
        }

        .logo{
            display:flex;
            align-items:center;
            gap:12px;
            font-size:22px;
            font-weight:800;
            color:#0f172a;
        }

        .logo-box{
            width:42px;
            height:42px;
            border-radius:14px;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            display:flex;
            align-items:center;
            justify-content:center;
            color:white;
            font-weight:700;
            box-shadow:0 20px 40px rgba(37,99,235,0.25);
        }

        .nav-links{
            display:flex;
            align-items:center;
            gap:30px;
            color:#64748b;
            font-weight:500;
        }

        .nav-links a:hover{
            color:#2563eb;
        }

        .nav-btn{
            padding:12px 22px;
            border-radius:999px;
            background:white;
            border:1px solid #e2e8f0;
            color:#2563eb;
            font-weight:600;
            box-shadow:0 12px 30px rgba(15,23,42,0.06);
        }

        /* HERO */

        .hero{
            padding:70px 8% 100px;
            display:grid;
            grid-template-columns:1.1fr 0.9fr;
            gap:70px;
            align-items:center;
        }

        .badge{
            display:inline-flex;
            align-items:center;
            gap:10px;
            padding:10px 18px;
            border-radius:999px;
            background:white;
            border:1px solid #e2e8f0;
            color:#2563eb;
            font-size:14px;
            font-weight:700;
            margin-bottom:28px;
            box-shadow:0 15px 40px rgba(15,23,42,0.06);
        }

        .hero h1{
            font-size:clamp(48px,6vw,78px);
            line-height:1.03;
            letter-spacing:-3px;
            margin-bottom:26px;
            font-weight:800;
        }

        .gradient{
            background:linear-gradient(135deg,#2563eb,#7c3aed,#06b6d4);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
        }

        .hero p{
            max-width:560px;
            font-size:18px;
            line-height:1.8;
            color:#64748b;
            margin-bottom:36px;
        }

        .hero-actions{
            display:flex;
            gap:18px;
            flex-wrap:wrap;
        }

        .btn-primary{
            padding:16px 30px;
            border-radius:999px;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
            font-weight:700;
            box-shadow:0 20px 40px rgba(37,99,235,0.28);
            transition:0.3s;
        }

        .btn-primary:hover{
            transform:translateY(-3px);
        }

        .btn-secondary{
            padding:16px 30px;
            border-radius:999px;
            background:white;
            border:1px solid #e2e8f0;
            color:#0f172a;
            font-weight:700;
            box-shadow:0 15px 35px rgba(15,23,42,0.06);
        }

        /* VISUAL SIDE */

        .hero-visual{
            position:relative;
            animation:float 6s ease-in-out infinite;
        }

        .glass-card{
            background:rgba(255,255,255,0.75);
            backdrop-filter:blur(22px);
            border:1px solid rgba(255,255,255,0.7);
            border-radius:36px;
            padding:34px;
            box-shadow:0 35px 80px rgba(15,23,42,0.12);
            position:relative;
            overflow:hidden;
        }

        .glass-card::before{
            content:'';
            position:absolute;
            width:220px;
            height:220px;
            background:rgba(99,102,241,0.12);
            border-radius:50%;
            top:-80px;
            right:-80px;
        }

        .mini-badge{
            display:inline-flex;
            align-items:center;
            gap:8px;
            padding:8px 15px;
            border-radius:999px;
            background:#eef2ff;
            color:#4f46e5;
            font-size:13px;
            font-weight:700;
            margin-bottom:22px;
        }

        .visual-title{
            font-size:28px;
            line-height:1.25;
            font-weight:800;
            margin-bottom:18px;
            letter-spacing:-1px;
        }

        .visual-text{
            color:#64748b;
            line-height:1.8;
            margin-bottom:28px;
            font-size:15px;
        }

        /* LIVE STATS IN HERO CARD */

        .live-stats{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:12px;
            margin-bottom:18px;
        }

        .stat-pill{
            background:linear-gradient(135deg,#eff6ff,#ede9fe);
            border-radius:18px;
            padding:16px;
            text-align:center;
        }

        .stat-pill .stat-num{
            font-size:22px;
            font-weight:800;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            line-height:1.1;
        }

        .stat-pill .stat-label{
            font-size:12px;
            color:#64748b;
            margin-top:4px;
        }

        .floating-boxes{
            display:flex;
            flex-direction:column;
            gap:12px;
        }

        .floating-item{
            background:white;
            border-radius:18px;
            padding:14px 18px;
            border:1px solid #e2e8f0;
            display:flex;
            align-items:center;
            gap:14px;
            box-shadow:0 8px 24px rgba(15,23,42,0.05);
        }

        .floating-icon{
            width:44px;
            height:44px;
            border-radius:14px;
            background:linear-gradient(135deg,#eff6ff,#ede9fe);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:20px;
            flex-shrink:0;
        }

        .floating-item h4{
            font-size:15px;
            margin-bottom:3px;
        }

        .floating-item p{
            color:#64748b;
            font-size:13px;
        }

        /* SECTION */

        section{
            padding:90px 8%;
        }

        .section-title{
            text-align:center;
            max-width:720px;
            margin:0 auto 60px;
        }

        .section-title h2{
            font-size:44px;
            margin-bottom:16px;
            letter-spacing:-2px;
        }

        .section-title p{
            color:#64748b;
            line-height:1.8;
            font-size:17px;
        }

        /* FEATURES */

        .features{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:26px;
        }

        .feature-card{
            background:white;
            border-radius:32px;
            padding:34px;
            border:1px solid #e2e8f0;
            box-shadow:0 20px 50px rgba(15,23,42,0.06);
            transition:0.3s;
        }

        .feature-card:hover{
            transform:translateY(-8px);
            box-shadow:0 30px 70px rgba(37,99,235,0.12);
        }

        .feature-icon{
            width:58px;
            height:58px;
            border-radius:20px;
            background:linear-gradient(135deg,#eff6ff,#ede9fe);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:26px;
            margin-bottom:24px;
        }

        .feature-card h3{
            margin-bottom:14px;
            font-size:21px;
        }

        .feature-card p{
            color:#64748b;
            line-height:1.8;
        }

        /* STATS SECTION */

        .stats-grid{
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:24px;
            text-align:center;
        }

        .stat-card{
            background:white;
            border-radius:32px;
            padding:34px 20px;
            border:1px solid #e2e8f0;
            box-shadow:0 20px 50px rgba(15,23,42,0.06);
            transition:0.3s;
        }

        .stat-card:hover{
            transform:translateY(-6px);
            box-shadow:0 30px 70px rgba(37,99,235,0.10);
        }

        .stat-big{
            font-size:46px;
            font-weight:800;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            -webkit-background-clip:text;
            -webkit-text-fill-color:transparent;
            line-height:1.1;
            margin-bottom:10px;
        }

        /* HOW IT WORKS */

        .how-section{
            background:white;
            border-radius:42px;
            margin:0 0;
            padding:65px 0;
        }

        .steps-grid{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:26px;
        }

        .step-card{
            background:#f8fbff;
            border-radius:32px;
            padding:34px;
            border:1px solid #e2e8f0;
            text-align:center;
            transition:0.3s;
        }

        .step-card:hover{
            transform:translateY(-6px);
            box-shadow:0 30px 70px rgba(37,99,235,0.10);
        }

        .step-num-circle{
            width:56px;
            height:56px;
            border-radius:50%;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
            font-size:24px;
            font-weight:800;
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0 auto 20px;
            box-shadow:0 12px 30px rgba(37,99,235,0.25);
        }

        /* TESTIMONIALS */

        .testi-card{
            background:white;
            border-radius:32px;
            padding:34px;
            border:1px solid #e2e8f0;
            box-shadow:0 20px 50px rgba(15,23,42,0.06);
            transition:0.3s;
        }

        .testi-card:hover{
            transform:translateY(-6px);
            box-shadow:0 30px 70px rgba(37,99,235,0.10);
        }

        .testi-stars{
            color:#f59e0b;
            font-size:18px;
            margin-bottom:14px;
            letter-spacing:2px;
        }

        .testi-text{
            color:#334155;
            font-size:16px;
            line-height:1.8;
            font-style:italic;
            margin-bottom:22px;
        }

        .testi-author{
            display:flex;
            align-items:center;
            gap:14px;
        }

        .testi-avatar{
            width:48px;
            height:48px;
            border-radius:50%;
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:800;
            font-size:15px;
            flex-shrink:0;
        }

        .testi-name{
            font-weight:700;
            font-size:16px;
        }

        .testi-role{
            color:#64748b;
            font-size:14px;
        }

        /* PRICING */

        .pricing-section{
            background:linear-gradient(180deg,#f0f4ff,#f8fbff);
        }

        .pricing-grid{
            display:grid;
            grid-template-columns:repeat(3,1fr);
            gap:26px;
        }

        .pricing-card{
            background:white;
            border-radius:32px;
            padding:38px;
            border:1px solid #e2e8f0;
            box-shadow:0 20px 50px rgba(15,23,42,0.06);
            transition:0.3s;
        }

        .pricing-card:hover{
            transform:translateY(-6px);
        }

        .pricing-card.popular{
            border:2px solid #2563eb;
            position:relative;
        }

        .popular-badge{
            position:absolute;
            top:-16px;
            left:50%;
            transform:translateX(-50%);
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
            padding:7px 22px;
            border-radius:999px;
            font-size:13px;
            font-weight:700;
            white-space:nowrap;
        }

        .pricing-name{
            font-size:22px;
            font-weight:800;
            margin-bottom:10px;
        }

        .pricing-price{
            font-size:46px;
            font-weight:800;
            line-height:1.1;
            margin-bottom:6px;
        }

        .pricing-period{
            font-size:17px;
            color:#64748b;
            font-weight:500;
        }

        .pricing-divider{
            border:none;
            border-top:1px solid #e2e8f0;
            margin:24px 0;
        }

        .pricing-item{
            color:#64748b;
            font-size:15px;
            margin-bottom:12px;
            line-height:1.6;
        }

        .pricing-item.yes{
            color:#334155;
        }

        .pricing-item.no{
            color:#94a3b8;
            text-decoration:none;
        }

        .pricing-btn{
            display:block;
            text-align:center;
            padding:15px;
            border-radius:999px;
            font-weight:700;
            font-size:15px;
            margin-top:28px;
            transition:0.3s;
        }

        .pricing-btn.primary{
            background:linear-gradient(135deg,#2563eb,#7c3aed);
            color:white;
            box-shadow:0 16px 36px rgba(37,99,235,0.25);
        }

        .pricing-btn.primary:hover{
            transform:translateY(-2px);
        }

        .pricing-btn.secondary{
            background:white;
            border:1px solid #e2e8f0;
            color:#0f172a;
        }

        .pricing-btn.secondary:hover{
            background:#f8fbff;
        }

        /* FAQ */

        .faq-wrap{
            max-width:780px;
            margin:0 auto;
            display:flex;
            flex-direction:column;
            gap:16px;
        }

        .faq-item{
            background:white;
            border-radius:24px;
            padding:28px 34px;
            border:1px solid #e2e8f0;
            box-shadow:0 12px 36px rgba(15,23,42,0.05);
        }

        .faq-q{
            font-size:18px;
            font-weight:700;
            margin-bottom:12px;
            color:#0f172a;
        }

        .faq-a{
            color:#64748b;
            line-height:1.8;
            font-size:16px;
        }

        /* ABOUT */

        .about{
            margin:0 8%;
            background:white;
            border-radius:42px;
            padding:65px;
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:60px;
            box-shadow:0 30px 70px rgba(15,23,42,0.07);
        }

        .about h2{
            font-size:42px;
            margin-bottom:20px;
            letter-spacing:-2px;
        }

        .about p{
            color:#64748b;
            line-height:1.9;
        }

        .about-list{
            display:flex;
            flex-direction:column;
            gap:18px;
        }

        .about-item{
            background:#f8fafc;
            padding:22px;
            border-radius:22px;
            border:1px solid #e2e8f0;
            font-weight:600;
            color:#334155;
        }

        /* CONTACT */

        .contact-box{
            max-width:760px;
            margin:auto;
            text-align:center;
            background:white;
            padding:65px;
            border-radius:38px;
            border:1px solid #e2e8f0;
            box-shadow:0 30px 70px rgba(15,23,42,0.08);
        }

        .contact-box h2{
            font-size:46px;
            margin-bottom:18px;
            letter-spacing:-2px;
        }

        .contact-box p{
            color:#64748b;
            line-height:1.8;
            margin-bottom:34px;
        }

        footer{
            padding:35px 8%;
            text-align:center;
            color:#64748b;
            border-top:1px solid #e2e8f0;
            background:white;
            margin-top:70px;
        }

        /* ANIMATION */

        @keyframes float{
            0%,100%{ transform:translateY(0); }
            50%{ transform:translateY(-18px); }
        }

        /* RESPONSIVE */

        @media(max-width:950px){

            .hero,
            .about{
                grid-template-columns:1fr;
            }

            .features,
            .steps-grid,
            .pricing-grid{
                grid-template-columns:1fr;
            }

            .stats-grid{
                grid-template-columns:1fr 1fr;
            }

            .nav-links{
                display:none;
            }

            .hero{
                padding-top:40px;
            }

            .about{
                padding:40px;
                margin:0 5%;
            }

            .contact-box{
                padding:40px;
            }

            .live-stats{
                grid-template-columns:1fr 1fr;
            }
        }

        @media(max-width:600px){
            .stats-grid{
                grid-template-columns:1fr;
            }
        }

    </style>
</head>

<body>

<div class="page">

    <!-- NAVBAR -->

    <nav class="navbar">

        <div class="logo">
            <div class="logo-box">✦</div>
            SecureCompliance
        </div>

        <div class="nav-links">

            <a href="#about">À propos</a>
            <a href="#features">Fonctionnalités</a>
            <a href="#pricing">Tarifs</a>
            <a href="#faq">FAQ</a>
            <a href="#contact">Contact</a>

            @if (Route::has('login'))

                @auth
                    <a href="{{ url('/dashboard') }}" class="nav-btn">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-btn">
                        Connexion
                    </a>
                @endauth

            @endif

        </div>

    </nav>

    <!-- HERO -->

    <section class="hero">

        <div>

            <div class="badge">
                ⚡ Plateforme intelligente de conformité
            </div>

            <h1>
                Une nouvelle manière
                <span class="gradient">d'analyser la sécurité</span>
            </h1>

            <p>
                Une expérience moderne et intuitive pour centraliser
                vos analyses, simplifier les contrôles et améliorer
                la gestion des incidents.
            </p>

            <div class="hero-actions">

                @if (Route::has('login'))

                    @auth

                        <a href="{{ url('/dashboard') }}" class="btn-primary">
                            Accéder au dashboard
                        </a>

                    @else

                        <a href="{{ route('login') }}" class="btn-primary">
                            Commencer
                        </a>

                        <a href="#about" class="btn-secondary">
                            Découvrir
                        </a>

                    @endauth

                @endif

            </div>

        </div>

        <!-- HERO VISUAL — REPLACED -->

        <div class="hero-visual">

            <div class="glass-card">

                <div class="mini-badge">
                    🔐 Tableau de bord en direct
                </div>

                <div class="visual-title">
                    Conformité en temps réel.<br>
                    Zéro angle mort.
                </div>

                <div class="visual-text">
                    Suivez vos indicateurs de sécurité, détectez
                    les incidents et pilotez votre conformité
                    depuis un seul tableau de bord centralisé.
                </div>

                <!-- LIVE STATS -->
                <div class="live-stats">
                    <div class="stat-pill">
                        <div class="stat-num">98.9%</div>
                        <div class="stat-label">Uptime</div>
                    </div>
                    <div class="stat-pill">
                        <div class="stat-num">0</div>
                        <div class="stat-label">Incidents actifs</div>
                    </div>
                    <div class="stat-pill">
                        <div class="stat-num">ISO 27001</div>
                        <div class="stat-label">Certifié</div>
                    </div>
                    <div class="stat-pill">
                        <div class="stat-num">340+</div>
                        <div class="stat-label">Clients actifs</div>
                    </div>
                </div>

                <div class="floating-boxes">

                    <div class="floating-item">
                        <div class="floating-icon">🧠</div>
                        <div>
                            <h4>Analyse automatique</h4>
                            <p>Détection intelligente des risques</p>
                        </div>
                    </div>

                    <div class="floating-item">
                        <div class="floating-icon">🛡️</div>
                        <div>
                            <h4>Conformité RGPD & ISO</h4>
                            <p>Rapports générés automatiquement</p>
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- STATS -->

    <section>

        <div class="section-title">
            <h2>Une plateforme qui fait ses preuves</h2>
            <p>Des résultats concrets pour des équipes de toutes tailles.</p>
        </div>

        <div class="stats-grid">

            <div class="stat-card">
                <div class="stat-big">98.9%</div>
                <p style="font-size:16px;font-weight:600;color:#334155;margin-bottom:6px;">Uptime garanti</p>
                <p>Une disponibilité maximale pour ne jamais interrompre votre activité.</p>
            </div>

            <div class="stat-card">
                <div class="stat-big">+12 000</div>
                <p style="font-size:16px;font-weight:600;color:#334155;margin-bottom:6px;">Incidents traités</p>
                <p>Des milliers d'alertes analysées et résolues grâce à notre moteur IA.</p>
            </div>

            <div class="stat-card">
                <div class="stat-big">340+</div>
                <p style="font-size:16px;font-weight:600;color:#334155;margin-bottom:6px;">Clients actifs</p>
                <p>Des entreprises de toutes tailles nous font confiance au quotidien.</p>
            </div>

            <div class="stat-card">
                <div class="stat-big">ISO 27001</div>
                <p style="font-size:16px;font-weight:600;color:#334155;margin-bottom:6px;">Certifié</p>
                <p>Une conformité irréprochable aux standards internationaux de sécurité.</p>
            </div>

        </div>

    </section>

    <!-- FEATURES -->

    <section id="features">

        <div class="section-title">

            <h2>
                Pensé pour une expérience moderne
            </h2>

            <p>
                Une interface minimaliste et professionnelle inspirée
                des plateformes technologiques modernes.
            </p>

        </div>

        <div class="features">

            <div class="feature-card">
                <div class="feature-icon">🧠</div>
                <h3>Analyse intelligente</h3>
                <p>
                    Analyse automatisée du contenu avec une interface
                    fluide et moderne pour identifier les risques en temps réel.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📊</div>
                <h3>Dashboard moderne</h3>
                <p>
                    Visualisation claire des données et navigation
                    intuitive pour tous les utilisateurs, sans formation requise.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🛡️</div>
                <h3>Sécurité avancée</h3>
                <p>
                    Une plateforme pensée pour améliorer la conformité
                    et renforcer le suivi des incidents critiques.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🔔</div>
                <h3>Alertes en temps réel</h3>
                <p>
                    Recevez des notifications instantanées par email, SMS
                    ou Slack dès qu'une anomalie est détectée.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">📋</div>
                <h3>Rapports automatisés</h3>
                <p>
                    Générez des rapports de conformité RGPD, ISO 27001
                    et NIS2 en un clic, prêts à être partagés.
                </p>
            </div>

            <div class="feature-card">
                <div class="feature-icon">🔗</div>
                <h3>Intégrations natives</h3>
                <p>
                    Connectez Jira, Slack, Microsoft Teams, ServiceNow
                    et plus encore via notre API REST ouverte.
                </p>
            </div>

        </div>

    </section>

    <!-- HOW IT WORKS -->

    <section style="background:#f0f4ff;border-radius:42px;margin:0 8%;padding:65px;">

        <div class="section-title">
            <h2>En 3 étapes simples</h2>
            <p>Une prise en main rapide pour des résultats immédiats dès le premier jour.</p>
        </div>

        <div class="steps-grid">

            <div class="step-card">
                <div class="step-num-circle">1</div>
                <h3 style="font-size:20px;margin-bottom:12px;">Connectez vos systèmes</h3>
                <p>Intégrez vos outils existants en quelques clics via nos connecteurs natifs ou notre API REST documentée.</p>
            </div>

            <div class="step-card">
                <div class="step-num-circle">2</div>
                <h3 style="font-size:20px;margin-bottom:12px;">Analysez en temps réel</h3>
                <p>Notre moteur IA détecte automatiquement les risques, anomalies et non-conformités dans vos flux de données.</p>
            </div>

            <div class="step-card">
                <div class="step-num-circle">3</div>
                <h3 style="font-size:20px;margin-bottom:12px;">Agissez et conformez</h3>
                <p>Recevez des recommandations actionnables et des rapports de conformité automatisés prêts pour vos audits.</p>
            </div>

        </div>

    </section>

    <!-- ABOUT -->

    <section>

        <div class="about" id="about">

            <div>

                <h2>
                    À propos de notre plateforme
                </h2>

                <p>
                    SecureCompliance est une solution moderne
                    dédiée à l'analyse intelligente, au suivi des risques
                    et à la gestion des incidents dans un environnement
                    simple, élégant et professionnel.
                </p>

                <br>

                <p>
                    Conçue pour les RSSI, DPO et équipes IT, notre plateforme
                    centralise toutes vos données de sécurité et vous offre
                    une vision claire de votre posture de conformité à tout instant.
                </p>

            </div>

            <div class="about-list">

                <div class="about-item">
                    ✓ Interface minimaliste et moderne
                </div>

                <div class="about-item">
                    ✓ Expérience utilisateur premium
                </div>

                <div class="about-item">
                    ✓ Navigation rapide et intuitive
                </div>

                <div class="about-item">
                    ✓ Conformité RGPD, ISO 27001 & NIS2
                </div>

                <div class="about-item">
                    ✓ Chiffrement AES-256 & TLS 1.3
                </div>

                <div class="about-item">
                    ✓ Support technique disponible 24h/7j
                </div>

            </div>

        </div>

    </section>

    <!-- TESTIMONIALS -->

    <section id="testimonials">

        <div class="section-title">
            <h2>Ce que disent nos clients</h2>
            <p>Des équipes de toutes tailles nous font confiance au quotidien pour sécuriser leur conformité.</p>
        </div>

        <div class="features">

            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"Un outil indispensable pour notre équipe DSI. La détection d'incidents est vraiment impressionnante et nous a permis de réduire notre temps de réponse de 60%."</p>
                <div class="testi-author">
                    <div class="testi-avatar">ML</div>
                    <div>
                        <div class="testi-name">Marie Lefebvre</div>
                        <div class="testi-role">RSSI — TechCorp SA</div>
                    </div>
                </div>
            </div>

            <div class="testi-card">
                <div class="testi-stars">★★★★★</div>
                <p class="testi-text">"La mise en conformité RGPD n'a jamais été aussi simple. Interface claire, gain de temps énorme et les rapports automatiques nous sauvent lors des audits."</p>
                <div class="testi-author">
                    <div class="testi-avatar">AR</div>
                    <div>
                        <div class="testi-name">Ahmed Rachid</div>
                        <div class="testi-role">DPO — Groupe Meridian</div>
                    </div>
                </div>
            </div>

            <div class="testi-card">
                <div class="testi-stars">★★★★☆</div>
                <p class="testi-text">"Déploiement rapide, support réactif et tableau de bord vraiment bien pensé pour nos audits internes. Une plateforme qui mérite vraiment sa réputation."</p>
                <div class="testi-author">
                    <div class="testi-avatar">SC</div>
                    <div>
                        <div class="testi-name">Sophie Chen</div>
                        <div class="testi-role">CTO — DataVault</div>
                    </div>
                </div>
            </div>

        </div>

    </section>

    <!-- PRICING -->

    <section id="pricing" class="pricing-section">

        <div class="section-title">
            <h2>Des offres adaptées à chaque besoin</h2>
            <p>Commencez gratuitement et évoluez selon votre croissance. Sans engagement.</p>
        </div>

        <div class="pricing-grid">

            <div class="pricing-card">
                <div class="pricing-name">Starter</div>
                <div class="pricing-price">Gratuit</div>
                <div style="color:#64748b;font-size:15px;margin-bottom:4px;">Pour toujours</div>
                <hr class="pricing-divider">
                <p class="pricing-item yes">✓ Jusqu'à 3 utilisateurs</p>
                <p class="pricing-item yes">✓ 50 analyses / mois</p>
                <p class="pricing-item yes">✓ Dashboard basique</p>
                <p class="pricing-item yes">✓ Alertes email</p>
                <p class="pricing-item no">✗ Rapports avancés</p>
                <p class="pricing-item no">✗ Support prioritaire</p>
                <a href="{{ route('register') }}" class="pricing-btn secondary">Commencer gratuitement</a>
            </div>

            <div class="pricing-card popular">
                <div class="popular-badge">⭐ Le plus populaire</div>
                <div class="pricing-name">Pro</div>
                <div class="pricing-price">49€<span class="pricing-period"> /mois</span></div>
                <div style="color:#64748b;font-size:15px;margin-bottom:4px;">Facturé annuellement</div>
                <hr class="pricing-divider">
                <p class="pricing-item yes">✓ Jusqu'à 20 utilisateurs</p>
                <p class="pricing-item yes">✓ Analyses illimitées</p>
                <p class="pricing-item yes">✓ Rapports automatiques RGPD / ISO</p>
                <p class="pricing-item yes">✓ Alertes Slack & Teams</p>
                <p class="pricing-item yes">✓ Support prioritaire</p>
                <p class="pricing-item yes">✓ Historique 12 mois</p>
                <a href="{{ route('register') }}" class="pricing-btn primary">Essai gratuit 14 jours</a>
            </div>

            <div class="pricing-card">
                <div class="pricing-name">Enterprise</div>
                <div class="pricing-price" style="font-size:34px;">Sur devis</div>
                <div style="color:#64748b;font-size:15px;margin-bottom:4px;">Personnalisé selon vos besoins</div>
                <hr class="pricing-divider">
                <p class="pricing-item yes">✓ Utilisateurs illimités</p>
                <p class="pricing-item yes">✓ SSO & LDAP / Active Directory</p>
                <p class="pricing-item yes">✓ SLA personnalisé</p>
                <p class="pricing-item yes">✓ Déploiement on-premise</p>
                <p class="pricing-item yes">✓ Audit & pen-test inclus</p>
                <p class="pricing-item yes">✓ CSM dédié</p>
                <a href="#contact" class="pricing-btn secondary">Nous contacter</a>
            </div>

        </div>

    </section>

    <!-- FAQ -->

    <section id="faq">

        <div class="section-title">
            <h2>Questions fréquentes</h2>
            <p>Tout ce que vous devez savoir avant de commencer votre aventure avec SecureCompliance.</p>
        </div>

        <div class="faq-wrap">

            <div class="faq-item">
                <div class="faq-q">🔧 Faut-il des compétences techniques pour utiliser la plateforme ?</div>
                <div class="faq-a">Non. L'interface est conçue pour être accessible à tous les profils — RSSI, DPO, auditeurs ou managers — sans formation technique préalable. Un guide de démarrage est fourni à l'inscription.</div>
            </div>

            <div class="faq-item">
                <div class="faq-q">🔒 Mes données sont-elles sécurisées ?</div>
                <div class="faq-a">Oui. Toutes les données sont chiffrées en transit (TLS 1.3) et au repos (AES-256). Nous sommes conformes RGPD et certifiés ISO 27001. Vos données ne sont jamais partagées avec des tiers.</div>
            </div>

            <div class="faq-item">
                <div class="faq-q">🔗 Puis-je intégrer mes outils existants ?</div>
                <div class="faq-a">Absolument. Nous proposons des connecteurs natifs pour Jira, Slack, Microsoft Teams, ServiceNow et une API REST ouverte et documentée pour connecter n'importe quel outil métier.</div>
            </div>

            <div class="faq-item">
                <div class="faq-q">🕐 Y a-t-il une période d'essai ?</div>
                <div class="faq-a">Oui, le plan Pro est disponible en essai gratuit de 14 jours, sans carte bancaire requise. Vous avez accès à toutes les fonctionnalités pendant cette période.</div>
            </div>

            <div class="faq-item">
                <div class="faq-q">📞 Quel support est proposé ?</div>
                <div class="faq-a">Le plan Starter bénéficie d'un support par email. Le plan Pro dispose d'un support prioritaire avec un temps de réponse garanti sous 4h. Le plan Enterprise inclut un Customer Success Manager dédié et un support 24h/7j.</div>
            </div>

        </div>

    </section>

    <!-- CONTACT -->

    <section id="contact">

        <div class="contact-box">

            <h2>
                Commencez maintenant
            </h2>

            <p>
                Découvrez une nouvelle expérience de gestion
                et d'analyse pensée pour la simplicité,
                la rapidité et l'élégance.
                Aucune carte bancaire requise.
            </p>

            @if (Route::has('login'))

                @auth

                    <a href="{{ url('/dashboard') }}" class="btn-primary">
                        Ouvrir le dashboard
                    </a>

                @else

                    <a href="{{ route('login') }}" class="btn-primary">
                        Se connecter
                    </a>

                @endauth

            @endif

        </div>

    </section>

    <!-- FOOTER -->

    <footer>
        <div style="display:flex;justify-content:center;align-items:center;gap:40px;flex-wrap:wrap;margin-bottom:18px;">
            <a href="#features" style="color:#64748b;font-weight:500;">Fonctionnalités</a>
            <a href="#pricing" style="color:#64748b;font-weight:500;">Tarifs</a>
            <a href="#about" style="color:#64748b;font-weight:500;">À propos</a>
            <a href="#faq" style="color:#64748b;font-weight:500;">FAQ</a>
            <a href="#contact" style="color:#64748b;font-weight:500;">Contact</a>
        </div>
        © {{ date('Y') }} SecureCompliance — Tous droits réservés.
    </footer>

</div>

</body>
</html>