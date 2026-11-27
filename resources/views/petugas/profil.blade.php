<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <title>Profil Petugas - Bank Sampah Griya Ayu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f8f7;
            color: #17332e;
        }

        .main {
            margin-left: 230px;
            min-height: 100vh;
            padding: 32px;
        }

        .content {
            max-width: 1050px;
            margin: 0 auto;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            margin: 0;
            font-size: 28px;
        }

        .page-header p {
            margin: 6px 0 0;
            color: #71847f;
            font-size: 14px;
        }

        /* =========================================
           KARTU PROFIL
        ========================================= */

        .profile-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }

        .profile-header {
            display: flex;
            align-items: center;
            gap: 18px;
            padding-bottom: 22px;
            border-bottom: 1px solid #edf1ef;
        }

        .profile-avatar {
            width: 65px;
            height: 65px;
            flex-shrink: 0;
            border-radius: 50%;
            background: #4eb37f;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            font-weight: bold;
        }

        .profile-name {
            font-size: 20px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        .profile-role {
            margin-top: 5px;
            color: #71847f;
            font-size: 13px;
        }

        .section-title {
            margin: 22px 0 15px;
            font-size: 16px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 15px;
        }

        .info-box {
            background: #f7f9f8;
            border-radius: 10px;
            padding: 15px;
            min-width: 0;
        }

        .info-label {
            display: block;
            color: #7c8d89;
            font-size: 11px;
            margin-bottom: 6px;
        }

        .info-value {
            font-size: 14px;
            font-weight: bold;
            overflow-wrap: anywhere;
        }

        /* =========================================
           KEAMANAN AKUN
        ========================================= */

        .security-card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
            margin-top: 20px;
        }

        .security-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .security-icon {
            width: 42px;
            height: 42px;
            flex-shrink: 0;
            border-radius: 10px;
            background: #e8f5ee;
            color: #16715e;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .security-title {
            font-size: 17px;
            font-weight: bold;
            margin: 0;
        }

        .security-description {
            font-size: 13px;
            color: #71847f;
            margin: 5px 0 0;
        }

        .password-form {
            display: grid;
            gap: 16px;
        }

        .password-field label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .password-input-wrapper {
            position: relative;
        }

        .password-input {
            width: 100%;
            padding: 12px 45px 12px 13px;
            border: 1px solid #dce5e1;
            border-radius: 9px;
            outline: none;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            transition: border-color 0.2s;
        }

        .password-input:focus {
            border-color: #16715e;
        }

        .password-input::placeholder {
            color: #a0ada8;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #71847f;
            cursor: pointer;
            font-size: 15px;
        }

        .toggle-password:hover {
            color: #16715e;
        }

        .password-submit {
            width: fit-content;
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            background: #16715e;
            color: white;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }

        .password-submit:hover {
            background: #105747;
        }

        .password-help {
            display: block;
            font-size: 11px;
            color: #82938d;
            margin-top: 6px;
        }

        /* =========================================
           PESAN VALIDASI
        ========================================= */

        .password-message {
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .password-message.success {
            background: #e8f5ee;
            color: #16715e;
        }

        .password-message.error {
            background: #fff0f0;
            color: #c0392b;
        }

        /* =========================================
           DARK MODE
        ========================================= */

        html.dark-mode body {
            background: #0d1715;
            color: #e4efec;
        }

        html.dark-mode .profile-card,
        html.dark-mode .security-card {
            background: #142421;
            border: 1px solid #1f3631;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.25);
        }

        html.dark-mode .page-header h1,
        html.dark-mode .profile-name,
        html.dark-mode .section-title,
        html.dark-mode .info-value,
        html.dark-mode .security-title,
        html.dark-mode .password-field label {
            color: #eef6f4;
        }

        html.dark-mode .page-header p,
        html.dark-mode .profile-role,
        html.dark-mode .security-description,
        html.dark-mode .info-label {
            color: #93aba4;
        }

        html.dark-mode .profile-header {
            border-bottom-color: #263e37;
        }

        html.dark-mode .info-box {
            background: #182b27;
        }

        html.dark-mode .security-icon {
            background: #1b3b32;
            color: #4fd1a5;
        }

        html.dark-mode .password-input {
            background: #101d1b;
            border-color: #27423c;
            color: #e4efec;
        }

        html.dark-mode .password-input::placeholder {
            color: #6b857e;
        }

        html.dark-mode .toggle-password {
            color: #93aba4;
        }

        html.dark-mode .toggle-password:hover {
            color: #4fd1a5;
        }

        html.dark-mode .password-help {
            color: #93aba4;
        }

        html.dark-mode .password-message.success {
            background: #17392e;
            color: #6ee0b5;
        }

        html.dark-mode .password-message.error {
            background: #3a2020;
            color: #ff9999;
        }

        html.dark-mode .password-input[readonly] {
            background: #182b27;
            color: #93aba4;
            cursor: not-allowed;
        }

        /* =========================================
           RESPONSIVE
        ========================================= */

        @media (max-width: 800px) {

            .main {
                margin-left: 64px;
                padding: 20px 16px;
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .password-submit {
                width: 100%;
            }

        }

        @media (max-width: 480px) {

            .main {
                padding: 18px 12px;
            }

            .profile-card,
            .security-card {
                padding: 18px;
            }

            .page-header h1 {
                font-size: 23px;
            }

            .profile-avatar {
                width: 55px;
                height: 55px;
                font-size: 22px;
            }

            .profile-name {
                font-size: 17px;
            }

        }
    </style>
</head>

<body>

    {{-- SIDEBAR PETUGAS --}}
    @include('layouts.sidebar-petugas')

    {{-- KONTEN PROFIL --}}
    <main class="main">

        <div class="content">

            {{-- HEADER --}}
            <div class="page-header">
                <h1>Profil Petugas</h1>
                <p>Informasi akun dan keamanan akun Anda.</p>
            </div>

            {{-- PROFIL PETUGAS --}}
            <div class="profile-card">

                <div class="profile-header">

                    <div class="profile-avatar">
                        {{ mb_strtoupper(mb_substr(trim(Auth::user()->name ?? 'P'), 0, 1)) }}
                    </div>

                    <div>
                        <div class="profile-name">
                            {{ Auth::user()->name ?? '-' }}
                        </div>

                        <div class="profile-role">
                            Petugas Bank Sampah Griya Ayu
                        </div>
                    </div>

                </div>

                {{-- INFORMASI AKUN --}}
                <h2 class="section-title">Informasi Akun</h2>

                <div class="info-grid">

                    <div class="info-box">
                        <span class="info-label">Nama Petugas</span>
                        <span class="info-value">
                            {{ Auth::user()->name ?? '-' }}
                        </span>
                    </div>

                    <div class="info-box">
                        <span class="info-label">Email</span>
                        <span class="info-value">
                            {{ Auth::user()->email ?? '-' }}
                        </span>
                    </div>

                </div>

            </div>

            {{-- UBAH EMAIL --}}
            <div class="security-card">

                <div class="security-header">

                    <div class="security-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>

                    <div>
                        <h2 class="security-title">Ubah Email</h2>

                        <p class="security-description">
                            Perbarui alamat email yang digunakan untuk akun Anda.
                        </p>
                    </div>

                </div>

                @if ($errors->emailUpdate->any())
                    <div class="password-message error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $errors->emailUpdate->first() }}
                    </div>
                @endif

                @if (session('success_email'))
                    <div class="password-message success">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ session('success_email') }}
                    </div>
                @endif

                <form
                    action="{{ route('petugas.profil.ganti-email') }}"
                    method="POST"
                    class="password-form"
                >

                    @csrf
                    @method('PUT')

                    <div class="password-field">

                        <label>Email Saat Ini</label>

                        <input
                            type="email"
                            class="password-input"
                            value="{{ Auth::user()->email }}"
                            readonly
                        >

                    </div>

                    <div class="password-field">

                        <label for="email_baru">Email Baru</label>

                        <input
                            type="email"
                            id="email_baru"
                            name="email_baru"
                            class="password-input"
                            placeholder="Masukkan email baru"
                            maxlength="255"
                            autocomplete="email"
                            value="{{ old('email_baru') }}"
                            required
                        >

                    </div>

                    <div class="password-field">

                        <label for="password_email">Password Saat Ini</label>

                        <div class="password-input-wrapper">

                            <input
                                type="password"
                                id="password_email"
                                name="password_lama"
                                class="password-input"
                                placeholder="Masukkan password saat ini"
                                maxlength="50"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword('password_email', this)"
                                aria-label="Tampilkan password"
                            >
                                <i class="fa-solid fa-eye"></i>
                            </button>

                        </div>

                    </div>

                    <button type="submit" class="password-submit">
                        <i class="fa-solid fa-envelope-circle-check"></i>
                        Simpan Email
                    </button>

                </form>

            </div>

            {{-- KEAMANAN AKUN --}}
            <div class="security-card">

                <div class="security-header">

                    <div class="security-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <div>
                        <h2 class="security-title">Keamanan Akun</h2>

                        <p class="security-description">
                            Perbarui password untuk menjaga keamanan akun Anda.
                        </p>
                    </div>

                </div>

                {{-- PESAN BERHASIL --}}
                @if (session('success'))
                    <div class="password-message success">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ session('success') }}
                    </div>
                @endif

                {{-- PESAN ERROR --}}
                @if ($errors->default->any())
                    <div class="password-message error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $errors->default->first() }}
                    </div>
                @endif

                <form
                    action="{{ route('petugas.profil.ganti-password') }}"
                    method="POST"
                    class="password-form"
                >

                    @csrf
                    @method('PUT')

                    {{-- PASSWORD LAMA --}}
                    <div class="password-field">

                        <label for="password_lama">
                            Password Saat Ini
                        </label>

                        <div class="password-input-wrapper">

                            <input
                                type="password"
                                id="password_lama"
                                name="password_lama"
                                class="password-input"
                                placeholder="Masukkan password saat ini"
                                maxlength="50"
                                autocomplete="current-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword('password_lama', this)"
                                aria-label="Tampilkan password"
                            >
                                <i class="fa-solid fa-eye"></i>
                            </button>

                        </div>

                    </div>

                    {{-- PASSWORD BARU --}}
                    <div class="password-field">

                        <label for="password_baru">
                            Password Baru
                        </label>

                        <div class="password-input-wrapper">

                            <input
                                type="password"
                                id="password_baru"
                                name="password_baru"
                                class="password-input"
                                placeholder="Masukkan password baru"
                                minlength="8"
                                maxlength="50"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword('password_baru', this)"
                                aria-label="Tampilkan password"
                            >
                                <i class="fa-solid fa-eye"></i>
                            </button>

                        </div>

                        <small class="password-help">
                            Password baru minimal 8 karakter.
                        </small>

                    </div>

                    {{-- KONFIRMASI PASSWORD --}}
                    <div class="password-field">

                        <label for="password_baru_confirmation">
                            Konfirmasi Password Baru
                        </label>

                        <div class="password-input-wrapper">

                            <input
                                type="password"
                                id="password_baru_confirmation"
                                name="password_baru_confirmation"
                                class="password-input"
                                placeholder="Ulangi password baru"
                                minlength="8"
                                maxlength="50"
                                autocomplete="new-password"
                                required
                            >

                            <button
                                type="button"
                                class="toggle-password"
                                onclick="togglePassword('password_baru_confirmation', this)"
                                aria-label="Tampilkan password"
                            >
                                <i class="fa-solid fa-eye"></i>
                            </button>

                        </div>

                    </div>

                    {{-- SIMPAN PASSWORD --}}
                    <button type="submit" class="password-submit">
                        <i class="fa-solid fa-lock"></i>
                        Simpan Password
                    </button>

                </form>

            </div>

        </div>

    </main>

    {{-- JAVASCRIPT PROFIL --}}
    <script>
        function togglePassword(inputId, button) {

            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');

            if (!input || !icon) {
                return;
            }

            if (input.type === 'password') {

                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
                button.setAttribute('aria-label', 'Sembunyikan password');

            } else {

                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
                button.setAttribute('aria-label', 'Tampilkan password');

            }

        }
    </script>

</body>
</html>
