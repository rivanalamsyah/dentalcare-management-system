<?php

namespace App\Http\Controllers\Web\Landing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Doctor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AppointmentController extends Controller
{
    public function create()
    {
        return view('landing.appointment.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'date' => 'required|date|after:today',
            'time' => 'required|string',
            'reason' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

            // Check if user already exists
            $user = User::where('email', $request->email)->first();

            if (!$user) {
                // Create account for the guest
                $user = User::create([
                    'name' => $request->name,
                    'email' => $request->email,
                    'password' => Hash::make(Str::random(12)), // Random password
                    'role' => 'patient',
                ]);
            }

            // Ensure patient profile exists
            $patient = $user->patient;
            if (!$patient) {
                $patient = Patient::create([
                    'user_id' => $user->id,
                    'name' => $request->name,
                    'email' => $request->email,
                ]);
            }

            // Assign to a random doctor for now
            $doctor = Doctor::inRandomOrder()->first();

            // Create Appointment
            $appointment = Appointment::create([
                'patient_id' => $patient->id,
                'doctor_id' => $doctor ? $doctor->id : null, 
                'scheduled_at' => $request->date . ' ' . date('H:i:s', strtotime($request->time)),
                'status' => 'scheduled',
                'notes' => $request->reason,
            ]);

            DB::commit();

            return redirect()->route('appointment.status')->with([
                'success' => 'Your appointment has been requested!',
                'appointment_id' => $appointment->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }
    
    public function status()
    {
        return view('landing.appointment.status');
    }
}
