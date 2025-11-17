<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\MobileOtp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MobileOtpLoginController extends Controller
{
    public function showOtpForm()
    {
        return view('auth.login-otp');
    }

    public function sendOtp(Request $request)
    {
        
        $request->validate([
            'mobile' => ['required', 'string', 'max:20'],
        ]);

        $user = User::where('mobile', $request->mobile)->first();

        if (!$user) {
            return back()->withErrors('No user found with this mobile number.');
        }

        $otp = random_int(100000, 999999);

        MobileOtp::create([
            'mobile'     => $request->mobile,
            'otp'        => $otp,
            'expires_at' => now()->addMinutes(5),
        ]);

       
        Log::info("OTP for mobile {$request->mobile} is {$otp}");
       
        return back()->with('status', 'OTP sent successfully (check log file).');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'mobile' => ['required', 'string', 'max:20'],
            'otp'    => ['required', 'digits:6'],
        ]);

        $otpRecord = MobileOtp::where('mobile', $request->mobile)
            ->where('otp', $request->otp)
            ->where('expires_at', '>', Carbon::now())
            ->latest()
            ->first();

        if (!$otpRecord) {
            return back()->withErrors('Invalid or expired OTP.');
        }

        $user = User::where('mobile', $request->mobile)->first();

        if (!$user) {
            return back()->withErrors('No user found with this mobile number.');
        }

        if (!$user->hasVerifiedEmail() || !$user->isActive()) {
            return redirect()
                ->route('login')
                ->withErrors('Please verify your email first or contact support.');
        }

        $otpRecord->delete();

        auth()->login($user);

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}
