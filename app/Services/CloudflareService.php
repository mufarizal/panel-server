<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class CloudflareService
{
    private const BASE = 'https://api.cloudflare.com/client/v4';

    public function check()
    {
        $this->ensureConfigured();

        $account = config('panel.cloudflare.account_id');
        $tunnelId = config('panel.cloudflare.tunnel_id');

        $token = $this->get('/user/tokens/verify');
        $tunnel = $this->get("/accounts/{$account}/cfd_tunnel/{$tunnelId}");
        $zones = $this->get('/zones');

        return [
            'token' => $token['status'] ?? 'unknown',
            'tunnel' => ($tunnel['name']  ?? '?') . ' (' . ($tunnel['status'] ?? '?') . ')',
            'zones' => array_column($zones, 'name')
        ];
    }

    private function http()
    {
        return Http::withToken(config('panel.cloudflare.token'))
            ->acceptJson()->timeout(15);
    }

    private function get(string $path)
    {
        $response = $this->http()->get(self::BASE . $path);
        if ($response->failed() || ! $response->json('success')) {
            $message = $response->json('errors.0.message') ?? 'HTTP ' . $response->status();
            throw new RuntimeException('Cloudflare: ' . $message . ' (' . $path . ')');
        }
        return $response->json('result') ??  [];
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
