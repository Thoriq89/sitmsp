@extends('layouts.velzon')

@section('title', 'Detail Karyawan')
@section('page_heading', 'Detail Karyawan')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('employees.index') }}">Karyawan</a></li>
    <li class="breadcrumb-item active">Detail</li>
@endsection
@section('toolbar_actions')
    <a href="{{ route('employees.edit', $employee) }}" class="btn btn-soft-primary btn-sm">Edit</a>
    <a href="{{ route('employees.index') }}" class="btn btn-soft-secondary btn-sm">Kembali</a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Data Pribadi</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-nowrap mb-0">
                    <tr><td class="text-muted" style="width:40%">NIK</td><td class="fw-medium">{{ $employee->employee_number }}</td></tr>
                    <tr><td class="text-muted">Nama</td><td>{{ $employee->full_name }}</td></tr>
                    <tr><td class="text-muted">Email</td><td>{{ $employee->email ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Telepon</td><td>{{ $employee->phone ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Tanggal Lahir</td><td>{{ $employee->date_of_birth?->format('d/m/Y') ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Alamat</td><td>{{ $employee->address ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Data Kepegawaian</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered table-nowrap mb-0">
                    <tr><td class="text-muted" style="width:40%">Departemen</td><td>{{ $employee->department?->name ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Posisi</td><td>{{ $employee->position ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Tanggal Bergabung</td><td>{{ $employee->join_date?->format('d/m/Y') ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Status</td><td><span class="badge badge-soft-{{ $employee->status === 'active' ? 'success' : 'secondary' }}">{{ $employee->status }}</span></td></tr>
                </table>
            </div>
        </div>
    </div>
</div>
<div class="card mt-4">
    <div class="card-header">
        <h5 class="card-title mb-0">Riwayat Absensi Terakhir</h5>
    </div>
    <div class="card-body">
        @if($employee->attendances->isEmpty())
            <p class="text-muted mb-0">Belum ada data absensi.</p>
        @else
            <div class="table-responsive">
                <table class="table table-nowrap align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employee->attendances as $a)
                        <tr>
                            <td>{{ $a->date->format('d/m/Y') }}</td>
                            <td>{{ $a->check_in ? \Carbon\Carbon::parse($a->check_in)->format('H:i') : '-' }}</td>
                            <td>{{ $a->check_out ? \Carbon\Carbon::parse($a->check_out)->format('H:i') : '-' }}</td>
                            <td><span class="badge badge-soft-secondary">{{ $a->status }}</span></td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
