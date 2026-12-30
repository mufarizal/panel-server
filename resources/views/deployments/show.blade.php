@extends('layouts.app')

@section('title', 'Deployment #' . $deployment->id)

@section('content')
    @php
        $depText = ['success' => 'text-ok', 'failed' => 'text-bad', 'running' => 'text-warn', 'queued' => 'text-muted'];
    @endphp

    <div class="mb-6">
        <a href="{{ route('projects.show', $deployment->project) }}" class="text-xs text-accent hover:underline">
            &larr; {{ $deployment->project->name }}
        </a>
        <h1 class="mt-1 text-2xl font-semibold">Deployment #{{ $deployment->id }}</h1>
        <p class="text-sm text-muted">
            Aksi: {{ $deployment->action }} &middot;
            <span class="font-medium {{ $depText[$deployment->status] ?? 'text-muted' }}">{{ $deployment->status }}</span>
            @if (in_array($deployment->status, ['queued', 'running'], true))
                <form method="POST" action="{{ route('deployments.reset', $deployment) }}" class="mt-3"
                    onsubmit="return confirm('Tandai deployment ini gagal? Pakai hanya kalau benar-benar nyangkut.')">
                    @csrf
                    <button type="submit" class="rounded border border-line bg-card px-3 py-1.5 text-sm hover:bg-surface">
                        Tandai gagal
                    </button>
                </form>
            @endif
        </p>
    </div>

    <pre
        class="overflow-x-auto whitespace-pre-wrap rounded-lg border border-line bg-sidebar p-4 font-mono text-xs leading-relaxed text-sidebar-text">{{ $deployment->log ?: 'Menunggu worker...' }}</pre>

    @if (in_array($deployment->status, ['queued', 'running'], true))
        <script>
            setTimeout(() => location.reload(), 3000);
        </script>
    @endif
@endsection
