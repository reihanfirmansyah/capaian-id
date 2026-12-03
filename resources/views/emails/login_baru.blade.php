<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Login Baru</title>
</head>
<body style="font-family: Arial, sans-serif; color: #333;">
    <h2>Halo {{ $user->name }},</h2>
    <p>Kami mendeteksi aktivitas login baru pada akun <b>{{ config('app.name') }}</b> Anda:</p>
    <ul>
        <li><b>Email:</b> {{ $user->email }}</li>
        <li><b>Waktu Login:</b> {{ $waktuLogin }}</li>
        <li><b>Alamat IP:</b> {{ $ipAddress }}</li>
    </ul>
    <p>Jika ini memang Anda, silakan abaikan email ini.</p>
    <p>Salam,<br><b>Tim {{ config('app.name') }}</b></p>
</body>
</html>