<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CareHelpers;
use App\Http\Middleware\RoleAccess;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientHomeController extends Controller
{
    use CareHelpers;

    private function currentPatient(Request $request): ?Patient
    {
        $user = Auth::user();

        if ($user && $user->patient) {
            return Patient::with('user')->find($user->patient->patient_id);
        }

        if (! RoleAccess::ENFORCE && $request->filled('patient_id')) {
            return Patient::with('user')->find($request->input('patient_id'));
        }

        return null;
    }

    public function show(Request $request)
    {
        $patient = $this->currentPatient($request);

        if (! $patient) {
            return view('patients-home', ['patient' => null]);
        }

        $date = $this->dateFrom($request);
        $roster = $this->rosterFor($date);
        $appointment = $this->appointmentFor($patient, $date);
        $caregiver = $this->caregiverFor($roster, $patient);

        $doctor = $appointment ? $appointment->doctor : ($roster ? $roster->doctor : null);

        return view('patients-home', [
            'patient' => $patient,
            'patientName' => $this->nameOf($patient),
            'date' => $date,
            'doctorName' => $doctor ? 'Dr. ' . $this->nameOf($doctor) : 'No doctor scheduled',
            'caregiverName' => $caregiver ? $this->nameOf($caregiver) : 'No caregiver scheduled',
            'appointment' => $appointment,
            'checked' => $this->checkedFor($this->activityFor($patient, $date)),
        ]);
    }

    public function update(Request $request)
    {
        $patient = $this->currentPatient($request);

        if (! $patient) {
            return back()->withErrors(['patient_id' => 'There is no patient record for this account.']);
        }

        $date = $this->dateFrom($request);
        $roster = $this->rosterFor($date);
        $caregiver = $this->caregiverFor($roster, $patient);

        $existing = $this->activityFor($patient, $date);

        if (! $caregiver && ! $existing) {
            return back()->withErrors([
                'date' => 'No caregiver is scheduled for your group on that date yet, so this can\'t be saved.',
            ]);
        }

        $values = [];
        foreach ($this->activityFields as $field) {
            $values[$field] = $request->boolean($field);
        }

        $this->saveActivity($patient, $caregiver ? $caregiver->emp_id : null, $date, $values);

        $appointment = $this->appointmentFor($patient, $date);
        if ($appointment) {
            $appointment->update(['is_completed' => $request->boolean('doctor_appointment')]);
        }

        return back()->with('status', 'Saved.');
    }
}