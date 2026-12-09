<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CareHelpers;
use App\Models\Appointment;
use App\Models\Employee;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientOfDoctorController extends Controller
{
    use CareHelpers;

    private function currentDoctor(): ?Employee
    {
        $user = Auth::user();

        return $user ? $user->employee : null;
    }

    private function doctorIsOnRosterToday(?Employee $doctor): bool
    {
        if (! $doctor) {
            return false;
        }

        $roster = $this->rosterFor($this->today());

        return $roster && (int) $roster->doctor_id === (int) $doctor->emp_id;
    }

    private function approvedPatient($patientId): ?Patient
    {
        if (! $patientId) {
            return null;
        }

        return $this->approvedPatients()
            ->where('patient_id', $patientId)
            ->first();
    }

    public function show(Request $request)
    {
        $doctor = $this->currentDoctor();
        $onRoster = $this->doctorIsOnRosterToday($doctor);
        $patient = $onRoster
            ? $this->approvedPatient($request->query('patient_id'))
            : null;

        $prescriptions = collect();

        if ($patient) {
            $prescriptions = Appointment::where('patient_id', $patient->patient_id)
                ->whereDate('appointment_date', '<=', $this->today())
                ->orderByDesc('appointment_date')
                ->orderByDesc('appointment_id')
                ->get();
        }

        return view('patient-of-doctor', [
            'doctor' => $doctor,
            'onRoster' => $onRoster,
            'patient' => $patient,
            'patientName' => $patient ? $this->nameOf($patient) : null,
            'prescriptions' => $prescriptions,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|integer|exists:patients,patient_id',
            'comment' => 'nullable|string',
            'morning_med' => 'nullable|string|max:255',
            'afternoon_med' => 'nullable|string|max:255',
            'night_med' => 'nullable|string|max:255',
        ]);

        $doctor = $this->currentDoctor();

        if (! $this->doctorIsOnRosterToday($doctor)) {
            abort(403, 'You are not the doctor on today\'s roster.');
        }

        $patient = $this->approvedPatient($data['patient_id']);

        if (! $patient) {
            abort(404, 'Patient not found.');
        }

        $today = $this->today();
        $appointment = $this->appointmentFor($patient, $today);

        $values = [
            'comment' => $data['comment'] ?? null,
            'morning_med' => $data['morning_med'] ?? null,
            'afternoon_med' => $data['afternoon_med'] ?? null,
            'night_med' => $data['night_med'] ?? null,
        ];

        if ($appointment) {
            $appointment->update($values);
        } else {
            Appointment::create($values + [
                'patient_id' => $patient->patient_id,
                'doctor_id' => $doctor->emp_id,
                'appointment_date' => $today,
                'is_completed' => false,
            ]);
        }

        return redirect('/patient-of-doctor?patient_id=' . $patient->patient_id)
            ->with('status', 'Prescription saved.');
    }
}