<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\CareHelpers;
use App\Models\Patient;
use Illuminate\Http\Request;

class AdditionalInfoController extends Controller
{
    use CareHelpers;

    public function index()
    {
        $patients = Patient::with('user')
            ->whereHas('user', function ($query) {
                $query->where('is_approved', true);
            })
            ->get()
            ->mapWithKeys(function ($patient) {
                return [$patient->patient_id => [
                    'name' => $this->nameOf($patient),
                    'group' => $patient->group,
                    'admission_date' => $patient->admission_date ? $patient->admission_date->format('Y-m-d') : '',
                ]];
            });

        return view('additional-patient-info', ['patients' => $patients]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|integer|exists:patients,patient_id',
            'group' => 'required|integer|min:1|max:4',
            'admission_date' => 'required|date',
        ]);

        $patient = Patient::with('user')->findOrFail($data['patient_id']);

        if (! $patient->user || ! $patient->user->is_approved) {
            return back()
                ->withErrors(['patient_id' => 'This patient\'s registration has not been approved yet.'])
                ->withInput();
        }

        $patient->update([
            'group' => $data['group'],
            'admission_date' => $data['admission_date'],
        ]);

        return redirect('/additional-info')
            ->with('status', 'Saved additional information for ' . $this->nameOf($patient) . '.');
    }
}