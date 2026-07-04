<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Show login page
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    // Handle login attempt
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login_id' => 'required|string', // can be email, NIS, or NIP
            'password' => 'required|string',
        ]);

        $loginId = $credentials['login_id'];
        $password = $credentials['password'];
        $remember = $request->has('remember');

        // Check if login_id is email or identity_number (NIS/NIP)
        $user = User::where('email', $loginId)
                    ->orWhere('identity_number', $loginId)
                    ->first();

        if ($user && Hash::check($password, $user->password)) {
            Auth::login($user, $remember);
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'login_id' => 'Kredensial yang diberikan tidak cocok dengan catatan kami.',
        ])->onlyInput('login_id');
    }

    // Handle logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
