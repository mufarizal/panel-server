<?php

namespace App\Jobs;

use App\Models\Deployment;
use App\Services\DeploymentService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class RunDeploymentJob implements ShouldQueue
{
    use Queueable;
    public int $timeout = 1000;
    public int $tries = 1;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $deploymentId) {}

    /**
     * Execute the job.
     */
    public function handle(DeploymentService $service): void
    {
        $deployment = Deployment::find($this->deploymentId);
        if ($deployment) {
            $service->run($deployment);
        }
    }

    public function failed(?Throwable $e)
    {
        Deployment::whereKey($this->deploymentId)->update([
            'status' => 'failed',
            'finished_at' => now()
        ]);
    }
}
