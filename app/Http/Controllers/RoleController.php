<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        return view('roles', ['roles' => $roles]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'access_level' => 'required|integer|min:1|max:6',
        ]);

        Role::create($request->only('name', 'access_level'));

        return redirect('/roles');
    }
}