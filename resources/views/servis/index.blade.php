@extends('layouts.app')

@section('title', 'Servis Kendaraan')
@section('page_title', 'Servis Kendaraan')
@section('page_subtitle', 'Kelola data perawatan dan servis kendaraan perusahaan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Data Servis Kendaraan</h2>
            <p>Daftar servis dan perawatan armada kendaraan perusahaan</p>
        </div>
        <a href="{{ route('servis.create') }}" class="btn">+ Tambah Servis</a>
    </div>

    <form action="{{ route('servis.index') }}" method="GET" style="margin-bottom: 18px;">
        <div style="display: flex; gap: 10px;">
            <input 
                type="text" 
                name="keyword" 
                value="{{ $keyword ?? '' }}"
                placeholder="Cari mobil, no polisi, jenis servis, bengkel, atau status..."
                style="margin-bottom: 0;"
            >
            <button type="submit" class="btn">Cari</button>
            <a href="{{ route('servis.index') }}" class="btn btn-light">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table-style-sample">
            <thead class="thead-style-sample">
                <tr>
                    <th>NO</th>
                    <th>MOBIL</th>
                    <th>NO POLISI</th>
                    <th>TANGGAL SERVIS</th>
                    <th>JENIS SERVIS</th>
                    <th>BENGKEL</th>
                    <th>BIAYA</th>
                    <th>STATUS</th>
                    <th>AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($servis as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $item->mobil->nama_mobil ?? '-' }}</strong></td>
                        <td>{{ $item->mobil->no_polisi ?? '-' }}</td>
                        <td>{{ date('d/m/Y', strtotime($item->tanggal_servis)) }}</td>
                        <td>{{ $item->jenis_servis }}</td>
                        <td>{{ $item->bengkel ?? '-' }}</td>
                        <td>Rp {{ number_format($item->biaya_servis, 0, ',', '.') }}</td>
                        <td>
                            @if($item->status_servis == 'proses')
                                <span class="badge badge-yellow">PROSES</span>
                            @elseif($item->status_servis == 'selesai')
                                <span class="badge badge-green">SELESAI</span>
                            @else
                                <span class="badge badge-red">DIBATALKAN</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('servis.show', $item->id) }}" class="btn btn-light">Detail</a>
                            <a href="{{ route('servis.edit', $item->id) }}" class="btn btn-warning">Edit</a>

                            <form action="{{ route('servis.destroy', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button 
                                    type="submit" 
                                    class="btn btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus data servis ini?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center;">
                            Data servis kendaraan belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection