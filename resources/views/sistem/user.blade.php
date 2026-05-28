@extends('layouts.app')

@section('title', 'Manajemen User')
@section('page_title', 'Manajemen User')
@section('page_subtitle', 'Kelola akun pengguna sistem rental mobil')

@section('content')

<div class="card">
    <div class="card-header">
        <div>
            <h2>Data User</h2>
            <p>Daftar akun admin, owner, karyawan, dan customer</p>
        </div>
    </div>

    <form action="{{ route('manajemen-user.index') }}" method="GET" class="search-form">
        <input type="text" name="keyword" value="{{ $keyword ?? '' }}" placeholder="Cari nama, email, role, atau status...">
        <button type="submit">Cari</button>
        <a href="{{ route('manajemen-user.index') }}" class="btn-reset">Reset</a>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama User</th>
                    <th>Email</th>
                    <th>No HP</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Login Terakhir</th>
                </tr>
            </thead>

            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->no_hp ?? '-' }}</td>
                        <td>
                            <span class="badge role">
                                {{ strtoupper($user->role ?? '-') }}
                            </span>
                        </td>
                        <td>
                            <span class="badge status">
                                {{ strtoupper($user->status ?? '-') }}
                            </span>
                        </td>
                        <td>{{ $user->last_login_at ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center;">Belum ada data user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .search-form {
        display: flex;
        gap: 12px;
        margin: 20px 0;
    }

    .search-form input {
        flex: 1;
        padding: 14px;
        border: 1px solid #d1d5db;
        border-radius: 12px;
    }

    .search-form button,
    .btn-reset {
        padding: 12px 18px;
        border-radius: 12px;
        border: none;
        background: #2563eb;
        color: white;
        cursor: pointer;
        text-decoration: none;
        font-weight: 600;
    }

    .btn-reset {
        background: #e5e7eb;
        color: #111827;
    }

    .badge {
        padding: 6px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: bold;
    }

    .role {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status {
        background: #dcfce7;
        color: #166534;
    }
</style>

@endsection