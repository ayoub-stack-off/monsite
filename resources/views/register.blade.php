<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>SnapMini – Inscription</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;900&family=DM+Sans:wght@400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            min-height: 100vh;
            background: #FFFC00;
            font-family: 'DM Sans', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            opacity: 0.18;
            background: #000;
        }
        body::before { width: 400px; height: 400px; top: -120px; right: -120px; }
        body::after  { width: 300px; height: 300px; bottom: -100px; left: -80px; }

        .card {
            background: #fff;
            border-radius: 28px;
            padding: 44px 40px 36px;
            width: 360px;
            box-shadow: 8px 8px 0px #000;
            border: 2px solid #000;
            animation: popIn .45s cubic-bezier(.34,1.56,.64,1) both;
        }

        @keyframes popIn {
            from { opacity: 0; transform: scale(.88) translateY(20px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }

        .logo {
            font-size: 52px;
            text-align: center;
            margin-bottom: 4px;
            animation: bounce 1.8s infinite alternate;
        }
        @keyframes bounce {
            from { transform: translateY(0); }
            to   { transform: translateY(-7px); }
        }

        h1 {
            font-family: 'Nunito', sans-serif;
            font-size: 28px;
            font-weight: 900;
            text-align: center;
            letter-spacing: -1px;
            margin-bottom: 6px;
        }

        .subtitle {
            text-align: center;
            font-size: 14px;
            color: #777;
            margin-bottom: 28px;
        }

        .alert {
            background: #fff0f0;
            border: 1.5px solid #f00;
            color: #c00;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 14px;
            margin-bottom: 18px;
            text-align: center;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 6px;
            color: #222;
        }

        input {
            width: 100%;
            padding: 13px 16px;
            border: 2px solid #ddd;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'DM Sans', sans-serif;
            margin-bottom: 16px;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }
        input:focus {
            border-color: #000;
            box-shadow: 3px 3px 0 #000;
        }

        .btn {
            width: 100%;
            padding: 14px;
            background: #FFFC00;
            color: #000;
            border: 2px solid #000;
            border-radius: 12px;
            font-size: 16px;
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            cursor: pointer;
            transition: transform .15s, box-shadow .15s;
            box-shadow: 3px 3px 0 #000;
            margin-top: 4px;
        }
        .btn:hover {
            transform: translate(-2px, -2px);
            box-shadow: 5px 5px 0 #000;
        }
        .btn:active {
            transform: translate(1px, 1px);
            box-shadow: 1px 1px 0 #000;
        }

        .divider {
            text-align: center;
            color: #bbb;
            font-size: 13px;
            margin: 20px 0 16px;
            position: relative;
        }
        .divider::before, .divider::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 38%;
            height: 1px;
            background: #e0e0e0;
        }
        .divider::before { left: 0; }
        .divider::after  { right: 0; }

        .btn-outline {
            width: 100%;
            padding: 13px;
            background: transparent;
            color: #000;
            border: 2px solid #000;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Nunito', sans-serif;
            font-weight: 700;
            cursor: pointer;
            transition: background .15s;
        }
        .btn-outline:hover { background: #f5f5f5; }
    </style>
</head>
<body>

<div class="card">
    <div class="logo">👻</div>
    <h1>Créer un compte</h1>
    <p class="subtitle">Rejoins SnapMini dès maintenant !</p>

    @if(session('error'))
        <div class="alert">{{ session('error') }}</div>
    @endif

    <form method="POST" action="/register">
        @csrf
        <label for="username">Nom d'utilisateur</label>
        <input type="text" id="username" name="username" placeholder="ex: ghost123" required>

        <label for="password">Mot de passe</label>
        <input type="password" id="password" name="password" placeholder="••••••••" required>

        <button class="btn" type="submit">S'inscrire 🎉</button>
    </form>

    <div class="divider">déjà un compte ?</div>

    <form action="/login" method="GET">
        <button class="btn-outline" type="submit">Se connecter</button>
    </form>
</div>

</body>
</html>
