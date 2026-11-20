
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Bank Sampah Griya Ayu</title>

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

        /* Logo Bank Sampah */
        .login-brand-logo {
            width: 52px;
            height: 52px;
            object-fit: contain;
            background: white;
            border-radius: 8px;
            padding: 3px;
            flex-shrink: 0;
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

        .form-group input {
            width: 100%;
            padding: 12px 16px;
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

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #6c757d;
            padding: 4px;
            display: flex;
            align-items: center;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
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

        .forgot-link {
            display: inline-block;
            margin-top: 16px;
            color: #153834;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: color 0.2s;
        }

        .forgot-link:hover {
            color: #1b4332;
            text-decoration: underline;
        }

        .register-link {
            display: block;
            margin-top: 14px;
            color: #153834;
            font-size: 14px;
            text-align: center;
            text-decoration: none;
        }

        .register-link:hover {
            text-decoration: underline;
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

        .error {
            background: #fff5f5;
            color: #c53030;
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
            border-left: 3px solid #c53030;
        }

        .google-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0;
            color: #9ca3af;
            font-size: 12px;
        }

        .google-divider::before,
        .google-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        .btn-google {
            width: 100%;
            padding: 13px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: white;
            border: 1.5px solid #e0e0e0;
            border-radius: 8px;
            color: #333;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-google:hover {
            background: #f9fafb;
            border-color: #bdbdbd;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.06);
        }

        .google-icon {
            width: 19px;
            height: 19px;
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

            .login-brand-logo {
                width: 44px;
                height: 44px;
            }

            .brand-name {
                font-size: 18px;
            }

            .tagline {
                font-size: 16px;
                margin-top: 12px;
            }

            .right-panel {
                padding: 32px 24px;
                flex: 1;
            }

            .form-header h1 {
                font-size: 24px;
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

            .login-brand-logo {
                width: 40px;
                height: 40px;
            }

            .brand-name {
                font-size: 16px;
            }

            .brand-name span {
                font-size: 12px;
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
    </style>
</head>

<body>

<div class="login-container">

    <!-- Left Panel -->
    <div class="left-panel">
        <div class="left-panel-content">

            <div class="brand-header">
                <img
                    src="{{ asset('assets/images/logo-griya-ayu.png') }}"
                    alt="Logo Bank Sampah Griya Ayu"
                    class="login-brand-logo"
                >

                <div class="brand-name">
                    Bank Sampah
                    <span>Griya Ayu</span>
                </div>
            </div>

            <div class="tagline">
                Sampah hari ini,<br>
                berkah untuk esok
            </div>

        </div>
    </div>

    <!-- Right Panel -->
    <div class="right-panel">
        <div class="form-wrapper">

            <div class="form-header">
                <h1>Selamat Datang</h1>
                <p>Silakan masuk untuk melanjutkan</p>
            </div>

            @if ($errors->any())
                <div class="error">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="text"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        placeholder="Masukkan email"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <div class="input-wrapper">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Masukkan password"
                            required
                        >

                        <button
                            type="button"
                            class="toggle-password"
                            onclick="togglePassword()"
                        >
                            <svg
                                id="eye-icon"
                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            >
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-masuk">
                    Masuk
                </button>
            </form>

            <a href="{{ route('password.request') }}" class="forgot-link">
                Lupa password?
            </a>

            <div class="google-divider">
                atau masuk dengan
            </div>

            <a href="{{ route('auth.google') }}" class="btn-google">
                <svg class="google-icon" viewBox="0 0 48 48" aria-hidden="true">
                    <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                    <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.27 5.48-4.78 7.18l7.73 6C44.4 38.07 46.98 31.88 46.98 24.55z"/>
                    <path fill="#FBBC05" d="M10.53 28.59a14.4 14.4 0 0 1 0-9.18l-7.98-6.19a23.9 23.9 0 0 0 0 21.56l7.98-6.19z"/>
                    <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.9-5.8l-7.73-6c-2.15 1.45-4.9 2.3-8.17 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                </svg>

                <span>Masuk dengan Google</span>
            </a>

            <a href="{{ route('register') }}" class="register-link">
                Belum punya akun? Daftar sebagai nasabah
            </a>

            <div class="form-footer">
                <span>Bank Sampah Griya Ayu</span>
            </div>

        </div>
    </div>

</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eye-icon');

        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';

            eyeIcon.innerHTML = '<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path><line x1="1" y1="1" x2="23" y2="23"></line>';
        } else {
            passwordInput.type = 'password';

            eyeIcon.innerHTML = '<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path><circle cx="12" cy="12" r="3"></circle>';
        }
    }
</script>

</body>
</html>
