<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CareHelpers;
use App\Models\Appointment;
use App\Models\Roster;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AppointmentController extends Controller
{
    use CareHelpers;

    public function index()
    {
        $patients = $this->approvedPatients()->get()->mapWithKeys(function ($patient) {
            return [$patient->patient_id => $this->nameOf($patient)];
        });

        $doctors = Roster::with('doctor.user')->get()->mapWithKeys(function ($roster) {
            return [Carbon::parse($roster->date)->toDateString() => [
                'id' => $roster->doctor_id,
                'name' => 'Dr. ' . $this->nameOf($roster->doctor),
            ]];
        });

        return view('doctor-appointment', [
            'patients' => $patients,
            'doctors' => $doctors,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|integer|exists:patients,patient_id',
            'date' => 'required|date|after_or_equal:' . $this->today(),
            'doctor_id' => 'required|integer|exists:employees,emp_id',
        ]);

        $roster = Roster::query()->whereDate('date', $data['date'])->first();

        if (!$roster || (int) $roster->doctor_id !== (int) $data['doctor_id']) {
            return back()
                ->withErrors(['doctor_id' => 'That doctor is not working on the chosen date.'])
                ->withInput();
        }

        $alreadyBooked = Appointment::where('patient_id', $data['patient_id'])
            ->whereDate('appointment_date', $data['date'])
            ->exists();

        if ($alreadyBooked) {
            return back()
                ->withErrors(['date' => 'This patient already has an appointment on that date.'])
                ->withInput();
        }

        Appointment::create([
            'patient_id' => $data['patient_id'],
            'doctor_id' => $data['doctor_id'],
            'appointment_date' => $data['date'],
            'is_completed' => false,
        ]);

        return redirect('/appointments')->with('status', 'Appointment saved.');
    }
}