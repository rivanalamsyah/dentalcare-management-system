<?php

namespace App\Http\Controllers\Web\Doctor;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PatientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $patients = Patient::with(['user', 'appointments' => function($q) {
            $q->where('status', 'completed')->latest();
        }])->latest()->paginate(10);
        return view('doctor.patients.index', compact('patients'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('doctor.patients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'gender' => 'required|string',
            'phone' => 'required|string',
            'email' => 'nullable|email|unique:users,email',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email ?? 'patient_'.time().'@clinic.com',
                'password' => Hash::make('password'), 
                'role' => 'patient',
                'phone' => $request->phone,
            ]);

            Patient::create([
                'user_id' => $user->id,
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'address' => $request->address,
                'allergies' => $request->allergies,
                'insurance_provider' => $request->insurance_provider,
                'policy_number' => $request->policy_number,
            ]);
        });

        return redirect()->route('doctor.patients.index')->with('success', 'Patient record created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Patient $patient)
    {
        $patient->load(['user', 'medicalRecords.doctor', 'appointments.doctor']);
        return view('doctor.patients.show', compact('patient'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Patient $patient)
    {
        return view('doctor.patients.edit', compact('patient'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'required|date',
            'email' => 'nullable|email|unique:users,email,'.$patient->user_id,
        ]);

        DB::transaction(function () use ($request, $patient) {
            if ($patient->user) {
                $patient->user->update([
                    'name' => $request->first_name . ' ' . $request->last_name,
                    'email' => $request->email ?? $patient->user->email,
                    'phone' => $request->phone,
                ]);
            }

            $patient->update([
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'phone' => $request->phone,
                'date_of_birth' => $request->date_of_birth,
                'gender' => $request->gender,
                'address' => $request->address,
                'allergies' => $request->allergies,
                'insurance_provider' => $request->insurance_provider,
                'policy_number' => $request->policy_number,
            ]);
        });

        return redirect()->route('doctor.patients.index')->with('success', 'Patient updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Patient $patient)
    {
        if ($patient->user) {
            $patient->user->delete();
        } else {
            $patient->delete();
        }
        return redirect()->route('doctor.patients.index')->with('success', 'Patient deleted successfully.');
    }
}
