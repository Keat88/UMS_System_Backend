<?php

namespace App\Http\Controllers\Api\V1\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\PasswordOtp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpPasswordResetController extends Controller
{
    private const OTP_TTL_MINUTES = 10;

    public function sendOtp(Request $request)
    {
        $validated = $request->validate(['email' => 'required|email']);

        $user = User::where('email', $validated['email'])->first();

        if ($user) {
            $otp = random_int(100000, 999999);

            PasswordOtp::updateOrCreate(
                ['email' => $validated['email']],
                ['otp' => Hash::make((string) $otp), 'created_at' => now()]
            );

            Mail::raw("Your password reset OTP is: {$otp}", function ($message) use ($validated) {
                $message->to($validated['email']);
                $message->subject('Your Password Reset OTP');
            });
        }

        return response()->json([
            'message' => 'If an account with that email exists, an OTP has been sent.'
        ], 201);
    }

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $otpRecord = $this->findValidOtp($validated['email'], $validated['otp']);

        if (! $otpRecord) {
            return response()->json(['message' => 'Invalid or expired OTP.'], 422);
        }

        return response()->json(['message' => 'OTP verified successfully.'], 200);
    }

    public function resetPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
            'password' => 'required|min:8|confirmed',
        ]);

        $otpRecord = $this->findValidOtp($validated['email'], $validated['otp']);

        if (! $otpRecord) {
            return response()->json(['message' => 'Invalid or expired OTP.'], 422);
        }

        $user = User::where('email', $validated['email'])->first();

        if (! $user) {
            return response()->json(['message' => 'Invalid or expired OTP.'], 422);
        }

        $user->password = Hash::make($validated['password']);
        $user->otp_code = null;
        $user->otp_expires_at = null;
        $user->save();

        $user->tokens()->delete();
        PasswordOtp::where('email', $validated['email'])->delete();

        return response()->json(['message' => 'Password successfully reset!']);
    }

    private function findValidOtp(string $email, string $otp): ?PasswordOtp
    {
        $otpRecord = PasswordOtp::where('email', $email)->first();

        if (
            ! $otpRecord ||
            ! $otpRecord->created_at ||
            $otpRecord->created_at->copy()->addMinutes(self::OTP_TTL_MINUTES)->isPast() ||
            ! Hash::check($otp, $otpRecord->otp)
        ) {
            return null;
        }

        return $otpRecord;
    }
}
