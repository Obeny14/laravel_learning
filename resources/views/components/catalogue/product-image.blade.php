@props(['product', 'large' => false])

<div @class(['product-image', 'product-image--large' => $large])>
    <x-catalogue.icon name="box" />

    {{-- L'image est facultative. L'icône reste visible si son URL ne charge plus. --}}
    @if ($product->image)
        <img src="{{ $product->image }}" alt="{{ $large ? 'Photo de '.$product->name : '' }}"
             loading="{{ $large ? 'eager' : 'lazy' }}" referrerpolicy="no-referrer" onerror="this.hidden = true">
    @endif
</div>
