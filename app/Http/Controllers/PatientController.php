<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'patient_id' => 'nullable|integer',
            'age' => 'nullable|integer|min:0|max:130',
            'admission_date' => 'nullable|date',
        ]);

        $query = Patient::with('user');

        if ($request->filled('patient_id')) {
            $query->where('patient_id', $request->input('patient_id'));
        }

        if ($request->filled('first_name')) {
            $query->whereHas('user', function ($userQuery) use ($request) {
                $userQuery->where('first_name', 'like', '%' . $request->input('first_name') . '%');
            });
        }

        if ($request->filled('last_name')) {
            $query->whereHas('user', function ($userQuery) use ($request) {
                $userQuery->where('last_name', 'like', '%' . $request->input('last_name') . '%');
            });
        }

        if ($request->filled('age')) {
            $age = (int) $request->input('age');
            $today = Carbon::now('America/New_York')->startOfDay();

            // Someone is this age from their birthday this year until the day before their next birthday.
            $bornOnOrBefore = $today->copy()->subYears($age);
            $bornOnOrAfter = $today->copy()->subYears($age + 1)->addDay();

            $query->whereHas('user', function ($userQuery) use ($bornOnOrAfter, $bornOnOrBefore) {
                $userQuery->whereDate('date_of_birth', '>=', $bornOnOrAfter->toDateString())
                    ->whereDate('date_of_birth', '<=', $bornOnOrBefore->toDateString());
            });
        }

        if ($request->filled('emergency_contact_phone')) {
            $query->where('emergency_contact_phone', 'like', '%' . $request->input('emergency_contact_phone') . '%');
        }

        if ($request->filled('emergency_contact_name')) {
            $query->where('emergency_contact_name', 'like', '%' . $request->input('emergency_contact_name') . '%');
        }

        if ($request->filled('admission_date')) {
            $query->whereDate('admission_date', $request->input('admission_date'));
        }

        return view('patients', [
            'patients' => $query->orderBy('patient_id')->get(),
        ]);
    }
}