<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Invoice;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function financial(Request $request)
    {
        $startDate = $request->input('start_date') ? Carbon::parse($request->input('start_date')) : Carbon::now()->startOfYear();
        $endDate = $request->input('end_date') ? Carbon::parse($request->input('end_date')) : Carbon::now()->endOfDay();

        $query = Invoice::whereBetween('created_at', [$startDate, $endDate]);

        $grossRevenue = (clone $query)->sum('amount');
        $netProfit = (clone $query)->where('status', 'paid')->sum('paid_amount');
        $outstanding = (clone $query)->where('status', 'pending')->sum('amount');
        $recentTransactions = (clone $query)->with(['patient', 'appointment.service'])->latest()->take(20)->get();

        // Chart Data (Monthly Revenue)
        $monthlyRevenue = Invoice::selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->whereYear('created_at', $startDate->year)
            ->groupBy('month')
            ->pluck('total', 'month')
            ->toArray();
            
        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $monthlyRevenue[$i] ?? 0;
        }

        return view('admin.reports.financial', compact(
            'grossRevenue', 
            'netProfit', 
            'outstanding', 
            'recentTransactions', 
            'chartData',
            'startDate',
            'endDate'
        ));
    }

    public function appointments()
    {
        // Stats
        $totalVisits = \App\Models\Appointment::whereMonth('scheduled_at', Carbon::now()->month)->count();
        $newPatients = \App\Models\Patient::whereMonth('created_at', Carbon::now()->month)->count();
        $cancelledCount = \App\Models\Appointment::whereMonth('scheduled_at', Carbon::now()->month)
                            ->where('status', 'cancelled')->count();
        $cancellationRate = $totalVisits > 0 ? round(($cancelledCount / $totalVisits) * 100, 1) : 0;

        // Appointments by Type (Service)
        $visitsByType = \App\Models\Service::withCount(['appointments' => function($q) {
                $q->whereMonth('scheduled_at', Carbon::now()->month);
            }])
            ->get()
            ->map(function($service) use ($totalVisits) {
                return [
                    'label' => $service->name,
                    'percent' => $totalVisits > 0 ? round(($service->appointments_count / $totalVisits) * 100, 1) : 0,
                    'color' => 'bg-blue-500' // Can randomize if needed
                ];
            })
            ->sortByDesc('percent')
            ->values();

        // Doctor Workload
        $doctorWorkload = \App\Models\Doctor::with(['user'])
            ->withCount(['appointments' => function($q) {
                $q->whereMonth('scheduled_at', Carbon::now()->month);
            }])
            ->orderByDesc('appointments_count')
            ->take(5)
            ->get();

        return view('admin.reports.appointments', compact('totalVisits', 'newPatients', 'cancelledCount', 'cancellationRate', 'visitsByType', 'doctorWorkload'));
    }

    public function inventory()
    {
        $totalItems = \App\Models\DentalSupply::count();
        $totalValue = \App\Models\DentalSupply::sum(\DB::raw('quantity * unit_price'));
        $lowStockItems = \App\Models\DentalSupply::whereColumn('quantity', '<=', 'reorder_level')->get();
        $outOfStockCount = \App\Models\DentalSupply::where('quantity', 0)->count();

        // Top valued items
        $topValuedItems = \App\Models\DentalSupply::orderByDesc(\DB::raw('quantity * unit_price'))
            ->take(5)
            ->get();

        return view('admin.reports.inventory', compact('totalItems', 'totalValue', 'lowStockItems', 'outOfStockCount', 'topValuedItems'));
    }
}
