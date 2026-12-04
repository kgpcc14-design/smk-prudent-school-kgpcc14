<?php

namespace App\Http\Controllers;

use App\Models\LibrarySetting;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LibraryAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()?->is_admin) {
            return redirect()->route('library.admin.dashboard');
        }

        return view('library.admin.login', [
            'settings' => LibrarySetting::allKeyed(),
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Email atau kata sandi admin tidak sesuai.']);
        }

        if (! Auth::user()?->is_admin) {
            Auth::logout();

            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Akun ini tidak memiliki izin akses Admin Prudent Library.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('library.admin.dashboard'))
            ->with('success', 'Selamat datang di Dashboard Admin Prudent Library.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('library.home')
            ->with('success', 'Anda telah keluar dari Dashboard Admin.');
    }
}
