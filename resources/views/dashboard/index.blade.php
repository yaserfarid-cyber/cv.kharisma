@extends('layouts.app')

@section('title', 'Dashboard Perusahaan Rental Mobil')
@section('page_title', 'Dashboard Perusahaan')
@section('page_subtitle', 'Ringkasan operasional, transaksi, pendapatan, dan status kendaraan')

@section('content')

<div class="stat-grid">

    <div class="stat-card">
        <div class="icon">🚗</div>
        <h3>Total Armada Mobil</h3>
        <p>{{ $jumlahMobil }}</p>
        <span>Seluruh kendaraan perusahaan</span>
    </div>

    <div class="stat-card">
        <div class="icon">👥</div>
        <h3>Total Pelanggan</h3>
        <p>{{ $jumlahPelanggan }}</p>
        <span>Data pelanggan terdaftar</span>
    </div>

    <div class="stat-card">
        <div class="icon">🧾</div>
        <h3>Total Transaksi</h3>
        <p>{{ $jumlahTransaksi }}</p>
        <span>Semua transaksi rental</span>
    </div>

    <div class="stat-card">
        <div class="icon">💰</div>
        <h3>Total Pendapatan</h3>
        <p>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
        <span>Akumulasi seluruh transaksi</span>
    </div>

</div>

<div class="stat-grid">

    <div class="stat-card">
        <div class="icon">✅</div>
        <h3>Mobil Tersedia</h3>
        <p>{{ $mobilTersedia }}</p>
        <span>Siap untuk disewakan</span>
    </div>

    <div class="stat-card">
        <div class="icon">🔑</div>
        <h3>Mobil Disewa</h3>
        <p>{{ $mobilDisewa }}</p>
        <span>Sedang digunakan pelanggan</span>
    </div>

    <div class="stat-card">
        <div class="icon">🛠️</div>
        <h3>Mobil Servis</h3>
        <p>{{ $mobilServis }}</p>
        <span>Dalam perawatan kendaraan</span>
    </div>

    <div class="stat-card">
        <div class="icon">📅</div>
        <h3>Pendapatan Bulan Ini</h3>
        <p>Rp {{ number_format($pendapatanBulanIni ?? 0, 0, ',', '.') }}</p>
        <span>Periode {{ date('F Y') }}</span>
    </div>

</div>

<div class="section-grid">

    <div class="card">
        <div class="card-header">
            <div>
                <h2>Transaksi Rental Terbaru</h2>
                <p>Daftar transaksi terakhir yang masuk ke sistem</p>
            </div>
            <a href="{{ route('transaksi.index') }}" class="btn btn-light">Lihat Semua</a>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Mobil</th>
                        <th>No Polisi</th>
                        <th>Paket</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transaksiTerbaru as $trx)
                        <tr>
                            <td><strong>{{ $trx->kode_transaksi }}</strong></td>
                            <td>{{ date('d/m/Y', strtotime($trx->tanggal_transaksi)) }}</td>
                            <td>{{ $trx->nama_pelanggan }}</td>
                            <td>{{ $trx->nama_mobil }}</td>
                            <td>{{ $trx->no_polisi }}</td>
                            <td>{{ $trx->kode_paket }}</td>
                            <td>Rp {{ number_format($trx->total, 0, ',', '.') }}</td>
                            <td>
                                @if($trx->status_transaksi == 'berjalan')
                                    <span class="badge badge-blue">Berjalan</span>
                                @elseif($trx->status_transaksi == 'selesai')
                                    <span class="badge badge-green">Selesai</span>
                                @elseif($trx->status_transaksi == 'batal')
                                    <span class="badge badge-red">Batal</span>
                                @else
                                    <span class="badge badge-gray">{{ $trx->status_transaksi }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center;">Belum ada transaksi rental.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2>Status Operasional</h2>
                    <p>Ringkasan kondisi bisnis rental</p>
                </div>
            </div>

            @php
                $totalMobilAman = $jumlahMobil > 0 ? $jumlahMobil : 1;
                $persenTersedia = ($mobilTersedia / $totalMobilAman) * 100;
                $persenDisewa = ($mobilDisewa / $totalMobilAman) * 100;
                $persenServis = ($mobilServis / $totalMobilAman) * 100;
            @endphp

            <div class="progress-box">
                <div class="progress-label">
                    <span>Mobil Tersedia</span>
                    <strong>{{ round($persenTersedia) }}%</strong>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ $persenTersedia }}%"></div>
                </div>
            </div>

            <div class="progress-box">
                <div class="progress-label">
                    <span>Mobil Disewa</span>
                    <strong>{{ round($persenDisewa) }}%</strong>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ $persenDisewa }}%"></div>
                </div>
            </div>

            <div class="progress-box">
                <div class="progress-label">
                    <span>Mobil Servis</span>
                    <strong>{{ round($persenServis) }}%</strong>
                </div>
                <div class="progress">
                    <div class="progress-bar" style="width: {{ $persenServis }}%"></div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div>
                    <h2>Akses Cepat</h2>
                    <p>Menu operasional harian</p>
                </div>
            </div>

            <div class="quick-menu">
                <a href="{{ route('transaksi.create') }}">
                    <span>Tambah Transaksi Rental</span>
                    <strong>→</strong>
                </a>

                <a href="{{ route('mobil.create') }}">
                    <span>Tambah Data Mobil</span>
                    <strong>→</strong>
                </a>

                <a href="{{ route('pelanggan.create') }}">
                    <span>Tambah Pelanggan</span>
                    <strong>→</strong>
                </a>

                <a href="{{ route('laporan.index') }}">
                    <span>Lihat Laporan Rental</span>
                    <strong>→</strong>
                </a>
            </div>
        </div>

    </div>

</div>

<div class="stat-grid">

    <div class="stat-card">
        <div class="icon">🔵</div>
        <h3>Transaksi Berjalan</h3>
        <p>{{ $transaksiBerjalan }}</p>
        <span>Rental yang masih aktif</span>
    </div>

    <div class="stat-card">
        <div class="icon">🟢</div>
        <h3>Transaksi Selesai</h3>
        <p>{{ $transaksiSelesai }}</p>
        <span>Rental sudah selesai</span>
    </div>

    <div class="stat-card">
        <div class="icon">🔴</div>
        <h3>Transaksi Batal</h3>
        <p>{{ $transaksiBatal }}</p>
        <span>Transaksi dibatalkan</span>
    </div>

    <div class="stat-card">
        <div class="icon">⚠️</div>
        <h3>Total Denda</h3>
        <p>Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</p>
        <span>Denda keterlambatan/kerusakan</span>
    </div>

</div>

@endsection