@extends('catalogue.layout')

@section('title', $product->name)

@section('content')
    <a class="back-link" href="{{ route('produits.index') }}">
        <x-catalogue.icon name="back" /> Produits
    </a>

    <header class="page-heading">
        <div>
            <h1>{{ $product->name }}</h1>
        </div>
        <a class="button button--primary" href="{{ route('produits.edit', $product) }}">Modifier le produit</a>
    </header>

    <section class="panel detail-card product-detail" aria-label="Informations du produit">
        <x-catalogue.product-image :product="$product" :large="true" />

        <div>
            <dl class="detail-values">
                <div>
                    <dt>Catégorie</dt>
                    {{-- La relation belongsTo donne accès au modèle Category depuis le produit. --}}
                    <dd><a class="text-link" href="{{ route('categories.show', $product->category) }}">{{ $product->category->name }}</a></dd>
                </div>
                <div>
                    <dt>Prix unitaire</dt>
                    <dd class="detail-number">{{ number_format((float) $product->price, 2, ',', ' ') }}</dd>
                </div>
                <div>
                    <dt>Stock</dt>
                    <dd>
                        <span @class(['status', 'status--good' => $product->stock > 0, 'status--warning' => $product->stock === 0])>
                            {{ $product->stock > 0 ? number_format($product->stock, 0, ',', ' ').' en stock' : 'Rupture' }}
                        </span>
                    </dd>
                </div>
            </dl>

            <div class="detail-description">
                <h2>Description</h2>
                <p>{{ $product->description ?? 'Aucune description renseignée.' }}</p>
            </div>
        </div>
    </section>

    <x-catalogue.delete-confirmation :action="route('produits.destroy', $product)" label="Supprimer le produit">
        Cette suppression est définitive.
    </x-catalogue.delete-confirmation>
@endsection
