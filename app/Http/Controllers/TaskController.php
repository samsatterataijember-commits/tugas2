<?php

namespace App\Http\Controllers;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = [
            [
                'title' => 'Belajar Laravel',
                'status' => 'Selesai',
                'priority' => 'Tinggi',
            ],
            [
                'title' => 'Membuat Dashboard',
                'status' => 'In Progress',
                'priority' => 'Sedang',
            ],
            [
                'title' => 'Membuat Form Tambah Tugas',
                'status' => 'Belum',
                'priority' => 'Rendah',
            ],
        ];

        return view('tasks.index', compact('tasks'));
    }

    public function create()
    {
        return view('tasks.create');    

    }

    public function store()
    {
         return redirect()->route('tasks.index');

    }
}
