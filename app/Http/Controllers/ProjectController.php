<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\ProjectScannerService;
use Illuminate\Http\Request;
use RuntimeException;

class ProjectController extends Controller
{
    public function __construct(private ProjectScannerService $scanner) {}

    public function index()
    {
        $error = null;
        try {
            $this->scanner->sync();
        } catch (RuntimeException $e) {
            $error = $e->getMessage();
        }
        return view('projects.index', [
            'projects' => Project::orderBy('name')->get(),
            'error' => $error
        ]);
    }

    public function show(Project $project)
    {
        $error = null;
        $folder = ['path' => null, 'items' => []];

        try {
            $folder = $this->scanner->inspect($project->folder);
        } catch (RuntimeException $e) {
            $error =  $e->getMessage();
        }


        return view('projects.show', [
            'project' => $project,
            'folder' => $folder,
            'error' => $error,
        ]);
    }
}
