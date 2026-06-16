@extends('layouts.app')

@section('title', 'Daftar Tugas')

@section('content')

<div class="flex items-center justify-between mb-5">
    <h1 class="text-xl font-semibold text-gray-900">
        Semua Tugas
    </h1>

    <a href="{{route('tasks.create')}}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm">
        + Tugas Baru
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full">
        <thead class="bg-gray-100">
            <tr>
                <th class="text-left p-3">No</th>
                <th class="text-left p-3">Judul</th>
                <th class="text-left p-3">Status</th>
                <th class="text-left p-3">Prioritas</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($tasks as $index => $task)
                <tr class="border-t border-gray-200">
                    <td class="p-3">{{ $index + 1 }}</td>
                    <td class="p-3">{{ $task['title'] }}</td>
                    <td class="p-3">
                      <x-status-badge :status="$task['status']" /> 
                    </td>
                    <td class="p-3">
                        <x-priority-badge :priority="$task['priority']" /> 
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="p-3 text-center text-gray-500">
                        Belum ada tugas
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection