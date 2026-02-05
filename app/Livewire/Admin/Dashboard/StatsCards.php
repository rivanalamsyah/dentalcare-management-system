<?php

namespace App\Livewire\Admin\Dashboard;

use Livewire\Component;
use App\Domain\Appointment\Models\Appointment;
use App\Domain\Patient\Models\Patient;

class StatsCards extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard.stats-cards', [
            'totalPatients' => Patient::count(),
            'todayAppointments' => Appointment::whereDate('scheduled_at', today())->count(),
        ]);
    }
}
