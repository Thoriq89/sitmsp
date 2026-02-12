@extends('layouts.velzon')

@section('title', 'Cuti')
@section('page_heading', 'Pengajuan Cuti')
@section('breadcrumb')
    <li class="breadcrumb-item active">Cuti</li>
@endsection
@section('toolbar_actions')
    <a href="{{ route('leaves.create') }}" class="btn btn-primary btn-sm"><i class="ri-add-line align-middle me-1"></i> Ajukan Cuti</a>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-body py-3">
        <form action="{{ route('leaves.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <label class="form-label mb-0">Status:</label>
            </div>
            <div class="col-auto">
                <select name="status" class="form-select form-select-sm" style="width:140px">
                    <option value="">Semua</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                    <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-soft-primary btn-sm">Filter</button>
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
                        <th class="min-w-180px">Karyawan</th>
                        <th class="min-w-120px">Tipe Cuti</th>
                        <th class="min-w-180px">Periode</th>
                        <th class="min-w-80px">Hari</th>
                        <th class="min-w-100px">Status</th>
                        <th class="min-w-80px text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($leaves as $l)
                    <tr>
                        <td>
                            <span class="fw-medium d-block">{{ $l->employee->full_name }}</span>
                            <span class="text-muted fs-12">{{ $l->employee->employee_number }}</span>
                        </td>
                        <td>{{ $l->leaveType->name }}</td>
                        <td>{{ $l->start_date->format('d/m/Y') }} - {{ $l->end_date->format('d/m/Y') }}</td>
                        <td>{{ $l->days }} hari</td>
                        <td><span class="badge badge-soft-{{ $l->status === 'approved' ? 'success' : ($l->status === 'rejected' ? 'danger' : 'warning') }}">{{ $l->status }}</span></td>
                        <td class="text-end"><a href="{{ route('leaves.show', $l) }}" class="btn btn-sm btn-soft-primary">Detail</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada pengajuan cuti.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($leaves->hasPages())
        <div class="d-flex justify-content-end mt-3">{{ $leaves->links() }}</div>
        @endif
    </div>
</div>
@endsection
