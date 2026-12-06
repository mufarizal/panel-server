@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="rounded-lg border border-line bg-card p-6">
        <h1 class="text-lg font-semibold">Masuk</h1>
        <p class="mt-1 text-sm text-muted">Masukkan password untuk melanjutkan.</p>

        <form method="POST" action="{{ route('login.verify') }}" class="mt-4 space-y-4">
            @csrf

            <div>
                <label for="password" class="text-sm font-medium">Password</label>
                <input id="password" name="password" type="password" required autofocus autocomplete="current-password"
                    class="mt-1 w-full rounded border border-line px-3 py-2 text-sm focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30">
                @error('password')
                    <p class="mt-1 text-sm text-bad">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full rounded bg-accent px-3 py-2 text-sm font-medium text-white hover:opacity-90">
                Masuk
            </button>
        </form>
    </div>
@endsection
