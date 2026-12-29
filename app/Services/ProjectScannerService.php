<?php

namespace App\Services;

use App\Models\Project;
use DirectoryIterator;

class ProjectScannerService
{
    public function __construct(private ProjectPathService $paths) {}

    public function detectType(string $path)
    {
        $has = fn(string $file) => file_exists($path . '/' . $file);
        return match (true) {
            $has('artisan') && $has('composer.json') => 'laravel',
            $has('package.json') => 'node',
            $has('requirements.txt') || $has('pyproject.toml') => 'python',
            $has('go.mod') => 'go',
            $has('index.html') => 'static',
            $has('Dockerfile') || $has('compose.yml') || $has('docker-compose.yml') => 'docker',
            default => 'unknown'
        };
    }

    public function sync()
    {
        $folders = $this->paths->folders();
        foreach ($folders as $f) {
            $path = $this->paths->resolve($f);
            $project = Project::firstOrNew(['folder' => $f]);
            $project->name = $project->name ?: $f;
            $project->type = $this->detectType($path);
            $project->save();
        }

        Project::whereNotIn('folder', $folders)->whereDoesntHave('domains')->delete();
        return count($folders);
    }

    public function inspect(string $folder)
    {
        $path = $this->paths->resolve($folder);
        $items = [];

        foreach (new DirectoryIterator($path) as $item) {
            if ($item->isDot()) {
                continue;
            }

            $items[] = [
                'name' => $item->getFilename(),
                'is_dir' => $item->isDir()
            ];
        }

        usort($items, fn($a, $b) => [$b['is_dir'], $a['name']] <=> [$a['is_dir'], $b['name']]);
        return [
            'path' => $path,
            'items' => array_slice($items, 0, 100)
        ];
    }
}
