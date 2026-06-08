@extends('layouts.user')

@section('title', 'Paket Rental')
@section('page_title', 'Paket Rental')
@section('page_subtitle', 'Pilih paket rental sesuai kebutuhan Anda')

@section('content')

<section class="hero">
    <h2>Paket Rental Fleksibel</h2>
    <p>
        Pilih paket rental berdasarkan kebutuhan Anda. Setiap paket memiliki durasi dan harga yang jelas,
        sehingga memudahkan Anda dalam menentukan pilihan sebelum melakukan pemesanan.
    </p>
</section>

<section class="section-card">
    <div class="section-header">
        <div>
            <h2>Daftar Paket Rental</h2>
            <p>Cari paket berdasarkan kode, nama paket, keterangan, atau status.</p>
        </div>

        <div class="result-badge">
            {{ $pakets->count() }} paket ditemukan
        </div>
    </div>

    <form action="{{ route('customer.paket.index') }}" method="GET" class="search-form">
        <input
            type="text"
            name="keyword"
            class="search-input"
            placeholder="Cari paket rental..."
            value="{{ request('keyword') }}"
        >

        <button type="submit" class="btn btn-blue">Cari</button>
        <a href="{{ route('customer.paket.index') }}" class="btn btn-light">Reset</a>
    </form>
</section>

@if($pakets->count() > 0)
    <section class="package-grid">
        @foreach($pakets as $paket)
            <div class="package-card">
                <span class="package-code">{{ $paket->kode_paket }}</span>

                <h3>{{ $paket->nama_paket }}</h3>

                <p>
                    {{ $paket->keterangan ?? 'Paket rental mobil dengan layanan terbaik dari Kharisma Jaya.' }}
                </p>

                <div class="price">
                    Rp {{ number_format($paket->harga_satuan, 0, ',', '.') }}
                </div>

                <div class="duration">
                    Durasi rental: <strong>{{ $paket->durasi_bulan }} bulan</strong>
                </div>

                @if($paket->status == 'aktif')
                    <span class="badge badge-green">Aktif</span>
                @else
                    <span class="badge badge-red">{{ $paket->status }}</span>
                @endif

                <div style="margin-top: 22px;">
                    <a href="{{ route('customer.mobil.index') }}" class="btn btn-green" style="width: 100%; text-align: center;">
                        Lihat Mobil
                    </a>
                </div>
            </div>
        @endforeach
    </section>
@else
    <div class="empty-state">
        <div class="icon">📦</div>
        <h3>Paket tidak ditemukan</h3>
        <p>Coba gunakan kata kunci lain untuk mencari paket rental.</p>
    </div>
@endif

@endsection