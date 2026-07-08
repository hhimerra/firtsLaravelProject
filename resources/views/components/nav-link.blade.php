@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-3 py-2 text-sm font-medium leading-5 text-white bg-gray-700 rounded-lg transition-colors'
            : 'inline-flex items-center px-3 py-2 text-sm font-medium leading-5 text-gray-300 hover:text-white hover:bg-gray-700/50 rounded-lg transition-colors';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>