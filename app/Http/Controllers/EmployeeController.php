<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'id' => 'nullable|integer',
            'salary' => 'nullable|numeric',
        ]);

        $query = Employee::with('user.role');

        if ($request->filled('id')) {
            $query->where('emp_id', $request->input('id'));
        }

        if ($request->filled('name')) {
            foreach (preg_split('/\s+/', trim($request->input('name'))) as $word) {
                $query->whereHas('user', function ($userQuery) use ($word) {
                    $userQuery->where(function ($nameQuery) use ($word) {
                        $nameQuery->where('first_name', 'like', '%' . $word . '%')
                            ->orWhere('last_name', 'like', '%' . $word . '%');
                    });
                });
            }
        }

        if ($request->filled('role')) {
            $query->whereHas('user.role', function ($roleQuery) use ($request) {
                $roleQuery->where('name', 'like', '%' . $request->input('role') . '%');
            });
        }

        if ($request->filled('salary')) {
            $query->where('salary', '>=', $request->input('salary'));
        }

        return view('employee', [
            'employees' => $query->orderBy('emp_id')->get(),
        ]);
    }

    public function updateSalary(Request $request)
    {
        $data = $request->validate([
            'employee_id' => 'required|integer|exists:employees,emp_id',
            'new_salary' => 'required|numeric|min:0|max:99999999.99',
        ]);

        $employee = Employee::with('user')->findOrFail($data['employee_id']);
        $employee->update(['salary' => $data['new_salary']]);

        $name = $employee->user ? $employee->user->first_name . ' ' . $employee->user->last_name : 'employee';

        return redirect('/employees')->with('status', 'Updated the salary for ' . $name . '.');
    }
}