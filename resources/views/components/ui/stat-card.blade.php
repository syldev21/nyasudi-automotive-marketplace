@props([
    'title',
    'value',
    'color' => 'blue'
])

@php
    $colors = [
        'blue' => 'text-blue-600',
        'green' => 'text-green-600',
        'orange' => 'text-orange-600',
        'red' => 'text-red-600',
    ];
@endphp

<div class="rounded-xl bg-white p-6 shadow-sm">

    <p class="text-sm font-medium text-slate-500">
        {{ $title }}
    </p>

    <p class="mt-3 text-3xl font-bold {{ $colors[$color] ?? $colors['blue'] }}">
        {{ $value }}
    </p>

</div>