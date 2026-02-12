@extends('layouts.velzon')

@section('title', 'Departemen')
@section('page_heading', 'Departemen')
@section('breadcrumb')
    <li class="breadcrumb-item active">Departemen</li>
@endsection
@section('toolbar_actions')
    <a href="{{ route('departments.create') }}" class="btn btn-primary btn-sm"><i class="ri-add-line align-middle me-1"></i> Tambah Departemen</a>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-nowrap align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="min-w-80px">Kode</th>
                        <th class="min-w-150px">Nama</th>
                        <th class="min-w-120px">Parent</th>
                        <th class="min-w-80px">Jumlah Karyawan</th>
                        <th class="min-w-80px">Status</th>
                        <th class="min-w-120px text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($departments as $d)
                    <tr>
                        <td>{{ $d->code ?? '-' }}</td>
                        <td><span class="fw-medium">{{ $d->name }}</span></td>
                        <td>{{ $d->parent?->name ?? '-' }}</td>
                        <td>{{ $d->employees_count }}</td>
                        <td><span class="badge badge-soft-{{ $d->is_active ? 'success' : 'secondary' }}">{{ $d->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('departments.edit', $d) }}" class="btn btn-sm btn-soft-info">Edit</a>
                            <form action="{{ route('departments.destroy', $d) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus departemen ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-soft-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data departemen.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($departments->hasPages())
        <div class="d-flex justify-content-end mt-3">{{ $departments->links() }}</div>
        @endif
    </div>
</div>
@endsection
