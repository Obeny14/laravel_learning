<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · Catalogue</title>
    <link rel="stylesheet" href="{{ asset('css/catalogue.css') }}">
</head>
<body>
    <a class="skip-link" href="#contenu">Aller au contenu</a>

    <header class="topbar">
        <div class="container topbar-inner">
            <a class="brand" href="{{ route('produits.index') }}">
                <span class="brand-mark"><x-catalogue.icon name="box" /></span>
                Catalogue
            </a>

            <nav class="catalogue-nav" aria-label="Catalogue">
                <a href="{{ route('produits.index') }}" @if (request()->routeIs('produits.*')) aria-current="page" @endif>
                    Produits
                </a>
                <a href="{{ route('categories.index') }}" @if (request()->routeIs('categories.*')) aria-current="page" @endif>
                    Catégories
                </a>
            </nav>

            <a class="dashboard-link" href="{{ route('dashboard') }}">Tableau de bord</a>
        </div>
    </header>

    <main class="container main-content" id="contenu">
        {{-- with('success', …) place le message en session pour la requête qui suit la redirection. --}}
        @if (session('success'))
            <div class="notice notice--success" role="status">
                <x-catalogue.icon name="check" />
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
