@extends('catalogue.layout')

@section('title', $category->name)

@section('content')
    <a class="back-link" href="{{ route('categories.index') }}">
        <x-catalogue.icon name="back" /> Catégories
    </a>

    <header class="page-heading">
        <div>
            <h1>{{ $category->name }}</h1>
        </div>
        <a class="button button--primary" href="{{ route('categories.edit', $category) }}">Modifier la catégorie</a>
    </header>

    <section class="panel detail-card" aria-label="Informations de la catégorie">
        <dl class="detail-values">
            <div>
                <dt>Identifiant</dt>
                <dd>{{ $category->slug }}</dd>
            </div>
            <div>
                <dt>Statut</dt>
                <dd>
                    <span @class(['status', $category->is_active ? 'status--good' : 'status--muted'])>
                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </dd>
            </div>
            <div>
                <dt>Produits associés</dt>
                <dd>
                    <a class="text-link" href="{{ route('produits.index', ['categorie' => $category->id]) }}">
                        {{ $category->products_count }} {{ $category->products_count === 1 ? 'produit' : 'produits' }}
                    </a>
                </dd>
            </div>
        </dl>

        <div class="detail-description">
            <h2>Description</h2>
            <p>{{ $category->description ?? 'Aucune description renseignée.' }}</p>
        </div>
    </section>

    <x-catalogue.delete-confirmation :action="route('categories.destroy', $category)" label="Supprimer la catégorie">
        Cette suppression est définitive. Les produits associés seront aussi supprimés.
    </x-catalogue.delete-confirmation>
@endsection
