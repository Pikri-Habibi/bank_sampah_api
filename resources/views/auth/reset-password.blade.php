<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Bank Sampah</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            background-color: #f4f6f9;
        }

        .login-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }

        /* Left Panel - Image */
        .left-panel {
            flex: 1;
            position: relative;
            background: #153834;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 40px;
            overflow: hidden;
            min-height: 500px;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("{{ asset('assets/images/sampahtumbuhan.jpg') }}") left center / cover no-repeat;
            opacity: 0.5;
        }

        .left-panel-content {
            position: relative;
            z-index: 2;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .recycle-icon {
            width: 48px;
            height: 48px;
            fill: white;
        }

        .brand-name {
            color: white;
            font-size: 22px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-name span {
            display: block;
            font-size: 14px;
            font-weight: 400;
            opacity: 0.9;
        }

        .tagline {
            color: white;
            font-size: 20px;
            font-weight: 600;
            line-height: 1.5;
            margin-top: 20px;
            max-width: 280px;
        }

        .left-image {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 60%;
            opacity: 0.85;
        }

        .left-panel-bottom {
            position: relative;
            z-index: 2;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            padding-bottom: 20px;
        }

        .bottom-recycle {
            width: 60px;
            height: 60px;
            fill: white;
            opacity: 0.9;
        }

        /* Right Panel - Form */
        .right-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            background: white;
        }

        .form-wrapper {
            width: 100%;
            max-width: 420px;
        }

        .form-header {
            margin-bottom: 32px;
        }

        .form-header h1 {
            font-size: 28px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 8px;
        }

        .form-header p {
            color: #6c757d;
            font-size: 14px;
            line-height: 1.5;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #1a1a2e;
            font-size: 14px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper svg {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            fill: #6c757d;
            pointer-events: none;
        }

        .form-group input {
            width: 100%;
            padding: 12px 16px 12px 42px;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
            background: #fafafa;
            color: #333;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2d6a4f;
            background: white;
            box-shadow: 0 0 0 3px rgba(45, 106, 79, 0.1);
        }

        .form-group input::placeholder {
            color: #adb5bd;
        }

        .btn-masuk {
            width: 100%;
            padding: 14px;
            background: #153834;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s ease;
            margin-top: 8px;
            letter-spacing: 0.5px;
        }

        .btn-masuk:hover {
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 100%);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(45, 106, 79, 0.3);
        }

        .btn-masuk:active {
            transform: translateY(0);
        }

        .btn-secondary {
            width: 100%;
            padding: 14px;
            background: white;
            color: #153834;
            border: 2px solid #153834;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 700;
            font-size: 16px;
            transition: all 0.3s ease;
            margin-top: 12px;
            letter-spacing: 0.5px;
        }

        .btn-secondary:hover {
            background: #f0fdf4;
            border-color: #2d6a4f;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(45, 106, 79, 0.2);
        }

        .btn-secondary:active {
            transform: translateY(0);
        }

        .link-group {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 20px;
        }

        .back-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            color: #153834;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.2s;
        }

        .back-link svg {
            width: 16px;
            height: 16px;
            fill: #153834;
            transition: transform 0.2s;
        }

        .back-link:hover {
            color: #1b4332;
            text-decoration: underline;
        }

        .back-link:hover svg {
            transform: translateX(-3px);
        }

        .form-footer {
            margin-top: 40px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            color: #6c757d;
            font-size: 12px;
        }

        .form-footer svg {
            width: 20px;
            height: 20px;
            fill: #2d6a4f;
        }

        .error {
            background: #fff5f5;
            color: #c53030;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            border-left: 3px solid #c53030;
        }

        .status {
            background: #f0fdf4;
            color: #15803d;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            border-left: 3px solid #15803d;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }

            .left-panel {
                min-height: 220px;
                padding: 24px;
                flex: none;
            }

            .brand-name {
                font-size: 18px;
            }

            .tagline {
                font-size: 16px;
                margin-top: 12px;
            }

            .left-image {
                display: none;
            }

            .right-panel {
                padding: 32px 24px;
                flex: 1;
            }

            .form-header h1 {
                font-size: 24px;
            }

            .bottom-recycle {
                width: 40px;
                height: 40px;
            }
        }

        @media (max-width: 480px) {
            .left-panel {
                padding: 20px;
                min-height: 180px;
            }

            .brand-header {
                gap: 8px;
            }

            .recycle-icon {
                width: 36px;
                height: 36px;
            }

            .brand-name {
                font-size: 16px;
            }

            .tagline {
                font-size: 14px;
            }

            .right-panel {
                padding: 24px 20px;
            }

            .form-header h1 {
                font-size: 22px;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-wrapper {
            animation: fadeInUp 0.6s ease;
        }

        .left-panel-content {
            animation: fadeInUp 0.6s ease 0.2s both;
        }

        /* Penyesuaian tampilan mengikuti halaman Login */

        .brand-icon {
            color: white;
            font-size: 25px;
            line-height: 1;
        }

        .brand-header {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .left-panel::before {
            background-position: center;
        }

        /* Input tanpa ikon seperti halaman Login */
        .input-wrapper svg {
            display: none;
        }

        .form-group input {
            padding: 12px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 9px;
            background: #fafafa;
            font-family: inherit;
        }

        /* Tombol verifikasi mengikuti tombol utama */
        .btn-secondary {
            background: #153834;
            color: white;
            border: none;
        }

        .btn-secondary:hover {
            background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 100%);
        }

        /* Footer */
        .form-footer {
            margin-top: 40px;
            color: #6c757d;
            font-size: 12px;
        }

        /* Animasi */
        .form-wrapper {
            animation: fadeInUp 0.6s ease;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Panel -->
            <div class="left-panel">
                <div class="left-panel-content">
                    <div class="brand-header">
                        <div class="brand-icon">♻</div>

                        <div class="brand-name">
                            Bank Sampah
                            <span>Griya Ayu</span>
                        </div>
                    </div>

                    <p class="tagline">
                        Sampah hari ini,<br>
                        berkah untuk esok
                    </p>
                </div>
            </div>

        <!-- Right Panel -->
        <div class="right-panel">
            <div class="form-wrapper">
                <div class="form-header">
                    <h1>Reset Password</h1>
                    <p>Masukkan OTP dari email dan password baru Anda.</p>
                </div>

                @if (session('status'))
                    <div class="status" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="error" role="alert">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="email">Email</label>
                        <div class="input-wrapper">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M22 6l-10 7L2 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <input id="email" name="email" type="email" value="{{ old('email', $email) }}" placeholder="contoh@email.com" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="otp">Kode OTP 6 digit</label>
                        <div class="input-wrapper">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M8 10h.01M12 10h.01M16 10h.01M8 14h8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <input id="otp" name="otp" type="text" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" value="{{ old('otp') }}" placeholder="000000" required>
                        </div>
                    </div>

                    <button type="submit" formnovalidate formaction="{{ route('password.otp.verify') }}" class="btn-secondary">Verifikasi kode</button>

                    <div class="form-group" style="margin-top: 24px;">
                        <label for="password">Password baru</label>
                        <div class="input-wrapper">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <input id="password" name="password" type="password" minlength="8" placeholder="Minimal 8 karakter" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi password baru</label>
                        <div class="input-wrapper">
                            <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <input id="password_confirmation" name="password_confirmation" type="password" minlength="8" placeholder="Ulangi password" required>
                        </div>
                    </div>

                    <button type="submit" formaction="{{ route('password.update') }}" class="btn-masuk">Simpan password baru</button>
                </form>

                <div class="link-group">
                    <a href="{{ route('password.request') }}" class="back-link">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Kirim ulang OTP
                    </a>
                    <a href="{{ route('login') }}" class="back-link">
                        <svg viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19 12H5M12 19l-7-7 7-7" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Kembali ke login
                    </a>
                </div>

                <div class="form-footer">
                    <span>© 2026 SIRAYA. Hak cipta dilindungi.</span>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
