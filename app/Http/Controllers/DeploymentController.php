<?php

namespace App\Http\Controllers;

use App\Models\Deployment;
use App\Models\Project;
use App\Services\DeploymentService;
use Illuminate\Http\Request;
use RuntimeException;

class DeploymentController extends Controller
{
    public function __construct(private DeploymentService $deployments) {}

    public function store(Request $request, Project $project)
    {
        $data = $request->validate([
            'action' => 'required|in:deploy,start,stop'
        ]);

        try {
            $deployment = $this->deployments->queue($project, $data['action']);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('deployments.show', $deployment);
    }

    public function show(Deployment $deployment)
    {
        return view('deployments.show', [
            'deployment' => $deployment->load('project')
        ]);
    }

    public function reset(Deployment $deployment)
    {
        try {
            $this->deployments->reset($deployment);
        } catch (RuntimeException $e) {
            //throw $th;
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('projects.show', $deployment->project)->with('success', "Deployment #{$deployment->id} ditandai gagal, Project bisa dideploy ulang");
}
}
