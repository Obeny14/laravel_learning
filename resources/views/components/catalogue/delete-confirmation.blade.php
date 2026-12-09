@props(['action', 'label'])

<details class="panel delete-panel">
    <summary>
        <x-catalogue.icon name="trash" />
        {{ $label }}
        <x-catalogue.icon name="chevron" class="delete-chevron" />
    </summary>

    <div class="delete-body">
        <p>{{ $slot }}</p>

        {{-- Les formulaires HTML envoient POST. @method indique à Laravel de traiter la requête en DELETE. --}}
        <form method="POST" action="{{ $action }}">
            @csrf
            @method('DELETE')
            <button class="button button--danger" type="submit">Confirmer la suppression</button>
        </form>
    </div>
</details>
