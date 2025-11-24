<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors([
                'username' => 'Invalid username or password',
                'password' => 'Invalid username or password',
            ])->withInput($request->only('username'));
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $userRole = $user->roleRelation->role;
        // Role-based redirect
        return match($userRole) {
            'Super Admin','Admin', 'Technician' => redirect()->route('dashboard'),
            'Staff' => redirect()->route('reports'),
            default => redirect()->route('dashboard'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
