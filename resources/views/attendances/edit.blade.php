@extends('layouts.velzon')

@section('title', 'Edit Absensi')
@section('page_heading', 'Edit Absensi')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('attendances.index') }}">Absensi</a></li>
    <li class="breadcrumb-item active">Edit</li>
@endsection
@section('toolbar_actions')
    <a href="{{ route('attendances.index', ['date' => $attendance->date->format('Y-m-d')]) }}" class="btn btn-soft-secondary btn-sm">Kembali</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <p class="text-muted mb-4">{{ $attendance->date->format('d/m/Y') }} - {{ $attendance->employee->employee_number }} {{ $attendance->employee->full_name }}</p>
        <form action="{{ route('attendances.update', $attendance) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Check In</label>
                    <input type="time" name="check_in" class="form-control" value="{{ old('check_in', $attendance->check_in ? \Carbon\Carbon::parse($attendance->check_in)->format('H:i') : '') }}"/>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Check Out</label>
                    <input type="time" name="check_out" class="form-control" value="{{ old('check_out', $attendance->check_out ? \Carbon\Carbon::parse($attendance->check_out)->format('H:i') : '') }}"/>
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label required">Status</label>
                <select name="status" class="form-select" required>
                    <option value="present" {{ old('status', $attendance->status) === 'present' ? 'selected' : '' }}>Hadir</option>
                    <option value="late" {{ old('status', $attendance->status) === 'late' ? 'selected' : '' }}>Terlambat</option>
                    <option value="absent" {{ old('status', $attendance->status) === 'absent' ? 'selected' : '' }}>Tidak Hadir</option>
                    <option value="leave" {{ old('status', $attendance->status) === 'leave' ? 'selected' : '' }}>Cuti</option>
                    <option value="sick" {{ old('status', $attendance->status) === 'sick' ? 'selected' : '' }}>Sakit</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label">Keterangan</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes', $attendance->notes) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
