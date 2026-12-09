<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CareHelpers;
use App\Http\Middleware\RoleAccess;
use App\Models\Employee;
use App\Models\Patient;
use App\Models\Roster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CaregiverHomeController extends Controller
{
    use CareHelpers;

    private function currentCaregiver(Request $request): ?Employee
    {
        $user = Auth::user();

        if ($user && $user->employee) {
            return Employee::with('user')->find($user->employee->emp_id);
        }

        if (! RoleAccess::ENFORCE && $request->filled('emp_id')) {
            return Employee::with('user')->find($request->input('emp_id'));
        }

        return null;
    }

    private function patientsFor(Employee $caregiver, ?Roster $roster, string $date)
    {
        $groups = [];

        if ($roster) {
            foreach ([1, 2, 3, 4] as $slot) {
                if ((int) $roster->{'caregiver' . $slot . '_id'} === (int) $caregiver->emp_id) {
                    $groups[] = $slot;
                }
            }
        }

        if (empty($groups)) {
            return collect();
        }

        return $this->approvedPatients()
            ->whereIn('group', $groups)
            ->whereDate('admission_date', '<=', $date)
            ->orderBy('patient_id')
            ->get();
    }

    public function show(Request $request)
    {
        $caregiver = $this->currentCaregiver($request);

        if (! $caregiver) {
            return view('caregivers-home', ['caregiver' => null]);
        }

        $date = $this->dateFrom($request);
        $roster = $this->rosterFor($date);

        $rows = $this->patientsFor($caregiver, $roster, $date)->map(function ($patient) use ($date) {
            return [
                'id' => $patient->patient_id,
                'name' => $this->nameOf($patient),
                'group' => $patient->group,
                'checked' => $this->checkedFor($this->activityFor($patient, $date)),
            ];
        });

        return view('caregivers-home', [
            'caregiver' => $caregiver,
            'caregiverName' => $this->nameOf($caregiver),
            'date' => $date,
            'rows' => $rows,
            'fields' => $this->activityFields,
            'onRoster' => $roster && $rows->isNotEmpty(),
        ]);
    }

    public function update(Request $request)
    {
        $caregiver = $this->currentCaregiver($request);

        if (! $caregiver) {
            return back()->withErrors(['emp_id' => 'There is no employee record for this account.']);
        }

        $date = $this->dateFrom($request);
        $roster = $this->rosterFor($date);

        foreach ($this->patientsFor($caregiver, $roster, $date) as $patient) {
            $values = [];
            foreach ($this->activityFields as $field) {
                $values[$field] = $request->boolean($field . '.' . $patient->patient_id);
            }

            $this->saveActivity($patient, $caregiver->emp_id, $date, $values);
        }

        return back()->with('status', 'Saved.');
    }
}