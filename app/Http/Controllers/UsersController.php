<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class UsersController extends Controller
{
    function showLoginForm()
    {
        return view("admin.users.login");
    }

    // Handle login
    public function login(Request $request)
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember_me');


        if (Auth::attempt($credentials, $remember)) {
            // Authentication passed, redirect to intended page or dashboard
            $user = User::where("id", Auth::id())->first();

            if ($request->input('is_seller_page') && !$user->isSeller() || !$request->input('is_seller_page') && $user->isSeller()) {
                return redirect()->back()->withErrors(['user_role' => 'You are not allowed to login on this page.'])->with([
                    'is_seller' => $user->isSeller()
                ]);
            }

            $token = $user->createToken('dev')->plainTextToken;

//            Cookie::queue(Cookie::make('sToken', $token, 60, null, null, true, true));

            if ($remember) {
                Cookie::queue('sToken', $token, 2592000, '/', null, true, true); // 2592000 minutes = 5 years
            }
            $request->session()->put("sToken", $token);

            if ($user->isSeller()) {
                return redirect()->intended('/admin/dashboards/seller-order-overview');
            }

            if ($user->isSuperAdmin()) {
                return redirect()->intended('/admin/dashboards/main');
            }

            return redirect()->intended('/admin/dashboards/main');
        }

        // Authentication failed, redirect back with errors
        return redirect()->back()->withErrors(['email' => 'Invalid credentials.']);
    }

    // Handle logout
    public function logout(Request $request)
    {
        $user = auth()->user();

        // Revoke the current user's token if it exists
        if ($request->user() && $request->user()->currentAccessToken()) {
            $request->user()->currentAccessToken()->delete();
        }

        // Logout the user
        Auth::logout();

        // Invalidate the session
        $request->session()->invalidate();

        // Regenerate the CSRF token
        $request->session()->regenerateToken();

        // Remove the sToken cookie
        Cookie::queue(Cookie::forget('sToken'));

        if ($user?->isSeller()) {

            return redirect()->intended('/seller');
        }

        return redirect('/login');
    }
}
