<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total' => 3,
            'progress' => 0,
            'selesai' => 0,
            'terlambat' => 0
        ];

        return view('dashboard', compact('stats'));
    }
}