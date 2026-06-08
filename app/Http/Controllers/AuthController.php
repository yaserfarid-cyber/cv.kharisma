<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            $role = Auth::user()->role;

            if ($role === 'admin' || $role === 'owner' || $role === 'karyawan') {
                return redirect()->route('dashboard');
            }

            if ($role === 'customer') {
                return redirect()->route('customer.dashboard');
            }
        }

        return view('auth.login');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'no_hp' => 'nullable|string|max:30',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required' => 'Nama wajib diisi',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah digunakan',
            'password.required' => 'Password wajib diisi',
            'password.min' => 'Password minimal 6 karakter',
            'password.confirmed' => 'Konfirmasi password tidak sama',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'foto' => null,
            'password' => Hash::make($request->password),
            'role' => 'customer',
            'status' => 'aktif',
            'last_login_at' => now(),
        ]);

        Auth::login($user);

        return redirect()->route('customer.dashboard')
            ->with('success', 'Akun berhasil dibuat');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()
                ->with('error', 'Email tidak ditemukan')
                ->withInput();
        }

        if ($user->status !== 'aktif') {
            return back()
                ->with('error', 'Akun tidak aktif')
                ->withInput();
        }

        if (!Hash::check($request->password, $user->password)) {
            return back()
                ->with('error', 'Password salah')
                ->withInput();
        }

        Auth::login($user);

        $user->update([
            'last_login_at' => now(),
        ]);

        if ($user->role === 'admin') {
            return redirect()->route('dashboard');
        }

        if ($user->role === 'owner') {
            return redirect()->route('dashboard');
        }

        if ($user->role === 'karyawan') {
            return redirect()->route('dashboard');
        }

        if ($user->role === 'customer') {
            return redirect()->route('customer.dashboard');
        }

        Auth::logout();

        return redirect()
            ->route('login')
            ->with('error', 'Role akun tidak dikenali');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Berhasil logout');
    }
}