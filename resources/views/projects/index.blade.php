@extends('layouts.app')
@section('title', 'Projects')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Projects</h1>
        <p class="text-sm text-muted">
            Folder: <span class="font-mono">{{ config('panel.projects_path') }}</span>
        </p>
    </div>

    @if ($error)
        <div class="mb-4 rounded-lg bg-bad-bg p-4 text-sm text-bad">{{ $error }}</div>
    @endif

    <div class="overflow-x-hidden rounded-lg border border-line bg-card">
        @forelse ($projects as $p)
            <a href="{{ route('projects.show', $p) }}"
                class="flex items-center gap-3 border-b border-line px-4 py-3 last:border-b-0 hover:bg-surface">
                <span class="material-symbols-outlined text-[20px] text-muted">folder</span>

                <div class="min-w0 flex-1">
                    <p class="truncate text-sm font-medium">{{ $p->name }}</p>
                    <p class="truncate font-mono text-sm text-muted">{{ $p->folder }}</p>
                </div>

                <span class="rounded bg-surface px-2 py-0.5 text-xs font-medium text-muted">{{ $p->type }}</span>
                <span
                    class="hidden w-24 text-right text-xs text-muted sm:block">{{ $p->runtime ?? 'runtime belum dipilih' }}</span>

            </a>
        @empty
            <p class="p-6 text-center text-sm text-muted">Belum ada project. Buat folder baru di folder projects, lalu muat
                ulang halaman ini.</p>
        @endforelse
    </div>
@endsection
