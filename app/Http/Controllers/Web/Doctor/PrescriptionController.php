<?php

namespace App\Http\Controllers\Web\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PrescriptionController extends Controller
{
    public function index()
    {
        $doctor = auth()->user()->doctor;

        if (!$doctor) {
            return view('doctor.prescriptions.index', ['prescriptions' => collect([])]);
        }

        $prescriptions = \App\Models\Prescription::with('patient')
            ->where('doctor_id', $doctor->id)
            ->latest()
            ->paginate(10);

        return view('doctor.prescriptions.index', compact('prescriptions'));
    }

    public function create()
    {
        $patients = \App\Models\Patient::all();
        return view('doctor.prescriptions.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medicines' => 'required|string',
        ]);

        \App\Models\Prescription::create([
            'patient_id' => $request->patient_id,
            'doctor_id' => auth()->user()->doctor->id,
            'medicines' => $request->medicines,
            'notes' => $request->notes,
            'date' => now(),
            'status' => 'issued',
        ]);

        return redirect()->route('doctor.prescriptions.index')->with('success', 'Prescription created successfully.');
    }

    public function show($id)
    {
        $prescription = \App\Models\Prescription::with(['patient', 'doctor.user'])->findOrFail($id);
        return view('doctor.prescriptions.show', compact('prescription'));
    }

    public function destroy($id)
    {
        $prescription = \App\Models\Prescription::findOrFail($id);
        $prescription->delete();
        
        return redirect()->route('doctor.prescriptions.index')->with('success', 'Prescription deleted.');
    }
}
