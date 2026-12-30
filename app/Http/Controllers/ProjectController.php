<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\DeploymentService;
use App\Services\DockerService;
use App\Services\ProjectScannerService;
use Illuminate\Http\Request;
use RuntimeException;

class ProjectController extends Controller
{
    public function __construct(private ProjectScannerService $scanner, private DockerService $docker, private DeploymentService $deployments) {}

    public function index()
    {
        $error = null;
        try {
            $this->scanner->sync();
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }
        $this->deployments->syncStatuses();
        return view('projects.index', [
            'projects' => Project::orderBy('name')->get(),
            'error' => $error
        ]);
    }

    public function show(Project $project)
    {
        $error = null;
        $folder = ['path' => null, 'items' => []];
        $canDeploy = false;

        try {
            $folder = $this->scanner->inspect($project->folder);
            $canDeploy = $this->docker->canDeploy($project);
        } catch (RuntimeException $e) {
            $error =  $e->getMessage();
        }

        return view('projects.show', [
            'project' => $project,
            'folder' => $folder,
            'domains' => $project->domains()->orderBy('hostname')->get(),
            'error' => $error,
            'canDeploy' => $canDeploy,
            'containerStatus' => $this->docker->status($project),
            'deployments' => $project->deployments()->latest()->limit(10)->get()
        ]);
    }
}
