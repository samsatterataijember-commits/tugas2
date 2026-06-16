@extends('layouts.app')

@section('title','Tambah Tugas')

@section('content')

<div class="max-w-2xl mx-auto">

    <h1 class="text-2xl font-semibold mb-6">
        Tambah Tugas
    </h1>

    <form method="POST"
          action="{{ route('tasks.store') }}">

        @csrf

        <!-- Judul -->

        <div class="mb-4">

            <label class="block mb-2">
                Judul
            </label>

            <input
                type="text"
                name="title"

                class="w-full h-10 px-3 rounded-lg
                border border-gray-300
                bg-gray-50

                focus:outline-none
                focus:border-blue-500
                focus:ring-2
                focus:ring-blue-100">

        </div>


        <!-- Deskripsi -->

        <div class="mb-4">

            <label class="block mb-2">
                Deskripsi
            </label>

            <textarea
                name="description"

                class="w-full px-3 py-2 rounded-lg
                border border-gray-300
                bg-gray-50

                focus:outline-none
                focus:border-blue-500
                focus:ring-2
                focus:ring-blue-100"

                rows="4"></textarea>

        </div>


        <!-- Prioritas -->

        <div class="mb-4">

            <label class="block mb-2">
                Prioritas
            </label>

            <select
                name="priority"

                class="w-full h-10 px-3 rounded-lg
                border border-gray-300
                bg-gray-50

                focus:outline-none
                focus:border-blue-500
                focus:ring-2
                focus:ring-blue-100">

                <option>Rendah</option>
                <option>Sedang</option>
                <option>Tinggi</option>

            </select>

        </div>


        <!-- Status -->

        <div class="mb-4">

            <label class="block mb-2">
                Status
            </label>

            <select
                name="status"

                class="w-full h-10 px-3 rounded-lg
                border border-gray-300
                bg-gray-50

                focus:outline-none
                focus:border-blue-500
                focus:ring-2
                focus:ring-blue-100">

                <option>Todo</option>
                <option>In Progress</option>
                <option>Done</option>

            </select>

        </div>


        <!-- Deadline -->

        <div class="mb-6">

            <label class="block mb-2">
                Deadline
            </label>

            <input
                type="date"
                name="deadline"

                class="w-full h-10 px-3 rounded-lg
                border border-gray-300
                bg-gray-50

                focus:outline-none
                focus:border-blue-500
                focus:ring-2
                focus:ring-blue-100">

        </div>


        <!-- Tombol -->

        <div class="flex gap-3">

            <button
                class="bg-blue-600
                hover:bg-blue-700

                text-white
                px-5 py-2
                rounded-lg">

                Submit

            </button>

            <a href="{{ route('tasks.index') }}"

               class="bg-gray-200
               px-5 py-2
               rounded-lg">

                Batal

            </a>

        </div>

    </form>

</div>

@endsection