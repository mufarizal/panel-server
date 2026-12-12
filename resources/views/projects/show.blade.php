@extends('layouts.app')
@section('title', $project->name)
@section('content')
    <div class="mb-6">
        <a href="{{ route('projects.index') }}" class="text-xs text-accent hover:underline">&larr; Semua project</a>
        <h1 class="mt-1 text-2xl font-semibold">{{ $project->name }}</h1>
        <p class="font-mono text-xs text-muted">{{ $folder['path'] ?? $project->folder }}</p>
    </div>

    @if ($error)
        <div class="mb-4 rounded-lg bg-bad-bg p-4 text-sm text-bad">
            {{ $error }}
        </div>
    @endif

    <div class="mb-6 grid gap-4 sm:grid-cols-3">
        @foreach (['Tipe' => $project->type, 'Runtime' => $project->runtime, 'Status' => $project->status] as $label => $value)
            <div class="rounded-lg border border-line bg-card p-4">
                <p class="text-xs font-medium text-muted">{{ $label }}</p>
                <p class="mt-2 text-lg font-semibold">{{ $value }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="mb-3 text-xs font-semibold uppercase tracking-wider text-muted">Isi Folder</h2>

    <div class="overflow-hidden rounded-lg border border-line bg-card">
        @forelse ($folder['items'] as $item)
            <div class="flex items-center gap-2 border-b border-line px-4 py-2 text-sm last:border-b-0">
                <span
                    class="material-symbols-outlined text-[18px] text-muted">{{ $item['is_dir'] ? 'folder' : 'description' }}</span>
                <span class="font-mono">{{ $item['name'] }}</span>
            </div>
        @empty
            <p class="p-6 text-center text-sm text-muted">Folder Kosong</p>
        @endforelse
    </div>
@endsection
