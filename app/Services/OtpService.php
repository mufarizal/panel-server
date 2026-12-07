<?php

namespace App\Services;

use App\Mail\OtpMail;
use App\Models\LoginOtp;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    public const EXPIRES_MINUTES = 5;
    public const MAX_ATTEMPTS = 5;

    public function issue(User $user, string $ip)
    {
        LoginOtp::where('user_id', $user->id)->whereNull('used_at')->update(['used_at' => now()]);
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        LoginOtp::create([
            'user_id' => $user->id,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(self::EXPIRES_MINUTES),
            'ip_address' => $ip
        ]);
        Mail::to($user->email)->send(new OtpMail($code, self::EXPIRES_MINUTES));
    }

    public function verify(User $user, string $code)
    {
        $otp = LoginOtp::where('user_id', $user->id)->whereNull('used_at')->latest('id')
            ->first();
        if (! $otp) {
            return 'Kode Tidak Ditemukan. Kirim Ulang Kode.';
        }

        if ($otp->expires_at->isPast()) {
            return 'Kode Sudah kedaluwarsa. Kirim Ulang Kode.';
        }

        if ($otp->attempts >= self::MAX_ATTEMPTS) {
            return 'Terlalu banyak percobaan. Coba lagi nanti.';
        }

        if (! Hash::check($code, $otp->code_hash)) {
            $otp->increment('attempts');
            return 'Kode yang Anda masukkan salah. Coba lagi.';
        }

        $otp->update(['used_at' => now()]);
        return null;
    }
}
