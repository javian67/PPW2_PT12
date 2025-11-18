<?php

namespace App\Http\Controllers;
use App\Exports\JobsImportTemplateExport;
use Illuminate\Http\Request;
use App\Models\JobVacancy as Job;
use Illuminate\Support\Facades\Storage; // Tambahkan ini untuk mengelola file
    use App\Imports\JobsImport;
use Maatwebsite\Excel\Facades\Excel;
class JobController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jobs = Job::all();
        return view('jobs.index', compact('jobs'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('jobs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Pastikan validasi 'job_type' ditambahkan
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'location' => 'required',
            'company' => 'required',
            'job_type' => 'required', // Wajib ada untuk kolom baru
            'logo' => 'image|mimes:jpg,png,jpeg|max:2048|nullable' // nullable diizinkan jika logo tidak wajib
        ]);

        $logoPath = null;
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
        }

        Job::create([
            'title' => $request->title,
            'description' => $request->description,
            'location' => $request->location,
            'company' => $request->company,
            'salary' => $request->salary,
            'job_type' => $request->job_type, // Simpan job_type
            'logo' => $logoPath
        ]);

        return redirect()->route('jobs.index')->with('success', 'Lowongan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource. (Biasanya tidak diimplementasikan untuk CRUD sederhana)
     */
    public function show(Job $job)
    {
         return view('jobs.show', compact('job'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Job $job) // Menggunakan Route Model Binding
    {
        // $job sudah berisi data lowongan berdasarkan ID dari URL
        return view('jobs.edit', compact('job'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Job $job) // Menggunakan Route Model Binding
    {
        // Validasi data (disesuaikan dengan kebutuhan)
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'location' => 'required',
            'company' => 'required',
            'job_type' => 'required',
            'logo' => 'image|mimes:jpg,png,jpeg|max:2048|nullable'
        ]);

        $data = $request->all(); // Mengambil semua data request
        
        // Logika untuk upload/update logo jika ada file baru
        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($job->logo) {
                Storage::disk('public')->delete($job->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        } else {
            // Jika tidak ada file baru diupload, pastikan logo lama tetap ada
            $data['logo'] = $job->logo;
        }

        $job->update($data); // Update data pada model

        return redirect()->route('jobs.index')->with('success', 'Lowongan berhasil diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Job $job) // Menggunakan Route Model Binding
    {
        // Hapus logo dari storage jika ada
        if ($job->logo) {
            Storage::disk('public')->delete($job->logo);
        }

        $job->delete();

        return redirect()->route('jobs.index')->with('success', 'Lowongan berhasil dihapus!');
    }

// ...
    public function import(Request $request)
    {
    $request->validate([
    'file' => 'required|mimes:xlsx,csv'
    ]);
    Excel::import(new JobsImport,
    $request->file('file'));
    return back()->with('success', 'Data lowongan
    berhasil diimport');

}
    public function downloadTemplate()
    {
        return Excel::download(new JobsImportTemplateExport, 'template_import_lowongan.xlsx');
    }


   


}