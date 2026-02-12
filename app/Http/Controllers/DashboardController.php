<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Department;
use App\Models\Leave;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $totalEmployees = Employee::where('status', 'active')->count();
        $totalDepartments = Department::count();
        $presentToday = Attendance::where('date', $today)->where('status', 'present')->distinct()->count('employee_id');
        $pendingLeaves = Leave::where('status', 'pending')->count();
        $recentEmployees = Employee::with('department')->latest()->take(5)->get();

        return view('dashboard', compact(
            'totalEmployees', 'totalDepartments', 'presentToday', 'pendingLeaves', 'recentEmployees'
        ));
    }
}
