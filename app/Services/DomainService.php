<?php

namespace App\Services;

use App\Models\Domain;
use App\Models\Project;
use RuntimeException;

class DomainService
{
    public function __construct(private CloudflareService $cloudflare) {}

    public function attach(Project $project, string $hostname)
    {
        $hostname = strtolower(trim($hostname));
        if (!$project->port) {
            throw new RuntimeException('Project Tidak Memiliki PORT, Deploy Project Terlebih dahulu');
        }

        if (Domain::where('hostname', $hostname)->exists()) {
            throw new RuntimeException("Domain {$hostname} sudah terpasang di panel");
        }

        $this->cloudflare->zoneFor($hostname);

        $service = 'http://localhost:' . $project->port;
        $this->cloudflare->addRoute($hostname, $service);
        try {
            $dns = $this->cloudflare->createDns($hostname);
        } catch (\Throwable $e) {
            $this->cloudflare->removeRoute($hostname);
            throw $e;
        }

        try {
            return $project->domains()->create([
                'hostname' => $hostname,
                'service' => $service,
                'zone_id' => $dns['zone_id'],
                'dns_record_id' => $dns['record_id']
            ]);
        } catch (\Throwable $e) {
            $this->cloudflare->deleteDns($dns['zone_id'], $dns['record_id']);
            $this->cloudflare->removeRoute($hostname);
            throw $e;
        }
    }

    public function detach(Domain $domain)
    {
        try {
            $this->cloudflare->deleteDns($domain->zone_id, $domain->dns_record_id);
        } catch (RuntimeException $e) {
            if (! preg_match('/not exist|not found/i', $e->getMessage())) {
                throw $e;
            }
        }

        $this->cloudflare->removeRoute($domain->hostname);
        $domain->delete();
    }
}
