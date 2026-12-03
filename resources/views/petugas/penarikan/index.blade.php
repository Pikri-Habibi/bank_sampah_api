<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <title>Penarikan Saldo - Petugas</title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fb;
            color: #17332e;
        }


        .main {
            margin-left: 230px;
            padding: 32px;
            min-height: 100vh;
        }


        /* =====================================================
           HEADER
        ===================================================== */

        .page-header {
            margin-bottom: 25px;
        }


        .page-header h1 {
            margin: 0;
            font-size: 28px;
        }


        .page-header p {
            margin-top: 6px;
            color: #71847f;
            font-size: 14px;
        }


        /* =====================================================
           PANEL
        ===================================================== */

        .panel {
            background: white;
            border-radius: 14px;
            padding: 22px;
            margin-bottom: 22px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.05);
        }


        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }


        .panel-title {
            font-size: 18px;
            font-weight: bold;
        }


        .total {
            background: #fff2dc;
            color: #d88916;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }


        /* =====================================================
           PENDING
        ===================================================== */

        .withdrawal-card {
            border: 1px solid #edf1ef;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 15px;
        }


        .withdrawal-card:last-child {
            margin-bottom: 0;
        }


        .withdrawal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }


        .customer-name {
            font-size: 16px;
            font-weight: bold;
        }


        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }


        .status-pending {
            background: #fff2dc;
            color: #d88916;
        }


        .status-approved {
            background: #e3f5eb;
            color: #298357;
        }


        /* =====================================================
           INFO
        ===================================================== */

        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            margin-bottom: 18px;
        }


        .info-item {
            background: #f8faf9;
            padding: 12px;
            border-radius: 8px;
        }


        .info-label {
            color: #7c8d89;
            font-size: 11px;
            margin-bottom: 5px;
        }


        .info-value {
            font-size: 14px;
            font-weight: bold;
            color: #17332e;
        }


        /* =====================================================
           VERIFICATION FORM
        ===================================================== */

        .verification-form {
            display: flex;
            gap: 10px;
            align-items: end;
            padding-top: 15px;
            border-top: 1px solid #edf1ef;
        }


        .form-group {
            flex: 1;
        }


        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 7px;
        }


        .form-group input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d7dfdc;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }


        .form-group input:focus {
            border-color: #2d765d;
        }


        .btn {
            border: none;
            padding: 11px 16px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }


        .btn-primary {
            background: #2d765d;
            color: white;
        }


        .btn-primary:hover {
            background: #245f4c;
        }


        /* =====================================================
           FILTER
        ===================================================== */

        .filter-box {
            background: #f8faf9;
            border: 1px solid #e5ece9;
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 20px;
        }


        .filter-title {
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 12px;
        }


        .filter-form {
            display: flex;
            gap: 12px;
            align-items: end;
        }


        .filter-group {
            flex: 1;
        }


        .filter-group label {
            display: block;
            font-size: 11px;
            color: #71847f;
            margin-bottom: 6px;
        }


        .filter-group input {
            width: 100%;
            padding: 10px 11px;
            border: 1px solid #d7dfdc;
            border-radius: 8px;
            background: white;
            outline: none;
        }


        .filter-group input:focus {
            border-color: #2d765d;
        }


        .btn-filter {
            background: #2d765d;
            color: white;
        }


        .btn-reset {
            background: white;
            color: #475854;
            border: 1px solid #d7dfdc;
        }


        /* =====================================================
           RIWAYAT SELESAI
        ===================================================== */

        .history-card {
            border: 1px solid #edf1ef;
            border-radius: 12px;
            padding: 18px;
            margin-bottom: 12px;
        }


        .history-card:last-child {
            margin-bottom: 0;
        }


        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 14px;
        }


        .history-name {
            font-size: 15px;
            font-weight: bold;
        }


        .history-info {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }


        .history-item {
            background: #f8faf9;
            padding: 11px;
            border-radius: 8px;
        }


        .history-label {
            font-size: 10px;
            color: #7c8d89;
            margin-bottom: 5px;
        }


        .history-value {
            font-size: 13px;
            font-weight: bold;
            color: #17332e;
        }


        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }


        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 18px;
        }


        .empty {
            text-align: center;
            padding: 45px 20px;
            color: #879691;
            font-size: 14px;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 900px) {

            .main {
                margin-left: 0;
                padding: 20px;
            }


            .info-grid {
                grid-template-columns: 1fr;
            }


            .history-info {
                grid-template-columns: 1fr 1fr;
            }


            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

        }


        @media (max-width: 600px) {

            .history-info {
                grid-template-columns: 1fr;
            }


            .verification-form {
                flex-direction: column;
                align-items: stretch;
            }

        }

        /* =====================================================
        DARK MODE - RIWAYAT PENARIKAN TERVERIFIKASI
        ===================================================== */

        html.dark-mode .history-card {
            background: #192c27;
            border-color: #30463e;
        }

        html.dark-mode .history-name {
            color: #e1eee8;
        }

        html.dark-mode .history-item {
            background: #223831;
        }

        html.dark-mode .history-label {
            color: #a0b5ac;
        }

        html.dark-mode .history-value {
            color: #e1eee8;
        }

        /* Panel riwayat */
        html.dark-mode .panel {
            background: #192c27;
            color: #e1eee8;
        }

        /* Judul panel */
        html.dark-mode .panel-title {
            color: #e1eee8;
        }

        /* =====================================================
        DARK MODE - PENARIKAN SALDO PETUGAS
        ===================================================== */

        html.dark-mode body {
            background: #101c19;
            color: #e1eee8;
        }

        /* Header halaman */
        html.dark-mode .page-header h1 {
            color: #e1eee8;
        }

        html.dark-mode .page-header p {
            color: #9aafa6;
        }

        /* Semua panel */
        html.dark-mode .panel {
            background: #192c27;
            color: #e1eee8;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.15);
        }

        html.dark-mode .panel-title {
            color: #e1eee8;
        }

        /* Kartu pengajuan menunggu verifikasi */
        html.dark-mode .withdrawal-card {
            background: #1e342d;
            border-color: #30463e;
        }

        html.dark-mode .customer-name {
            color: #e1eee8;
        }

        /* Informasi pengajuan */
        html.dark-mode .info-item {
            background: #223831;
        }

        html.dark-mode .info-label {
            color: #a0b5ac;
        }

        html.dark-mode .info-value {
            color: #e1eee8;
        }

        /* Form verifikasi */
        html.dark-mode .verification-form {
            border-top-color: #30463e;
        }

        html.dark-mode .form-group label {
            color: #d5e5dc;
        }

        html.dark-mode .form-group input {
            background: #142721;
            border-color: #3a554a;
            color: #e1eee8;
        }

        html.dark-mode .form-group input::placeholder {
            color: #82988e;
        }

        html.dark-mode .form-group input:focus {
            border-color: #4b9b7d;
        }

        /* Filter tanggal */
        html.dark-mode .filter-box {
            background: #1e342d;
            border-color: #30463e;
        }

        html.dark-mode .filter-title {
            color: #e1eee8;
        }

        html.dark-mode .filter-group label {
            color: #a0b5ac;
        }

        html.dark-mode .filter-group input {
            background: #142721;
            border-color: #3a554a;
            color: #e1eee8;
            color-scheme: dark;
        }

        /* Tombol reset */
        html.dark-mode .btn-reset {
            background: #263d34;
            color: #d5e5dc;
            border-color: #405b4e;
        }

        html.dark-mode .btn-reset:hover {
            background: #304a3e;
        }

        /* Badge jumlah */
        html.dark-mode .total {
            background: #49391f;
            color: #f5c66d;
        }

        /* Badge status */
        html.dark-mode .status-pending {
            background: #49391f;
            color: #f5c66d;
        }

        html.dark-mode .status-approved {
            background: #1e4937;
            color: #83d9a8;
        }

        /* Riwayat penarikan */
        html.dark-mode .history-card {
            background: #1e342d;
            border-color: #30463e;
        }

        html.dark-mode .history-name {
            color: #e1eee8;
        }

        html.dark-mode .history-item {
            background: #223831;
        }

        html.dark-mode .history-label {
            color: #a0b5ac;
        }

        html.dark-mode .history-value {
            color: #e1eee8;
        }

        /* Pesan kosong */
        html.dark-mode .empty {
            color: #9aafa6;
        }

        /* Pesan sukses dan error */
        html.dark-mode .success {
            background: #1e4937;
            color: #83d9a8;
        }

        html.dark-mode .error {
            background: #4a2525;
            color: #fca5a5;
        }

        .total-history {
            background: #e3f5eb;
            color: #298357;
        }

        html.dark-mode .total-history {
            background: #1e4937;
            color: #83d9a8;
        }

        /* =====================================================
        PAGINATION
        ===================================================== */

        .pagination-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #edf1ef;
            flex-wrap: wrap;
        }

        .pagination-info {
            font-size: 12px;
            color: #71847f;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .page-link {
            min-width: 34px;
            height: 34px;
            padding: 0 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #dce6e1;
            border-radius: 7px;
            background: white;
            color: #475854;
            font-size: 12px;
            font-weight: bold;
            text-decoration: none;
            transition: 0.2s;
        }

        .page-link:hover:not(.disabled):not(.active) {
            background: #e6f4ef;
            border-color: #2c8069;
            color: #145c48;
        }

        .page-link.active {
            background: #2c8069;
            border-color: #2c8069;
            color: white;
        }

        .page-link.disabled {
            background: #f3f6f5;
            color: #aab8b2;
            border-color: #e5ece9;
            cursor: not-allowed;
        }

        /* Dark mode */
        html.dark-mode .pagination-wrapper {
            border-top-color: #30463e;
        }

        html.dark-mode .pagination-info {
            color: #a0b5ac;
        }

        html.dark-mode .page-link {
            background: #223831;
            border-color: #405b4e;
            color: #d5e5dc;
        }

        html.dark-mode .page-link:hover:not(.disabled):not(.active) {
            background: #304a3e;
            border-color: #4b9b7d;
            color: #e1eee8;
        }

        html.dark-mode .page-link.active {
            background: #2c8069;
            border-color: #2c8069;
            color: white;
        }

        html.dark-mode .page-link.disabled {
            background: #192c27;
            border-color: #30463e;
            color: #60766b;
        }

        @media (max-width: 600px) {
            .pagination-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }

            .pagination {
                flex-wrap: wrap;
            }
        }
    </style>

</head>


<body>


{{-- SIDEBAR PETUGAS --}}

@include('layouts.sidebar-petugas')


<main class="main">


    {{-- =====================================================
         HEADER
    ====================================================== --}}

    <div class="page-header">

        <h1>
            Penarikan Saldo
        </h1>

        <p>
            Kelola dan verifikasi pengajuan penarikan saldo dari nasabah.
        </p>

    </div>


    {{-- =====================================================
         SUCCESS
    ====================================================== --}}

    @if(session('success'))

        <div class="success">

            {{ session('success') }}

        </div>

    @endif


    {{-- =====================================================
         ERROR
    ====================================================== --}}

    @if($errors->any())

        <div class="error">

            @foreach($errors->all() as $error)

                <div>
                    {{ $error }}
                </div>

            @endforeach

        </div>

    @endif



    {{-- =====================================================
         PENDING
    ====================================================== --}}

    <div class="panel">


        <div class="panel-header">

            <div class="panel-title">
                Pengajuan Menunggu Verifikasi
            </div>


            <div class="total">

                {{ $penarikanPending->count() }}
                Pengajuan

            </div>

        </div>



        @if($penarikanPending->count() > 0)


            @foreach($penarikanPending as $penarikan)


                <div class="withdrawal-card">


                    <div class="withdrawal-header">


                        <div class="customer-name">

                            {{ $penarikan->nasabah->nama_lengkap
                                ?? $penarikan->nasabah->user->name
                                ?? 'Nasabah' }}

                        </div>


                        <div class="status status-pending">

                            MENUNGGU VERIFIKASI

                        </div>


                    </div>



                    <div class="info-grid">


                        <div class="info-item">

                            <div class="info-label">
                                Tanggal Pengajuan
                            </div>

                            <div class="info-value">

                                {{ \Carbon\Carbon::parse(
                                    $penarikan->tgl_pengajuan
                                )->format('d M Y') }}

                            </div>

                        </div>


                        <div class="info-item">

                            <div class="info-label">
                                Nominal
                            </div>

                            <div class="info-value">

                                Rp {{ number_format(
                                    $penarikan->nominal,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>


                        <div class="info-item">

                            <div class="info-label">
                                Saldo Nasabah
                            </div>

                            <div class="info-value">

                                Rp {{ number_format(
                                    $penarikan->nasabah->saldo ?? 0,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>


                    </div>



                    {{-- VERIFIKASI --}}

                    <form
                        action="{{ route(
                            'petugas.penarikan.verify',
                            $penarikan->id_penarikan
                        ) }}"
                        method="POST"
                        class="verification-form needs-confirm"
                    >

                        @csrf


                        <div class="form-group">

                            <label>
                                Kode Verifikasi
                            </label>


                            <input
                                type="text"
                                name="kode_verifikasi"
                                placeholder="Masukkan kode dari nasabah"
                                maxlength="10"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            class="btn btn-primary"
                        >

                            Verifikasi Penarikan

                        </button>


                    </form>


                </div>


            @endforeach


        @else


            <div class="empty">

                Belum ada pengajuan penarikan yang menunggu verifikasi.

            </div>


        @endif


    </div>



    {{-- =====================================================
         RIWAYAT VERIFIKASI
    ====================================================== --}}

    <div class="panel">


        <div class="panel-header">

            <div class="panel-title">
                Riwayat Penarikan Terverifikasi
            </div>


            <div class="total total-history">

                {{ $penarikanSelesai->count() }}
                Penarikan

            </div>

        </div>



        {{-- FILTER TANGGAL --}}

        <div class="filter-box">


            <div class="filter-title">
                Filter Tanggal Verifikasi
            </div>


            <form
                method="GET"
                action="{{ route('petugas.penarikan.index') }}"
                class="filter-form"
            >


                <div class="filter-group">

                    <label>
                        Dari tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal_mulai"
                        value="{{ request('tanggal_mulai') }}"
                    >

                </div>


                <div class="filter-group">

                    <label>
                        Sampai tanggal
                    </label>

                    <input
                        type="date"
                        name="tanggal_akhir"
                        value="{{ request('tanggal_akhir') }}"
                    >

                </div>


                <button
                    type="submit"
                    class="btn btn-filter"
                >
                    Filter
                </button>


                <a
                    href="{{ route('petugas.penarikan.index') }}"
                    class="btn btn-reset"
                >
                    Reset
                </a>


            </form>


        </div>



        {{-- DATA RIWAYAT --}}

        @if($penarikanSelesai->count() > 0)


            @foreach($penarikanSelesai as $penarikan)


                <div class="history-card">


                    <div class="history-header">


                        <div class="history-name">

                            {{ $penarikan->nasabah->nama_lengkap
                                ?? $penarikan->nasabah->user->name
                                ?? 'Nasabah' }}

                        </div>


                        <div class="status status-approved">

                            TERVERIFIKASI

                        </div>


                    </div>



                    <div class="history-info">


                        <div class="history-item">

                            <div class="history-label">
                                Nominal
                            </div>

                            <div class="history-value">

                                Rp {{ number_format(
                                    $penarikan->nominal,
                                    0,
                                    ',',
                                    '.'
                                ) }}

                            </div>

                        </div>


                        <div class="history-item">

                            <div class="history-label">
                                Tanggal Pengajuan
                            </div>

                            <div class="history-value">

                                {{ \Carbon\Carbon::parse(
                                    $penarikan->tgl_pengajuan
                                )->format('d M Y') }}

                            </div>

                        </div>


                        <div class="history-item">

                            <div class="history-label">
                                Tanggal Verifikasi
                            </div>

                            <div class="history-value">

                                {{ \Carbon\Carbon::parse(
                                    $penarikan->tanggal_verifikasi
                                )->format('d M Y H:i') }}

                            </div>

                        </div>


                        <div class="history-item">

                            <div class="history-label">
                                Petugas
                            </div>

                            <div class="history-value">

                                {{ $penarikan->petugas->name ?? 'Petugas' }}

                            </div>

                        </div>


                    </div>


                </div>


            @endforeach


                @else


            <div class="empty">

                Tidak ada riwayat penarikan yang sesuai dengan filter.

            </div>


        @endif


        {{-- PAGINATION RIWAYAT PENARIKAN --}}

        @if($penarikanSelesai->hasPages())

            <div class="pagination-wrapper">

                <div class="pagination-info">
                    Menampilkan
                    {{ $penarikanSelesai->firstItem() }}
                    -
                    {{ $penarikanSelesai->lastItem() }}
                    dari
                    {{ $penarikanSelesai->total() }}
                    penarikan
                </div>

                <div class="pagination">

                    {{-- Sebelumnya --}}
                    @if($penarikanSelesai->onFirstPage())

                        <span class="page-link disabled">
                            <i class="fas fa-chevron-left"></i>
                        </span>

                    @else

                        <a href="{{ $penarikanSelesai->previousPageUrl() }}"
                           class="page-link">
                            <i class="fas fa-chevron-left"></i>
                        </a>

                    @endif


                    {{-- Nomor halaman --}}
                    @foreach($penarikanSelesai->getUrlRange(
                        1,
                        $penarikanSelesai->lastPage()
                    ) as $page => $url)

                        @if($page == $penarikanSelesai->currentPage())

                            <span class="page-link active">
                                {{ $page }}
                            </span>

                        @else

                            <a href="{{ $url }}" class="page-link">
                                {{ $page }}
                            </a>

                        @endif

                    @endforeach


                    {{-- Berikutnya --}}
                    @if($penarikanSelesai->hasMorePages())

                        <a href="{{ $penarikanSelesai->nextPageUrl() }}"
                           class="page-link">
                            <i class="fas fa-chevron-right"></i>
                        </a>

                    @else

                        <span class="page-link disabled">
                            <i class="fas fa-chevron-right"></i>
                        </span>

                    @endif

                </div>

            </div>

        @endif


    </div>


</main>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    // 1. Popup Konfirmasi sebelum submit form verifikasi
    document.querySelectorAll('.needs-confirm').forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault(); // Tahan submit dulu
            
            var kodeInput = this.querySelector('input[name="kode_verifikasi"]').value;
            
            if (!kodeInput.trim()) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Kode Kosong',
                    text: 'Silakan masukkan kode verifikasi dari nasabah terlebih dahulu.',
                    confirmButtonColor: '#2d765d'
                });
                return;
            }

            // Tampilkan popup konfirmasi
            Swal.fire({
                title: 'Konfirmasi Verifikasi',
                text: 'Apakah Anda yakin ingin memverifikasi penarikan ini? Pastikan kode yang dimasukkan sudah benar sesuai dengan nasabah.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2d765d',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Verifikasi!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Jika user klik "Ya, Verifikasi!", lanjutkan submit form
                    this.submit();
                }
            });
        });
    });

    // 2. Popup Otomatis untuk Sukses (dari Laravel Session)
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '{{ session('success') }}',
            confirmButtonColor: '#2d765d'
        });
    @endif

    // 3. Popup Otomatis untuk Error (dari Laravel Validation)
    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            html: '@foreach($errors->all() as $error) {{ $error }}<br> @endforeach',
            confirmButtonColor: '#d33'
        });
    @endif
</script>

</body>

</html>