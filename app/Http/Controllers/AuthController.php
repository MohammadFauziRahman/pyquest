<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * Authenticate a user from the popup login form.
     */
    public function login(Request $request): RedirectResponse|JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'regex:/@pyquest\.id$/i'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Email harus menggunakan domain @pyquest.id.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        if (Auth::attempt(['email' => strtolower($credentials['email']), 'password' => $credentials['password']], $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Selamat datang kembali, '.$user->name.'!',
                    'redirect' => route('dashboard'),
                    'user' => ['name' => $user->name, 'email' => $user->email],
                ]);
            }

            return redirect()->route('dashboard')->with('success', 'Selamat datang kembali, '.$user->name.'!');
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Email @pyquest.id atau password salah.',
                'errors' => ['email' => ['Email @pyquest.id atau password salah.']],
            ], 422);
        }

        return back()->withErrors(['login_email' => 'Email @pyquest.id atau password salah.'])->withInput();
    }

    /**
     * Register a new user with @pyquest.id email domain from the popup form.
     */
    public function register(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:255', 'regex:/@pyquest\.id$/i', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Pendaftaran wajib menggunakan email berdomain @pyquest.id.',
            'email.unique' => 'Email @pyquest.id ini sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => strtolower($validated['email']),
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pendaftaran berhasil! Selamat datang di PyQuest, '.$user->name.'!',
                'redirect' => route('dashboard'),
                'user' => ['name' => $user->name, 'email' => $user->email],
            ]);
        }

        return redirect()->route('dashboard')->with('success', 'Pendaftaran berhasil! Selamat datang di PyQuest, '.$user->name.'!');
    }

    /**
     * Log the authenticated user out.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Kamu berhasil keluar dari akun PyQuest.');
    }
}
