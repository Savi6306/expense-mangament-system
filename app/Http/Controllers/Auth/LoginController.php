<?php
// app/Http/Controllers/Auth/LoginController.php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    // Show login form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle login request
    public function login(Request $request)
    {
        $request->validate([
            'role' => ['required', 'in:employee,manager'],
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // Determine if login is email or employee_id
        $field = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'employee_id';
        
        $credentials = [
            $field => $request->login,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Additional role verification
            if ($user->role !== $request->role) {
                Auth::logout();
                throw ValidationException::withMessages([
                    'role' => 'You selected ' . $request->role . ' role, but your account is ' . $user->role . '. Please select correct role.',
                ]);
            }
            
            // Redirect based on verified role
            if ($user->role === 'manager') {
                return redirect()->route('manager.dashboard');
            } else {
                return redirect()->route('employee.dashboard');
            }
        }

        throw ValidationException::withMessages([
            'login' => __('auth.failed'),
        ]);
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}