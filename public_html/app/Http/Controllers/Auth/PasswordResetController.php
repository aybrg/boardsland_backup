<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Models\User;

class PasswordResetController extends Controller
{
    // 1. Send password reset link
    public function sendResetLink(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'No account found with that email address.',
        ]);

        try {
            // Generate a random token
            $token = Str::random(64);

            // Save hashed token to DB
            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $request->email],
                [
                    'token'      => Hash::make($token),
                    'created_at' => now(),
                ]
            );

            // Build the frontend reset URL
            $resetUrl = config('app.frontend_url', env('FRONTEND_URL', 'http://localhost:8080'))
                . '/password-reset/' . $token
                . '?email=' . urlencode($request->email);

            // Log the reset URL so it's accessible when using the log mail driver
            Log::info('Password reset link for ' . $request->email . ': ' . $resetUrl);

            // Send email (works with any driver: smtp, log, etc.)
            Mail::send([], [], function ($message) use ($request, $resetUrl) {
                $message->to($request->email)
                    ->subject('Reset your BoardsLand password')
                    ->html("
                        <div style='font-family:sans-serif;max-width:520px;margin:auto'>
                            <h2 style='color:#111'>Reset your password</h2>
                            <p>Click the button below to set a new password for your BoardsLand account.</p>
                            <a href='{$resetUrl}'
                               style='display:inline-block;padding:12px 24px;background:#111;color:#fff;border-radius:6px;text-decoration:none;font-weight:bold;margin:16px 0'>
                                Reset Password
                            </a>
                            <p style='color:#666;font-size:13px'>
                                If you did not request this, you can safely ignore this email.<br>
                                This link expires in 60 minutes.
                            </p>
                        </div>
                    ");
            });

            return response()->json([
                'message' => 'Password reset link sent! Check your email inbox.',
            ], 200);

        } catch (\Exception $e) {
            Log::error('Password reset email error: ' . $e->getMessage());
            return response()->json([
                'error' => 'Failed to send the reset email. Please try again later.',
            ], 500);
        }
    }

    // 2. Update password with token
    public function updatePassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|min:8|confirmed',
        ], [
            'password.confirmed' => 'Passwords do not match.',
            'password.min'       => 'Password must be at least 8 characters.',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['error' => 'No account found with that email address.'], 404);
        }

        // Verify the token
        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return response()->json(['error' => 'Invalid or expired reset link. Please request a new one.'], 400);
        }

        // Check token expiry (60 minutes)
        if (now()->diffInMinutes($record->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return response()->json(['error' => 'This reset link has expired. Please request a new one.'], 400);
        }

        try {
            $user->password = Hash::make($request->password);
            $user->save();

            // Delete used token
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();

            return response()->json(['message' => 'Password updated successfully! You can now log in.'], 200);

        } catch (\Exception $e) {
            Log::error('Password update error: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to update password. Please try again.'], 500);
        }
    }
}