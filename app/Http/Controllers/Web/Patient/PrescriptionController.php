<?php

namespace App\Http\Controllers\Web\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Prescription;

class PrescriptionController extends Controller
{
    public function index()
    {
        $patient = auth()->user()->patient;

        if (!$patient) {
            return view('patient.prescriptions.index', ['prescriptions' => collect([])]);
        }

        $prescriptions = Prescription::with('doctor.user')
            ->where('patient_id', $patient->id)
            ->latest()
            ->paginate(10);

        return view('patient.prescriptions.index', compact('prescriptions'));
    }

    public function show($id)
    {
        $patient = auth()->user()->patient;
        $prescription = Prescription::with(['doctor.user', 'patient'])
            ->where('patient_id', $patient->id)
            ->findOrFail($id);

        return view('patient.prescriptions.show', compact('prescription'));
    }
}
