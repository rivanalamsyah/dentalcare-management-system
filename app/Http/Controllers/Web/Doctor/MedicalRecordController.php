<?php

namespace App\Http\Controllers\Web\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    /**
     * Display a listing of the medical records for a specific patient.
     */
    public function index(Patient $patient)
    {
        $records = $patient->medicalRecords()->with('doctor')->latest()->paginate(10);
        return view('doctor.medical-records.index', compact('patient', 'records'));
    }

    /**
     * Show the form for creating a new medical record.
     */
    public function create(Patient $patient)
    {
        return view('doctor.medical-records.create', compact('patient'));
    }

    /**
     * Store a newly created medical record in storage.
     */
    public function store(Request $request, Patient $patient)
    {
        $request->validate([
            'diagnosis' => 'required|string',
            'treatment' => 'required|string',
            'complaint' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $patient->medicalRecords()->create([
            'doctor_id' => Auth::user()->doctor->id,
            'visit_date' => $request->visit_date ?? now(),
            'chief_complaint' => $request->complaint,
            'diagnosis' => $request->diagnosis,
            'treatment_plan' => $request->treatment,
            'notes' => $request->notes,
        ]);

        return redirect()->route('doctor.patients.show', $patient)->with('success', 'Medical record added successfully.');
    }

    /**
     * Display the specified medical record.
     */
    public function show(Patient $patient, MedicalRecord $medicalRecord)
    {
        $medicalRecord->load('doctor');
        return view('doctor.medical-records.show', compact('patient', 'medicalRecord'));
    }

    /**
     * Show the form for editing the specified medical record.
     */
    public function edit(Patient $patient, MedicalRecord $medicalRecord)
    {
        return view('doctor.medical-records.edit', compact('patient', 'medicalRecord'));
    }

    /**
     * Update the specified medical record in storage.
     */
    public function update(Request $request, Patient $patient, MedicalRecord $medicalRecord)
    {
        $request->validate([
            'diagnosis' => 'required|string',
            'treatment' => 'required|string',
            'complaint' => 'nullable|string',
        ]);

        $medicalRecord->update([
            'chief_complaint' => $request->complaint,
            'diagnosis' => $request->diagnosis,
            'treatment_plan' => $request->treatment,
            'notes' => $request->notes,
        ]);

        return redirect()->route('doctor.patients.show', $patient)->with('success', 'Medical record updated successfully.');
    }

    /**
     * Remove the specified medical record from storage.
     */
    public function destroy(Patient $patient, MedicalRecord $medicalRecord)
    {
        $medicalRecord->delete();
        return redirect()->back()->with('success', 'Medical record deleted.');
    }
}
