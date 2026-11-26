<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengaturan Akun - SIRAYA</title>

    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f8f7;
            color: #172b27;
        }

        .main {
            margin-left: 230px;
            min-height: 100vh;
            padding: 32px 40px;
        }

        .page-header {
            margin-bottom: 25px;
        }

        .page-header h1 {
            font-size: 23px;
            color: #111827;
            margin-bottom: 6px;
        }

        .page-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .alert {
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-success {
            background: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
        }

        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
        }

        .settings-container {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            align-items: start;
        }

        .settings-card {
            background: white;
            border: 1px solid #eef0ef;
            border-radius: 12px;
            padding: 24px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 22px;
        }

        .card-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: #d1fae5;
            color: #065f46;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .card-header h2 {
            font-size: 16px;
            color: #111827;
            margin-bottom: 4px;
        }

        .card-header p {
            font-size: 12px;
            color: #6b7280;
        }

        .form-group {
            margin-bottom: 17px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 7px;
        }

        .form-input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        .form-input:focus {
            border-color: #123d36;
            box-shadow: 0 0 0 3px rgba(18,61,54,0.1);
        }

        .form-hint {
            font-size: 12px;
            color: #9ca3af;
            margin-top: 6px;
        }

        .btn-submit {
            width: 100%;
            padding: 11px;
            background: #123d36;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-submit:hover {
            background: #1a5549;
        }

        .account-info {
            background: #f9fafb;
            border: 1px solid #eef0ef;
            border-radius: 9px;
            padding: 15px;
            margin-bottom: 22px;
        }

        .info-label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .info-value {
            font-size: 14px;
            font-weight: 600;
            color: #123d36;
        }

        @media (max-width: 1100px) {
            .settings-container {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 900px) {
            .main {
                padding: 20px;
            }
        }


        /* =========================================
        DARK MODE - PENGATURAN AKUN SIRAYA
        ========================================= */

        /* Latar belakang halaman */
        html.dark-mode body {
            background: #0f1f1b !important;
            color: #e2e8f0 !important;
        }

        /* Judul halaman */
        html.dark-mode .page-header h1 {
            color: #f1f5f9 !important;
        }

        html.dark-mode .page-header p {
            color: #a8bbb3 !important;
        }

        /* Kartu Ubah Email dan Ubah Password */
        html.dark-mode .settings-card {
            background: #132a25 !important;
            border: 1px solid #29443d !important;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15) !important;
        }

        /* Judul dan deskripsi kartu */
        html.dark-mode .card-header h2 {
            color: #f1f5f9 !important;
        }

        html.dark-mode .card-header p {
            color: #a8bbb3 !important;
        }

        /* Ikon kartu */
        html.dark-mode .card-icon {
            background: #1b493b !important;
            color: #86efac !important;
        }

        /* Label input */
        html.dark-mode .form-label {
            color: #d1e5dc !important;
        }

        /* Kolom input email dan password */
        html.dark-mode .form-input {
            background: #0d211c !important;
            color: #f1f5f9 !important;
            border: 1px solid #3b5b50 !important;
        }

        /* Teks di dalam input */
        html.dark-mode .form-input::placeholder {
            color: #82978e !important;
            opacity: 1;
        }

        /* Efek ketika input dipilih */
        html.dark-mode .form-input:focus {
            background: #102820 !important;
            border-color: #34a783 !important;
            box-shadow: 0 0 0 3px rgba(52, 167, 131, 0.18) !important;
        }

        /* Keterangan di bawah input */
        html.dark-mode .form-hint {
            color: #9aafa5 !important;
        }

        /* Informasi email saat ini */
        html.dark-mode .account-info {
            background: #1b352e !important;
            border: 1px solid #315248 !important;
        }

        html.dark-mode .info-label {
            color: #a8bbb3 !important;
        }

        html.dark-mode .info-value {
            color: #86efac !important;
        }

        /* Tombol simpan */
        html.dark-mode .btn-submit {
            background: #176b57 !important;
            color: #ffffff !important;
        }

        html.dark-mode .btn-submit:hover {
            background: #21866d !important;
        }

        /* Pesan berhasil dan error */
        html.dark-mode .alert-success {
            background: #123d30 !important;
            border-color: #246b50 !important;
            color: #bbf7d0 !important;
        }

        html.dark-mode .alert-error {
            background: #451f24 !important;
            border-color: #7f3039 !important;
            color: #fecaca !important;
        }

    </style>
</head>

<body>

    @include('layouts.sidebar-admin')

    <main class="main">

        <div class="page-header">
            <h1>Pengaturan Akun</h1>
            <p>Kelola informasi login akun Super Admin SIRAYA</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-error">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="settings-container">

            <!-- INFORMASI EMAIL -->
            <section class="settings-card">

                <div class="card-header">
                    <div class="card-icon">
                        <i class="fa-solid fa-envelope"></i>
                    </div>

                    <div>
                        <h2>Ubah Email</h2>
                        <p>Perbarui alamat email untuk login</p>
                    </div>
                </div>

                <div class="account-info">
                    <div class="info-label">Email saat ini</div>
                    <div class="info-value">{{ $user->email }}</div>
                </div>

                <form action="{{ route('admin.pengaturan-akun.email') }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="form-label">Email Baru</label>
                        <input
                            type="email"
                            name="email"
                            class="form-input"
                            value="{{ old('email', $user->email) }}"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password Saat Ini</label>
                        <input
                            type="password"
                            name="current_password"
                            class="form-input"
                            required
                        >
                        <p class="form-hint">
                            Masukkan password untuk mengonfirmasi perubahan email.
                        </p>
                    </div>

                    <button type="submit" class="btn-submit">
                        Simpan Email
                    </button>

                </form>

            </section>


            <!-- UBAH PASSWORD -->
            <section class="settings-card">

                <div class="card-header">
                    <div class="card-icon">
                        <i class="fa-solid fa-lock"></i>
                    </div>

                    <div>
                        <h2>Ubah Password</h2>
                        <p>Ganti password untuk keamanan akun</p>
                    </div>
                </div>

                <form action="{{ route('admin.pengaturan-akun.password') }}"
                    method="POST">

                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label class="form-label">Password Saat Ini</label>
                        <input
                            type="password"
                            name="current_password"
                            class="form-input"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password Baru</label>
                        <input
                            type="password"
                            name="new_password"
                            class="form-input"
                            minlength="8"
                            required
                        >
                        <p class="form-hint">
                            Minimal 8 karakter.
                        </p>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input
                            type="password"
                            name="new_password_confirmation"
                            class="form-input"
                            minlength="8"
                            required
                        >
                    </div>

                    <button type="submit" class="btn-submit">
                        Simpan Password
                    </button>

                </form>

            </section>

        </div>

    </main>

</body>
</html>
