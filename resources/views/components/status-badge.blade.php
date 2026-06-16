@props(['status'])

@php
    $classes = match($status) {
        'Todo' => 'bg-gray-100 text-gray-600',
        'In Progress' => 'bg-blue-100 text-blue-700',
        'Selesai' => 'bg-green-100 text-green-700',
        default => 'bg-gray-100 text-gray-600',
    };
@endphp

<span class="px-3 py-1 rounded-full text-sm {{ $classes }}">
    {{ $status }}
</span>