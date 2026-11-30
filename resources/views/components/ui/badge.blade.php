@props(['label' => '', 'color' => 'gray'])

@php
$colors = [
    'green' => 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-400',
    'red' => 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-400',
    'yellow' => 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-400',
    'gray' => 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-300',
    'blue' => 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-400',
];
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $colors[$color] ?? $colors['gray'] }}">
    {{ $label }}
</span>
