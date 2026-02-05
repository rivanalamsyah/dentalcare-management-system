<?php

namespace App\Http\Controllers\Web\Doctor;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScheduleController extends Controller
{
    public function index()
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            return view('doctor.schedule.index', ['appointments' => collect()]);
        }

        $appointments = Appointment::with(['patient', 'service'])
            ->where('doctor_id', $doctor->id)
            ->whereBetween('scheduled_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])
            ->get();

        return view('doctor.schedule.index', compact('appointments'));
    }
}
