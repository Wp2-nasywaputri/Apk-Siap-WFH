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
                <th class="text-center" style="width: 180px;">Aksi</th>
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
                    <td colspan="5" class="text-center">Belum ada data user.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $users->links() }}
@endsection

