@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="#">My Dashboard</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent"
                aria-controls="navbarContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a href="{{ route('jobs.index') }}" class="nav-link">Lowongan</a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link">Profil Saya</a>
                </li>
            </ul>

            <div class="d-flex align-items-center">
                <span class="text-white me-3 fw-semibold">
                    {{ Auth::user()->name }}
                </span>
                <form action="{{ route('logout') }}" method="POST" class="mb-0">
                    @csrf
                    <button type="submit" class="btn btn-light btn-sm fw-semibold">Logout</button>
                </form>
            </div>
        </div>
    </div>
</nav>

<!-- Konten Utama -->
<div class="container mt-5">
    <div class="card shadow-lg border-0 p-4 mx-auto" style="max-width: 600px;">
        <h3 class="text-center mb-3 text-primary">Selamat Datang, {{ Auth::user()->name }} 👋</h3>
        <p class="text-center text-muted mb-4">
            Kamu berhasil login sebagai <b>Pelamar</b>.  
            Silakan lihat daftar lowongan pekerjaan yang tersedia.
        </p>

        <div class="d-grid gap-3">
            <a href="{{ route('jobs.index') }}" class="btn btn-primary fw-semibold">
                Lihat Daftar Lowongan
            </a>
            <a href="#" class="btn btn-outline-secondary fw-semibold">
                Profil Saya
            </a>
        </div>
    </div>
</div>

@endsection
