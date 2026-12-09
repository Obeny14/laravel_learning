@extends('catalogue.layout')

@php
    $editing = $category->exists;
    $title = $editing ? 'Modifier la catégorie' : 'Nouvelle catégorie';
    $cancelUrl = $editing ? route('categories.show', $category) : route('categories.index');
@endphp

@section('title', $title)

@section('content')
    <div class="form-page">
        <a class="back-link" href="{{ route('categories.index') }}">
            <x-catalogue.icon name="back" /> Catégories
        </a>

        <header class="page-heading">
            <div>
                <h1>{{ $title }}</h1>
                @if ($editing)
                    <p>{{ $category->name }}</p>
                @endif
            </div>
        </header>

        <form class="panel entry-form" method="POST"
              action="{{ $editing ? route('categories.update', $category) : route('categories.store') }}">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div class="form-fields">
                <x-catalogue.input name="name" label="Nom de la catégorie" :value="$category->name" maxlength="255" required />
                <x-catalogue.input name="slug" label="Identifiant (slug)" :value="$category->slug" maxlength="255"
                                   placeholder="exemple : fournitures-de-bureau"
                                   hint="Laissez ce champ vide pour générer l’identifiant à partir du nom." />
                <x-catalogue.description :value="$category->description" />

                <div class="field">
                    {{-- Un navigateur n'envoie pas une case décochée. Le champ caché fournit la valeur 0. --}}
                    <input name="is_active" type="hidden" value="0">
                    <label class="checkbox-label" for="is_active">
                        <input type="checkbox" id="is_active" name="is_active" value="1"
                               @checked(in_array(old('is_active', $category->is_active), [true, 1, '1'], true))
                               @error('is_active') aria-invalid="true" aria-describedby="is_active-error" @enderror>
                        Catégorie active
                    </label>
                    @error('is_active')
                        <p class="field-error" id="is_active-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="form-actions">
                <a class="button" href="{{ $cancelUrl }}">Annuler</a>
                <button class="button button--primary" type="submit">
                    {{ $editing ? 'Enregistrer les modifications' : 'Créer la catégorie' }}
                </button>
            </div>
        </form>
    </div>
@endsection
