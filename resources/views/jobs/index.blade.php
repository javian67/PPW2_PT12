@extends('layouts.app')

@section('title', 'Daftar Lowongan')

@section('content')
<div class="container mt-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-danger">Daftar Lowongan</h2>
    </div>

    <!-- Tombol tambah lowongan (hanya admin) -->
    @if(Auth::check() && Auth::user()->role === 'admin')
        <a href="{{ route('jobs.create') }}" class="btn btn-success mb-3">
            <i class="bi bi-plus-circle"></i> Tambah Lowongan
        </a>
    @endif

    <!-- Section Import (hanya admin) -->
    @if(Auth::check() && Auth::user()->role === 'admin')
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h5 class="fw-bold mb-3"><i class="bi bi-file-earmark-arrow-up"></i> Import Data Lowongan</h5>
            <form action="{{ route('jobs.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                        <small class="text-muted">Format: Excel (.xlsx, .xls) atau CSV</small>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="bi bi-upload"></i> Import
                        </button>
                    </div>
                    <div class="mt-4">
    <a href="{{ route('jobs.import.template') }}" class="text-sm text-green-600 hover:text-green-800">
        Download Template Import (.xlsx)
    </a>
</div>
                </div>
            </form>
        </div>
    </div>
    @endif

    <!-- Pesan sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Daftar Lowongan -->
    <div class="row">
        @forelse($jobs as $job)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm border-0 hover-card">
                    <div class="card-body">
                        <!-- Header Card -->
                        <div class="d-flex align-items-center mb-3">
                            @if($job->logo)
                                <img src="{{ asset('storage/' . $job->logo) }}" 
                                     width="50" height="50" 
                                     class="me-3 rounded-circle border object-fit-cover">
                            @else
                                <div class="me-3 rounded-circle bg-light border d-flex align-items-center justify-content-center" 
                                     style="width: 50px; height: 50px;">
                                    <i class="bi bi-building text-muted"></i>
                                </div>
                            @endif

                            <div class="flex-grow-1">
                                <h5 class="card-title mb-1 fw-bold">{{ Str::limit($job->title, 30) }}</h5>
                                <p class="text-muted mb-0 small">{{ Str::limit($job->company, 25) }}</p>
                            </div>
                        </div>

                        <!-- Info Lowongan -->
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-map-marker-alt me-2 text-danger" style="width: 20px;"></i>
                                <small>{{ Str::limit($job->location, 30) }}</small>
                            </div>
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-money-bill-alt me-2 text-success" style="width: 20px;"></i>
                                <small class="fw-bold">Rp {{ number_format($job->salary, 0, ',', '.') }}</small>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="fas fa-clock me-2 text-primary" style="width: 20px;"></i>
                                <span class="badge {{ $job->job_type == 'Full-time' ? 'bg-primary' : 'bg-info' }}">
                                    {{ $job->job_type }}
                                </span>
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <p class="card-text text-muted small" style="height: 60px; overflow: hidden;">
                            {{ Str::limit($job->description, 100) }}
                        </p>
                    </div>

                    <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-primary">
                        Lihat Detail
                    </a>

                    <!-- Footer Card -->
                    <div class="card-footer bg-white border-top">
                        <!-- Tombol Aksi (hanya admin) -->
                        @if(Auth::check() && Auth::user()->role === 'admin')
                            <div class="d-flex gap-2 mb-2">
                                <a href="{{ route('jobs.edit', $job->id) }}" class="btn btn-warning btn-sm flex-fill">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>

                                <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" 
                                      onsubmit="return confirm('Yakin ingin menghapus lowongan {{ $job->title }}?')" 
                                      class="flex-fill">
                                    @csrf 
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm w-100">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted"></i>
                    <p class="text-muted mt-3">Belum ada lowongan yang tersedia.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
.hover-card {
    transition: transform 0.2s, box-shadow 0.2s;
}
.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
.object-fit-cover {
    object-fit: cover;
}
</style>
@endsection
