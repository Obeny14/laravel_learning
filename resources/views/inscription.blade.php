<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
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
            max-width: 420px;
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
        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            margin-top: 4px;
        }
        button:hover { background: #1d4ed8; }
        .erreur { color: #dc2626; font-size: 13px; margin: -10px 0 14px; }
        .bas { text-align: center; font-size: 14px; color: #64748b; margin-top: 20px; }
        a { color: #2563eb; text-decoration: none; }
    </style>
</head>
<body>
    <div class="carte">
        <h1>Inscription</h1>
        <p class="sous-titre">Créez votre compte en quelques secondes</p>

        <form method="POST" action="{{ url('/inscription') }}">
            @csrf

            <label for="name">Nom complet</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Jean Dupont" required>
            @error('name')
                <p class="erreur">{{ $message }}</p>
            @enderror

            <label for="email">Adresse e-mail</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="exemple@mail.com" required>
            @error('email')
                <p class="erreur">{{ $message }}</p>
            @enderror

            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" placeholder="8 caractères minimum" required>
            @error('password')
                <p class="erreur">{{ $message }}</p>
            @enderror

            {{-- Le nom "password_confirmation" est utilisé par la règle de validation "confirmed" --}}
            <label for="password_confirmation">Confirmer le mot de passe</label>
            <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Retapez le mot de passe" required>

            <button type="submit">Créer mon compte</button>
        </form>

        <p class="bas">Déjà inscrit ? <a href="{{ url('/connexion') }}">Se connecter</a></p>
    </div>
</body>
</html>
