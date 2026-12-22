<?php

namespace App\Services;

use App\Models\Project;
use RuntimeException;

class PortService
{
    public function __construct(private DockerService $docker) {}

    public function allocate(Project $project)
    {
        if ($project->port) {
            return $project->port;
        }
        $min = config('panel.port_range.min');
        $max = config('panel.port_range.max');

        $used = array_merge(
            Project::whereNotNull('port')->pluck('port')->all(),
            $this->docker->publishedPorts(),
        );

        for ($port = $min; $port <= $max; $port++) {
            if (! in_array($port, $used, true)) {
                return $port;
            }
        }

        throw new RuntimeException("Semua Port {$min}-{$max} sudah terpakai");
    }
}
