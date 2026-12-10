<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CareHelpers;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class PaymentController extends Controller
{
    use CareHelpers;

    const DAY_RATE = 10;
    const APPOINTMENT_RATE = 50;
    const MED_RATE = 5;

    private function findPatient($patientId): ?Patient
    {
        if (! $patientId) {
            return null;
        }

        return $this->approvedPatients()
            ->where('patient_id', $patientId)
            ->first();
    }

    private function billFor(Patient $patient): array
    {
        $today = Carbon::parse($this->today());

        // Days stayed: admission date through today, counting both days
        $days = 0;
        if ($patient->admission_date) {
            $admitted = Carbon::parse($patient->admission_date->toDateString());

            if ($admitted->lte($today)) {
                $days = (int) $admitted->diffInDays($today) + 1;
            }
        }

        // Appointments up to today
        $appointments = Appointment::where('patient_id', $patient->patient_id)
            ->whereDate('appointment_date', '<=', $today->toDateString())
            ->get();

        $appointmentCount = $appointments->count();

        // Meds: each different med name counts once per month
        $medMonths = $appointments
            ->groupBy(function ($appointment) {
                return Carbon::parse($appointment->appointment_date)->format('Y-m');
            })
            ->sum(function ($monthAppointments) {
                return $monthAppointments
                    ->flatMap(function ($appointment) {
                        return [
                            $appointment->morning_med,
                            $appointment->afternoon_med,
                            $appointment->night_med,
                        ];
                    })
                    ->filter(function ($med) {
                        return filled($med);
                    })
                    ->map(function ($med) {
                        return strtolower(trim($med));
                    })
                    ->unique()
                    ->count();
            });

        $dayAmount = $days * self::DAY_RATE;
        $appointmentAmount = $appointmentCount * self::APPOINTMENT_RATE;
        $medAmount = $medMonths * self::MED_RATE;
        $paid = (float) Payment::where('patient_id', $patient->patient_id)->sum('amount');

        return [
            'days' => $days,
            'dayAmount' => $dayAmount,
            'appointmentCount' => $appointmentCount,
            'appointmentAmount' => $appointmentAmount,
            'medMonths' => $medMonths,
            'medAmount' => $medAmount,
            'paid' => $paid,
            'totalDue' => round($dayAmount + $appointmentAmount + $medAmount - $paid, 2),
        ];
    }

    public function show(Request $request)
    {
        $patientId = $request->query('patient_id');
        $patient = $this->findPatient($patientId);

        return view('payment', [
            'searched' => filled($patientId),
            'patient' => $patient,
            'patientName' => $patient ? $this->nameOf($patient) : null,
            'bill' => $patient ? $this->billFor($patient) : null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|integer|exists:patients,patient_id',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $patient = $this->findPatient($data['patient_id']);

        if (! $patient) {
            abort(404, 'Patient not found.');
        }

        $bill = $this->billFor($patient);

        if ((float) $data['amount'] > $bill['totalDue']) {
            return redirect('/payment?patient_id=' . $patient->patient_id)
                ->withErrors([
                    'amount' => 'Payment can\'t be more than the total due ($' . number_format($bill['totalDue'], 2) . ').',
                ]);
        }

        Payment::create([
            'patient_id' => $patient->patient_id,
            'amount' => $data['amount'],
        ]);

        return redirect('/payment?patient_id=' . $patient->patient_id)
            ->with('status', 'Payment saved.');
    }
}