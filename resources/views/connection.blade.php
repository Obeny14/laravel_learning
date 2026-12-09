<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f1f5f9;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .carte {
            background: #ffffff;
            width: 100%;
            max-width: 400px;
            padding: 32px;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        h1 { font-size: 24px; color: #0f172a; margin-bottom: 6px; }
        .sous-titre { color: #64748b; font-size: 14px; margin-bottom: 24px; }
        label { display: block; font-size: 14px; color: #334155; margin-bottom: 6px; }
        input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 16px;
        }
        input:focus { outline: none; border-color: #2563eb; }
        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 13px;
            margin-bottom: 20px;
        }
        .options label { display: flex; align-items: center; gap: 6px; margin: 0; }
        .options input { width: auto; margin: 0; }
        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
        }
        button:hover { background: #1d4ed8; }
        .erreur { color: #dc2626; font-size: 13px; margin: -10px 0 14px; }
        .alerte {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px 12px;
            border-radius: 6px;
            font-size: 14px;
            margin-bottom: 16px;
        }
        .succes { background: #dcfce7; color: #166534; }
        .bas { text-align: center; font-size: 14px; color: #64748b; margin-top: 20px; }
        a { color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>
    <div class="carte">
        <h1>Connexion</h1>
        <p class="sous-titre">Connectez-vous à votre compte</p>

        {{-- Message de succès (ex. après inscription) --}}
        @if (session('success'))
            <div class="alerte succes">{{ session('success') }}</div>
        @endif

        {{-- Message d'erreur général (ex. identifiants incorrects) --}}
        @if (session('error'))
            <div class="alerte">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ url('/connexion') }}">
            @csrf

            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="exemple@mail.com" required>
            @error('email')
                <p class="erreur">{{ $message }}</p>
            @enderror

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="••••••••" required>
            @error('password')
                <p class="erreur">{{ $message }}</p>
            @enderror

            <div class="options">
                <label><input type="checkbox" name="remember"> Se souvenir de moi</label>
            </div>

            <button type="submit">Se connecter</button>
        </form>

        <p class="bas">Pas encore de compte ? <a href="{{ url('/inscription') }}">S'inscrire</a></p>
    </div>
</body>
</html>
