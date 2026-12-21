<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Str;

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
}
