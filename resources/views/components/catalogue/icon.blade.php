@props(['name'])

<svg {{ $attributes->class('icon') }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
     stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">
    @switch($name)
        @case('box')
            <path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Zm0 9 8-4.5M12 12 4 7.5m8 4.5v9M8 5.3l8 4.5" />
            @break
        @case('layers')
            <path d="m12 3 9 5-9 5-9-5 9-5ZM3 12l9 5 9-5M3 16l9 5 9-5" />
            @break
        @case('plus')
            <path d="M12 5v14M5 12h14" />
            @break
        @case('search')
            <circle cx="10.8" cy="10.8" r="6.3" />
            <path d="m16 16 4 4" />
            @break
        @case('back')
            <path d="m10 6-6 6 6 6M4 12h16" />
            @break
        @case('check')
            <path d="m5 12 4 4L19 6" />
            @break
        @case('chevron')
            <path d="m6 9 6 6 6-6" />
            @break
        @case('trash')
            <path d="M4 7h16M9 7V4h6v3m3 0-1 13H7L6 7m4 4v5m4-5v5" />
            @break
    @endswitch
</svg>
