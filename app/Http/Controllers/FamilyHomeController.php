<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CareHelpers;
use App\Models\Patient;
use Illuminate\Http\Request;

class FamilyHomeController extends Controller
{
    use CareHelpers;

    public function show(Request $request)
    {
        $date = $this->dateFrom($request);

        if (!$request->filled('family_code') || !$request->filled('patient_id')) {
            return view('family-home', ['date' => $date, 'result' => null]);
        }

        $patient = Patient::with('user')->find($request->input('patient_id'));

        if (!$patient || $patient->family_code !== $request->input('family_code')) {
            return view('family-home', [
                'date' => $date,
                'result' => null,
                'mismatch' => 'The family code and patient ID do not match.',
            ]);
        }

        $roster = $this->rosterFor($date);
        $appointment = $this->appointmentFor($patient, $date);
        $caregiver = $this->caregiverFor($roster, $patient);
        $doctor = $appointment ? $appointment->doctor : ($roster ? $roster->doctor : null);

        return view('family-home', [
            'date' => $date,
            'result' => [
                'patientName' => $this->nameOf($patient),
                'doctorName' => $doctor ? 'Dr. ' . $this->nameOf($doctor) : 'No doctor scheduled',
                'caregiverName' => $caregiver ? $this->nameOf($caregiver) : 'No caregiver scheduled',
                'appointment' => $appointment,
                'checked' => $this->checkedFor($this->activityFor($patient, $date)),
            ],
        ]);
    }
}