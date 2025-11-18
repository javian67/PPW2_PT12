<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use Illuminate\Support\Facades\Storage;
use App\Mail\JobAppliedMail;
use Illuminate\Support\Facades\Mail;
use App\Notifications\NewApplicationNotification;
use App\Models\User;
use App\Jobs\SendApplicationMailJob;

// Tambahkan Mailable untuk Latihan 3
use App\Mail\ApplicationStatusMail; 


class ApplicationController extends Controller
{
    /**
     * Display admin index (untuk admin melihat semua aplikasi)
     */
    public function adminIndex()
    {
        $applications = Application::with(['user', 'job'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('applications.index', compact('applications'));
    }

    /**
     * Display applications
     */
    public function index()
    {
        $applications = Application::with(['user', 'job'])
            ->orderBy('created_at', 'desc')
            ->get();
        return view('applications.index', compact('applications'));
    }

    /**
     * Store a newly created application
     */
    public function store(Request $request, $jobId)
    {
        // Cek apakah user sudah melamar job ini
        $existingApplication = Application::where('user_id', auth()->id())
            ->where('job_id', $jobId)
            ->first();

        if ($existingApplication) {
            return back()->with('error', 'Anda sudah melamar pekerjaan ini!');
        }

        $request->validate([
            'cv' => 'required|mimes:pdf,doc,docx|max:2048',
        ]);

        $cvPath = $request->file('cv')->store('cvs', 'public');

        $application = Application::create([
        'user_id' => auth()->id(),
        'job_id' => $jobId,
        'cv'=> $cvPath,
        'status' => 'pending'
            
        ]);
        
        // Kirim Email Konfirmasi (via Queue)
        dispatch(new SendApplicationMailJob($application->job,
        auth()->user()));

            
        // Kirim Notifikasi Admin (via Notif)
        $admin = User::where('role', 'admin')->first();
        $admin->notify(new
        NewApplicationNotification($application));

        return back()->with('success', 'Lamaran berhasil dikirim, cek email anda');
        
        
    }

    /**
     * Update status aplikasi (DITAMBAHKAN LOGIKA EMAIL STATUS DI SINI)
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Accepted,Rejected,Pending'
        ]);

        $application = Application::findOrFail($id);
        $oldStatus = $application->status; // Simpan status lama
        $newStatus = $request->status;
        
        $application->status = $newStatus;
        $application->save();

        // LOGIKA BARU: Kirim Email Status jika status berubah dan bukan 'Pending'
        if ($oldStatus !== $newStatus && in_array($newStatus, ['Accepted', 'Rejected'])) {
            // Gunakan Mail::to()->send() secara sinkron, atau dispatch Job jika sudah dibuat
            Mail::to($application->user->email)
                ->send(new ApplicationStatusMail($application, $newStatus));
        }


        return redirect()->back()->with('success', 'Status pelamar berhasil diupdate dan email notifikasi dikirim!');
    }

    /**
     * Export aplikasi ke Excel
     */
    public function export(Request $request)
    {
        try {
            // Ambil data berdasarkan pilihan user
            if ($request->has('application_ids') && !empty($request->application_ids)) {
                $ids = explode(',', $request->application_ids);
                $applications = Application::with(['user', 'job'])
                    ->whereIn('id', $ids)
                    ->orderBy('created_at', 'desc')
                    ->get();
                $filename = 'Pelamar_Terpilih_' . date('Y-m-d_His') . '.xlsx';
            } else {
                $applications = Application::with(['user', 'job'])
                    ->orderBy('created_at', 'desc')
                    ->get();
                $filename = 'Semua_Pelamar_' . date('Y-m-d_His') . '.xlsx';
            }

            if ($applications->isEmpty()) {
                return back()->with('error', 'Tidak ada data untuk di-export!');
            }

            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setTitle('Data Pelamar');
            
            $headerStyle = [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 12
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'DC3545']
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ]
            ];

            $headers = ['No', 'Nama Pelamar', 'Email', 'Lowongan', 'Perusahaan', 'Status', 'Tanggal Lamar'];
            $sheet->fromArray($headers, null, 'A1');
            $sheet->getStyle('A1:G1')->applyFromArray($headerStyle);
            
            $sheet->getColumnDimension('A')->setWidth(8);
            $sheet->getColumnDimension('B')->setWidth(25);
            $sheet->getColumnDimension('C')->setWidth(30);
            $sheet->getColumnDimension('D')->setWidth(30);
            $sheet->getColumnDimension('E')->setWidth(25);
            $sheet->getColumnDimension('F')->setWidth(15);
            $sheet->getColumnDimension('G')->setWidth(20);
            $sheet->getRowDimension(1)->setRowHeight(25);

            $row = 2;
            $no = 1;
            foreach ($applications as $app) {
                $sheet->setCellValue('A' . $row, $no++);
                $sheet->setCellValue('B' . $row, $app->user->name);
                $sheet->setCellValue('C' . $row, $app->user->email);
                $sheet->setCellValue('D' . $row, $app->job->title);
                $sheet->setCellValue('E' . $row, $app->job->company);
                $sheet->setCellValue('F' . $row, $app->status);
                $sheet->setCellValue('G' . $row, $app->created_at->format('d-m-Y H:i:s'));
                
                $statusCell = 'F' . $row;
                switch ($app->status) {
                    case 'Accepted':
                        $sheet->getStyle($statusCell)->applyFromArray([
                            'font' => ['color' => ['rgb' => '155724'], 'bold' => true],
                            'fill' => [
                                'fillType' => Fill::FILL_SOLID,
                                'startColor' => ['rgb' => 'D4EDDA']
                            ]
                        ]);
                        break;
                    case 'Rejected':
                        $sheet->getStyle($statusCell)->applyFromArray([
                            'font' => ['color' => ['rgb' => '721C24'], 'bold' => true],
                            'fill' => [
                                'fillType' => Fill::FILL_SOLID,
                                'startColor' => ['rgb' => 'F8D7DA']
                            ]
                        ]);
                        break;
                    case 'Pending':
                        $sheet->getStyle($statusCell)->applyFromArray([
                            'font' => ['color' => ['rgb' => '856404'], 'bold' => true],
                            'fill' => [
                                'fillType' => Fill::FILL_SOLID,
                                'startColor' => ['rgb' => 'FFF3CD']
                            ]
                        ]);
                        break;
                }
                
                $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('F' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                
                $row++;
            }
            
            $lastRow = $row - 1;
            $sheet->getStyle('A1:G' . $lastRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CCCCCC']
                    ]
                ]
            ]);

            for ($i = 2; $i <= $lastRow; $i++) {
                $sheet->getRowDimension($i)->setRowHeight(-1);
            }

            $footerRow = $lastRow + 2;
            $sheet->setCellValue('A' . $footerRow, 'Total Pelamar: ' . ($no - 1));
            $sheet->mergeCells('A' . $footerRow . ':B' . $footerRow);
            $sheet->getStyle('A' . $footerRow)->getFont()->setBold(true);
            
            $sheet->setCellValue('D' . $footerRow, 'Dicetak pada: ' . date('d-m-Y H:i:s'));
            $sheet->mergeCells('D' . $footerRow . ':G' . $footerRow);
            $sheet->getStyle('D' . $footerRow)->getFont()->setItalic(true);

            $writer = new Xlsx($spreadsheet);
            
            return response()->streamDownload(function() use ($writer) {
                $writer->save('php://output');
            }, $filename, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'Cache-Control' => 'max-age=0',
            ]);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal export data: ' . $e->getMessage());
        }
    }

    /**
     * Delete application
     */
    public function destroy($id)
    {
        try {
            $application = Application::findOrFail($id);
            
            if ($application->cv && Storage::disk('public')->exists($application->cv)) {
                Storage::disk('public')->delete($application->cv);
            }
            
            $application->delete();
            
            return redirect()->back()->with('success', 'Lamaran berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus lamaran: ' . $e->getMessage());
        }
    }
        public function downloadCv(Application $application)
    {
        // Cek dulu apakah user (admin) berhak mengakses ini
        // (Middleware 'isAdmin' sudah membantu, tapi ini best practice)

        // Cek apakah file ada
        if (!Storage::disk('public')->exists($application->cv)) {
            return back()->with('error', 'File CV tidak ditemukan.');
        }

        // Ambil path lengkap ke file
        $path = Storage::disk('public')->path($application->cv);
        
        // Buat nama file yang lebih rapi, misal: "CV_NamaUser_JudulJob.pdf"
        $filename = 'CV_' . $application->user->name . '_' . $application->job->title . '.pdf';
        
        // Ganti spasi dengan underscore
        $filename = str_replace(' ', '_', $filename);

        // Kirim response download
        return response()->download($path, $filename);
    }
}