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

        $user = Auth::user();

        // Direct users to their specific portal based on their database role
        return match($user->role) {
            'admin'        => redirect()->route('admin.index'),
            'registrar'    => redirect()->route('registrar.index'),
            'student'      => redirect()->route('student.index'),
            'teacher'      => redirect()->route('teacher.index'),
            'school-admin' => redirect()->route('school-admin.index'),
            'cashier'      => redirect()->route(route: 'cashier.index'),
            default        => redirect()->route('welcome'),
        };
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


