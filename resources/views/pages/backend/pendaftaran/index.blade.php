@extends('layouts.admin')

@section('content')
<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">Data Pendaftaran Acara</h1>

  <div class="card shadow mb-4">
    <div class="card-body table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>Nama Lengkap</th>
            <th>Nomor WA</th>
            <th>Jenis Kegiatan</th>
            <th>Deskripsi</th>
            <th>Status</th>
            <th>Aksi</th>

            {{-- <th>Waktu</th> --}}
          </tr>
        </thead>
        <tbody>
          @forelse($pendaftarans as $item)
            <tr>
              <td>{{ $item->nama_lengkap }}</td>
              <td>{{ $item->nomor_whatsapp }}</td>
              <td>{{ $item->kegiatan->nama ?? '-' }}</td>
              <td>{{ $item->deskripsi }}</td>
              <td>
        @if($item->status == 'pending')
            <span class="badge bg-warning">Pending</span>
        @else
            <span class="badge bg-success">ACC</span>
        @endif
    </td>
    <td>
        @if($item->status == 'pending')
            <a href="{{ route('pendaftaran.acc', $item->id) }}"
               class="btn btn-success btn-sm"
               onclick="return confirm('Yakin ACC pendaftaran ini?')">
               ACC
            </a>
        @endif

        <form action="{{ route('pendaftaran.destroy', $item->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="btn btn-danger btn-sm"
                    onclick="return confirm('Yakin ingin menghapus data ini?')">
                Hapus
            </button>
        </form>
    </td>

              {{-- <td>{{ $item->created_at->format('d-m-Y H:i') }}</td> --}}
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center">Belum ada data pendaftaran.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
