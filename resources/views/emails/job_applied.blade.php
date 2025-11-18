<!DOCTYPE html>
<html>
<head>
<title>Lamaran Diterima</title>
</head>
<body>
<h2>Halo {{ $user->name}},</h2>

<p>Terima kasih telah melamar pekerjaan <b>{{
$job->title }}</b> di {{ $job->company }}.</p>
<p>Lamaran Anda telah kami terima dan sedang diproses
oleh tim HR kami.</p>
<br>
Untuk memantau status lamaran Anda , silakan kunjungi :
<a href = " {{ url ( '/ my - applications ') }} " > Status Lamaran Saya </ a >
<p>Salam, </p>
<p><b>Tim {{ config('app.name') }}</b></p>
</body>
</html>