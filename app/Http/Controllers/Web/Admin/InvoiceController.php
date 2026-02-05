<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::with('patient')->latest()->paginate(10);
        
        $totalRevenue = Invoice::where('status', 'paid')->whereMonth('created_at', \Carbon\Carbon::now()->month)->sum('amount');
        $outstanding = Invoice::where('status', 'pending')->sum('amount');
        $overdue = Invoice::where('due_date', '<', \Carbon\Carbon::now())->where('status', 'pending')->sum('amount');
        $paidCount = Invoice::where('status', 'paid')->whereMonth('created_at', \Carbon\Carbon::now()->month)->count();

        return view('admin.invoices.index', compact('invoices', 'totalRevenue', 'outstanding', 'overdue', 'paidCount'));
    }

    public function create()
    {
        $patients = Patient::all();
        return view('admin.invoices.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'amount' => 'required|numeric|min:0',
            'due_date' => 'required|date',
            'status' => 'required|string',
        ]);

        Invoice::create($request->all());

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice generated.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['patient', 'payments']);
        return view('admin.invoices.show', compact('invoice'));
    }

    public function edit(Invoice $invoice)
    {
        return view('admin.invoices.edit', compact('invoice'));
    }

    public function update(Request $request, Invoice $invoice)
    {
        $request->validate([
            'amount' => 'required|numeric',
            'status' => 'required|string',
        ]);

        $invoice->update($request->all());

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice)
    {
        $invoice->delete();
        return redirect()->route('admin.invoices.index')->with('success', 'Invoice deleted.');
    }
}
