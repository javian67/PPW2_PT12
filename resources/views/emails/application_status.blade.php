<!DOCTYPE html>
<html>
// ...
<body>
<h2>Halo {{ $application->user->name }},</h2>

@if ($status == 'Accepted')
    <p>Selamat! Lamaran Anda untuk posisi <b>{{ $application->job->title }}</b>
       telah \textbf{Diterima}.</p>
    <p>Tim HR kami akan segera menghubungi Anda untuk tahap selanjutnya.</p>
@elseif ($status == 'Rejected')
    <p>Terima kasih atas minat Anda. Kami memberitahukan bahwa lamaran
       Anda untuk posisi <b>{{ $application->job->title }}</b> saat ini
       belum dapat kami proses lebih lanjut (\textbf{Ditolak}).</p>
    <p>Semoga sukses untuk kesempatan berikutnya.</p>
@endif

<p>Salam Hormat, </p>
<p><b>Tim {{ config('app.name') }}</b></p>
</body>
</html>