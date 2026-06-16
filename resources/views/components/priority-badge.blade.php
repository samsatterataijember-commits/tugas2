@props(['priority'])

@php
    $classes = match($priority) {

        'Rendah',
        'low' => 'bg-green-100 text-green-700',

        'Sedang',
        'medium' => 'bg-yellow-100 text-yellow-700',

        'Tinggi',
        'high' => 'bg-red-100 text-red-700',

        default => 'bg-gray-100 text-gray-700',
    };
@endphp

<span class="px-3 py-1 rounded-full text-sm {{ $classes }}">
    {{ $priority }}
</span>