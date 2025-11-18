@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('styles')
    .navbar-brand {
        font-size: 1.4rem;
        letter-spacing: 0.5px;
        font-weight: 700;
    }

    nav.navbar {
        background-color: #dc3545 !important;
    }

    .nav-link {
        color: #fff !important;
        font-weight: 500;
    }

    .nav-link:hover {
        text-decoration: underline;
    }

    .card {
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
    }

    .btn-danger {
        border-radius: 8px;
    }

    .dashboard-title {
        font-weight: 700;
        font-size: 1.8rem;
        color: #dc3545;
    }
@endsection

@section('navbar')
<nav class="navbar navbar-expand-lg navbar-dark bg-danger shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('admin.dashboard') }}">Admin Panel</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('jobs.index') }}" class="nav-link {{ request()->routeIs('jobs.*') ? 'active' : '' }}">
                        Kelola Lowongan
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('applicants.index') }}" class="nav-link {{ request()->routeIs('applicants.*') ? 'active' : '' }}">
                        Data Pelamar
                    </a>
                </li>
            </ul>

            <div class="d-flex align-items-center">
                <span class="text-white me-3 fw-semibold">
                    {{ Auth::user()->name }} (Admin)
                </span>
                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm fw-semibold">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>
@endsection

@section('content')
<div class="card shadow-lg border-0 p-4">
    <h3 class="text-center dashboard-title mb-3">Selamat Datang di Dashboard Admin</h3>
    <p class="text-center text-muted mb-4">
        Anda login sebagai <b>Administrator</b>.  
        Gunakan panel ini untuk mengelola lowongan pekerjaan dan data pelamar.
    </p>

    <div class="row text-center mt-4">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-danger">Kelola Lowongan</h5>
                    <p class="card-text text-muted">Tambah, edit, atau hapus lowongan pekerjaan.</p>
                    <a href="{{ route('jobs.index') }}" class="btn btn-danger px-4">Buka</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-danger">Data Pelamar</h5>
                    <p class="card-text text-muted">Lihat dan kelola data pelamar kerja.</p>
                    <a href="{{ route('applicants.index') }}" class="btn btn-danger px-4">Buka</a>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h5 class="card-title fw-bold text-danger">Laporan</h5>
                    <p class="card-text text-muted">Pantau statistik lowongan dan pelamar.</p>
                    <a href="#" class="btn btn-danger px-4">Buka</a>
                </div>
            </div>
        </div>
    </div>
  @php
    $notifications = $notifications ?? collect();
@endphp

@forelse ($notifications as $notif)
    <div class="alert alert-info">
        {{ $notif->data['message'] ?? 'Tidak ada pesan' }} <br>
        <small>Pelamar: {{ $notif->data['user_name'] ?? '-' }}</small><br>
        <small>Lowongan: {{ $notif->data['job_title'] ?? '-' }}</small><br>
        @if(!empty($notif->data['cv']))
            <a href="{{ url('/storage/' . $notif->data['cv']) }}" target="_blank">Download CV</a>
        @endif
    </div>
@empty
    <div class="alert alert-secondary">Belum ada notifikasi.</div>
@endforelse




</div>
@endsection