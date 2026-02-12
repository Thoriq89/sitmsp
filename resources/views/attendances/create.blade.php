@extends('layouts.velzon')

@section('title', 'Input Absensi')
@section('page_heading', 'Input Absensi')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('attendances.index') }}">Absensi</a></li>
    <li class="breadcrumb-item active">{{ $date->format('d/m/Y') }}</li>
@endsection
@section('toolbar_actions')
    <a href="{{ route('attendances.index', ['date' => $date->format('Y-m-d')]) }}" class="btn btn-soft-secondary btn-sm">Kembali</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <form action="{{ route('attendances.store') }}" method="POST">
            @csrf
            <input type="hidden" name="date" value="{{ $date->format('Y-m-d') }}"/>
            <div class="mb-3">
                <label class="form-label required">Karyawan</label>
                <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Karyawan --</option>
                    @foreach($employees as $e)
                        <option value="{{ $e->id }}" {{ old('employee_id') == $e->id ? 'selected' : '' }}>{{ $e->employee_number }} - {{ $e->full_name }}</option>
                    @endforeach
                </select>
                @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Check In</label>
                    <input type="time" name="check_in" class="form-control" value="{{ old('check_in') }}"/>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Check Out</label>
                    <input type="time" name="check_out" class="form-control" value="{{ old('check_out') }}"/>
                </div>
            </div>
            <div class="mb-3 mt-3">
                <label class="form-label required">Status</label>
                <select name="status" class="form-select" required>
                    <option value="present" {{ old('status', 'present') === 'present' ? 'selected' : '' }}>Hadir</option>
                    <option value="late" {{ old('status') === 'late' ? 'selected' : '' }}>Terlambat</option>
                    <option value="absent" {{ old('status') === 'absent' ? 'selected' : '' }}>Tidak Hadir</option>
                    <option value="leave" {{ old('status') === 'leave' ? 'selected' : '' }}>Cuti</option>
                    <option value="sick" {{ old('status') === 'sick' ? 'selected' : '' }}>Sakit</option>
                </select>
            </div>
            <div class="mb-4">
                <label class="form-label">Keterangan</label>
                <textarea name="notes" class="form-control" rows="2">{{ old('notes') }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
        </form>
    </div>
</div>
@endsection
