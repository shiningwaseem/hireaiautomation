<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (! $this->hasAdmin()) {
            return redirect()->route('admin.setup');
        }

        if (Auth::user()?->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $cred = $request->validate(['email' => 'required|email', 'password' => 'required']);

        if (Auth::attempt($cred + ['is_admin' => true], $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors(['email' => 'These credentials do not match an admin account.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    /** One-time first-run form: only reachable while no admin account exists. */
    public function showSetup()
    {
        abort_if($this->hasAdmin(), 404);

        return view('admin.auth.setup');
    }

    public function setup(Request $request)
    {
        abort_if($this->hasAdmin(), 404);

        $data = $request->validate([
            'name' => 'required|string|max:80',
            'email' => 'required|email|max:190',
            'password' => ['required', 'confirmed', Password::min(10)],
        ]);

        $user = User::updateOrCreate(['email' => $data['email']], [
            'name' => $data['name'], 'password' => Hash::make($data['password']), 'is_admin' => true,
        ]);
        Auth::login($user, true);
        $request->session()->regenerate();

        return redirect()->route('admin.dashboard')->with('status', 'Admin account created. Welcome!');
    }

    private function hasAdmin(): bool
    {
        return User::where('is_admin', true)->exists();
    }
}
