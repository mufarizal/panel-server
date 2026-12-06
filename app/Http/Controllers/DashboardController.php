<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $cards = [
            ['label' => 'Total Projects', 'hint' => 'Terisi ditahap 6'],
            ['label' => 'Aplikasi Berjalan', 'hint' => 'Terisi ditahap 7'],
            ['label' => 'Disk Server', 'hint' => 'Terisi ditahap 5'],
            ['label' => 'RAM Tersedia', 'hint' => 'Terisi ditahap 5'],
        ];

        return view('dashboard.index', compact('cards'));
    }
}
