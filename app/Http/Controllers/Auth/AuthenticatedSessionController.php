<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // تسجيل الدخول (Breeze الافتراضي)
        $request->authenticate();
        $request->session()->regenerate();

        $user = $request->user();

        // توجيه حسب الدور
        if ($user->hasRole('admin')) {
            $route = route('admin.dashboard');
        } elseif ($user->hasRole('donor')) {
            $route = route('donor.dashboard');
        } else {
            // المستخدم العادي يروح لصفحة Breeze العادية
            $route = route('dashboard');
        }

        return redirect()->intended($route);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        auth()->guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}