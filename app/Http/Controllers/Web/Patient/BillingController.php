<?php

namespace App\Http\Controllers\Web\Patient;

use App\Http\Controllers\Controller;

class BillingController extends Controller
{
    public function index()
    {
        $patient = auth()->user()->patient;
        
        if (!$patient) {
            // If user is not yet linked to a patient profile (unlikely in normal flow but good safety)
            return view('patient.billing.index', [
                'invoices' => collect([]),
                'totalOutstanding' => 0
            ]);
        }

        $invoices = $patient->invoices()->latest()->get();
        $totalOutstanding = $patient->invoices()->where('status', 'pending')->sum('amount');

        return view('patient.billing.index', compact('invoices', 'totalOutstanding'));
    }
}
