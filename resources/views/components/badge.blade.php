@props(['variant' => 'muted'])
@php
$variants = [
    'muted' => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-100',
    'success' => 'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-100',
    'warning' => 'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-100',
    'danger' => 'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-100',
    'primary' => 'bg-indigo-100 text-indigo-800 dark:bg-pink-900/40 dark:text-indigo-100',
];
$class = $variants[$variant] ?? $variants['muted'];
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold $class"]) }}>
    {{ $slot }}
</span>


