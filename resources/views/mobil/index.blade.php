@extends('layouts.app')

@section('title', 'Manajemen Mobil')
@section('page_title', 'Manajemen Mobil')
@section('page_subtitle', 'Kelola data armada kendaraan perusahaan rental mobil')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Data Mobil Perusahaan</h2>
            <p>Daftar seluruh armada kendaraan yang tersedia dalam sistem</p>
        </div>
        <a href="{{ route('mobil.create') }}" class="btn">+ Tambah Mobil</a>
    </div>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Mobil</th>
                    <th>Nama Mobil</th>
                    <th>Merk</th>
                    <th>No Polisi</th>
                    <th>Tahun</th>
                    <th>Warna</th>
                    <th>Harga Sewa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mobils as $mobil)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $mobil->kode_mobil }}</strong></td>
                        <td>{{ $mobil->nama_mobil }}</td>
                        <td>{{ $mobil->merk }}</td>
                        <td>{{ $mobil->no_polisi }}</td>
                        <td>{{ $mobil->tahun }}</td>
                        <td>{{ $mobil->warna }}</td>
                        <td>Rp {{ number_format($mobil->harga_sewa, 0, ',', '.') }}</td>
                        <td>
                            @if($mobil->status == 'tersedia')
                                <span class="badge badge-green">Tersedia</span>
                            @elseif($mobil->status == 'disewa')
                                <span class="badge badge-blue">Disewa</span>
                            @elseif($mobil->status == 'servis')
                                <span class="badge badge-yellow">Servis</span>
                            @else
                                <span class="badge badge-gray">{{ $mobil->status }}</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('mobil.edit', $mobil->id) }}" class="btn btn-warning">Edit</a>

                            <form action="{{ route('mobil.destroy', $mobil->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus data mobil ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" style="text-align: center;">
                            Data mobil belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection