<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CloudflareService
{
    private const BASE = 'https://api.cloudflare.com/client/v4';

    private const MARKER = 'dibuat oleh panel-server';

    public function check()
    {
        $token = $this->get('/user/tokens/verify');
        $tunnel = $this->get($this->tunnelPath());
        $zones = $this->get('/zones');
        return [
            'token' => $token['status'] ?? 'unknown',
            'tunnel' => ($tunnel['name']  ?? '?') . ' (' . ($tunnel['status'] ?? '?') . ')',
            'zones' => array_column($zones, 'name')
        ];
    }

    public function routes()
    {
        $routes = [];
        foreach ($this->tunnelConfig()['ingress'] ?? [] as $rule) {
            if (isset($rule['hostname'])) {
                $routes[] = ['hostname' => $rule['hostname'], 'service' => $rule['service'] ?? ''];
            }
        }
        return $routes;
    }

    public function addRoute(string $hostname, string $service)
    {
        $this->guardHostname($hostname);

        $config = $this->tunnelConfig();
        $ingress = $config['ingress'] ?? [];

        $rules = [];
        $catchAll = ['service' => 'http_status:404'];

        foreach ($ingress as $rule) {
            if (($rule['hostname'] ?? null) === $hostname) {
                throw new RuntimeException("HOSTNAME {$hostname} sudah dipakai di tunnel");
            }

            if (isset($rule['hostname'])) {
                $rules[] = $rule;
            } else {
                $catchAll = $rule;
            }
        }

        $rules[] = ['hostname' => $hostname, 'service' => $service];
        $rules[] = $catchAll;

        $this->saveIngress($config, $rules);
    }

    public function removeRoute(string $hostName)
    {
        $this->guardHostname($hostName);
        $config = $this->tunnelConfig();
        $ingress = $config['ingress'] ?? [];
        $rules = array_values(array_filter(
            $ingress,
            fn($rule) => ($rule['hostname'] ?? null) !== $hostName
        ));

        if (count($rules) === count($ingress)) {
            return;
        }

        $this->saveIngress($config, $rules);
    }

    public function zoneFor(string $hostname)
    {
        $best = null;
        foreach ($this->get('/zones', ['per_page' => 50]) as $zone) {
            $name = $zone['name'];

            if ($hostname === $name || str_ends_with($hostname, '.' . $name)) {
                if ($best === null || strlen($name) > strlen($best['name'])) {
                    $best = $zone;
                }
            }
        }
        if ($best === null) {
            throw new RuntimeException("Domain untuk {$hostname} belum ada di akun cloudflare");
        }

        return ['id' => $best['id'], 'name' => $best['name']];
    }

    public function createDns(string $hostname)
    {
        $this->guardHostname($hostname);
        $zone = $this->zoneFor($hostname);
        $existing = $this->get("/zones/{$zone['id']}/dns_records", ['name' => $hostname]);

        if ($existing !== []) {
            throw new RuntimeException("Record DNS untuk {$hostname} sudah ada.");
        }

        $record = $this->call('post', "/zones/{$zone['id']}/dns_records", [
            'type' => 'CNAME',
            'name' => $hostname,
            'content' => config('panel.cloudflare.tunnel_id') . '.cfargotunnel.com',
            'proxied' => true,
            'ttl' => 1,
            'comment' => self::MARKER
        ]);
        return ['zone_id' => $zone['id'], 'record_id' => $record['id']];
    }

    public function deleteDns(string $zoneId, string $recordId)
    {
        $record = $this->get("/zones/{$zoneId}/dns_records/{$recordId}");
        if (($record['comment'] ?? null)  !== self::MARKER) {
            throw new RuntimeException('Record DNS ini bukan buatan panel, tidak akan dihapus');
        }

        $this->call('delete', "/zones/{$zoneId}/dns_records/{$recordId}");
    }

    private function guardHostname(string $hostname)
    {
        $valid = preg_match('/^(?=.{1,235}$)([a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/', $hostname);
        if (! $valid) {
            throw new RuntimeException("Hostname tidak valid: {$hostname}");
        }

        if (in_array($hostname, config('panel.cloudflare.protected_hostnames'), true)) {
            throw new RuntimeException("Hostname {$hostname} dilindungi dan tidak boleh diubah panel");
        }
    }

    private function tunnelPath()
    {
        $this->ensureConfigured();
        return '/accounts/' . config('panel.cloudflare.account_id') . '/cfd_tunnel/' . config('panel.cloudflare.tunnel_id');
    }

    private function tunnelConfig()
    {
        return $this->get($this->tunnelPath() . '/configurations')['config'] ??  [];
    }

    private function saveIngress(array $config, array $rules)
    {
        Storage::put(
            'cloudflare/ingress-' . now()->format('Ymd-His') . '.json',
            json_encode($config, JSON_PRETTY_PRINT)
        );

        $config['ingress'] = $rules;

        $this->call('put', $this->tunnelPath() . '/configurations', [
            'config' => $this->stripEmpty($config)
        ]);
    }

    private function stripEmpty(array $data)
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->stripEmpty($value);

                if ($data[$key] === []) {
                    unset($data[$key]);
                }
            }
        }
        return $data;
    }

    private function http()
    {
        return Http::withToken(config('panel.cloudflare.token'))
            ->acceptJson()->timeout(15);
    }

    private function get(string $path, array $query = [])
    {
        return $this->call('get', $path, $query);
    }

    private function call(string $method, string $path, array $data = [])
    {
        $this->ensureConfigured();
        $options = $method === 'get' ? ['query' => $data] : ['json' => $data];
        $response = $this->http()->send(strtoupper($method), self::BASE . $path, $options);
        if ($response->failed() || ! $response->json('success')) {
            $message = $response->json('errors.0.message') ?? 'HTTP ' . $response->status();
            throw new RuntimeException('Cloudflare: ' . $message);
        }

        return $response->json('result') ?? [];
    }
    private function ensureConfigured()
    {
        foreach (['token', 'account_id', 'tunnel_id'] as $key) {
            if (! config("panel.cloudflare.{$key}")) {
                throw new RuntimeException("Konfigurasi Cloudflare belum lengkap: {$key}");
            }
        }
    }
}
