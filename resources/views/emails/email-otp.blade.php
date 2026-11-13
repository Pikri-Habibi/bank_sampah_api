<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kode OTP Reset Password</title>
</head>
<body>
    <h1>Reset Password Bank Sampah</h1>
    <p>Gunakan kode OTP berikut untuk mengatur ulang password Anda:</p>
    <p style="font-size: 24px; font-weight: bold; letter-spacing: 4px;">{{ $code }}</p>
    <p>Kode berlaku selama {{ config('auth.password_otp.expire_minutes', 10) }} menit.</p>
    <p>Jangan bagikan kode ini kepada siapa pun.</p>
</body>
</html>
