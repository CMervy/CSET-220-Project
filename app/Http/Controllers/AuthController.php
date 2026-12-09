<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Patient;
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
        $role = Role::find($request->input('role_id'));
        $roleName = $role ? strtolower($role->name) : '';
        $isPatient = $roleName === 'patient';
        $isStaff = in_array($roleName, ['admin', 'supervisor', 'doctor', 'caregiver']);

        $rules = [
            'role_id' => 'required|exists:roles,role_id',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'password' => 'required|min:8',
            'date_of_birth' => 'required|date',
        ];

        if ($isPatient) {
            $rules['family_code'] = 'required|string|max:255';
            $rules['emergency_contact_name'] = 'required|string|max:255';
            $rules['emergency_contact_phone'] = 'required|string|max:20';
            $rules['emergency_contact_relation'] = 'required|string|max:255';
        }

        $request->validate($rules);

        $user = User::create($request->only(
            'role_id', 'first_name', 'last_name', 'email',
            'phone', 'password', 'date_of_birth'
        ));

        if ($isPatient) {
            Patient::create([
                'user_id' => $user->user_id,
                'family_code' => $request->input('family_code'),
                'emergency_contact_name' => $request->input('emergency_contact_name'),
                'emergency_contact_phone' => $request->input('emergency_contact_phone'),
                'emergency_contact_relation' => $request->input('emergency_contact_relation'),
            ]);
        }

        if ($isStaff) {
            Employee::create([
                'user_id' => $user->user_id,
                'salary' => 0,
            ]);
        }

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