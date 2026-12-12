@extends('layouts.app')

@section('title', 'Overview')

@section('content')
    @php
        $bar = ['ok' => 'bg-ok', 'warning' => 'bg-warn', 'critical' => 'bg-bad'];
        $text = ['ok' => 'text-ok', 'warning' => 'text-warn', 'critical' => 'text-bad'];
        $status = ['ok' => 'Aman', 'warning' => 'Hampir penuh', 'critical' => 'Kritis'];
    @endphp

    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Overview</h1>
        <p class="text-sm text-muted">Status project dan kapasitas server.</p>
    </div>

    <h2 class="mb-3 text-xs font-semibold uppercase tracking-wider text-muted">Project</h2>
    <div class="mb-8 grid gap-4 sm:grid-cols-2">
        @foreach ($cards as $card)
            <div class="rounded-lg border border-line bg-card p-4">
                <p class="text-xs font-medium text-muted">{{ $card['label'] }}</p>
                <p class="mt-2 text-2xl font-semibold">{{ $card['value'] ?? '—' }}</p>
                <p class="mt-1 text-xs text-muted">{{ $card['hint'] }}</p>
            </div>
        @endforeach
    </div>

    <h2 class="mb-3 text-xs font-semibold uppercase tracking-wider text-muted">Kapasitas server</h2>
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

        @foreach (['disk' => 'Disk', 'memory' => 'RAM', 'swap' => 'Swap'] as $key => $label)
            @php $meter = $server[$key]; @endphp
            <div class="rounded-lg border border-line bg-card p-4">
                <div class="flex items-center justify-between">
                    <p class="text-xs font-medium text-muted">{{ $label }}</p>
                    @if ($meter)
                        <span class="text-xs font-medium {{ $text[$meter['level']] }}">{{ $status[$meter['level']] }}</span>
                    @endif
                </div>

                @if ($meter)
                    <p class="mt-2 text-2xl font-semibold">{{ $meter['percent'] }}%</p>
                    <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-surface">
                        <div class="h-full rounded-full {{ $bar[$meter['level']] }}"
                            style="width: {{ min($meter['percent'], 100) }}%"></div>
                    </div>
                    <p class="mt-2 text-xs text-muted">{{ $meter['used_label'] }} dari {{ $meter['total_label'] }}</p>
                    @if (isset($meter['path']))
                        <p class="truncate font-mono text-xs text-muted">{{ $meter['path'] }}</p>
                    @endif
                @else
                    <p class="mt-2 text-sm text-muted">Tidak tersedia</p>
                @endif
            </div>
        @endforeach

        @php $load = $server['load']; @endphp
        <div class="rounded-lg border border-line bg-card p-4">
            <div class="flex items-center justify-between">
                <p class="text-xs font-medium text-muted">Load CPU</p>
                @if ($load)
                    <span class="text-xs font-medium {{ $text[$load['level']] }}">{{ $status[$load['level']] }}</span>
                @endif
            </div>

            @if ($load)
                <p class="mt-2 text-2xl font-semibold">{{ $load['one'] }}</p>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-surface">
                    <div class="h-full rounded-full {{ $bar[$load['level']] }}"
                        style="width: {{ min($load['percent'], 100) }}%"></div>
                </div>
                <p class="mt-2 text-xs text-muted">5 mnt {{ $load['five'] }} &middot; 15 mnt {{ $load['fifteen'] }}</p>
                <p class="text-xs text-muted">{{ $load['cores'] }} core</p>
            @else
                <p class="mt-2 text-sm text-muted">Tidak tersedia</p>
            @endif
        </div>
    </div>
@endsection
