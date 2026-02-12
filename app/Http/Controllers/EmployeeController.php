<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $query = Employee::with('department');
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($qry) use ($q) {
                $qry->where('full_name', 'like', "%{$q}%")
                    ->orWhere('employee_number', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%");
            });
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $employees = $query->orderBy('full_name')->paginate(15)->withQueryString();
        $departments = Department::orderBy('name')->get();
        return view('employees.index', compact('employees', 'departments'));
    }

    public function create()
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('employees.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_number' => 'required|string|max:50|unique:employees,employee_number',
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'join_date' => 'nullable|date',
            'position' => 'nullable|string|max:100',
            'status' => 'in:active,inactive,resigned',
            'department_id' => 'nullable|exists:departments,id',
            'address' => 'nullable|string',
        ]);
        $validated['status'] = $validated['status'] ?? 'active';
        Employee::create($validated);
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil ditambah.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['department', 'attendances' => fn ($q) => $q->latest('date')->take(10)]);
        return view('employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $departments = Department::where('is_active', true)->orderBy('name')->get();
        return view('employees.edit', compact('employee', 'departments'));
    }

    public function update(Request $request, Employee $employee)
    {
        $validated = $request->validate([
            'employee_number' => 'required|string|max:50|unique:employees,employee_number,' . $employee->id,
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date',
            'join_date' => 'nullable|date',
            'position' => 'nullable|string|max:100',
            'status' => 'in:active,inactive,resigned',
            'department_id' => 'nullable|exists:departments,id',
            'address' => 'nullable|string',
        ]);
        $employee->update($validated);
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil diubah.');
    }

    public function destroy(Employee $employee)
    {
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Karyawan berhasil dihapus.');
    }
}
