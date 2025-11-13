@extends('layouts.app')

@section('title', 'Detail Lowongan')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 p-4">
        <h3 class="fw-bold text-primary">{{ $job->title }}</h3>
        <p><b>Perusahaan:</b> {{ $job->company }}</p>
        <p><b>Lokasi:</b> {{ $job->location }}</p>
        <p><b>Jenis Pekerjaan:</b> {{ $job->job_type }}</p>
        <p class="mt-3">{{ $job->description }}</p>
                                <form action="{{ route('apply.store', $job->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="input-group input-group-sm">
                                <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx" required>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Lamar
                                </button>
                            </div>

                        </form>

        <div class="mt-4">
            <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary">← Kembali</a>
        </div>
    </div>
</div>
@endsection
