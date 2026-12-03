<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <title>Profil Nasabah - Bank Sampah Griya Ayu</title>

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
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .info-box {
            background: #f7f9f8;
            border-radius: 10px;
            padding: 15px;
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
        }

        .balance-card {
            background: #f0f8f5;
            border: 1px solid #dcece7;
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
        }

        .balance-label {
            color: #6b7f7b;
            font-size: 12px;
            margin-bottom: 7px;
        }

        .balance-value {
            color: #16715e;
            font-size: 25px;
            font-weight: bold;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
        }

        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        }

        .stat-label {
            color: #71847f;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .stat-value {
            font-size: 20px;
            font-weight: bold;
            color: #17332e;
        }


        /* KEAMANAN AKUN */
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
            font-size: 14px;
            transition: border-color 0.2s;
        }

        .password-input:focus {
            border-color: #16715e;
        }

        .password-input[readonly] {
            background: #f0f4f2;
            color: #71847f;
            cursor: not-allowed;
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

        .password-submit {
            width: fit-content;
            padding: 12px 20px;
            border: none;
            border-radius: 9px;
            background: #16715e;
            color: white;
            font-size: 13px;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }

        .password-submit:hover {
            background: #105747;
        }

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

        .password-required-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            margin-bottom: 18px;
            border: 1px solid #f2caca;
            border-radius: 9px;
            background: #fff0f0;
            color: #b42318;
            font-size: 13px;
            line-height: 1.6;
        }

        .password-required-alert i {
            margin-top: 2px;
            font-size: 17px;
        }

        .password-required-alert strong {
            display: block;
            margin-bottom: 3px;
        }

        @media (max-width: 800px) {
            .password-submit {
                width: 100%;
            }
        }


        @media (max-width: 800px) {
            .main {
                margin-left: 0;
                padding: 20px;
            }

            .info-grid,
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    {{-- SIDEBAR --}}
    @include('layouts.sidebar-nasabah')

    <main class="main">

        <div class="content">

            {{-- HEADER --}}
            <div class="page-header">
                <h1>Profil Nasabah</h1>
                <p>Informasi akun dan ringkasan aktivitas Anda.</p>
            </div>

            {{-- PROFILE --}}
            <div class="profile-card">

                <div class="profile-header">
                    <div class="profile-avatar">
                        {{ mb_strtoupper(mb_substr(trim($nasabah->nama_lengkap ?? 'N'), 0, 1)) }}
                    </div>

                    <div>
                        <div class="profile-name">
                            {{ $nasabah->nama_lengkap ?? '-' }}
                        </div>

                        <div class="profile-role">
                            Nasabah Bank Sampah Griya Ayu
                        </div>
                    </div>
                </div>

                <h2 class="section-title">Informasi Akun</h2>

                <div class="info-grid">
                    <div class="info-box">
                        <span class="info-label">Nama Lengkap</span>
                        <span class="info-value">{{ $nasabah->nama_lengkap ?? '-' }}</span>
                    </div>

                    <div class="info-box">
                        <span class="info-label">Status</span>
                        <span class="info-value">Nasabah Aktif</span>
                    </div>
                </div>

                {{-- SALDO --}}
                <div class="balance-card">
                    <div class="balance-label">Saldo Saat Ini</div>
                    <div class="balance-value">
                        Rp {{ number_format((float) ($nasabah->saldo ?? 0), 0, ',', '.') }}
                    </div>
                </div>

            </div>

            {{-- STATISTIK --}}
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Setoran</div>
                    <div class="stat-value">{{ $totalSetoran }}</div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Berat Sampah</div>
                    <div class="stat-value">
                        {{ number_format((float) $totalBerat, 0, ',', '.') }} gram
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-label">Total Pendapatan</div>
                    <div class="stat-value">
                        Rp {{ number_format((float) $totalPendapatan, 0, ',', '.') }}
                    </div>
                </div>
            </div>

            @if ($hasPassword)

            {{-- UBAH NAMA --}}
            <div class="security-card">

                <div class="security-header">
                    <div class="security-icon">
                        <i class="fa-solid fa-user-pen"></i>
                    </div>

                    <div>
                        <h2 class="security-title">Ubah Nama Lengkap</h2>
                        <p class="security-description">
                            Nama hanya dapat diubah kembali setelah jeda {{ $nameChangeCooldownDays }} hari.
                        </p>
                    </div>
                </div>

                @if ($errors->getBag('nameUpdate')->any())
                    <div class="password-message error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $errors->getBag('nameUpdate')->first() }}
                    </div>
                @endif

                @if (session('success_name'))
                    <div class="password-message success">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ session('success_name') }}
                    </div>
                @endif

                @if ($canChangeName)
                    <form
                        action="{{ route('nasabah.profil.ganti-nama') }}"
                        method="POST"
                        class="password-form"
                    >
                        @csrf
                        @method('PUT')

                        <div class="password-field">
                            <label for="nama_lengkap">Nama Lengkap</label>

                            <input
                                type="text"
                                id="nama_lengkap"
                                name="nama_lengkap"
                                class="password-input"
                                value="{{ old('nama_lengkap', $nasabah->nama_lengkap) }}"
                                maxlength="255"
                                autocomplete="name"
                                required
                            >
                        </div>

                        <button type="submit" class="password-submit">
                            <i class="fa-solid fa-floppy-disk"></i>
                            Simpan Nama
                        </button>
                    </form>
                @else
                    <p class="security-description">
                        Anda dapat mengubah nama kembali pada
                        {{ $nameChangeAvailableAt->format('d/m/Y H:i') }}.
                    </p>
                @endif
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

                @if ($errors->getBag('emailUpdate')->any())
                    <div class="password-message error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $errors->getBag('emailUpdate')->first() }}
                    </div>
                @endif

                @if (session('success_email'))
                    <div class="password-message success">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ session('success_email') }}
                    </div>
                @endif

                <form
                    action="{{ route('nasabah.profil.ganti-email') }}"
                    method="POST"
                    class="password-form"
                >
                    @csrf
                    @method('PUT')

                    <div class="password-field">
                        <label for="email_saat_ini">Email Saat Ini</label>

                        <input
                            type="email"
                            id="email_saat_ini"
                            class="password-input"
                            value="{{ auth()->user()->email }}"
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
                            placeholder="Contoh: nama@gmail.com"
                            maxlength="255"
                            autocomplete="email"
                            pattern="[a-zA-Z0-9._+-]+@gmail\.com"
                            title="Gunakan alamat Gmail yang valid."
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

            @endif

            {{-- KEAMANAN AKUN --}}
            <div class="security-card">

                <div class="security-header">
                    <div class="security-icon">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>

                    <div>
                        <h2 class="security-title">
                            {{ $hasPassword ? 'Keamanan Akun' : 'Buat Password' }}
                        </h2>
                        <p class="security-description">
                            @if ($hasPassword)
                                Perbarui password untuk menjaga keamanan akun Anda.
                            @else
                                Buat password untuk keamanan akun Anda. Setelah dibuat, Anda dapat login menggunakan Google atau email dan password.
                            @endif
                        </p>
                    </div>
                </div>

                @if (session('info'))
                    <div class="password-required-alert">
                        <i class="fa-solid fa-circle-exclamation"></i>

                        <div>
                            <strong>Password belum dibuat!</strong>
                            {{ session('info') }}
                            Silakan buat password terlebih dahulu untuk mengakses menu lainnya.
                        </div>
                    </div>
                @endif

                @if (session('success'))
                    <div class="password-message success">
                        <i class="fa-solid fa-circle-check"></i>
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->getBag('default')->any())
                    <div class="password-message error">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        {{ $errors->getBag('default')->first() }}
                    </div>
                @endif

                <form
                    action="{{ route('nasabah.profil.ganti-password') }}"
                    method="POST"
                    class="password-form"
                >
                    @csrf
                    @method('PUT')

                    @if ($hasPassword)
                        <div class="password-field">
                            <label for="password_lama">Password Saat Ini</label>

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
                    @endif

                    <div class="password-field">
                        <label for="password_baru">
                            {{ $hasPassword ? 'Password Baru' : 'Password' }}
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
                    </div>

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

                    <button type="submit" class="password-submit">
                        <i class="fa-solid {{ $hasPassword ? 'fa-lock' : 'fa-shield-halved' }}"></i>
                        {{ $hasPassword ? 'Simpan Password' : 'Buat Password' }}
                    </button>

                </form>
            </div>

        </div>

    </main>

    <script>
        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);
            const icon = button.querySelector('i');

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