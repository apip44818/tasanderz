@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Manajemen Testimoni</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Profesi</th>
                <th>Pesan</th>
                <th>Rating</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($testimonis as $testimoni)
                <tr>
                    <td>{{ $testimoni->nama }}</td>
                    <td>{{ $testimoni->profesi }}</td>
                    <td>{{ $testimoni->pesan }}</td>
                    <td>{{ $testimoni->rating }} Bintang</td>
                    <td>
                        @if($testimoni->status == 'approved')
                            <span class="badge bg-success text-white">Approved</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                    <td class="d-flex gap-2">
                        @if($testimoni->status != 'approved')
                            <form action="{{ route('testimoni.approve', $testimoni->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <button class="btn btn-sm btn-success">ACC</button>
                            </form>
                        @else
                            <span class="text-muted">Sudah ACC</span>
                        @endif

                        <form action="{{ route('testimoni.destroy', $testimoni->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus testimoni ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
