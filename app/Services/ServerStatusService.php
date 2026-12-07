<?php

namespace App\Services;

class ServerStatusService
{
    public function all()
    {
        return [
            'disk' => $this->disk(),
            'memory' => $this->memory(),
            'swap' => $this->swap(),
            'load' => $this->load(),
        ];
    }

    public function disk()
    {
        $path = config('panel.disk_path');
        $total = @disk_total_space($path);
        $free = @disk_free_space($path);

        if (! $total || $free === false) {
            return null;
        }

        $usage = $this->usage($total - $free, $total);
        $usage['path'] = config('panel.disk_label');
        return $usage;
    }

    public function memory()
    {
        $info = $this->meminfo();
        if (! $info || empty($info['MemTotal'])) {
            return null;
        }
        $available = $info['MemAvailable'] ?? $info['MemFree'] ?? 0;
        return $this->usage($info['MemTotal'] - $available, $info['MemTotal']);
    }

    public function swap()
    {
        $info = $this->meminfo();

        if (! $info || empty($info['SwapTotal'])) {
            return null;
        }

        return $this->usage($info['SwapTotal'] - ($info['SwapFree'] ?? 0), $info['SwapTotal']);
    }
    public function load(): ?array
    {
        $raw = @file_get_contents('/proc/loadavg');

        if ($raw === false) {
            return null;
        }

        [$one, $five, $fifteen] = array_map('floatval', array_slice(explode(' ', $raw), 0, 3));
        $cores = $this->cpuCores();
        $percent = round($one / $cores * 100);

        return [
            'one' => $one,
            'five' => $five,
            'fifteen' => $fifteen,
            'cores' => $cores,
            'percent' => $percent,
            'level' => $this->level($percent),
        ];
    }

    private function meminfo()
    {
        $raw = @file_get_contents('/proc/meminfo');
        if ($raw === false) {
            return null;
        }

        $values = [];
        foreach (explode("\n", $raw) as $line) {
            if (preg_match('/^(\w+):\s+(\d+)\s*kB/', $line, $match)) {
                $value[$match[1]] = (int)
                $match[2] * 1024;
            }
        }
        return $values;
    }

    private function cpuCores()
    {
        $raw = @file_get_contents('/proc/cpuinfo');

        if ($raw === false) {
            return 1;
        }
        return max(1, preg_match_all('/^processor\s*:/m', $raw));
    }

    private function usage(int|float $used, int|float $total)
    {
        $percent = round($used / $total * 100, 1);

        return [
            'percent' => $percent,
            'level' => $this->level($percent),
            'used_label' => $this->bytes($used),
            'total_label' => $this->bytes($total),
        ];
    }

    private function level(int|float $percent)
    {
        if ($percent >= config('panel.critical_percent')) {
            return 'critical';
        }
        if ($percent >= config('panel.warning_percent')) {
            return 'warning';
        }

        return 'ok';
    }

    private function bytes(int|float $bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 1) . ' ' . $units[$i];
    }
}
