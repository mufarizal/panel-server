<?php

namespace App\Http\Controllers;

use App\Models\Domain;
use App\Models\Project;
use App\Services\DomainService;
use Illuminate\Http\Request;
use RuntimeException;

class DomainController extends Controller
{
    public function __construct(private DomainService $domain) {}

    public function store(Request $request, Project $project)
    {
        $data  = $request->validate([
            'hostname' => ['required', 'string', 'max:253']
        ]);
        try {
            $domain = $this->domain->attach($project, $data['hostname']);
        } catch (RuntimeException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }
        return back()->with('success', "Domain {$domain->hostname} terpasang. Tunggu satu sampai dua menit untuk aktif");
    }

    public function destroy(Domain $domain)
    {
        $project = $domain->project;
        try {
            $this->domain->detach($domain);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('projects.show', $project)->with('success', 'Domain Dilepas');
    }
}
