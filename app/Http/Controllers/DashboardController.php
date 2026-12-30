<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\DeploymentService;
use App\Services\ServerStatusService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(private ServerStatusService $server, private DeploymentService $deployments) {}
    public function index()
    {
        $this->deployments->syncStatuses();
        $cards = [
            ['label' => 'Aplikasi Berjalan', 'value' => Project::where('status', 'running')->count(), 'hint' => 'Container Status Berjalan'],
            ['label' => 'Total Projects', 'value' => Project::count(), 'hint' => 'Terbaca dari folder Projects']
        ];

        return view('dashboard.index', [
            'cards' => $cards,
            'server' => $this->server->all()
        ]);
    }
}
