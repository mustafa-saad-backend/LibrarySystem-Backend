<?php

namespace App\Services;

use App\Mail\OtpMail;
use App\Models\User;
use App\Models\OtpCode;
use Carbon\Carbon;
use Exception;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AuthServices
{
    public function sendOtp(string $email, ?array $payload = null): bool
    {

        OtpCode::where('email', $email)->delete();

        $code = (string) rand(100000, 999999);

        OtpCode::create([
            'email'      => $email,
            'code'       => $code,
            'payload'    => $payload,
            'expires_at' => Carbon::now()->addMinutes(5),
        ]);

        Mail::to($email)->send(new OtpMail($code));

        return true;
    }

    public function register(array $data): array
    {
        $email = $data['email'];

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $this->sendOtp($email, $data);

        return [
            'email' => $email,
        ];
    }

    public function verifyOtp(string $email, string $inputCode): array
    {
        $otpRecord = OtpCode::where('email', $email)
                            ->where('code', $inputCode)
                            ->first();

        if (!$otpRecord) {
            throw new Exception(__('app.otp_invalid'), 400);
        }

        if (Carbon::now()->isAfter($otpRecord->expires_at)) {
            $otpRecord->delete();
            throw new Exception(__('app.otp_expired'), 400);
        }

        $userData = $otpRecord->payload;

        if (!$userData) {
            throw new Exception(__('app.registration_data_incomplete'), 400);
        }

        $userData['email_verified_at'] = Carbon::now();
        $user = User::create($userData);

        $otpRecord->delete();

        $token = $user->createToken('auth_Token')->plainTextToken;

        return [
            'user'  => $user,
            'token' => $token,
        ];
    }
}
