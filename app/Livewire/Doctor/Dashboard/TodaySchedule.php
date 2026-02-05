<?php

namespace App\Livewire\Doctor\Dashboard;

use Livewire\Component;
use App\Domain\Appointment\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class TodaySchedule extends Component
{
    public function render()
    {
        $doctor = Auth::user()->doctor; // Assuming relationship exists on User model or we find doctor by user_id
        
        $appointments = $doctor 
            ? $doctor->appointments()->whereDate('scheduled_at', today())->orderBy('scheduled_at')->get() 
            : [];

        return view('livewire.doctor.dashboard.today-schedule', [
            'appointments' => $appointments
        ]);
    }
}
