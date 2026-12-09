<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class RegistrationApprovalController extends Controller
{
    public function index()
    {
        $users = User::with('role')->where('is_approved', false)->get();
        return view('registration-approval', ['users' => $users]);
    }

    public function update(Request $request)
    {
        $approvals = $request->input('approvals', []);

        foreach ($approvals as $userId => $decision) {
            $user = User::find($userId);

            if (!$user) {
                continue;
            }

            if ($decision === 'yes') {
                $user->update(['is_approved' => true]);
            } elseif ($decision === 'no') {
                if ($user->patient) {
                    $user->patient->delete();
                }

                if ($user->employee) {
                    $user->employee->delete();
                }

                $user->delete();
            }
        }

        return redirect('/registration-approval');
    }
}