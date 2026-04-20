@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Manajemen Users</h1>
    </div>

    @if(session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <div class="card mb-3">
        <div class="card-header">
            Tambah User Baru
        </div>
        <div class="card-body">
            <form method="post" action="{{ route('users.store') }}" class="row g-2 align-items-end">
                @csrf
                <div class="col-md-3">
                    <label class="form-label">Pegawai (Opsional)</label>
                    <select id="selectEmployee" class="form-select">
                        <option value="">(Tidak pilih pegawai)</option>
                        @foreach($employeesForSelect as $emp)
                            <option value="{{ $emp->nip }}"
                                    data-name="{{ $emp->name }}"
                                    data-email="{{ $emp->email }}">
                                {{ $emp->name }} @if($emp->nip) ({{ $emp->nip }}) @endif
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Jika memilih pegawai, username bisa otomatis diisi NIP@wfh.local.</small>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Nama User</label>
                    <input type="text" name="name" id="inputName" value="{{ old('name') }}" class="form-control" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Username (Email)</label>
                    <input type="email" name="email" id="inputEmail" value="{{ old('email') }}" class="form-control" required>
                    <small class="text-muted">Untuk akun NIP, akan otomatis diisi seperti NIP@wfh.local.</small>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tipe User</label>
                    <select name="user_type" class="form-select" required>
                        <option value="employee" @if(old('user_type') === 'employee') selected @endif>employee</option>
                        <option value="admin" @if(old('user_type') === 'admin') selected @endif>admin</option>
                        <option value="superadmin" @if(old('user_type') === 'superadmin') selected @endif>superadmin</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Password Awal</label>
                    <input type="text" class="form-control" value="123" disabled>
                    <small class="text-muted">User wajib ganti setelah login.</small>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Simpan User</button>
                </div>
            </form>
        </div>
    </div>

    <form method="get" class="row g-2 mb-3">
        <div class="col-md-4">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   class="form-control"
                   placeholder="Cari nama / email">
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
                <th>Email (Username)</th>
                <th>NIP</th>
                <th>NIK</th>
                <th>Tipe User</th>
                <th class="text-center" style="width: 220px;">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($users as $user)
                @php
                    $employee = $employeesByEmail[$user->email] ?? null;
                @endphp
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $employee?->nip }}</td>
                    <td>{{ $employee?->nik }}</td>
                    <td>
                        <form action="{{ route('users.update', $user) }}" method="post" class="d-flex align-items-center gap-1">
                            @csrf
                            @method('patch')
                            <select name="user_type" class="form-select form-select-sm">
                                <option value="employee" @if($user->user_type === 'employee') selected @endif>employee</option>
                                <option value="admin" @if($user->user_type === 'admin') selected @endif>admin</option>
                                <option value="superadmin" @if($user->user_type === 'superadmin') selected @endif>superadmin</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-outline-primary">Simpan</button>
                        </form>
                    </td>
                    <td class="text-center">
                        <form action="{{ route('users.reset-password', $user) }}"
                              method="post"
                              class="d-inline"
                              onsubmit="return confirm('Reset password user ini menjadi 123?');">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-warning">
                                Reset Password 123
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data user.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const selectEmployee = document.getElementById('selectEmployee');
            const inputName = document.getElementById('inputName');
            const inputEmail = document.getElementById('inputEmail');

            if (!selectEmployee || !inputName || !inputEmail) return;

            selectEmployee.addEventListener('change', function () {
                const selected = this.options[this.selectedIndex];
                const nip = selected.value;
                const name = selected.getAttribute('data-name');

                if (nip) {
                    if (!inputName.value) {
                        inputName.value = name || '';
                    }
                    inputEmail.value = nip + '@wfh.local';
                }
            });
        });
    </script>
@endsection
