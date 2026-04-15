@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Edit Template Jadwal</h1>

    <form method="post" action="{{ route('templates.update', $template) }}" class="row g-3">
        @csrf
        @method('put')

        <div class="col-md-4">
            <label class="form-label">Nama Template</label>
            <input type="text" name="name" value="{{ old('name', $template->name) }}" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Tipe</label>
            <select name="type" class="form-select" required>
                <option value="ASN" @if(old('type', $template->type) === 'ASN') selected @endif>ASN</option>
                <option value="NON ASN" @if(old('type', $template->type) === 'NON ASN') selected @endif>NON ASN</option>
            </select>
        </div>
        <div class="col-md-5">
            <label class="form-label">Deskripsi</label>
            <input type="text" name="description" value="{{ old('description', $template->description) }}" class="form-control">
        </div>

        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    Jadwal Per Hari
                </div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Shift</th>
                            <th>WFH</th>
                            <th>Libur</th>
                        </tr>
                        </thead>
                        <tbody>
                        @php
                            $daysList = [
                                'Monday' => 'Senin',
                                'Tuesday' => 'Selasa',
                                'Wednesday' => 'Rabu',
                                'Thursday' => 'Kamis',
                                'Friday' => 'Jumat',
                                'Saturday' => 'Sabtu',
                                'Sunday' => 'Minggu',
                            ];
                        @endphp
                        @foreach($daysList as $dayKey => $dayLabel)
                            @php
                                $detail = $details->get($dayKey);
                            @endphp
                            <tr>
                                <td>{{ $dayLabel }}</td>
                                <td>
                                    <select name="days[{{ $dayKey }}][shift_id]" class="form-select">
                                        <option value="">-</option>
                                        @foreach($shifts as $shift)
                                            <option value="{{ $shift->id }}"
                                                @if(optional($detail)->shift_id == $shift->id) selected @endif>
                                                {{ $shift->shift_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" name="days[{{ $dayKey }}][is_wfh]" value="1"
                                           @if(optional($detail)->is_wfh) checked @endif>
                                </td>
                                <td class="text-center">
                                    <input type="checkbox" name="days[{{ $dayKey }}][is_off]" value="1"
                                           @if(optional($detail)->is_off) checked @endif>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('templates.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection
