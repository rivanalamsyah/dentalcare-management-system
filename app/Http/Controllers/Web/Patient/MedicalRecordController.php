<?php

namespace App\Http\Controllers\Web\Patient;

use App\Http\Controllers\Controller;

class MedicalRecordController extends Controller
{
    public function index()
    {
        $patient = auth()->user()->patient;
        $records = $patient ? $patient->medicalRecords()->with('doctor.user')->latest()->paginate(10) : collect([]);
        return view('patient.medical-records.index', compact('records'));
    }
}
