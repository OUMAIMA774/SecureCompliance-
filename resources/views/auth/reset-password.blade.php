<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Réinitialiser le mot de passe — SecureCompliance </title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet"/>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Instrument Sans', sans-serif;
            background: #0a0f1e; color: #e2e8f0;
            min-height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        .grid-bg {
            position: fixed; inset: 0; z-index: 0; pointer-events: none;
            background-image:
                linear-gradient(rgba(99,102,241,0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(99,102,241,0.04) 1px, transparent 1px);
            background-size: 60px 60px;
        }
        .glow {
            position: fixed; top: -200px; left: 50%; transform: translateX(-50%);
            width: 800px; height: 500px; border-radius: 50%;
            background: radial-gradient(ellipse, rgba(99,102,241,0.2) 0%, transparent 70%);
            pointer-events: none; z-index: 0;
        }
        .card {
            position: relative; z-index: 1;
            width: 100%; max-width: 440px; margin: 24px;
            background: rgba(15,20,40,0.8);
            border: 1px solid rgba(99,102,241,0.2);
            border-radius: 20px;
            padding: 48px 40px;
            backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5), 0 0 0 1px rgba(99,102,241,0.1);
        }
        .logo {
            display: flex; align-items: center; gap: 10px;
            justify-content: center; margin-bottom: 36px;
        }
        .logo-icon {
            width: 42px; height: 42px; border-radius: 12px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            display: flex; align-items: center; justify-content: center;
        }
        .logo-icon svg { width: 22px; height: 22px; color: white; }
        .logo-text { font-size: 1.1rem; font-weight: 700; color: #fff; }
        .logo-text span { color: #818cf8; }
        .icon-wrapper {
            width: 64px; height: 64px; border-radius: 16px;
            background: rgba(99,102,241,0.1);
            border: 1px solid rgba(99,102,241,0.2);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 24px;
        }
        .icon-wrapper svg { width: 30px; height: 30px; color: #818cf8; }
        h1 { font-size: 1.5rem; font-weight: 700; color: #fff; margin-bottom: 6px; text-align: center; }
        .subtitle { font-size: 0.875rem; color: #64748b; text-align: center; margin-bottom: 32px; line-height: 1.6; }
        .field { margin-bottom: 20px; }
        label { display: block; font-size: 0.8rem; font-weight: 600; color: #94a3b8; margin-bottom: 8px; text-transform: uppercase; letter-spacing: 0.05em; }
        input[type="email"], input[type="password"] {
            width: 100%; padding: 12px 16px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 10px; font-size: 0.9rem; color: #f1f5f9;
            outline: none; transition: all 0.2s; font-family: inherit;
        }
        input:focus { border-color: rgba(99,102,241,0.5); background: rgba(99,102,241,0.05); box-shadow: 0 0 0 3px rgba(99,102,241,0.1); }
        input::placeholder { color: #334155; }
        .btn-submit {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border: none; border-radius: 10px;
            font-size: 0.95rem; font-weight: 600; color: #fff;
            cursor: pointer; transition: all 0.2s; font-family: inherit;
            box-shadow: 0 0 20px rgba(99,102,241,0.3); margin-top: 8px;
        }
        .btn-submit:hover { transform: translateY(-1px); box-shadow: 0 0 30px rgba(99,102,241,0.5); }
        .error-msg { font-size: 0.8rem; color: #f87171; margin-top: 6px; }
    </style>
</head>
<body>

<div class="grid-bg"></div>
<div class="glow"></div>

<div class="card">

    <div class="logo">
        <div class="logo-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
            </svg>
        </div>
        <span class="logo-text">Secure<span>Compliance</span> AI</span>
    </div>

    <div class="icon-wrapper">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
        </svg>
    </div>

    <h1>Nouveau mot de passe</h1>
    <p class="subtitle">Choisissez un mot de passe sécurisé pour votre compte.</p>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="field">
            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email"
                   value="{{ old('email', $request->email) }}"
                   placeholder="vous@exemple.com"
                   required autofocus autocomplete="username">
            @error('email')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password">Nouveau mot de passe</label>
            <input type="password" id="password" name="password"
                   placeholder="••••••••"
                   required autocomplete="new-password">
            @error('password')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   placeholder="••••••••"
                   required autocomplete="new-password">
            @error('password_confirmation')
                <p class="error-msg">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn-submit">
            Réinitialiser le mot de passe →
        </button>
    </form>

</div>

</body>
</html>