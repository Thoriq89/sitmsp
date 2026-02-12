@extends('layouts.velzon')

@section('title', 'Absensi')
@section('page_heading', 'Absensi')
@section('breadcrumb')
    <li class="breadcrumb-item active">Absensi</li>
@endsection
@section('toolbar_actions')
    <form action="{{ route('attendances.index') }}" method="GET" class="d-flex gap-2 align-items-center me-2">
        <input type="date" name="date" class="form-control form-control-sm" style="width:160px" value="{{ $date->format('Y-m-d') }}"/>
        <button type="submit" class="btn btn-soft-secondary btn-sm">Lihat</button>
    </form>
    <a href="{{ route('attendances.create', ['date' => $date->format('Y-m-d')]) }}" class="btn btn-primary btn-sm"><i class="ri-add-line align-middle me-1"></i> Input Absensi</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-nowrap align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="min-w-80px">NIK</th>
                        <th class="min-w-150px">Nama</th>
                        <th class="min-w-120px">Departemen</th>
                        <th class="min-w-80px">Check In</th>
                        <th class="min-w-80px">Check Out</th>
                        <th class="min-w-80px">Status</th>
                        <th class="min-w-150px">Keterangan</th>
                        <th class="min-w-120px text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($attendances as $a)
                    <tr>
                        <td><span class="fw-medium">{{ $a->employee->employee_number }}</span></td>
                        <td>{{ $a->employee->full_name }}</td>
                        <td>{{ $a->employee->department?->name ?? '-' }}</td>
                        <td>{{ $a->check_in ? \Carbon\Carbon::parse($a->check_in)->format('H:i') : '-' }}</td>
                        <td>{{ $a->check_out ? \Carbon\Carbon::parse($a->check_out)->format('H:i') : '-' }}</td>
                        <td><span class="badge badge-soft-{{ $a->status === 'present' ? 'success' : ($a->status === 'late' ? 'warning' : 'secondary') }}">{{ $a->status }}</span></td>
                        <td>{{ Str::limit($a->notes, 30) }}</td>
                        <td class="text-end">
                            <a href="{{ route('attendances.edit', $a) }}" class="btn btn-sm btn-soft-info me-1">Edit</a>
                            <form action="{{ route('attendances.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus absensi ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-soft-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada data absensi untuk tanggal ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($attendances->hasPages())
        <div class="d-flex justify-content-end mt-3">{{ $attendances->links() }}</div>
        @endif
    </div>
</div>
@endsection
