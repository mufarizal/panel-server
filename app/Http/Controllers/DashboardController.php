<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\ServerStatusService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private ServerStatusService $server) {}
    public function index()
    {
        $cards = [
            ['label' => 'Total Projects', 'hint' => 'Terisi ditahap 6'],
            ['label' => 'Aplikasi Berjalan', 'hint' => 'Terisi ditahap 7'],
            ['label' => 'Total Projects', 'value'=> Project::count(), 'hint' => 'Terbaca dari folder Projects']
        ];

        return view('dashboard.index', [
            'cards' => $cards,
            'server' => $this->server->all()
        ]);
    }
}
