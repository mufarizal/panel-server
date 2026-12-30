<?php

namespace App\Services;

use App\Jobs\RunDeploymentJob;
use App\Models\Deployment;
use App\Models\Project;
use RuntimeException;

class DeploymentService
{
    public function __construct(private DockerService $docker, private PortService $port) {}

    public function syncStatuses()
    {
        foreach (Project::whereNotNull('port')->get() as $project) {
            $status = $this->docker->status($project) === 'running' ? 'running' : 'stopped';
            if ($project->status !== $status) {
                $project->update(['status' => $status]);
            }
        }
    }

    public function reset(Deployment $deployment)
    {
        if (!in_array($deployment->status, ['queued', 'running'], true)) {
            throw new RuntimeException('Deployment ini sudah selesai, tidak perlu melakukan reset');
        }

        $this->log($deployment, 'Direset Manual dari Panel');
        $deployment->update(['status' => 'failed', 'finished_at' => now()]);
    }
    public function queue(Project $project, string $action)
    {
        $busy = $project->deployments()->whereIn('status', ['queued', 'running'])->exists();
        if ($busy) {
            throw new RuntimeException('Project ini memiliki proses atau service yang berjalan');
        }
        $deployment = $project->deployments()->create([
            'action' => $action,
            'status' => 'queued'
        ]);
        RunDeploymentJob::dispatch($deployment->id);
        return $deployment;
    }

    public function run(Deployment $deployment)
    {
        if ($deployment->status !== 'queued') {
            return;
        }
        $project = $deployment->project;
        $deployment->update(['status' => 'running']);

        try {
            match ($deployment->action) {
                'deploy' => $this->deploy($deployment, $project),
                'start' => $this->start($deployment, $project),
                'stop' => $this->stop($deployment, $project),
                default => throw new RuntimeException('Aksi Tidak Dikenal: ' . $deployment->action)
            };

            $this->finish($deployment, 'success');
        } catch (\Throwable $e) {
            $this->log($deployment, 'GAGAL: ' . $e->getMessage());
            $this->finish($deployment, 'failed');
        }
    }

    private function deploy(Deployment $deployment, Project $project)
    {
        if (!$this->docker->canDeploy($project)) {
            throw new RuntimeException('Tidak ada Dockerfile di folder Project');
        }

        $containerPort = $project->container_port ?? $this->docker->exposedPort($project);
        if ($containerPort === null) {
            throw new RuntimeException('Dockerfile belum memiliki baris EXPOSE <PORT>');
        }

        $hostPort = $this->port->allocate($project);
        $this->log($deployment, "port server {$hostPort} -> port container {$containerPort}");

        $this->log($deployment, '== build image ==');
        $build = $this->docker->build($project);
        $this->log($deployment, $build->output() . $build->errorOutput());

        if ($build->failed()) {
            throw new RuntimeException('Build gagal');
        }

        $this->docker->remove($project);

        $this->log($deployment, '== Jalankan container ==');
        $run = $this->docker->run($project, $hostPort, $containerPort);
        $this->log($deployment, $run->output() . $run->errorOutput());

        if ($run->failed()) {
            throw new RuntimeException('Container gagal dijalankan');
        }

        $project->update([
            'runtime' => 'docker',
            'port' => $hostPort,
            'container_port' => $containerPort,
            'status' => 'running'
        ]);
        $this->log($deployment, "Selesai. Berjalan di 127.0.0.1:{$hostPort}");
    }

    private function start(Deployment $deployment, Project $project)
    {
        $result = $this->docker->start($project);
        if ($result === null) {
            throw new RuntimeException('Container belum ada atau sudah berjalan. Lakukan deploy dulu');
        }

        $this->log($deployment, $result->output() . $result->errorOutput());
        if ($result->failed()) {
            throw new RuntimeException('Gagal menyalakan container');
        }

        $project->update([
            'status' => 'running'
        ]);
    }

    private function stop(Deployment $deployment, Project $project)
    {
        $result = $this->docker->stop($project);
        if ($result === null) {
            throw new RuntimeException('Container sedang tidak berjalan');
        }

        $this->log($deployment, $result->output() . $result->errorOutput());
        if ($result->failed()) {
            throw new RuntimeException('Gagal menghentikan container');
        }
        $project->update(['status' => 'stopped']);
    }

    private function log(Deployment $deployment, string $text)
    {
        $deployment->update(['log' => $deployment->log . $text . "\n"]);
    }

    private function finish(Deployment $deployment, string $status)
    {
        if ($deployment->fresh()->status !== 'running') {
            return;
        }

        $deployment->update(['status' => $status, 'finished_at' => now()]);
    }
}
