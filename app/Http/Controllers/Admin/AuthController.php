<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (session('admin_logged_in') && session('admin_id') && !$request->boolean('reauth')) {
            $existing = User::find(session('admin_id'));
            if ($existing && $existing->isAdmin()) {
                if (!Auth::guard('web')->check()) {
                    Auth::guard('web')->login($existing);
                }
                return redirect()->intended(route('admin.dashboard'));
            }
        }

        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $login = trim((string) $request->username);
        $user = User::where(function ($q) use ($login): void {
            $q->where('username', $login)->orWhere('email', $login);
        })->first();

        if ($user && Hash::check($request->password, $user->password)) {
            if (!$user->isAdmin()) {
                return back()->withErrors([
                    'username' => 'Akun Anda tidak memiliki akses Admin/Tim Editorial.',
                ])->withInput();
            }

            Auth::guard('web')->login($user);
            $request->session()->regenerate();
            session([
                'admin_logged_in' => true,
                'admin_id'        => $user->id,
                'admin_name'      => $user->name,
                'admin_role'      => $user->role,
            ]);

            return redirect()->intended(route('admin.dashboard'))
                ->with('success', 'Selamat datang, ' . $user->name . '!');
        }

        return back()->withErrors(['username' => 'Username atau password salah.'])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        $request->session()->forget(['admin_logged_in', 'admin_id', 'admin_name', 'admin_role']);
        return redirect()->route('admin.login')->with('success', 'Berhasil logout.');
    }
}
