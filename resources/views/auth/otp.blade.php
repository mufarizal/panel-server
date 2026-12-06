@extends('layouts.guest')

@section('title', 'Verifikasi')

@section('content')
    <div class="rounded-lg border border-line bg-card p-6">
        <h1 class="text-lg font-semibold">Masukkan kode</h1>
        <p class="mt-1 text-sm text-muted">Kode 6 digit sudah dikirim ke email admin. Berlaku 5 menit.</p>

        @if (session('status'))
            <p class="mt-3 rounded bg-ok-bg px-3 py-2 text-sm text-ok">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('otp.verify') }}" class="mt-4 space-y-4">
            @csrf

            <div>
                <label for="code" class="text-sm font-medium">Kode OTP</label>
                <input id="code" name="code" type="text" inputmode="numeric" maxlength="6"
                    autocomplete="one-time-code" required autofocus
                    class="mt-1 w-full rounded border border-line px-3 py-2 text-center font-mono text-lg tracking-[0.5em] focus:border-accent focus:outline-none focus:ring-2 focus:ring-accent/30">
                @error('code')
                    <p class="mt-1 text-sm text-bad">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                class="w-full rounded bg-accent px-3 py-2 text-sm font-medium text-white hover:opacity-90">
                Verifikasi
            </button>
        </form>

        <form method="POST" action="{{ route('otp.resend') }}" class="mt-3 text-center">
            @csrf
            <button type="submit" class="text-sm text-accent hover:underline">Kirim ulang kode</button>
        </form>
    </div>
@endsection
