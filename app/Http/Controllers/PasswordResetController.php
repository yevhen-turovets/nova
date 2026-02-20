<?php

namespace App\Http\Controllers;

use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\EmailService;
use App\Models\SmtpAccount;
use Illuminate\Support\Facades\View;


use App\Models\User;

class PasswordResetController extends Controller
{
    public function showForgotPasswordForm()
    {
        return view("admin/users/reset-password");
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
        ], [
            'email.exists' => 'No user found with this email',
        ]);

        $existingReset = DB::table('password_resets')
            ->where('email', $request->email)
            ->first();

        if ($existingReset && now()->diffInMinutes($existingReset->created_at) < 15) {
            return back()->with('status', 'You have already requested a password reset. Please check your email');
        }

        $token = Str::random(60);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => now()]
        );

        $resetLink = url('/reset-password?token=' . $token . '&email=' . urlencode($request->email));

        $htmlContent = View::make('emails.password-reset', compact('resetLink'))->render();

        try {
            $smtpAccount = SmtpAccount::first();
            if (!$smtpAccount) {
                return response()->json(['success' => false, 'message' => 'SMTP account not configured.'], 500);
            }

            $emailService = new EmailService($smtpAccount);
            $emailService->dispatchEmail($request->email, 'Password recovery', $htmlContent, null);

            return back()->with('status', 'A password recovery email has been sent to your email');
        } catch (\Throwable $e) {

            return back()->with('status', 'Failed to send email. Please try again later');
        }
    }

    public function showResetForm(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        $passwordReset = DB::table('password_resets')
            ->where('email', $email)
            ->where('token', $token)
            ->first();

        if (!$passwordReset) {
            return view('auth/passwords/token-expired');
        }

        return view('auth/passwords/reset', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $passwordReset = DB::table('password_resets')
            ->where('email', $request->email)
            ->where('token', $request->token)
            ->first();

        if (!$passwordReset) {
            return back()->withErrors(['token' => 'Invalid or expired token.']);
        }

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        DB::table('password_resets')->where('email', $request->email)->delete();

        $currentSeller = Seller::where('user_id', $user->id)->first();

        if ($currentSeller) {
            return redirect('/seller');
        }

        return redirect('/login');
    }
}
