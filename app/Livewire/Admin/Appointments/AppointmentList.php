<?php

namespace App\Livewire\Admin\Appointments;

use Livewire\Component;
use Livewire\WithPagination;
use App\Domain\Appointment\Models\Appointment;

class AppointmentList extends Component
{
    use WithPagination;

    public function render()
    {
        return view('livewire.admin.appointments.appointment-list', [
            'appointments' => Appointment::with(['patient', 'doctor'])->latest()->paginate(10),
        ]);
    }
}
