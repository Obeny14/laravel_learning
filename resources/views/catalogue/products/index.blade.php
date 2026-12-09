@extends('catalogue.layout')

@section('title', 'Produits')

@section('content')
    <header class="page-heading">
        <div>
            <h1>Produits</h1>
            <p>Consultez vos références et suivez les prix et les stocks.</p>
        </div>
        <a class="button button--primary" href="{{ route('produits.create') }}">
            <x-catalogue.icon name="plus" /> Nouveau produit
        </a>
    </header>

    <section class="panel list-panel" aria-label="Liste des produits">
        {{-- GET place les filtres dans l'URL. Le paginateur conserve ces paramètres. --}}
        <form method="GET" action="{{ route('produits.index') }}" class="filters" role="search" aria-label="Rechercher des produits">
            <label class="search-control">
                <span class="sr-only">Rechercher par nom</span>
                <x-catalogue.icon name="search" />
                <input class="control" type="search" name="q" value="{{ $search }}" placeholder="Rechercher un produit">
            </label>
            <label>
                <span class="sr-only">Filtrer par catégorie</span>
                <select class="control" name="categorie">
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <button class="button" type="submit">Filtrer</button>
            @if ($search !== '' || $categoryId !== null)
                <a class="text-link" href="{{ route('produits.index') }}">Réinitialiser</a>
            @endif
        </form>

        @if ($products->isNotEmpty())
            <table class="catalogue-table product-table" role="table">
                <thead role="rowgroup">
                    <tr role="row">
                        <th scope="col" role="columnheader">Produit</th>
                        <th scope="col" role="columnheader">Catégorie</th>
                        <th scope="col" role="columnheader" class="number-cell">Prix unitaire</th>
                        <th scope="col" role="columnheader">Stock</th>
                        <th scope="col" role="columnheader" class="actions-cell">Actions</th>
                    </tr>
                </thead>
                <tbody role="rowgroup">
                    @foreach ($products as $product)
                        <tr role="row">
                            <th scope="row" role="rowheader" class="identity-cell">
                                <div class="row-identity">
                                    <x-catalogue.product-image :product="$product" />
                                    <div class="row-copy">
                                        <a class="row-name" href="{{ route('produits.show', $product) }}">{{ $product->name }}</a>
                                        @if ($product->description)
                                            <span class="row-description">{{ \Illuminate\Support\Str::limit($product->description, 90) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </th>
                            <td role="cell">
                                <span class="mobile-label" aria-hidden="true">Catégorie</span>
                                <a class="category-link" href="{{ route('categories.show', $product->category) }}">{{ $product->category->name }}</a>
                            </td>
                            <td role="cell" class="number-cell">
                                <span class="mobile-label" aria-hidden="true">Prix unitaire</span>
                                {{ number_format((float) $product->price, 2, ',', ' ') }}
                            </td>
                            <td role="cell">
                                <span class="mobile-label" aria-hidden="true">Stock</span>
                                <span @class(['status', 'status--good' => $product->stock > 0, 'status--warning' => $product->stock === 0])>
                                    {{ $product->stock > 0 ? number_format($product->stock, 0, ',', ' ').' en stock' : 'Rupture' }}
                                </span>
                            </td>
                            <td role="cell" class="actions-cell">
                                <a class="button button--small" href="{{ route('produits.edit', $product) }}"
                                   aria-label="Modifier {{ $product->name }}">Modifier</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <x-catalogue.pagination :items="$products" singular="produit" plural="produits" />
        @else
            <div class="empty-state">
                <span class="empty-icon"><x-catalogue.icon name="box" /></span>
                @if ($products->total() > 0)
                    <h2>Aucun produit sur cette page</h2>
                    <a class="text-link" href="{{ $products->url(1) }}">Revenir à la première page</a>
                @elseif ($search !== '' || $categoryId !== null)
                    <h2>Aucun produit trouvé</h2>
                    <p>Essayez un autre nom ou changez de catégorie.</p>
                @else
                    <h2>Le catalogue est vide</h2>
                    <p>Ajoutez un produit pour renseigner son prix, son stock et sa catégorie.</p>
                    <a class="button button--primary" href="{{ route('produits.create') }}">Ajouter un produit</a>
                @endif
            </div>
        @endif
    </section>
@endsection
