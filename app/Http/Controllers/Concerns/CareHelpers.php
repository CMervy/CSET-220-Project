<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Appointment;
use App\Models\DailyActivity;
use App\Models\Employee;
use App\Models\Patient;
use App\Models\Roster;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

trait CareHelpers
{
    protected array $activityFields = [
        'morning_med', 'afternoon_med', 'night_med',
        'breakfast', 'lunch', 'dinner',
    ];

    protected function today(): string
    {
        return Carbon::now('America/New_York')->toDateString();
    }

    protected function dateFrom(Request $request): string
    {
        $request->validate(['date' => 'nullable|date']);

        return $request->filled('date')
            ? Carbon::parse($request->input('date'))->toDateString()
            : $this->today();
    }

    protected function nameOf($person): string
    {
        if ($person && $person->user) {
            return $person->user->first_name . ' ' . $person->user->last_name;
        }

        return 'Not assigned';
    }

    protected function employeesWithRole(string $role)
    {
        return Employee::with('user')
            ->whereHas('user.role', function ($query) use ($role) {
                $query->whereRaw('lower(name) = ?', [strtolower($role)]);
            })
            ->get();
    }

    protected function approvedPatients()
    {
        return Patient::with('user')->whereHas('user', function ($query) {
            $query->where('is_approved', true);
        });
    }

    protected function rosterFor(string $date): ?Roster
    {
        return Roster::with([
            'doctor.user', 'supervisor.user',
            'caregiver1.user', 'caregiver2.user', 'caregiver3.user', 'caregiver4.user',
        ])->whereDate('date', $date)->first();
    }

    protected function caregiverFor(?Roster $roster, Patient $patient): ?Employee
    {
        $group = (int) $patient->group;

        if (! $roster || $group < 1 || $group > 4) {
            return null;
        }

        return $roster->{'caregiver' . $group};
    }

    protected function appointmentFor(Patient $patient, string $date): ?Appointment
    {
        return Appointment::with('doctor.user')
            ->where('patient_id', $patient->patient_id)
            ->whereDate('appointment_date', $date)
            ->first();
    }

    protected function activityFor(Patient $patient, string $date): ?DailyActivity
    {
        return DailyActivity::where('patient_id', $patient->patient_id)
            ->whereDate('activity_date', $date)
            ->first();
    }

    protected function checkedFor(?DailyActivity $activity): array
    {
        $checked = [];

        foreach ($this->activityFields as $field) {
            $checked[$field] = $activity ? (bool) $activity->$field : false;
        }

        return $checked;
    }

    protected function saveActivity(Patient $patient, ?int $caregiverId, string $date, array $values): void
    {
        $activity = $this->activityFor($patient, $date);

        if ($activity) {
            if ($caregiverId) {
                $values['caregiver_id'] = $caregiverId;
            }
            $activity->update($values);
            return;
        }

        DailyActivity::create($values + [
            'patient_id' => $patient->patient_id,
            'caregiver_id' => $caregiverId,
            'activity_date' => $date,
        ]);
    }
}