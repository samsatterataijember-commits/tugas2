@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h1 class="text-xl font-semibold text-gray-900">
    Selamat Datang di TaskFlow
</h1>

<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mt-5">

    <!-- Card 1 -->
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <p class="text-gray-500">Total Tugas</p>

        <h2 class="text-2xl font-semibold text-blue-600 mt-2">
            {{ $stats['total'] }}
        </h2>
    </div>

    <!-- Card 2 -->
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <p class="text-gray-500">In Progress</p>

        <h2 class="text-2xl font-semibold text-yellow-500 mt-2">
            {{ $stats['progress'] }}
        </h2>
    </div>

    <!-- Card 3 -->
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <p class="text-gray-500">Selesai</p>

        <h2 class="text-2xl font-semibold text-green-600 mt-2">
            {{ $stats['selesai'] }}
        </h2>
    </div>

    <!-- Card 4 -->
    <div class="bg-white rounded-xl border border-gray-200 p-4">
        <p class="text-gray-500">Terlambat</p>

        <h2 class="text-2xl font-semibold text-red-600 mt-2">
            {{ $stats['terlambat'] }}
        </h2>
    </div>

</div>

@endsection