<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});
use App\Http\Controllers\AuthController;

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware('auth')->name('admin.dashboard');

Route::get('/user/dashboard', function () {
    return view('user.dashboard');
})->middleware('auth')->name('user.dashboard');

Route::get('/hello', function () {
    return "Halo, ini halaman percobaan route!";
});

use App\Http\Controllers\JobController;

Route::get('/jobs', [JobController::class, 'index']);

Route::get('/admin', function () {
    return "Halaman Admin";
})->middleware(['auth', 'isAdmin']);

Route::get('/profile', function () {
    return "Ini adalah Halaman Profil Anda.";
})->middleware(['auth']);


// Route /admin/jobs hanya bisa diakses oleh user dengan role 'admin'
// Route::get('/admin/jobs', function () {
//     return "Halaman Pengelolaan Lowongan Kerja Khusus Admin.";
// })->middleware(['auth', 'isAdmin']);


// Route::resource('jobs',
// JobController::class)->middleware(['auth', 'isAdmin']);

Route::resource('jobs',
JobController::class)->middleware(['auth', 'isAdmin'])->except(['index', 'show']);
Route::resource('jobs',
JobController::class)->middleware(['auth'])->only(['index', 'show']);

use App\Http\Controllers\ApplicationController;

Route::post('/jobs/{job}/apply',
[ApplicationController::class, 'store'])->name('apply.store')->middleware('auth');

Route::get('/jobs/{job}/applicants',
[ApplicationController::class, 'index'])->name('applications.index')->middleware('isAdmin');

Route::resource('applications',
ApplicationController::class)->middleware(['auth', 'isAdmin'])->except(['index', 'show']);
Route::resource('applications',
ApplicationController::class)->middleware(['auth'])->only(['index', 'show']);




Route::get('/admin/applicants', [ApplicationController::class, 'adminIndex'])
    ->name('applicants.index');

Route::match(['get', 'post'], '/applications/export', [ApplicationController::class, 'export'])
    ->name('applications.export');

Route::post('/jobs/import', [JobController::class,
'import'])->name('jobs.import')->middleware('isAdmin');

Route::get('/test-export', [ApplicationController::class, 'testExport']);


Route::get('/applications/{application}/download-cv', [ApplicationController::class, 'downloadCv'])
    ->name('applications.download-cv')
    ->middleware(['auth', 'isAdmin']);

Route::get('/jobs/import-template', [JobController::class, 'downloadTemplate'])
    ->name('jobs.import.template')
    ->middleware('isAdmin');

// routes/web.php

// Contoh route untuk Admin mengubah status
Route::post('/applications/{application}/status', [ApplicationController::class, 'updateStatus'])
    ->middleware('auth', 'can:update-status'); // Sesuaikan middleware dan permissions

// routes/web.php (Hapus ini setelah selesai testing)
use App\Mail\ApplicationStatusMail;
use App\Models\Application;
use App\Models\User;

Route::get('/mail-preview', function () {
    // Buat objek dummy (Pastikan ID user dan job ada di DB Anda)
    $application = Application::with('user', 'job')->first(); 
    $status = 'Accepted'; // Ganti ke 'Rejected' untuk coba status lain

    if (!$application) {
         return "Tidak ada data aplikasi di database untuk preview.";
    }

    // Tampilkan hasil render template langsung di browser
    return new ApplicationStatusMail($application, $status);
});