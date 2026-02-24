@props(['variant' => 'primary', 'type' => 'button'])
@php
$variants = [
    'primary' => 'bg-pink-600 text-white hover:bg-pink-700 focus-visible:ring-indigo-500',
    'success' => 'bg-emerald-600 text-white hover:bg-emerald-700 focus-visible:ring-emerald-500',
    'ghost' => 'bg-white text-gray-800 border border-gray-200 hover:bg-gray-100 dark:bg-gray-900 dark:text-gray-100 dark:border-gray-700 dark:hover:bg-gray-800',
    'danger' => 'bg-rose-600 text-white hover:bg-rose-700 focus-visible:ring-rose-500',
    'warning' => 'bg-amber-500 text-white hover:bg-amber-600 focus-visible:ring-amber-500',
];
$class = $variants[$variant] ?? $variants['primary'];
@endphp
<button type="{{ $type }}" {{ $attributes->merge(['class' => "inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-semibold shadow-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 $class"]) }}>
    {{ $slot }}
</button>


