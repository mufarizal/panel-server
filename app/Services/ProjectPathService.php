<?php

namespace App\Services;

use DirectoryIterator;
use RuntimeException;

class ProjectPathService
{
    public function root()
    {
        $root = realpath(config('panel.projects_path'));

        if ($root === false || ! is_dir($root)) {
            throw new RuntimeException('Folder Projects tidak ditemukan: ' . config('panel.projects_path'));
        }

        return $root;
    }

    public function resolve(string $folder)
    {
        if ($folder === '' || str_contains($folder, '/') || str_contains($folder, '\\') || str_contains($folder, '..') || str_contains($folder, '.')) {
            throw new RuntimeException('Nama Folder tidak valid');
        }

        $path = $this->root() . DIRECTORY_SEPARATOR . $folder;

        if (is_link($path)) {
            throw new RuntimeException('Symlink tidak diizinkan');
        }

        $real = realpath($path);

        if ($real === false || ! is_dir($real) || dirname($real) !== $this->root()) {
            throw new RuntimeException('Project tidak ditemukan di folder project');
        }

        return $real;
    }

    public function folders()
    {
        $folders = [];
        foreach (new DirectoryIterator($this->root()) as $item) {
            if ($item->isDot() || ! $item->isDir() || $item->isLink()) {
                continue;
            }
            if (str_starts_with($item->getFilename(), '.')) {
                continue;
            }

            $folders[] = $item->getFilename();
        }
        sort($folders);
        return $folders;
    }
}
