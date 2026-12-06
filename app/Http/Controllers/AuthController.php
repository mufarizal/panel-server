<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;

class AuthController extends Controller
{

    public function __construct(private OtpService $otp) {}
    public function showPassword()
    {
        return view('auth.password');
    }

    public function verifyPassword(Request $request)
    {
        $request->validate([
            'password' => ['string', 'required']
        ]);

        $key = 'login:' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
            'password' => "Terlalu Banyak Percobaan. coba lagi dalam {$seconds} detik"
            ]);
        }

        $user = User::first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            RateLimiter::hit($key, 60);

            return back()->withErrors(['password' => 'Password Salah']);
        }

        RateLimiter::clear($key);

        $this->otp->issue($user, $request->ip());
        $request->session()->put('otp_user_id', $user->id);
        return redirect()->route('otp.show');
    }

    public function showOtp(Request $request)
    {
        if (! $request->session()->has('otp_user_id')) {
            return redirect()->route('login');
        }

        return view('auth.otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'code' => ['required', 'digits:6']
        ]);

        $user = User::find($request->session()->get('otp_user_id'));

        if (! $user) {
            return redirect()->route('login');
        }

        $error = $this->otp->verify($user, $request->input('code'));
        if ($error) {
            return back()->withErrors(['code' => $error]);
        }

        Auth::login($user);
        $request->session()->forget('otp_user_id');
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function resendOtp(Request $request)
    {
        $user = User::find($request->session()->get('otp_user_id'));

        if (! $user) {
            return redirect()->route('login');
        }

        $key = 'otp-resend: ' . $request->ip();

        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->withErrors(['code' => 'Terlalu banyak meminta request code. Tunggu dalam beberapa menit']);
        }

        RateLimiter::hit($key, 600);
        $this->otp->issue($user, $request->ip());

        return back()->with('status', 'Kode OTP telah dikirim ulang.');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
