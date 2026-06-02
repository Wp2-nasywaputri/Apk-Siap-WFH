@extends('layouts.app')

@php
    use Illuminate\Support\Str;
@endphp

@section('content')
    @php
        $user = auth()->user();
        $isAdmin = $user && $user->isAdmin();
        $isSuperAdmin = $user && $user->isSuperAdmin();
    @endphp
    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h4 mb-0">Rekap Absensi</h1>
        @if($isSuperAdmin)
            <a href="{{ route('attendances.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg"></i> Tambah Absen Manual (IOS)
            </a>
        @endif
    </div>

    <form method="get" class="row g-2 mb-3">
        <div class="col-md-3">
            @if($isAdmin)
                <select name="employee_id" class="form-select">
                    <option value="">Semua Pegawai</option>
                    @foreach($employees as $employee)
                        <option value="{{ $employee->id }}" @if(request('employee_id') == $employee->id) selected @endif>{{ $employee->name }}</option>
                    @endforeach
                </select>
            @else
                <input type="text" class="form-control"
                       value="{{ optional($selfEmployee)->name ?? 'Tidak ada data pegawai' }}"
                       disabled>
            @endif
        </div>
        <div class="col-md-2">
            <input type="date" name="from" value="{{ request('from') }}" class="form-control" placeholder="Dari">
        </div>
        <div class="col-md-2">
            <input type="date" name="to" value="{{ request('to') }}" class="form-control" placeholder="Sampai">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-outline-secondary w-100">Filter</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pegawai</th>
                <th>Metode</th>
                <th>Masuk</th>
                <th>Pulang</th>
                <th>Status</th>
                <th>Foto Masuk</th>
                <th>Foto Pulang</th>
                <th>Laporan WFH</th>
                @if($isSuperAdmin)
                    <th class="text-center" style="width: 140px;">Aksi</th>
                @endif
            </tr>
            </thead>
            <tbody>
            @forelse($attendances as $attendance)
                <tr>
                    <td>{{ $attendance->date }}</td>
                    <td>{{ optional($attendance->employee)->name }}</td>
                    <td>{{ $attendance->method }}</td>
                    <td>{{ optional($attendance->check_in)->format('H:i') }}</td>
                    <td>{{ optional($attendance->check_out)->format('H:i') }}</td>
                    <td>
                        @php
                            $employee = $attendance->employee;
                            $statusBadgeClass = 'bg-success';
                            $statusLabel = 'Hadir';

                            if ($attendance->status === 'late') {
                                $statusBadgeClass = 'bg-warning text-dark';
                                $statusLabel = 'Terlambat';
                            } elseif ($attendance->status === 'absent') {
                                $statusBadgeClass = 'bg-danger';
                                $statusLabel = 'Alpa';
                            } else {
                                // Specific coloring for SECURITY and PRAMUSAJI
                                if ($employee) {
                                    if ($employee->isSecurity()) {
                                        $statusBadgeClass = 'bg-primary'; // Blue
                                    } elseif ($employee->isPramubakti()) {
                                        $statusBadgeClass = 'bg-info text-white'; // Teal/Purple like
                                        // Use custom style for purple if needed
                                    }
                                }
                            }
                        @endphp
                        
                        @if($employee && $employee->isPramubakti() && $attendance->status === 'present')
                            <span class="badge" style="background-color: #6f42c1;">Hadir</span>
                        @else
                            <span class="badge {{ $statusBadgeClass }}">{{ $statusLabel }}</span>
                        @endif
                    </td>
                    <td>
                        @php $notes = $attendance->notes; @endphp
                        @if($notes)
                            @php
                                $looksLikePath = is_string($notes) && Str::contains($notes, '/');
                                $ext = $looksLikePath ? strtolower(pathinfo($notes, PATHINFO_EXTENSION)) : '';
                                $isImage = $looksLikePath && in_array($ext, ['jpg','jpeg','png','gif','webp']);
                            @endphp
                            @if($looksLikePath)
                                @if($isImage)
                                    <a href="{{ asset('storage/' . $notes) }}" target="_blank">
                                        <img src="{{ asset('storage/' . $notes) }}" alt="Foto masuk"
                                             style="max-width: 80px; max-height: 80px; object-fit: cover;">
                                    </a>
                                @else
                                    <a href="{{ asset('storage/' . $notes) }}" target="_blank">
                                        {{ basename($notes) }}
                                    </a>
                                @endif
                            @else
                                {{ $notes }}
                            @endif
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @php $selfieOut = $attendance->selfie_path_out; @endphp
                        @if($selfieOut)
                            <a href="{{ asset('storage/' . $selfieOut) }}" target="_blank">
                                <img src="{{ asset('storage/' . $selfieOut) }}" alt="Foto pulang"
                                     style="max-width: 80px; max-height: 80px; object-fit: cover;">
                            </a>
                        @else
                            -
                        @endif
                    </td>
                    <td>
                        @php $reportPath = $attendance->wfh_report_path; @endphp
                        @if($reportPath)
                            <a href="{{ asset('storage/' . $reportPath) }}" target="_blank">
                                {{ basename($reportPath) }}
                            </a>
                        @else
                            -
                        @endif
                        @if($user && ($isAdmin || $selfEmployee))
                            @php $inputId = 'wfh_report_' . $attendance->id; @endphp
                            <form method="post"
                                  action="{{ route('attendances.wfh_report.upload', $attendance) }}"
                                  enctype="multipart/form-data"
                                  class="mt-2">
                                @csrf
                                <input type="file"
                                       name="wfh_report"
                                       id="{{ $inputId }}"
                                       class="d-none"
                                       accept=".pdf,.doc,.docx,.xls,.xlsx"
                                       onchange="this.form.submit()">
                                <label for="{{ $inputId }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-upload"></i> {{ $reportPath ? 'Ganti' : 'Upload' }}
                                </label>
                            </form>
                        @endif
                    </td>
                    @if($isSuperAdmin)
                        <td class="text-center">
                            <a href="{{ route('attendances.edit', $attendance) }}" class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>
                            <form action="{{ route('attendances.destroy', $attendance) }}"
                                  method="post"
                                  class="d-inline"
                                  onsubmit="return confirm('Hapus data absensi ini?');">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $isSuperAdmin ? 10 : 9 }}" class="text-center">Belum ada data absensi.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $attendances->links() }}
@endsection
