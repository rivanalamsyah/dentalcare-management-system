<?php

namespace App\Http\Controllers\Web\Patient;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use App\Models\MedicalRecord;
use App\Models\Invoice;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $patient = Auth::user()->patient;

        if (!$patient) {
            return view('patient.dashboard.index', ['stats' => null]);
        }

        $stats = [
            'upcoming_appointments' => $patient->appointments()->where('scheduled_at', '>', now())->orderBy('scheduled_at')->take(3)->get(),
            'recent_records' => $patient->medicalRecords()->latest()->take(3)->get(),
            'total_invoices' => Invoice::where('patient_id', $patient->id)->count(),
            'outstanding_balance' => Invoice::where('patient_id', $patient->id)->whereIn('status', ['pending', 'partial'])->sum(\DB::raw('amount - paid_amount')),
        ];

        return view('patient.dashboard.index', compact('stats'));
    }
}
