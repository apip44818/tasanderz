@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Data Registrasi Pengguna</h2>

    <a href="{{ route('registrasi.create') }}" class="btn btn-primary mb-3">+ Tambah Registrasi</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nama</th>
                <th>No WA</th>
                <th>Jenis Kegiatan</th>
                <th>Tanggal Pengajuan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $item)
                <tr>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->no_wa }}</td>
                    <td>{{ $item->jenis_kegiatan }}</td>
                    <td>{{ $item->tgl_pengajuan }}</td>
                    <td>{{ $item->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">Belum ada data registrasi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
