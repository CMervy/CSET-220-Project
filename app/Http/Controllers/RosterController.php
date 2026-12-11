<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CareHelpers;
use App\Models\Roster;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class RosterController extends Controller
{
    use CareHelpers;

    public function index(Request $request)
    {
        $request->validate(['date' => 'nullable|date']);

        $query = Roster::with([
            'doctor.user', 'supervisor.user',
            'caregiver1.user', 'caregiver2.user', 'caregiver3.user', 'caregiver4.user',
        ]);

        if ($request->filled('date')) {
            $query->whereDate('date', $request->input('date'));
        }

        $rosters = $query->orderBy('date')->get()->map(function ($roster) {
            $caregivers = [];

            foreach ([1, 2, 3, 4] as $slot) {
                $caregivers[] = $this->nameOf($roster->{'caregiver' . $slot}) . ' (Group ' . $slot . ')';
            }

            return [
                'date' => Carbon::parse($roster->date)->toDateString(),
                'supervisor' => $this->nameOf($roster->supervisor),
                'doctor' => 'Dr. ' . $this->nameOf($roster->doctor),
                'caregivers' => $caregivers,
            ];
        });

        return view('roster', ['rosters' => $rosters]);
    }

    public function create()
    {
        return view('new-roster', [
            'supervisors' => $this->optionsFor('Supervisor'),
            'doctors' => $this->optionsFor('Doctor'),
            'caregivers' => $this->optionsFor('Caregiver'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date' => 'required|date',
            'supervisor_id' => 'required|integer|exists:employees,emp_id',
            'doctor_id' => 'required|integer|exists:employees,emp_id',
            'caregiver1_id' => 'required|integer|exists:employees,emp_id',
            'caregiver2_id' => 'required|integer|exists:employees,emp_id',
            'caregiver3_id' => 'required|integer|exists:employees,emp_id',
            'caregiver4_id' => 'required|integer|exists:employees,emp_id',
        ]);

        if (Roster::query()->whereDate('date', $data['date'])->exists()) {
            return back()
                ->withErrors(['date' => 'A roster already exists for that date.'])
                ->withInput();
        }

        $caregiverIds = [
            $data['caregiver1_id'], $data['caregiver2_id'],
            $data['caregiver3_id'], $data['caregiver4_id'],
        ];

        if (count(array_unique($caregiverIds)) < 4) {
            return back()
                ->withErrors(['caregiver1_id' => 'Each caregiver can only be picked once.'])
                ->withInput();
        }

        $roleChecks = [
            'supervisor_id' => 'Supervisor',
            'doctor_id' => 'Doctor',
            'caregiver1_id' => 'Caregiver',
            'caregiver2_id' => 'Caregiver',
            'caregiver3_id' => 'Caregiver',
            'caregiver4_id' => 'Caregiver',
        ];

        foreach ($roleChecks as $field => $role) {
            if (!$this->employeesWithRole($role)->contains('emp_id', (int) $data[$field])) {
                return back()
                    ->withErrors([$field => 'That person is not a ' . strtolower($role) . '.'])
                    ->withInput();
            }
        }

        Roster::create($data);

        return redirect('/roster?date=' . $data['date'])->with('status', 'Roster saved.');
    }

    private function optionsFor(string $role)
    {
        return $this->employeesWithRole($role)->mapWithKeys(function ($employee) {
            return [$employee->emp_id => $this->nameOf($employee)];
        });
    }
}