@extends('layouts.velzon')

@section('title', 'Karyawan')
@section('page_heading', 'Karyawan')
@section('breadcrumb')
    <li class="breadcrumb-item active">Karyawan</li>
@endsection
@section('toolbar_actions')
    <a href="{{ route('employees.create') }}" class="btn btn-primary btn-sm"><i class="ri-add-line align-middle me-1"></i> Tambah Karyawan</a>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('employees.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label">Cari</label>
                <input type="text" name="search" class="form-control" placeholder="Nama / NIK / email..." value="{{ request('search') }}"/>
            </div>
            <div class="col-md-2">
                <label class="form-label">Departemen</label>
                <select name="department_id" class="form-select">
                    <option value="">Semua</option>
                    @foreach($departments as $d)
                        <option value="{{ $d->id }}" {{ request('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">Semua</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="resigned" {{ request('status') === 'resigned' ? 'selected' : '' }}>Resign</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-soft-primary w-100">Filter</button>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-nowrap align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="min-w-100px">NIK</th>
                        <th class="min-w-150px">Nama</th>
                        <th class="min-w-120px">Departemen</th>
                        <th class="min-w-100px">Posisi</th>
                        <th class="min-w-80px">Status</th>
                        <th class="min-w-160px text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $e)
                    <tr>
                        <td><span class="fw-medium">{{ $e->employee_number }}</span></td>
                        <td>{{ $e->full_name }}</td>
                        <td>{{ $e->department?->name ?? '-' }}</td>
                        <td>{{ $e->position ?? '-' }}</td>
                        <td><span class="badge badge-soft-{{ $e->status === 'active' ? 'success' : 'secondary' }}">{{ $e->status }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('employees.show', $e) }}" class="btn btn-sm btn-soft-primary me-1">Detail</a>
                            <a href="{{ route('employees.edit', $e) }}" class="btn btn-sm btn-soft-info me-1">Edit</a>
                            <form action="{{ route('employees.destroy', $e) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus karyawan ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-soft-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data karyawan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($employees->hasPages())
        <div class="d-flex justify-content-end mt-3">{{ $employees->links() }}</div>
        @endif
    </div>
</div>
@endsection
