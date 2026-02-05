<?php

namespace App\Http\Controllers\Web\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $doctor = auth()->user()->doctor;

        // If user logged in as doctor but has no doctor profile linked
        if (!$doctor) {
           return view('doctor.dashboard.index', [
                'todaysAppointments' => collect([]),
                'todaysCount' => 0,
                'myPatientsCount' => 0,
                'pendingReportsCount' => 0,
                'queue' => collect([])
           ]);
        }

        $today = \Carbon\Carbon::today();

        // Stats
        $todaysAppointments = $doctor->appointments()
            ->with(['patient', 'service'])
            ->whereDate('scheduled_at', $today)
            ->orderBy('scheduled_at')
            ->get();
        
        $todaysCount = $todaysAppointments->count();
        
        // This is a rough estimation of "My Patients" - unique patients seen by this doctor
        $myPatientsCount = $doctor->appointments()->distinct('patient_id')->count('patient_id');

        // Pending Reports: In this context, we'll count today's appointments that are not yet "completed"
        $pendingReportsCount = $doctor->appointments()
            ->whereDate('scheduled_at', $today)
            ->where('status', '!=', 'completed')
            ->count();

        // Next appointments for the queue (today, after current time)
        $queue = $doctor->appointments()
            ->with(['patient'])
            ->whereDate('scheduled_at', $today)
            ->where('scheduled_at', '>', now())
            ->whereIn('status', ['confirmed', 'pending'])
            ->orderBy('scheduled_at')
            ->take(3)
            ->get();

        return view('doctor.dashboard.index', compact('todaysAppointments', 'todaysCount', 'myPatientsCount', 'pendingReportsCount', 'queue'));
    }
}
