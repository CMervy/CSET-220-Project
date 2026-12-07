<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;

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
}