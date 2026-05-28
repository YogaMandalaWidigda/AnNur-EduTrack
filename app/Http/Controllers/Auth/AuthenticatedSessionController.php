<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'status'           => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     * Redirect berdasarkan role setelah login berhasil.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('guru')) {
            return redirect()->route('guru.dashboard');
        }

        if ($user->hasRole('wali_murid')) {
            return redirect()->route('wali-murid.dashboard');
        }

        // Fallback jika tidak memiliki role yang dikenal
        return redirect()->route('dashboard');
    }


    public function sendOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'no_hp' => ['required', 'string', 'regex:/^08[0-9]+$/'],
            
        ]);

        $user = User::where('no_hp', $request->no_hp)->first();

        if (!$user) {
            return back()->withErrors(['no_hp' => 'Nomor WhatsApp tidak terdaftar.']);
        }

        $otp = rand(100000, 999999);
        Cache::put('otp_' . $request->no_hp, $otp, now()->addMinutes(5));

        // Kirim pesan WhatsApp menggunakan API Fonte/Fonnte
        $token = trim(env('FONTE_TOKEN'));
        $url = env('FONTE_URL', 'https://api.fonnte.com/send');

        $message = "Kode OTP Anda untuk login SIAKAD TK ISLAM AN NUR adalah: *{$otp}*.\n\nKode ini berlaku selama 5 menit. Tolong jangan berikan kode ini kepada siapapun demi keamanan akun Anda.";

        try {
            // Mengirim request ke API Fonte
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => $token,
            ])->post($url, [
                'target' => $request->no_hp,
                'message' => $message,
            ]);

            // Mengecek apakah respons berhasil
            $responseData = $response->json();
            if ($response->successful() && isset($responseData['status']) && $responseData['status'] === true) {
                Log::info("OTP sent to {$request->no_hp} via Fonte");
                return back()->with('status', 'Kode OTP telah berhasil dikirim ke WhatsApp Anda.');
            } else {
                $reason = isset($responseData['reason']) ? $responseData['reason'] : $response->body();
                Log::error("Failed to send OTP via Fonte: " . $reason);
                return back()->withErrors(['no_hp' => 'Gagal mengirim pesan WhatsApp. Alasan: ' . $reason]);
            }
        } catch (\Exception $e) {
            Log::error("Error sending OTP via Fonte: " . $e->getMessage());
            return back()->withErrors(['no_hp' => 'Terjadi kesalahan sistem saat mengirim OTP. Coba lagi nanti.']);
        }
    }

    /**
     * Login using OTP.
     */
    public function loginWithOtp(Request $request): RedirectResponse
    {
        $request->validate([
            'no_hp' => ['required', 'string'],
            'otp'   => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $cachedOtp = Cache::get('otp_' . $request->no_hp);

        if ($cachedOtp && $cachedOtp == $request->otp) {
            $user = User::where('no_hp', $request->no_hp)->first();
            Auth::login($user, $request->remember);
            Cache::forget('otp_' . $request->no_hp);

            $request->session()->regenerate();

            if ($user->hasRole('admin')) {
                return redirect()->route('admin.dashboard');
            }

            if ($user->hasRole('guru')) {
                return redirect()->route('guru.dashboard');
            }

            if ($user->hasRole('wali_murid')) {
                return redirect()->route('wali-murid.dashboard');
            }

            return redirect()->route('dashboard');
        }

        return back()->withErrors(['otp' => 'Kode OTP salah atau sudah kadaluarsa.']);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}


