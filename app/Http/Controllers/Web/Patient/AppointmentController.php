<?php

namespace App\Http\Controllers\Web\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Appointment;
use App\Models\Doctor;

class AppointmentController extends Controller
{
    public function index()
    {
        $patient = auth()->user()->patient;

        if (!$patient) {
            return view('patient.appointments.index', [
                'upcomingAppointments' => collect([]),
                'pastAppointments' => collect([]),
            ]);
        }

        $upcomingAppointments = $patient->appointments()
            ->with(['doctor'])
            ->where('scheduled_at', '>=', now())
            ->orderBy('scheduled_at')
            ->get();

        $pastAppointments = $patient->appointments()
            ->with(['doctor'])
            ->where('scheduled_at', '<', now())
            ->orderByDesc('scheduled_at')
            ->get();

        return view('patient.appointments.index', compact('upcomingAppointments', 'pastAppointments'));
    }

    public function create()
    {
        $services = \App\Models\Service::all();
        $doctors = \App\Models\Doctor::with('user')->get();
        return view('patient.appointments.create', compact('services', 'doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'date' => 'required|date|after:today',
            'doctor_id' => 'nullable|exists:doctors,id',
            'notes' => 'nullable|string',
        ]);

        $patient = auth()->user()->patient;

        if (!$patient) {
            $patient = \App\Models\Patient::create([
                'user_id' => auth()->id(),
                'name' => auth()->user()->name,
                'email' => auth()->user()->email,
                'phone' => auth()->user()->phone,
            ]);
        }

        $doctorId = $request->doctor_id;
        if (!$doctorId) {
            $doctorId = Doctor::inRandomOrder()->first()->id ?? 1;
        }

        Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctorId,
            'service_id' => $request->service_id,
            'scheduled_at' => $request->date . ' 09:00:00',
            'status' => 'pending',
            'notes' => $request->notes,
        ]);

        return redirect()->route('patient.dashboard')->with('success', 'Appointment request submitted successfully!');
    }
}
