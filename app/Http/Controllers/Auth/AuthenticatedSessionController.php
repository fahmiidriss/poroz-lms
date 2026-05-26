<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();
        $request->session()->regenerate();

        // ✅ Cek role setelah login — admin → admin dashboard, user → user dashboard
        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard')
                             ->with('success', 'Selamat datang, Admin! 👋');
        }

        return redirect()->route('dashboard')
                         ->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '! 👋');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}