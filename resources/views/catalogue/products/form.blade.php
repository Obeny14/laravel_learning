@extends('catalogue.layout')

@php
    $editing = $product->exists;
    $title = $editing ? 'Modifier le produit' : 'Nouveau produit';
    $selectedCategory = old('category_id', $product->category_id);
    $cancelUrl = $editing ? route('produits.show', $product) : route('produits.index');
@endphp

@section('title', $title)

@section('content')
    <div class="form-page">
        <a class="back-link" href="{{ route('produits.index') }}">
            <x-catalogue.icon name="back" /> Produits
        </a>

        <header class="page-heading">
            <div>
                <h1>{{ $title }}</h1>
                @if ($editing)
                    <p>{{ $product->name }}</p>
                @endif
            </div>
        </header>

        @if ($categories->isEmpty())
            <div class="panel empty-state">
                <span class="empty-icon"><x-catalogue.icon name="layers" /></span>
                <h2>Une catégorie est nécessaire</h2>
                <p>Créez une catégorie pour pouvoir y rattacher le produit.</p>
                <a class="button button--primary" href="{{ route('categories.create') }}">Créer une catégorie</a>
            </div>
        @else
            <form class="panel entry-form" method="POST"
                  action="{{ $editing ? route('produits.update', $product) : route('produits.store') }}">
                {{-- @csrf protège la soumission. En modification, @method('PUT') sélectionne la route update. --}}
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div class="form-fields">
                    <x-catalogue.input name="name" label="Nom du produit" :value="$product->name" maxlength="255" required />

                    <div class="field">
                        <label for="category_id">Catégorie</label>
                        <select class="control" id="category_id" name="category_id" required
                                @error('category_id') aria-invalid="true" aria-describedby="category_id-error" @enderror>
                            <option value="">Choisir une catégorie</option>
                            {{-- old() est prioritaire. À l'ouverture, le choix vient du produit enregistré. --}}
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected($category->id == $selectedCategory)>
                                    {{ $category->name }}{{ $category->is_active ? '' : ' (inactive)' }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="field-error" id="category_id-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="form-row">
                        <x-catalogue.input name="price" label="Prix unitaire" :value="$product->price"
                                           type="number" min="0" max="999999.99" step="0.01" required />
                        <x-catalogue.input name="stock" label="Quantité en stock" :value="$product->stock"
                                           type="number" min="0" max="4294967295" step="1" required />
                    </div>

                    <x-catalogue.description :value="$product->description" />
                    <x-catalogue.input name="image" label="URL de l’image" :value="$product->image" type="url"
                                       maxlength="255" placeholder="https://exemple.com/photo.jpg"
                                       hint="Facultatif. Utilisez l’adresse directe d’une image." />
                </div>

                <div class="form-actions">
                    <a class="button" href="{{ $cancelUrl }}">Annuler</a>
                    <button class="button button--primary" type="submit">
                        {{ $editing ? 'Enregistrer les modifications' : 'Créer le produit' }}
                    </button>
                </div>
            </form>
        @endif
    </div>
@endsection
