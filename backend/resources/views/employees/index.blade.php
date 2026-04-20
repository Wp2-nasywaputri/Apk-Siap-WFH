@extends('layouts.app')

@section('content')
    @php
        $isAdmin = auth()->check() && auth()->user()->isAdmin();
    @endphp

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Data Pegawai</h1>
        @if($isAdmin)
            <a href="{{ route('employees.create') }}" class="btn btn-primary">Tambah Pegawai</a>
        @endif
    </div>

    <form method="get" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari nama / NIP / NIK">
        </div>
        <div class="col-md-3">
            <select name="employee_type_id" class="form-select">
                <option value="">Semua Jenis</option>
                @foreach($types as $type)
                    <option value="{{ $type->id }}" @if(request('employee_type_id') == $type->id) selected @endif>{{ $type->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-outline-secondary w-100">Filter</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
            <tr>
                <th>Nama</th>
                <th>NIP</th>
                <th>NIK</th>
                <th>Jenis</th>
                <th>Golongan</th>
                <th>Unit Kerja</th>
                <th>Status</th>
                <th class="text-center" style="width: 200px;">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($employees as $employee)
                <tr>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->nip }}</td>
                    <td>{{ $employee->nik }}</td>
                    <td>{{ optional($employee->type)->name }}</td>
                    <td>{{ $employee->golongan }}</td>
                    <td>{{ $employee->work_unit }}</td>
                    <td>
                        @if($employee->status === 'active')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('employees.show', $employee) }}" class="btn btn-sm btn-info">Detail</a>
                        @if($isAdmin)
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-warning">Edit</a>
                            <a href="{{ route('employees.device', $employee) }}" class="btn btn-sm btn-secondary">Lokasi &amp; Perangkat</a>
                            <form action="{{ route('employees.destroy', $employee) }}" method="post" class="d-inline" onsubmit="return confirm('Hapus pegawai ini?');">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Belum ada data pegawai.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $employees->links() }}
@endsection
