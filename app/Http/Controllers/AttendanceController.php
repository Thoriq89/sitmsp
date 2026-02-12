<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->filled('date') ? Carbon::parse($request->date) : Carbon::today();
        $attendances = Attendance::with('employee.department')
            ->where('date', $date)
            ->orderBy('check_in')
            ->paginate(20);
        return view('attendances.index', compact('attendances', 'date'));
    }

    public function create(Request $request)
    {
        $date = $request->filled('date') ? Carbon::parse($request->date) : Carbon::today();
        $employees = Employee::where('status', 'active')->orderBy('full_name')->get();
        return view('attendances.create', compact('date', 'employees'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'status' => 'required|in:present,absent,late,leave,sick',
            'notes' => 'nullable|string',
        ]);
        $exists = Attendance::where('employee_id', $validated['employee_id'])->where('date', $validated['date'])->first();
        if ($exists) {
            return back()->withInput()->with('error', 'Absensi untuk karyawan ini pada tanggal tersebut sudah ada.');
        }
        Attendance::create($validated);
        return redirect()->route('attendances.index', ['date' => $validated['date']])->with('success', 'Absensi berhasil dicatat.');
    }

    public function edit(Attendance $attendance)
    {
        $attendance->load('employee');
        return view('attendances.edit', compact('attendance'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $validated = $request->validate([
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,absent,late,leave,sick',
            'notes' => 'nullable|string',
        ]);
        $attendance->update($validated);
        return redirect()->route('attendances.index', ['date' => $attendance->date])->with('success', 'Absensi berhasil diubah.');
    }

    public function destroy(Attendance $attendance)
    {
        $date = $attendance->date;
        $attendance->delete();
        return redirect()->route('attendances.index', ['date' => $date])->with('success', 'Absensi berhasil dihapus.');
    }
}
