<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Invoice;
use App\Models\Doctor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $lastMonth = Carbon::today()->subMonth();
        
        // Total Patients
        $totalPatients = Patient::count();
        $lastMonthPatients = Patient::where('created_at', '<', $lastMonth)->count();
        $patientChange = $lastMonthPatients > 0 
            ? round((($totalPatients - $lastMonthPatients) / $lastMonthPatients) * 100, 1)
            : 100;
        
        // Today's Appointments
        $todaysAppointments = Appointment::whereDate('scheduled_at', $today)->count();
        $lastWeekAppointments = Appointment::whereDate('scheduled_at', $today->subWeek())->count();
        $appointmentChange = $lastWeekAppointments > 0 
            ? round((($todaysAppointments - $lastWeekAppointments) / $lastWeekAppointments) * 100, 1)
            : 100;
        
        // Monthly Revenue
        $currentMonthRevenue = Invoice::whereMonth('created_at', $today->month)
            ->whereYear('created_at', $today->year)
            ->where('status', 'paid')
            ->sum('amount');
        
        $lastMonthRevenue = Invoice::whereMonth('created_at', $today->subMonth()->month)
            ->whereYear('created_at', $today->subMonth()->year)
            ->where('status', 'paid')
            ->sum('amount');
        
        $revenueChange = $lastMonthRevenue > 0 
            ? round((($currentMonthRevenue - $lastMonthRevenue) / $lastMonthRevenue) * 100, 1)
            : 100;
        
        // Pending Bills
        $pendingBills = Invoice::where('status', 'pending')->count();
        $lastMonthPending = Invoice::where('status', 'pending')
            ->whereMonth('created_at', $today->subMonth()->month)
            ->count();
        
        $pendingChange = $lastMonthPending > 0 
            ? round((($pendingBills - $lastMonthPending) / $lastMonthPending) * 100, 1)
            : 0;
        
        // Recent Appointments
        $recentAppointments = Appointment::with(['patient', 'doctor'])
            ->whereDate('scheduled_at', '>=', $today)
            ->orderBy('scheduled_at', 'asc')
            ->take(5)
            ->get();
        
        // Active Doctors
        // Active Doctors
        $activeDoctors = User::where('role', 'doctor')
            ->whereHas('doctor', function($q) {
                $q->where('is_active', true);
            })
            ->with('doctor')
            ->take(3)
            ->get();
        
        // Weekly Revenue Data
        $weeklyRevenue = $this->getWeeklyRevenue();
        
        return view('admin.dashboard.index', compact(
            'totalPatients',
            'patientChange',
            'todaysAppointments',
            'appointmentChange',
            'currentMonthRevenue',
            'revenueChange',
            'pendingBills',
            'pendingChange',
            'recentAppointments',
            'activeDoctors',
            'weeklyRevenue'
        ));
    }
    
    private function getWeeklyRevenue()
    {
        $revenueData = [];
        $days = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];
        
        foreach ($days as $index => $day) {
            $date = Carbon::now()->startOfWeek()->addDays($index);
            $revenue = Invoice::whereDate('created_at', $date)
                ->where('status', 'paid')
                ->sum('amount');
            
            $revenueData[] = [
                'day' => $day,
                'revenue' => $revenue,
                'height' => min(100, ($revenue / 1000) * 100)
            ];
        }
        
        return $revenueData;
    }
}