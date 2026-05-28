@extends('layouts.app')

@section('title', 'Pengaturan')
@section('page_title', 'Pengaturan Sistem')
@section('page_subtitle', 'Informasi ringkas konfigurasi sistem rental mobil')

@section('content')

<div class="stat-grid">
    <div class="stat-card">
        <div class="icon">🚗</div>
        <h3>Total Mobil</h3>
        <p>{{ $jumlahMobil }}</p>
        <span>Data armada kendaraan</span>
    </div>

    <div class="stat-card">
        <div class="icon">👥</div>
        <h3>Total Pelanggan</h3>
        <p>{{ $jumlahPelanggan }}</p>
        <span>Data pelanggan rental</span>
    </div>

    <div class="stat-card">
        <div class="icon">🧾</div>
        <h3>Total Transaksi</h3>
        <p>{{ $jumlahTransaksi }}</p>
        <span>Data transaksi rental</span>
    </div>

    <div class="stat-card">
        <div class="icon">👤</div>
        <h3>Total User</h3>
        <p>{{ $jumlahUser }}</p>
        <span>Akun pengguna sistem</span>
    </div>
</div>

<div class="card" style="margin-top: 24px;">
    <div class="card-header">
        <div>
            <h2>Informasi Sistem</h2>
            <p>Pengaturan dasar sistem rental mobil</p>
        </div>
    </div>

    <div class="setting-list">
        <div class="setting-item">
            <strong>Nama Aplikasi</strong>
            <span>Kharisma Jaya Rental Mobil</span>
        </div>

        <div class="setting-item">
            <strong>Mode Aplikasi</strong>
            <span>Local Development</span>
        </div>

        <div class="setting-item">
            <strong>Database</strong>
            <span>rental_mobil</span>
        </div>

        <div class="setting-item">
            <strong>Status Sistem</strong>
            <span class="badge">Aktif</span>
        </div>
    </div>
</div>

<style>
    .setting-list {
        margin-top: 20px;
    }

    .setting-item {
        display: flex;
        justify-content: space-between;
        padding: 16px 0;
        border-bottom: 1px solid #e5e7eb;
        color: #334155;
    }

    .setting-item strong {
        color: #0f172a;
    }

    .badge {
        background: #dcfce7;
        color: #166534;
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: bold;
    }
</style>

@endsection