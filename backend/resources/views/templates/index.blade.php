@extends('layouts.app')

@section('content')
    <h1 class="h4 mb-3">Template Jadwal</h1>

    <div class="mb-3">
        <a href="{{ route('templates.create') }}" class="btn btn-primary">Tambah Template</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead>
            <tr>
                <th>Nama</th>
                <th>Tipe</th>
                <th>Deskripsi</th>
                <th>Detail</th>
                <th style="width: 130px;">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse($templates as $template)
                <tr>
                    <td>{{ $template->name }}</td>
                    <td>{{ $template->type }}</td>
                    <td>{{ $template->description }}</td>
                    <td>
                        @foreach($template->details as $detail)
                            <div>
                                <strong>{{ $detail->day_of_week }}:</strong>
                                @if($detail->is_off)
                                    Libur
                                @else
                                    {{ $detail->shift?->shift_name }}
                                    @if($detail->is_wfh)
                                        (WFH)
                                    @endif
                                @endif
                            </div>
                        @endforeach
                    </td>
                    <td>
                        <a href="{{ route('templates.edit', $template) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('templates.destroy', $template) }}" method="post" class="d-inline"
                              onsubmit="return confirm('Hapus template ini?');">
                            @csrf
                            @method('delete')
                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada template jadwal.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $templates->links() }}
@endsection

