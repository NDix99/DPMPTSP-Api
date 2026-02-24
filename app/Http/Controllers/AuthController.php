<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Helpers\FrontendHelper;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        // Detect frontend origin
        $origin = $request->header('Origin') ?? $request->header('Referer');

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user',
            'frontend_origin' => $origin,
        ]);

        // Send email verification notification
        $user->sendEmailVerificationNotification();

        return response()->json([
            'message' => 'Registration successful! Please check your email to verify your account.',
            'user' => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            // Track failed login attempts
            if ($user) {
                $user->increment('failed_login_attempts');
                $user->last_failed_login_at = now();
                $user->save();
                
                // Auto-block after 5 failed attempts
                if ($user->failed_login_attempts >= 5 && !$user->is_blocked) {
                    $user->update([
                        'is_blocked' => true,
                        'blocked_at' => now(),
                        'blocked_by' => null, // System auto-block
                        'block_reason' => "Terlalu banyak percobaan login gagal ({$user->failed_login_attempts}x)",
                    ]);
                }
            }
            
            // Log failed login attempt
            app(\App\Services\ActivityLogService::class)->logFailedLogin($request->email, $request);
            
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        // Check if user is blocked
        if ($user->is_blocked) {
            return response()->json([
                'message' => 'Akun Anda telah diblokir. Silakan hubungi administrator.',
                'is_blocked' => true,
                'block_reason' => $user->block_reason,
            ], 403);
        }

        // Check if email is verified
        if (!$user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Please verify your email address before logging in.',
                'email_verified' => false,
            ], 403);
        }

        // Reset failed login attempts on successful login
        $user->update([
            'failed_login_attempts' => 0,
            'last_failed_login_at' => null,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        // Load dinas relation for verifikator
        $user->load('dinas:id,name,code');

        // Log successful login
        app(\App\Services\ActivityLogService::class)->logLogin($user, $request);

        // Determine redirect URL based on role
        $redirectUrl = match($user->role) {
            'SUPERADMIN' => '/superadmin/dashboard',
            'ADMIN' => '/admin/dashboard',
            'VERIFIKATOR' => '/verifikator/dashboard',
            default => '/user/dashboard',
        };

        return response()->json([
            'user' => $user,
            'token' => $token,
            'token_type' => 'Bearer',
            'redirect_url' => $redirectUrl,
        ]);
    }

    public function logout(Request $request)
    {
        // Log logout
        app(\App\Services\ActivityLogService::class)->logLogout($request->user(), $request);
        
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }

    public function user(Request $request)
    {
        $user = $request->user()->load('dinas:id,name,code');
        return response()->json($user);
    }

    /**
     * Send password reset link to user's email
     */
    public function forgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        // Send password reset link
        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return response()->json([
                'message' => 'Password reset link has been sent to your email.'
            ]);
        }

        return response()->json([
            'message' => 'Unable to send reset link. Please try again later.'
        ], 500);
    }

    /**
     * Reset user password
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return response()->json([
                'message' => 'Your password has been reset successfully.'
            ]);
        }

        return response()->json([
            'message' => __($status)
        ], 400);
    }

    /**
     * Verify user email
     */
    public function verifyEmail(Request $request, $id, $hash)
    {
        $user = User::findOrFail($id);

        if (!hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
            return response()->json([
                'message' => 'Invalid verification link.'
            ], 400);
        }

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email already verified.'
            ]);
        }

        if ($user->markEmailAsVerified()) {
            event(new Verified($user));
        }

        return response()->json([
            'message' => 'Email verified successfully! You can now login.'
        ]);
    }

    /**
     * Resend email verification notification
     */
    public function resendVerificationEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user->hasVerifiedEmail()) {
            return response()->json([
                'message' => 'Email already verified.'
            ]);
        }

        $user->sendEmailVerificationNotification();

        return response()->json([
            'message' => 'Verification email has been resent.'
        ]);
    }
}