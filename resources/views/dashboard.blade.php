@extends('layouts.velzon')

@section('title', 'Dashboard')
@section('page_heading', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Total Karyawan</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $totalEmployees }}">{{ $totalEmployees }}</span></h4>
                        <a href="{{ route('employees.index') }}" class="text-decoration-underline text-muted">Lihat karyawan</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-soft-primary rounded fs-3">
                            <i class="ri-team-line text-primary"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Departemen</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $totalDepartments }}">{{ $totalDepartments }}</span></h4>
                        <a href="{{ route('departments.index') }}" class="text-decoration-underline text-muted">Lihat departemen</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-soft-info rounded fs-3">
                            <i class="ri-building-line text-info"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Hadir Hari Ini</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $presentToday }}">{{ $presentToday }}</span></h4>
                        <a href="{{ route('attendances.index') }}" class="text-decoration-underline text-muted">Lihat absensi</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-soft-success rounded fs-3">
                            <i class="ri-calendar-check-line text-success"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1 overflow-hidden">
                        <p class="text-uppercase fw-medium text-muted text-truncate mb-0">Cuti Pending</p>
                    </div>
                </div>
                <div class="d-flex align-items-end justify-content-between mt-4">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="{{ $pendingLeaves }}">{{ $pendingLeaves }}</span></h4>
                        <a href="{{ route('leaves.index') }}" class="text-decoration-underline text-muted">Lihat cuti</a>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-soft-warning rounded fs-3">
                            <i class="ri-calendar-event-line text-warning"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Karyawan Terbaru</h4>
                <div class="flex-shrink-0">
                    <a href="{{ route('employees.index') }}" class="btn btn-soft-primary btn-sm">Semua Karyawan</a>
                </div>
            </div>
            <div class="card-body">
                @if($recentEmployees->isEmpty())
                    <p class="text-muted mb-0">Belum ada data karyawan.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-nowrap align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="min-w-120px">NIK</th>
                                    <th class="min-w-150px">Nama</th>
                                    <th class="min-w-120px">Departemen</th>
                                    <th class="min-w-100px">Posisi</th>
                                    <th class="min-w-80px">Status</th>
                                    <th class="min-w-80px text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentEmployees as $emp)
                                <tr>
                                    <td><span class="fw-medium">{{ $emp->employee_number }}</span></td>
                                    <td>{{ $emp->full_name }}</td>
                                    <td>{{ $emp->department?->name ?? '-' }}</td>
                                    <td>{{ $emp->position ?? '-' }}</td>
                                    <td><span class="badge badge-soft-{{ $emp->status === 'active' ? 'success' : 'secondary' }}">{{ $emp->status }}</span></td>
                                    <td class="text-end"><a href="{{ route('employees.show', $emp) }}" class="btn btn-sm btn-soft-primary">Detail</a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
