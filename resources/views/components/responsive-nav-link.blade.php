@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-blue-500 text-start text-base font-medium text-blue-400 bg-gray-700/50 focus:outline-none focus:text-blue-300 focus:bg-gray-700 focus:border-blue-300 transition-colors'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-300 hover:text-white hover:bg-gray-700/50 hover:border-gray-500 focus:outline-none focus:text-gray-200 focus:bg-gray-700 focus:border-gray-600 transition-colors';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>