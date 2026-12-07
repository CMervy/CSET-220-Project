<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        $roles = Role::all();
        return view('register', ['roles' => $roles]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'role_id' => 'required|exists:roles,role_id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:8',
            'date_of_birth' => 'required|date',
        ]);

        User::create($request->only(
            'role_id', 'first_name', 'last_name', 'email',
            'phone', 'password', 'date_of_birth'
        ));

        return redirect('/login')->with('status', 'Account created. Waiting for approval.');
    }
        public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Email or password is incorrect.'])->onlyInput('email');
        }

        if (!Auth::user()->is_approved) {
            Auth::logout();
            return back()->withErrors(['email' => 'Your account has not been approved yet.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        $role = Auth::user()->role->name;

        return match ($role) {
            'Patient' => redirect('/patient-home'),
            'Doctor' => redirect('/doctor-home'),
            'Caregiver' => redirect('/caregiver-home'),
            'Family' => redirect('/family-home'),
            default => redirect('/'),
        };
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}