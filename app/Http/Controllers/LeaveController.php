<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\LeaveType;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $query = Leave::with(['employee', 'leaveType']);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $leaves = $query->latest()->paginate(15)->withQueryString();
        return view('leaves.index', compact('leaves'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'active')->orderBy('full_name')->get();
        $leaveTypes = LeaveType::where('is_active', true)->get();
        return view('leaves.create', compact('employees', 'leaveTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ]);
        $validated['days'] = Carbon::parse($validated['start_date'])->diffInDays(Carbon::parse($validated['end_date'])) + 1;
        $validated['status'] = 'pending';
        Leave::create($validated);
        return redirect()->route('leaves.index')->with('success', 'Pengajuan cuti berhasil dibuat.');
    }

    public function show(Leave $leave)
    {
        $leave->load(['employee', 'leaveType']);
        return view('leaves.show', compact('leave'));
    }

    public function approve(Leave $leave)
    {
        if ($leave->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan pending yang dapat disetujui.');
        }
        $leave->update(['status' => 'approved', 'approved_at' => now(), 'approved_by' => auth()->id()]);
        return back()->with('success', 'Cuti disetujui.');
    }

    public function reject(Request $request, Leave $leave)
    {
        if ($leave->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan pending yang dapat ditolak.');
        }
        $request->validate(['reject_reason' => 'nullable|string']);
        $leave->update([
            'status' => 'rejected',
            'reject_reason' => $request->reject_reason,
            'approved_at' => now(),
            'approved_by' => auth()->id(),
        ]);
        return back()->with('success', 'Cuti ditolak.');
    }
}
