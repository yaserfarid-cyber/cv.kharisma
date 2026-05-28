@extends('layouts.app')

@section('title', 'Paket Rental')
@section('page_title', 'Paket Rental')
@section('page_subtitle', 'Kelola paket harga dan durasi sewa kendaraan perusahaan')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Data Paket Rental</h2>
            <p>Daftar paket sewa kendaraan yang tersedia untuk pelanggan</p>
        </div>
        <a href="{{ route('paket.create') }}" class="btn">+ Tambah Paket</a>
    </div>

    <form action="{{ route('paket.index') }}" method="GET" style="margin-bottom: 18px;">
        <div style="display: flex; gap: 10px;">
            <input 
                type="text" 
                name="keyword" 
                value="{{ $keyword ?? '' }}"
                placeholder="Cari kode paket, nama paket, keterangan, atau status..."
                style="margin-bottom: 0;"
            >

            <button type="submit" class="btn">Cari</button>
            <a href="{{ route('paket.index') }}" class="btn btn-light">Reset</a>
        </div>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Paket</th>
                    <th>Nama Paket</th>
                    <th>Keterangan</th>
                    <th>Harga Satuan</th>
                    <th>Durasi</th>
                    <th>Status</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pakets as $paket)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $paket->kode_paket }}</strong></td>
                        <td>{{ $paket->nama_paket }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($paket->keterangan ?? '-', 45) }}</td>
                        <td>Rp {{ number_format($paket->harga_satuan, 0, ',', '.') }}</td>
                        <td>{{ $paket->durasi_bulan }} Bulan</td>
                        <td>
                            @if($paket->status == 'aktif')
                                <span class="badge badge-green">Aktif</span>
                            @else
                                <span class="badge badge-red">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>{{ $paket->created_at ? $paket->created_at->format('d/m/Y') : '-' }}</td>
                        <td>
                            <a href="{{ route('paket.show', $paket->id) }}" class="btn btn-light">Detail</a>
                            <a href="{{ route('paket.edit', $paket->id) }}" class="btn btn-warning">Edit</a>

                            <form action="{{ route('paket.destroy', $paket->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')

                                <button 
                                    type="submit" 
                                    class="btn btn-danger"
                                    onclick="return confirm('Yakin ingin menghapus paket rental ini?')"
                                >
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align: center;">
                            Data paket rental belum tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection