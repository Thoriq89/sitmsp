<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('parent')->withCount('employees')->orderBy('name')->paginate(15);
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        $parents = Department::where('is_active', true)->orderBy('name')->get();
        return view('departments.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:20|unique:departments,code',
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:departments,id',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        Department::create($validated);
        return redirect()->route('departments.index')->with('success', 'Departemen berhasil ditambah.');
    }

    public function edit(Department $department)
    {
        $parents = Department::where('is_active', true)->where('id', '!=', $department->id)->orderBy('name')->get();
        return view('departments.edit', compact('department', 'parents'));
    }

    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:20|unique:departments,code,' . $department->id,
            'description' => 'nullable|string',
            'parent_id' => 'nullable|exists:departments,id',
            'is_active' => 'boolean',
        ]);
        $validated['is_active'] = $request->boolean('is_active', true);
        $department->update($validated);
        return redirect()->route('departments.index')->with('success', 'Departemen berhasil diubah.');
    }

    public function destroy(Department $department)
    {
        if ($department->employees()->count() > 0) {
            return back()->with('error', 'Tidak bisa hapus departemen yang masih memiliki karyawan.');
        }
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Departemen berhasil dihapus.');
    }
}
