<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CareHelpers;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    use CareHelpers;

    public function index(Request $request)
    {
        $date = $this->dateFrom($request);
        $roster = $this->rosterFor($date);

        $patients = $this->approvedPatients()
            ->whereDate('admission_date', '<=', $date)
            ->orderBy('patient_id')
            ->get();

        $rows = [];

        foreach ($patients as $patient) {
            $appointment = $this->appointmentFor($patient, $date);
            $checked = $this->checkedFor($this->activityFor($patient, $date));
            $caregiver = $this->caregiverFor($roster, $patient);
            $doctor = $appointment ? $appointment->doctor : ($roster ? $roster->doctor : null);

            $missedAppointment = $appointment && ! $appointment->is_completed;

            $missed = [];
            foreach ($this->activityFields as $field) {
                $missed[$field] = ! $checked[$field];
            }

            if (! $missedAppointment && ! in_array(true, $missed, true)) {
                continue;
            }

            $rows[] = [
                'patient' => $this->nameOf($patient),
                'doctor' => $doctor ? 'Dr. ' . $this->nameOf($doctor) : 'None scheduled',
                'missedAppointment' => $missedAppointment,
                'caregiver' => $caregiver ? $this->nameOf($caregiver) : 'None scheduled',
                'missed' => $missed,
            ];
        }

        return view('admin-report', ['date' => $date, 'rows' => $rows]);
    }
}