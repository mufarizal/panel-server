@extends('layouts.app')

@section('title', 'Overview')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Overview</h1>
        <p class="text-sm text-muted">Status server dan project akan tampil di sini.</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as $card)
            <div class="rounded-lg border border-line bg-card p-4">
                <p class="text-xs font-medium text-muted">{{ $card['label'] }}</p>
                <p class="mt-2 text-2xl font-semibold">&mdash;</p>
                <p class="mt-1 text-xs text-muted">{{ $card['hint'] }}</p>
            </div>
        @endforeach
    </div>
@endsection
