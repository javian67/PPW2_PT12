{{-- resources/views/applications/index.blade.php --}}
{{-- PENJELASAN: View dengan filter export per lowongan --}}

@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-danger text-white">
            <h4 class="mb-0">Daftar Pelamar</h4>
        </div>
        <div class="card-body">
            
            {{-- 
                SECTION FILTER EXPORT
                PENJELASAN: Area untuk memfilter pelamar berdasarkan lowongan
            --}}
            <div class="row mb-4">
                <div class="col-md-12">
                    <div class="card bg-light">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="bi bi-funnel"></i> Filter Export Pelamar
                            </h5>
                            
                            {{-- 
                                FORM FILTER
                                PENJELASAN:
                                1. action - URL untuk export
                                2. method="POST" - Kirim data dengan POST
                                3. Dropdown untuk pilih lowongan
                                4. Checkbox untuk pilih pelamar manual
                            --}}
                            <form action="{{ route('applications.export') }}" method="POST" id="exportForm">
                                @csrf
                                
                                <div class="row align-items-end">
                                    {{-- Dropdown Filter Lowongan --}}
                                    <div class="col-md-5 mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-briefcase"></i> Filter Berdasarkan Lowongan
                                        </label>
                                        {{-- 
                                            SELECT DROPDOWN
                                            PENJELASAN:
                                            1. id="jobFilter" - ID untuk JavaScript
                                            2. onchange="filterByJob()" - Panggil fungsi saat nilai berubah
                                            3. Option value kosong untuk "Semua Lowongan"
                                        --}}
                                        <select class="form-select" id="jobFilter" onchange="filterByJob()">
                                            <option value="">-- Semua Lowongan --</option>
                                            {{-- 
                                                Loop semua job yang unik dari aplikasi
                                                pluck('job')->unique() - Ambil job unik
                                            --}}
                                            @foreach($applications->pluck('job')->unique('id') as $job)
                                                <option value="{{ $job->id }}">
                                                    {{ $job->title }} ({{ $job->company }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    {{-- Filter Status --}}
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label fw-bold">
                                            <i class="bi bi-check-circle"></i> Filter Berdasarkan Status
                                        </label>
                                        <select class="form-select" id="statusFilter" onchange="filterByStatus()">
                                            <option value="">-- Semua Status --</option>
                                            <option value="Pending">Pending</option>
                                            <option value="Accepted">Diterima</option>
                                            <option value="Rejected">Ditolak</option>
                                        </select>
                                    </div>

                                    {{-- Tombol Export --}}
                                    <div class="col-md-3 mb-3">
                                        <button type="submit" class="btn btn-success w-100">
                                            <i class="bi bi-file-earmark-excel"></i> 
                                            Export Terpilih (<span id="selectedCount">0</span>)
                                        </button>
                                    </div>
                                </div>

                                {{-- Hidden input untuk menyimpan ID yang dipilih --}}
                                <input type="hidden" name="application_ids" id="selectedIds">
                                <input type="hidden" name="job_id" id="selectedJobId">
                                <input type="hidden" name="status" id="selectedStatus">
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TABEL PELAMAR --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="applicantsTable">
                    <thead class="table-danger">
                        <tr>
                            <th width="50">
                                {{-- Checkbox untuk select all --}}
                                <input type="checkbox" class="form-check-input" id="selectAll" 
                                       onchange="toggleSelectAll()">
                            </th>
                            <th>No</th>
                            <th>Nama Pelamar</th>
                            <th>Lowongan</th>
                            <th>CV</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($applications as $index => $app)
                            {{-- 
                                Data attribute untuk filtering
                                PENJELASAN:
                                1. data-job-id - ID lowongan untuk filter
                                2. data-status - Status untuk filter
                                3. data-app-id - ID aplikasi untuk checkbox
                            --}}
                            <tr data-job-id="{{ $app->job->id }}" 
                                data-status="{{ $app->status }}" 
                                data-app-id="{{ $app->id }}">
                                <td>
                                    {{-- Checkbox untuk pilih aplikasi --}}
                                    <input type="checkbox" 
                                           class="form-check-input applicant-checkbox" 
                                           value="{{ $app->id }}"
                                           onchange="updateSelectedCount()">
                                </td>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $app->user->name }}</strong><br>
                                    <small class="text-muted">{{ $app->user->email }}</small>
                                </td>
                                <td>
                                    <strong>{{ $app->job->title }}</strong><br>
                                    <small class="text-muted">{{ $app->job->company }}</small>
                                </td>
                                <td>
                                    <a href="{{ asset('storage/' . $app->cv) }}" target="_blank" 
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-file-pdf"></i> Lihat CV
                                    </a>
                                     </a>
<a href="{{ route('applications.download-cv', $app->id) }}"
class="inline-flex items-center rounded-md border
border-transparent bg-green-600 px-3 py-1
text-xs font-semibold text-black transition hover:bg-green-700
focus:outline-none focus:ring-2 focus:ring-green-600
focus:ring-offset-2 ml-2">
    Download CV
</a>
                                </td>
                                <td>
                                    @if ($app->status === 'Pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif ($app->status === 'Accepted')
                                        <span class="badge bg-success">Diterima</span>
                                    @else
                                        <span class="badge bg-danger">Ditolak</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <form action="{{ route('applications.update', $app->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Accepted">
                                            <button type="submit" class="btn btn-success btn-sm">Terima</button>
                                        </form>
                                        <form action="{{ route('applications.update', $app->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Rejected">
                                            <button type="submit" class="btn btn-danger btn-sm">Tolak</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">Belum ada pelamar</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- JAVASCRIPT UNTUK FILTER --}}
<script>
/**
 * PENJELASAN FUNGSI JAVASCRIPT
 */

// Filter berdasarkan lowongan
function filterByJob() {
    // Ambil nilai dari dropdown
    const jobId = document.getElementById('jobFilter').value;
    // Simpan di hidden input
    document.getElementById('selectedJobId').value = jobId;
    
    // Ambil semua baris tabel
    const rows = document.querySelectorAll('#applicantsTable tbody tr');
    
    // Loop setiap baris
    rows.forEach(row => {
        const rowJobId = row.getAttribute('data-job-id');
        
        // Jika jobId kosong (Semua) atau sama dengan rowJobId, tampilkan
        if (jobId === '' || rowJobId === jobId) {
            row.style.display = '';
        } else {
            // Jika tidak, sembunyikan
            row.style.display = 'none';
            // Uncheck checkbox jika baris disembunyikan
            const checkbox = row.querySelector('.applicant-checkbox');
            if (checkbox) checkbox.checked = false;
        }
    });
    
    // Update counter
    updateSelectedCount();
    // Reset filter status
    document.getElementById('statusFilter').value = '';
}

// Filter berdasarkan status
function filterByStatus() {
    const status = document.getElementById('statusFilter').value;
    document.getElementById('selectedStatus').value = status;
    
    const rows = document.querySelectorAll('#applicantsTable tbody tr');
    
    rows.forEach(row => {
        const rowStatus = row.getAttribute('data-status');
        
        if (status === '' || rowStatus === status) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
            const checkbox = row.querySelector('.applicant-checkbox');
            if (checkbox) checkbox.checked = false;
        }
    });
    
    updateSelectedCount();
}

// Toggle select all checkbox
function toggleSelectAll() {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.applicant-checkbox');
    
    checkboxes.forEach(checkbox => {
        // Hanya centang checkbox yang visible
        const row = checkbox.closest('tr');
        if (row.style.display !== 'none') {
            checkbox.checked = selectAll.checked;
        }
    });
    
    updateSelectedCount();
}

// Update jumlah yang dipilih
function updateSelectedCount() {
    // Ambil semua checkbox yang dicentang
    const checkedBoxes = document.querySelectorAll('.applicant-checkbox:checked');
    const count = checkedBoxes.length;
    
    // Update text counter
    document.getElementById('selectedCount').textContent = count;
    
    // Kumpulkan ID yang dipilih
    const ids = Array.from(checkedBoxes).map(cb => cb.value);
    document.getElementById('selectedIds').value = ids.join(',');
}

// Submit form export
document.getElementById('exportForm').addEventListener('submit', function(e) {
    const count = document.querySelectorAll('.applicant-checkbox:checked').length;
    
    if (count === 0) {
        e.preventDefault();
        alert('Pilih minimal 1 pelamar untuk di-export!');
    }
});
</script>

{{--
PENJELASAN KONSEP:

1. DATA ATTRIBUTES:
   - data-job-id="{{ $app->job->id }}" - Menyimpan ID job di HTML
   - data-status="{{ $app->status }}" - Menyimpan status di HTML
   - Bisa diakses dengan getAttribute() di JavaScript

2. FILTER LOGIC:
   - Ambil nilai dari dropdown
   - Loop semua baris table
   - Bandingkan nilai dengan data-attribute
   - Tampilkan/sembunyikan dengan style.display

3. CHECKBOX SELECT ALL:
   - Centang/uncheck semua checkbox yang visible
   - Tidak termasuk baris yang hidden

4. HIDDEN INPUT:
   - Menyimpan data yang akan dikirim saat submit form
   - application_ids - ID yang dipilih (comma separated)
   - job_id - ID lowongan yang difilter
   - status - Status yang difilter

5. EXPORT FLOW:
   User pilih filter → Tabel difilter → User centang checkbox 
   → Klik Export → Form submit dengan IDs terpilih 
   → Controller proses export hanya data terpilih
--}}
@endsection