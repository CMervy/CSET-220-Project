<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CareHelpers;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DoctorHomeController extends Controller
{
    use CareHelpers;

    public function index(Request $request)
    {
        $request->validate([
            'till_date' => 'nullable|date',
        ]);

        $user = Auth::user();
        $doctor = $user ? $user->employee : null;
        $today = $this->today();

        if (! $doctor) {
            return view('doctor-home', [
                'doctor' => null,
                'doctorName' => null,
                'date' => $today,
                'onRoster' => false,
                'rows' => collect(),
                'upcoming' => collect(),
                'tillDate' => $request->input('till_date'),
            ]);
        }

        $roster = $this->rosterFor($today);
        $onRoster = $roster && (int) $roster->doctor_id === (int) $doctor->emp_id;

        $patients = $onRoster
            ? $this->approvedPatients()->orderBy('patient_id')->get()
            : collect();

        $rows = $patients->map(function ($patient) use ($today) {
            $appointment = Appointment::where('patient_id', $patient->patient_id)
                ->whereDate('appointment_date', '<=', $today)
                ->orderByDesc('appointment_date')
                ->orderByDesc('appointment_id')
                ->first();

            $activity = $this->activityFor($patient, $today);

            return [
                'id' => $patient->patient_id,
                'name' => $this->nameOf($patient),
                'date' => $appointment?->appointment_date?->format('Y-m-d'),
                'comment' => $appointment?->comment,
                'morning_med' => $appointment?->morning_med,
                'afternoon_med' => $appointment?->afternoon_med,
                'night_med' => $appointment?->night_med,
                'morning_given' => $activity ? (bool) $activity->morning_med : false,
                'afternoon_given' => $activity ? (bool) $activity->afternoon_med : false,
                'night_given' => $activity ? (bool) $activity->night_med : false,
            ];
        });

        $upcomingQuery = Appointment::with('patient.user')
            ->where('doctor_id', $doctor->emp_id)
            ->whereDate('appointment_date', '>=', $today)
            ->orderBy('appointment_date');

        if ($request->filled('till_date')) {
            $upcomingQuery->whereDate('appointment_date', '<=', $request->input('till_date'));
        }

        $upcoming = $upcomingQuery->get()->map(function ($appointment) {
            return [
                'name' => $this->nameOf($appointment->patient),
                'date' => $appointment->appointment_date?->format('Y-m-d'),
            ];
        });

        return view('doctor-home', [
            'doctor' => $doctor,
            'doctorName' => $this->nameOf($doctor),
            'date' => $today,
            'onRoster' => $onRoster,
            'rows' => $rows,
            'upcoming' => $upcoming,
            'tillDate' => $request->input('till_date'),
        ]);
    }
}