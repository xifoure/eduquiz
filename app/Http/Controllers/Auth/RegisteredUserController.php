<?php

namespace App\Http\Controllers\Auth;

use App\Models\User;
use App\Facades\WhatsApp;
use Illuminate\View\View;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Auth\Events\Registered;
use Illuminate\Validation\ValidationException;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'whatsapp' => ['required', 'string', 'max:20'],
            'role' => ['required', 'in:user,organization'],
            'address' => ['required_if:role,organization', 'nullable', 'string', 'max:250'],
            'otp_whatsapp' => ['required', 'string'],
        ]);

        $otpSession = session('otp_whatsapp');

        if (!$otpSession) {
            throw ValidationException::withMessages([
                'otp_whatsapp' => 'OTP belum diminta atau sudah kedaluwarsa.',
            ]);
        }

        $whatsapp = preg_replace('/\D/', '', $request->whatsapp);
        $finalWhatsapp = preg_replace('/^0/', '62', $whatsapp);

        if (now()->greaterThan($otpSession['expired_at'])) {
            session()->forget('otp_whatsapp');

            throw ValidationException::withMessages([
                'otp_whatsapp' => 'Kode OTP sudah kedaluwarsa. Silakan minta ulang.',
            ]);
        }

        if (
            $request->otp_whatsapp !== (string) $otpSession['code'] ||
            $finalWhatsapp !== $otpSession['whatsapp']
        ) {
            throw ValidationException::withMessages([
                'otp_whatsapp' => 'Kode OTP tidak valid.',
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'whatsapp' => $finalWhatsapp,
            'address' => $request->role === 'organization' ? $request->address : '-',
            'whatsapp_verified_at' => now(),
            'otp_whatsapp' => session('otp_whatsapp')['code']
        ]);

        $user->assignRole($request->role);

        if ($request->role === 'organization') {
            $user->organization()->create([
                'admin_id' => $user->id,
                'user_id' => $user->id,
            ]);
        }

        session()->forget('otp_whatsapp');

        event(new Registered($user));

        return redirect()
            ->route('login')
            ->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    public function sendOTP(Request $request)
    {
        $request->validate([
            'whatsapp' => ['required', 'string'],
        ]);

        $kodeOTP = random_int(100000, 999999);

        $whatsapp = preg_replace('/\D/', '', $request->whatsapp);
        $finalWhatsapp = preg_replace('/^0/', '62', $whatsapp);

        // SIMPAN OTP KE SESSION (5 menit)
        session([
            'otp_whatsapp' => [
                'code' => $kodeOTP,
                'whatsapp' => $finalWhatsapp,
                'expired_at' => now()->addMinutes(5)
            ]
        ]);

        $pesanWA = "KODE OTP pendaftaran sistem EduQuiz
Jangan bagikan kode ini ke siapapun

OTP: {$kodeOTP}";

        $result = WhatsApp::send([
            'target' => $finalWhatsapp,
            'message' => $pesanWA,
            'delay' => 2,
        ]);

        if (!$result['success']) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
            ], 500);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'OTP berhasil dikirim',
        ]);
    }
}
