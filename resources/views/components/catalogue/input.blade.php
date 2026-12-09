@props(['name', 'label', 'value' => null, 'hint' => null])

{{-- old() reprend la saisie si la validation échoue. Sinon, on affiche la valeur enregistrée. --}}
@php
    $inputValue = old($name, $value);
    $hasError = $errors->has($name);
@endphp

<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" name="{{ $name }}" value="{{ is_scalar($inputValue) ? $inputValue : '' }}"
           @if ($hasError) aria-invalid="true" aria-describedby="{{ $name }}-error"
           @elseif ($hint) aria-describedby="{{ $name }}-hint" @endif
           {{ $attributes->class('control') }}>
    @error($name)
        <p class="field-error" id="{{ $name }}-error">{{ $message }}</p>
    @enderror
    @if ($hint && ! $hasError)
        <p class="field-hint" id="{{ $name }}-hint">{{ $hint }}</p>
    @endif
</div>
