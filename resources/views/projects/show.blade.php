@extends('layouts.app')

@section('title', $project->name)

@section('content')
    @php
        $statusLabel = ['running' => 'Berjalan', 'stopped' => 'Berhenti', 'missing' => 'Belum di-deploy'];
        $statusText = ['running' => 'text-ok', 'stopped' => 'text-warn', 'missing' => 'text-muted'];
        $depText = ['success' => 'text-ok', 'failed' => 'text-bad', 'running' => 'text-warn', 'queued' => 'text-muted'];

        $actions = [];
        if ($canDeploy) {
            $actions['deploy'] = $containerStatus === 'missing' ? 'Deploy' : 'Deploy ulang';
        }
        if ($containerStatus === 'stopped') {
            $actions['start'] = 'Start';
        }
        if ($containerStatus === 'running') {
            $actions['stop'] = 'Stop';
        }
    @endphp

    <div class="mb-6">
        <a href="{{ route('projects.index') }}" class="text-xs text-accent hover:underline">&larr; Semua project</a>
        <h1 class="mt-1 text-2xl font-semibold">{{ $project->name }}</h1>
        <p class="font-mono text-xs text-muted">{{ $folder['path'] ?? $project->folder }}</p>
    </div>

    @if ($error)
        <div class="mb-4 rounded-lg bg-bad-bg p-4 text-sm text-bad">{{ $error }}</div>
    @endif

    @if (session('error'))
        <div class="mb-4 rounded-lg bg-bad-bg p-4 text-sm text-bad">{{ session('error') }}</div>
    @endif

    <div class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-lg border border-line bg-card p-4">
            <p class="text-xs font-medium text-muted">Tipe</p>
            <p class="mt-2 text-lg font-semibold">{{ $project->type }}</p>
        </div>
        <div class="rounded-lg border border-line bg-card p-4">
            <p class="text-xs font-medium text-muted">Runtime</p>
            <p class="mt-2 text-lg font-semibold">{{ $project->runtime ?? 'Belum dipilih' }}</p>
        </div>
        <div class="rounded-lg border border-line bg-card p-4">
            <p class="text-xs font-medium text-muted">Status</p>
            <p class="mt-2 text-lg font-semibold {{ $statusText[$containerStatus] }}">{{ $statusLabel[$containerStatus] }}
            </p>
        </div>
        <div class="rounded-lg border border-line bg-card p-4">
            <p class="text-xs font-medium text-muted">Port server</p>
            <p class="mt-2 font-mono text-lg font-semibold">{{ $project->port ?? '—' }}</p>
        </div>
    </div>

    <div class="mb-8 flex flex-wrap items-center gap-2">
        @forelse ($actions as $action => $label)
            <form method="POST" action="{{ route('deployments.store', $project) }}">
                @csrf
                <input type="hidden" name="action" value="{{ $action }}">
                <button type="submit"
                    class="rounded px-3 py-1.5 text-sm font-medium
                        {{ $action === 'deploy' ? 'bg-accent text-white hover:opacity-90' : 'border border-line bg-card hover:bg-surface' }}">
                    {{ $label }}
                </button>
            </form>
        @empty
            <p class="text-sm text-muted">Belum bisa di-deploy: tidak ada Dockerfile di folder project.</p>
        @endforelse
    </div>

    <h2 class="mb-3 text-xs font-semibold uppercase tracking-wider text-muted">Riwayat</h2>
    <div class="mb-8 overflow-hidden rounded-lg border border-line bg-card">
        @forelse ($deployments as $deployment)
            <a href="{{ route('deployments.show', $deployment) }}"
                class="flex items-center gap-3 border-b border-line px-4 py-2 text-sm last:border-b-0 hover:bg-surface">
                <span class="font-mono text-xs text-muted">#{{ $deployment->id }}</span>
                <span class="flex-1">{{ $deployment->action }}</span>
                <span
                    class="font-medium {{ $depText[$deployment->status] ?? 'text-muted' }}">{{ $deployment->status }}</span>
                <span class="hidden text-xs text-muted sm:block">{{ $deployment->created_at->diffForHumans() }}</span>
            </a>
        @empty
            <p class="p-6 text-center text-sm text-muted">Belum ada riwayat deploy.</p>
        @endforelse
    </div>

    <h2 class="mb-3 text-xs font-semibold uppercase tracking-wider text-muted">Isi folder</h2>
    <div class="overflow-hidden rounded-lg border border-line bg-card">
        @forelse ($folder['items'] as $item)
            <div class="flex items-center gap-2 border-b border-line px-4 py-2 text-sm last:border-b-0">
                <span class="material-symbols-outlined text-[18px] text-muted">
                    {{ $item['is_dir'] ? 'folder' : 'description' }}
                </span>
                <span class="font-mono">{{ $item['name'] }}</span>
            </div>
        @empty
            <p class="p-6 text-center text-sm text-muted">Folder kosong.</p>
        @endforelse
    </div>
@endsection
