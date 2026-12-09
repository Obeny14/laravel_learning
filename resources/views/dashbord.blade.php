<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, Helvetica, sans-serif; background: #f1f5f9; color: #0f172a; }
        nav {
            background: #0f172a;
            color: #ffffff;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav .logo { font-size: 18px; font-weight: bold; }
        nav .droite { display: flex; align-items: center; gap: 16px; font-size: 14px; }
        nav button {
            background: #dc2626;
            color: #ffffff;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        nav button:hover { background: #b91c1c; }
        main { max-width: 1000px; margin: 32px auto; padding: 0 16px; }
        h1 { font-size: 26px; margin-bottom: 6px; }
        .sous-titre { color: #64748b; margin-bottom: 28px; }
        .grille {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
            margin-bottom: 28px;
        }
        .stat {
            background: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .stat p { color: #64748b; font-size: 14px; margin-bottom: 8px; }
        .stat h2 { font-size: 28px; }
        .bloc {
            background: #ffffff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .bloc h3 { margin-bottom: 16px; }
        .catalogue { margin-bottom: 20px; }
        .catalogue a {
            display: inline-block;
            margin-top: 12px;
            padding: 9px 14px;
            border-radius: 6px;
            background: #1e40af;
            color: #ffffff;
            text-decoration: none;
            font-weight: 600;
        }
        .catalogue a:hover { background: #1e3a8a; }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { text-align: left; padding: 10px 8px; border-bottom: 1px solid #e2e8f0; }
        th { color: #64748b; font-weight: normal; }
        .alerte {
            background: #dcfce7;
            color: #166534;
            padding: 10px 12px;
            border-radius: 6px;
            margin-bottom: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <nav>
        <div class="logo">Mon Application</div>
        <div class="droite">
            {{-- Affiche le nom de l'utilisateur connecté --}}
            <span>{{ auth()->user()->name ?? 'Utilisateur' }}</span>

            {{-- La déconnexion se fait en POST pour des raisons de sécurité --}}
            <form method="POST" action="{{ url('/deconnexion') }}">
                @csrf
                <button type="submit">Déconnexion</button>
            </form>
        </div>
    </nav>

    <main>
        @if (session('success'))
            <div class="alerte">{{ session('success') }}</div>
        @endif

        <h1>Bienvenue, {{ auth()->user()->name ?? 'Utilisateur' }} 👋</h1>
        <p class="sous-titre">Voici un aperçu de votre compte.</p>

        <div class="grille">
            <div class="stat">
                <p>Adresse e-mail</p>
                <h2 style="font-size:16px">{{ auth()->user()->email ?? '—' }}</h2>
            </div>
            <div class="stat">
                <p>Membre depuis</p>
                <h2 style="font-size:16px">{{ auth()->user()?->created_at?->format('d/m/Y') ?? '—' }}</h2>
            </div>
            <div class="stat">
                <p>Statut</p>
                <h2 style="font-size:16px; color:#16a34a">Actif</h2>
            </div>
        </div>

        <section class="bloc catalogue" aria-labelledby="catalogue-titre">
            <h3 id="catalogue-titre">Catalogue</h3>
            <p>Consultez et gérez les produits et leurs catégories.</p>
            <a href="{{ route('produits.index') }}">Ouvrir le catalogue</a>
        </section>

        <div class="bloc">
            <h3>Mes informations</h3>
            <table>
                <tr><th>Nom</th><td>{{ auth()->user()->name ?? '—' }}</td></tr>
                <tr><th>E-mail</th><td>{{ auth()->user()->email ?? '—' }}</td></tr>
                <tr><th>Inscrit le</th><td>{{ auth()->user()?->created_at?->format('d/m/Y à H:i') ?? '—' }}</td></tr>
            </table>
        </div>
    </main>
</body>
</html>
