<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Salary;

class DashboardController extends Controller
{
    public function index()
    {
        $employees = Employee::count();

        $paid = Salary::count();

        $pending = max(0, Employee::count() - Salary::count());

        $totalPayroll = Salary::sum('gaji_bersih');

        $recentPayroll = Salary::with('employee')
            ->latest()
            ->take(5)
            ->get();

        $pendingPayroll = Employee::whereDoesntHave('salaries')
            ->take(5)
            ->get();

        $activities = Salary::with('employee')
            ->latest()
            ->take(5)
            ->get();

        $payrollChart = collect(range(1,12))->map(function($bulan){

            return [

                'bulan' => $bulan,

                'total' => Salary::where(
                    'bulan',
                    $bulan
                )->sum('gaji_bersih')

            ];

        });
        

        return view('dashboard', compact(
            'employees',
            'paid',
            'pending',
            'totalPayroll',
            'recentPayroll',
            'pendingPayroll',
            'activities',
            'payrollChart'

        ));
    }
}