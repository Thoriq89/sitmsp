@extends('layouts.velzon')

@section('title', 'Detail Cuti')
@section('page_heading', 'Detail Pengajuan Cuti')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('leaves.index') }}">Cuti</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection
@section('toolbar_actions')
    <a href="{{ route('leaves.index') }}" class="btn btn-soft-secondary btn-sm">Kembali</a>
@endsection

@section('content')
<div class="card mb-4">
    <div class="card-body">
        <table class="table table-bordered table-nowrap mb-0">
            <tr><td class="text-muted" style="width:200px">Karyawan</td><td class="fw-medium">{{ $leave->employee->full_name }} ({{ $leave->employee->employee_number }})</td></tr>
            <tr><td class="text-muted">Tipe Cuti</td><td>{{ $leave->leaveType->name }}</td></tr>
            <tr><td class="text-muted">Periode</td><td>{{ $leave->start_date->format('d/m/Y') }} s/d {{ $leave->end_date->format('d/m/Y') }}</td></tr>
            <tr><td class="text-muted">Jumlah Hari</td><td>{{ $leave->days }} hari</td></tr>
            <tr><td class="text-muted">Alasan</td><td>{{ $leave->reason ?? '-' }}</td></tr>
            <tr><td class="text-muted">Status</td><td><span class="badge badge-soft-{{ $leave->status === 'approved' ? 'success' : ($leave->status === 'rejected' ? 'danger' : 'warning') }}">{{ strtoupper($leave->status) }}</span></td></tr>
            @if($leave->reject_reason)
            <tr><td class="text-muted">Alasan Penolakan</td><td>{{ $leave->reject_reason }}</td></tr>
            @endif
        </table>
    </div>
</div>
@if($leave->status === 'pending')
<div class="card">
    <div class="card-body">
        <form action="{{ route('leaves.approve', $leave) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success">Setujui</button>
        </form>
        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">Tolak</button>
    </div>
</div>
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('leaves.reject', $leave) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tolak Pengajuan Cuti</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Alasan penolakan (opsional)</label>
                        <textarea name="reject_reason" class="form-control" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection
