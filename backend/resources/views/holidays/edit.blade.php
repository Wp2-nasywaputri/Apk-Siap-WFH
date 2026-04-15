@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Edit Hari Libur</h1>

    <form method="post" action="{{ route('holidays.update', $holiday) }}" class="row g-3">
        @csrf
        @method('put')

        <div class="col-md-3">
            <label class="form-label">Tanggal</label>
            <input type="date" name="date" value="{{ old('date', $holiday->date->toDateString()) }}" class="form-control" required>
        </div>
        <div class="col-md-6">
            <label class="form-label">Keterangan</label>
            <input type="text" name="description" value="{{ old('description', $holiday->description) }}" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="form-label">Jenis</label>
            <select name="type" class="form-select" required>
                <option value="">Pilih Jenis</option>
                <option value="national" @if(old('type', $holiday->type) === 'national') selected @endif>Nasional</option>
                <option value="collective_leave" @if(old('type', $holiday->type) === 'collective_leave') selected @endif>Cuti Bersama</option>
                <option value="local" @if(old('type', $holiday->type) === 'local') selected @endif>Internal / Lokal</option>
            </select>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('holidays.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
@endsection
