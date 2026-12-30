<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;
use Illuminate\Contracts\Process\ProcessResult;

class DockerService
{
    public function __construct(private ProjectPathService $paths) {}

    public function name(Project $project)
    {
        return 'panel-' . $project->id . '-' . Str::slug($project->folder);
    }

    public function dockerFile(Project $project)
    {
        $file = $this->paths->resolve($project->folder) . '/Dockerfile';
        return is_file($file) ? $file : null;
    }

    public function canDeploy(Project $project)
    {
        return $this->dockerFile($project) !== null;
    }

    public function exposedPort(Project $project)
    {
        $file = $this->dockerFile($project);

        if ($file === null) {
            return null;
        }
        if (preg_match('/^\s*EXPOSE\s+(\d+)/mi', file_get_contents($file), $match)) {
            return (int) $match[1];
        }

        return null;
    }

    public function status(Project $project)
    {
        $result = Process::run([
            'docker',
            'inspect',
            '--format',
            '{{.State.Status}}|{{index .Config.Labels "panel.managed"}}',
            $this->name($project)
        ]);

        if ($result->failed()) {
            return 'missing';
        }

        [$state, $label] = array_pad(explode('|', trim($result->output())), 2, '');
        if ($label !== 'true') {
            return 'missing';
        }

        return $state ===  'running' ? 'running' : 'stopped';
    }

    public function publishedPorts()
    {
        $result = Process::run(['docker', 'ps', '--format', '{{.Ports}}']);
        if ($result->failed()) {
            throw new \RuntimeException('Docker tidak bisa di hubungi: ' . trim($result->errorOutput()));
        }

        preg_match_all('/:(\d+)->/', $result->output(), $matches);
        return array_values(array_unique(array_map('intval', $matches[1])));
    }

    public function build(Project $project)
    {
        $path = $this->paths->resolve($project->folder);
        return Process::path($path)->timeout(900)->run([
            'docker',
            'build',
            '-t',
            $this->name($project),
            '--label',
            'panel.managed=true',
            '--label',
            'panel.project=' .
                $project->id,
            '.'
        ]);
    }

    public function run(Project $project, int $hostPort, int $containerPort)
    {
        return Process::timeout(60)->run([
            'docker',
            'run',
            '-d',
            '--name',
            $this->name($project),
            '--label',
            'panel.managed=true',
            '--label',
            'panel.project=' . $project->id,
            '--restart',
            'unless-stopped',
            '--memory',
            '512m',
            '--cpus',
            '1',
            '-p',
            '127.0.0.1:' . $hostPort . ':' . $containerPort,
            $this->name($project)
        ]);
    }

    public function stop(Project $project)
    {
        if ($this->status($project) !== 'running') {
            return null;
        }

        return Process::timeout(60)->run(['docker', 'stop', $this->name($project)]);
    }
    public function start(Project $project)
    {
        if ($this->status($project) !== 'stopped') {
            return null;
        }
        return Process::timeout(60)->run(['docker', 'start', $this->name(
            $project
        )]);
    }
    public function remove(Project $project)
    {
        if ($this->status($project) === 'missing') {
            return null;
        }
        return Process::timeout(60)->run(['docker', 'rm', '-f', $this->name($project)]);
    }
}
