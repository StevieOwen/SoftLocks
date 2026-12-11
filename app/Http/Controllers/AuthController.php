<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Display the login page.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user->is_active !== 'yes') {
                Auth::logout();

                request()->session()->invalidate();
                request()->session()->regenerateToken();

                return redirect()->route('login');
            }

            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'manager' => redirect()->route('manager.dashboard'),
                default => redirect('/'),
            };
        }

        return view('auth.login');
    }

    /**
     * Authenticate an admin or manager.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
            ],
            'password' => [
                'required',
                'string',
                'max:255',
            ],
        ]);

        // Only active accounts can authenticate.
        $credentials['is_active'] = 'yes';

        if (Auth::attempt($credentials)) {

            // Prevent session fixation.
            $request->session()->regenerate();

            $user = Auth::user();

            // Redirect according to the user's role.
            return match ($user->role) {
                'admin' => redirect()->intended(route('admin.dashboard')),
                'manager' => redirect()->intended(route('manager.dashboard')),

                default => $this->rejectAuthenticatedUser($request),
            };
        }

        return back()
            ->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])
            ->onlyInput('email');
    }

    /**
     * Reject authenticated accounts without an allowed role.
     */
    private function rejectAuthenticatedUser(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withErrors([
                'email' => 'You are not authorized to access this application.',
            ]);
    }

    /**
     * Log the user out.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        // Invalidate the current session.
        $request->session()->invalidate();

        // Generate a new CSRF token.
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
