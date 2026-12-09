@extends('catalogue.layout')

@section('title', 'Catégories')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Catégories</h1>
            <p>Organisez vos produits et retrouvez les références associées.</p>
        </div>
        <a class="button button--primary" href="{{ route('categories.create') }}">
            <x-catalogue.icon name="plus" /> Nouvelle catégorie
        </a>
    </header>

    <section class="panel list-panel" aria-label="Liste des catégories">
        <form method="GET" action="{{ route('categories.index') }}" class="filters" role="search" aria-label="Rechercher des catégories">
            <label class="search-control">
                <span class="sr-only">Rechercher par nom ou identifiant</span>
                <x-catalogue.icon name="search" />
                <input class="control" type="search" name="q" value="{{ $search }}" placeholder="Rechercher une catégorie">
            </label>
            <button class="button" type="submit">Rechercher</button>
            @if ($search !== '')
                <a class="text-link" href="{{ route('categories.index') }}">Réinitialiser</a>
            @endif
        </form>

        @if ($categories->isNotEmpty())
            <table class="catalogue-table category-table" role="table">
                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">Catégorie</th>
                        <th scope="col" role="columnheader">Identifiant</th>
                        <th scope="col" role="columnheader">Statut</th>
                        <th scope="col" role="columnheader" class="number-cell">Produits</th>
                        <th scope="col" role="columnheader" class="actions-cell">Actions</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    @foreach ($categories as $category)
                        <tr role="row">
                            <th scope="row" role="rowheader" class="identity-cell">
                                <div class="row-identity">
                                    <span class="category-icon"><x-catalogue.icon name="layers" /></span>
                                    <div class="row-copy">
                                        <a class="row-name" href="{{ route('categories.show', $category) }}">{{ $category->name }}</a>
                                        @if ($category->description)
                                            <span class="row-description">{{ \Illuminate\Support\Str::limit($category->description, 90) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </th>
                            <td role="cell" class="slug-cell">
                                <span class="mobile-label" aria-hidden="true">Identifiant</span>
                                {{ $category->slug }}
                            </td>
                            <td role="cell">
                                <span class="mobile-label" aria-hidden="true">Statut</span>
                                <span @class(['status', $category->is_active ? 'status--good' : 'status--muted'])>
                                    {{ $category->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td role="cell" class="number-cell">
                                <span class="mobile-label" aria-hidden="true">Produits</span>
                                {{ $category->products_count }}
                            </td>
                            <td role="cell" class="actions-cell">
                                <a class="button button--small" href="{{ route('categories.edit', $category) }}"
                                   aria-label="Modifier {{ $category->name }}">Modifier</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <x-catalogue.pagination :items="$categories" singular="catégorie" plural="catégories" />
        @else
            <div class="empty-state">
                <span class="empty-icon"><x-catalogue.icon name="layers" /></span>
                @if ($categories->total() > 0)
                    <h2>Aucune catégorie sur cette page</h2>
                    <a class="text-link" href="{{ $categories->url(1) }}">Revenir à la première page</a>
                @elseif ($search !== '')
                    <h2>Aucune catégorie trouvée</h2>
                    <p>Essayez un autre nom pour élargir la recherche.</p>
                @else
                    <h2>Aucune catégorie</h2>
                    <p>Créez une catégorie pour pouvoir y rattacher vos produits.</p>
                    <a class="button button--primary" href="{{ route('categories.create') }}">Créer une catégorie</a>
                @endif
            </div>
        @endif
    </section>
@endsection
