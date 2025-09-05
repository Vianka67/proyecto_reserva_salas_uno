<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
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
    $request->authenticate();
    $request->session()->regenerate();

    $user = $request->user(); // obtiene el usuario logueado

    switch($user->role) {
        case 'admin':
            return redirect('/admin');
        case 'docente':
            return redirect('/docente');
        case 'estudiante':
            return redirect('/estudiante');
        default:
            return redirect('/dashboard');
    }
    }


    /**
     * Redirige al usuario según su rol
     */
    protected function redirectToRole($user)
    {
        switch ($user->role) {
            case 'admin':
                return redirect('/admin');
            case 'docente':
                return redirect('/docente');
            case 'estudiante':
                return redirect('/estudiante');
            default:
                return redirect('/dashboard');
        }
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
