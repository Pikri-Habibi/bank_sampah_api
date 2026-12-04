{{-- Anti-flash: terapkan class dark-mode sebelum halaman dirender --}}
<head><link rel="icon" type="image/png" href="{{ asset('assets/images/logo-griya-ayu-sidebar.png') }}?v=2"></head>
<script>
    @if (session('reset_theme'))
        // Login baru: mulai dengan mode terang.
        localStorage.setItem('griya_ayu_theme', 'light');
        document.documentElement.classList.remove('dark-mode');
    @else
        // Perpindahan halaman: pertahankan tema sebelumnya.
        if (localStorage.getItem('griya_ayu_theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    @endif
</script>

<style>
    /* =====================================================
       SIDEBAR ADMIN
    ===================================================== */
    .sidebar {
        width: 230px;
       height: 100vh;
        background: #0f463d;
        color: white;
        position: fixed;
        left: 0;
        top: 0;
        display: flex;
        flex-direction: column;
        padding: 24px 18px;
        box-sizing: border-box;
        z-index: 1000;
        font-family: 'Segoe UI', Arial, sans-serif;
        overflow-y: auto; /* Aktifkan scroll vertikal */
        overflow-x: hidden; /* Cegah scroll ke samping */
        scrollbar-width: thin; /* Scrollbar ramping untuk Firefox */
        scrollbar-color: rgba(255, 255, 255, 0.22) transparent;
        transition: background-color 0.95s ease-in-out;
    }
    /* Tampilan scrollbar rapi untuk Chrome, Edge, & Safari */
    .sidebar::-webkit-scrollbar {
        width: 5px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.22);
        border-radius: 10px;
    }

    .sidebar::-webkit-scrollbar-thumb:hover {
        background: rgba(255, 255, 255, 0.38);
    }

    .brand-icon {
        width: 45px;
        height: 45px;
        min-width: 45px;
        background: white;
        border-radius: 8px;
        padding: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .brand-icon img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .sidebar-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 35px;
    }

    .sidebar-header h2 {
        margin: 0;
        font-size: 16px;
    }

    .sidebar-header p {
        margin: 2px 0 0;
        font-size: 14px;
    }

    .menu-title {
        margin-top: 0px;
        font-size: 11px;
        color: #8fb7ad;
        margin-bottom: 12px;
    }

    .sidebar-menu {
        display: flex;
        flex-direction: column;
    }

    .menu-item {
        display: flex;
        align-items: center;
        gap: 13px;
        color: white;
        text-decoration: none;
        padding: 13px 14px;
        border-radius: 9px;
        margin-bottom: 6px;
        font-size: 14px;
        transition: background-color 0.2s ease;
    }

    .menu-item:hover {
        background: #216b5c;
    }

    .menu-item.active {
        background: #2f806b;
    }

    .menu-icon {
        width: 20px;
        min-width: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    /* TOMBOL MODE GELAP DI SIDEBAR */
    .theme-toggle-btn {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        margin-bottom: 16px;
        border-radius: 9px;
        border: 1px solid rgba(255, 255, 255, 0.16);
        background: rgba(255, 255, 255, 0.08);
        color: #e6f4f0;
        font-size: 13px;
        font-family: inherit;
        cursor: pointer;
        transition: background-color 0.25s ease, transform 0.2s ease, border-color 0.25s ease;
    }

    .theme-toggle-btn:hover {
        background: rgba(255, 255, 255, 0.16);
    }

    .theme-toggle-btn:active {
        transform: scale(0.97);
    }

    .theme-icon-wrap {
        width: 20px;
        min-width: 20px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.95s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .theme-toggle-btn.spinning .theme-icon-wrap {
        transform: rotate(360deg);
    }

    .sidebar-bottom {
        margin-top: auto;
        border-top: 1px solid rgba(255,255,255,.15);
        padding-top: 16px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 15px;
    }

    .user-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #4eb58b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
    }

    .user-info strong {
        display: block;
        font-size: 13px;
    }

    .logout {
        color: #ebe3d8;
        font-size: 13px;
        margin-left: 12px;
    }

    .user-info small {
        color: #a9c9c1;
        font-size: 11px;
    }

    .logout-admin {
        color: #d8ebe6;
        font-size: 13px;
        margin-left: 12px;
    }

    .logout-admin:hover {
        color: rgb(235, 0, 0);
    }

    /* =====================================================
    ANIMASI TEMA - TRANSPARENT HORIZONTAL SWIPE
    ===================================================== */

    .theme-wave-overlay {
        position: fixed;
        inset: 0;
        z-index: 9998;
        pointer-events: none;
        opacity: 0;
        transform: scaleX(0);
        transform-origin: left center;

        /* Overlay transparan, informasi tetap terlihat */
        background: linear-gradient(
            90deg,
            var(--swipe-color, rgba(13, 23, 21, 0.12)) 0%,
            var(--swipe-color, rgba(13, 23, 21, 0.12)) 65%,
            transparent 100%
        );
    }

    .theme-wave-overlay.active {
        animation: horizontalSwipe 0.75s
            cubic-bezier(0.76, 0, 0.24, 1) forwards;
    }

    @keyframes horizontalSwipe {
        0% {
            opacity: 0;
            transform: translateX(-100%);
        }

        8% {
            opacity: 1;
        }

        100% {
            opacity: 0;
            transform: translateX(100%);
        }
    }

    /* Animasi ikon */
    .theme-icon-wrap {
        transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .theme-toggle-btn.spinning .theme-icon-wrap {
        transform: rotate(180deg);
    }

    /* Transisi warna tanpa menyembunyikan konten */
    body.theme-animating,
    body.theme-animating * {
        transition:
            background-color 0.45s ease,
            color 0.45s ease,
            border-color 0.45s ease,
            box-shadow 0.45s ease !important;
    }

    /* Aksesibilitas */
    @media (prefers-reduced-motion: reduce) {
        .theme-wave-overlay,
        .theme-icon-wrap,
        body.theme-animating,
        body.theme-animating * {
            animation: none !important;
            transition: none !important;
        }
    }

    /* =====================================================
       TEMA MODE GELAP (GLOBAL SELURUH HALAMAN ADMIN)
    ===================================================== */
    html.dark-mode body {
        background: #0d1715 !important;
        color: #e4efec !important;
    }

    html.dark-mode .sidebar {
        background: #082924 !important;
        border-right: 1px solid #173b34;
    }

    html.dark-mode .menu-item.active {
        background: #1c594b !important;
    }

    html.dark-mode .menu-item:hover {
        background: #144439 !important;
    }

    /* Header & Judul */
    html.dark-mode .page-header h1,
    html.dark-mode .card-title,
    html.dark-mode .panel-title,
    html.dark-mode .summary-value,
    html.dark-mode .stat-value,
    html.dark-mode .data-value,
    html.dark-mode .popup-title,
    html.dark-mode .modal-content h2 {
        color: #eef6f4 !important;
    }

    html.dark-mode .page-header p,
    html.dark-mode .card-description,
    html.dark-mode .panel-description,
    html.dark-mode .summary-label,
    html.dark-mode .summary-description,
    html.dark-mode .data-label,
    html.dark-mode .table-info,
    html.dark-mode .form-help,
    html.dark-mode .unit,
    html.dark-mode .empty {
        color: #93aba4 !important;
    }

    /* Card, Panel, Table Card, Filter, Modal */
    html.dark-mode .card,
    html.dark-mode .panel,
    html.dark-mode .table-card,
    html.dark-mode .harga-panel,
    html.dark-mode .summary-card,
    html.dark-mode .stat-card,
    html.dark-mode .secondary-stat,
    html.dark-mode .chart-card,
    html.dark-mode .transaction-card,
    html.dark-mode .filter-area,
    html.dark-mode .modal-content,
    html.dark-mode .popup-box {
        background: #142421 !important;
        border: 1px solid #1f3631 !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.28) !important;
        color: #e4efec !important;
    }

    html.dark-mode .data-box {
        background: #182b27 !important;
    }

    html.dark-mode .nominal,
    html.dark-mode .price,
    html.dark-mode .kode {
        color: #4fd1a5 !important;
    }

    /* Tabel */
    html.dark-mode thead {
        background: #182b27 !important;
    }

    html.dark-mode th {
        color: #93aba4 !important;
        border-bottom-color: #223b35 !important;
    }

    html.dark-mode td {
        color: #dbe8e4 !important;
        border-top-color: #1f3530 !important;
        border-bottom-color: #1f3530 !important;
    }

    html.dark-mode .table-footer {
        border-color: #1f3631 !important;
    }

    /* Fallback global untuk elemen tabel/komponen yang belum memiliki class dark */
    html.dark-mode .main,
    html.dark-mode .content,
    html.dark-mode .container,
    html.dark-mode .page,
    html.dark-mode .wrapper {
        background: #0d1715 !important;
        color: #e4efec !important;
    }

    html.dark-mode [class*="table-wrap"],
    html.dark-mode [class*="table-card"],
    html.dark-mode [class*="card"],
    html.dark-mode [class*="panel"],
    html.dark-mode [class*="box"],
    html.dark-mode [class*="modal"],
    html.dark-mode [class*="popup"],
    html.dark-mode [class*="container"],
    html.dark-mode [class*="wrapper"] {
        background: #142421 !important;
        border-color: #1f3631 !important;
        color: #e4efec !important;
    }

    html.dark-mode table,
    html.dark-mode tbody,
    html.dark-mode tr,
    html.dark-mode .table-wrap {
        background: #142421 !important;
        color: #dbe8e4 !important;
    }

    html.dark-mode thead,
    html.dark-mode thead tr,
    html.dark-mode thead th {
        background: #182b27 !important;
        color: #93aba4 !important;
    }

    html.dark-mode tbody tr,
    html.dark-mode tbody td {
        background: #142421 !important;
        color: #dbe8e4 !important;
    }

    html.dark-mode tbody tr:nth-child(even),
    html.dark-mode tbody tr:nth-child(even) td {
        background: #111f1c !important;
    }

    html.dark-mode table,
    html.dark-mode th,
    html.dark-mode td,
    html.dark-mode caption {
        border-color: #223b35 !important;
    }

    /* Input & Select */
    html.dark-mode input,
    html.dark-mode select,
    html.dark-mode textarea {
        background: #101d1b !important;
        border-color: #27423c !important;
        color: #e4efec !important;
    }

    html.dark-mode input::placeholder {
        color: #6b857e !important;
    }

    html.dark-mode .form-label,
    html.dark-mode .form-group label {
        color: #d6e6e2 !important;
    }

    /* Pagination & Tombol Sekunder */
    html.dark-mode .page-btn {
        background: #142421 !important;
        border-color: #26423b !important;
        color: #d6e6e2 !important;
    }

    html.dark-mode .page-btn.active {
        background: #2d765d !important;
        border-color: #2d765d !important;
        color: #ffffff !important;
    }

    html.dark-mode a.page-btn:hover,
    html.dark-mode button.page-btn:hover:not(:disabled) {
        border-color: #4fd1a5 !important;
        color: #4fd1a5 !important;
    }

    html.dark-mode .btn-secondary,
    html.dark-mode .btn-cancel {
        background: #192c28 !important;
        border-color: #28453e !important;
        color: #d6e6e2 !important;
    }

    /* Mode Gelap untuk .attention */
html.dark-mode .attention {
    background: #172f1d !important; /* Cokelat-kuning gelap yang menyatu dengan tema hijau tua */
    border-color: #15a76f !important;
    color: #15a76f !important;
}

/* Memastikan teks judul/paragraf di dalam .attention ikut terang */
html.dark-mode .attention strong,
html.dark-mode .attention h4,
html.dark-mode .attention .attention-title {
    color: #15a76f !important;
}

html.dark-mode .attention p,
html.dark-mode .attention span,
html.dark-mode .attention small {
    color: #f3e8c8 !important;
}

/* Warna ikon di dalam .attention */
html.dark-mode .attention i,
html.dark-mode .attention svg {
    color: #15a76f !important;
}
body.theme-animating .attention,
body.theme-animating .attention * {
    transition:
        background-color 0.95s ease-in-out,
        color 0.95s ease-in-out,
        border-color 0.95s ease-in-out !important;
}

    /* =====================================================
    PERBAIKAN MODE GELAP DASHBOARD ADMIN
    ===================================================== */

    /* Judul dan keterangan section */
    html.dark-mode .section-title,
    html.dark-mode .chart-title {
        color: #e4efec !important;
    }

    html.dark-mode .section-subtitle {
        color: #93aba4 !important;
    }

    /* Kartu statistik utama */
    html.dark-mode .stat-title {
        color: #a9bcb6 !important;
    }

    html.dark-mode .stat-value {
        color: #eef6f4 !important;
    }

    html.dark-mode .stat-description {
        color: #4fd1a5 !important;
    }

    /* Statistik aktivitas */
    html.dark-mode .secondary-label {
        color: #a9bcb6 !important;
    }

    html.dark-mode .secondary-value {
        color: #eef6f4 !important;
    }

    /* Grafik berat sampah per jenis */
    html.dark-mode .waste-name {
        color: #dbe8e4 !important;
    }

    html.dark-mode .waste-value {
        color: #a9bcb6 !important;
    }

    html.dark-mode .waste-progress {
        background: #293d37 !important;
    }

    html.dark-mode .waste-progress-bar {
        background: #4eb17f !important;
    }

    /* Grafik batang bulanan */
    html.dark-mode .bar-chart {
        border-bottom-color: #344a43 !important;
    }

    html.dark-mode .bar {
        background: #4eb17f;
    }

    html.dark-mode .bar.dark {
        background: #276f58;
    }

    html.dark-mode .month {
        color: #a9bcb6 !important;
    }

    /* Tabel transaksi terbaru */
    html.dark-mode .transaction-header {
        border-bottom-color: #293d37 !important;
    }

    html.dark-mode .transaction-title {
        color: #e4efec !important;
    }

    html.dark-mode .see-all {
        color: #4fd1a5 !important;
    }

    html.dark-mode .customer {
        color: #e4efec !important;
    }

    html.dark-mode .date {
        color: #a9bcb6 !important;
    }


    /* =====================================================
       RESPONSIVE SIDEBAR ADMIN
    ===================================================== */
    @media (max-width: 768px) {

        .sidebar {
            display: flex !important;
            position: fixed;
            left: 0;
            top: 0;
            width: 64px !important;
            height: 100vh;
            min-height: 100vh;
            padding: 16px 10px;
            align-items: center;
            overflow-x: hidden;
            overflow-y: auto;
        }

        .sidebar-header {
            justify-content: center;
            gap: 0;
            width: 100%;
            margin-bottom: 28px;
        }

        .sidebar-header > div:last-child {
            display: none;
        }

        .sidebar-menu {
            width: 100%;
        }

        .sidebar-menu .menu-title {
            display: none;
        }

        .sidebar-menu .menu-item {
            width: 44px;
            box-sizing: border-box;
            justify-content: center;
            padding: 12px;
            gap: 0;
            margin-left: auto;
            margin-right: auto;
        }

        .sidebar-menu .menu-item > span:not(.menu-icon) {
            display: none;
        }

        /* Tombol mode gelap mode mobile (ikon saja) */
        .theme-toggle-btn {
            width: 44px;
            justify-content: center;
            padding: 10px;
            margin-left: auto;
            margin-right: auto;
        }

        .theme-toggle-btn .theme-text {
            display: none;
        }

        .sidebar-bottom {
            width: 100%;
        }

        .sidebar-bottom .user-info {
            justify-content: center;
        }

        .sidebar-bottom .user-info > div:last-child {
            display: none;
        }

        .sidebar-bottom .logout-admin {
            width: 100%;
            margin-left: 0;
            justify-content: center;
        }

        .sidebar-bottom .logout {
            display: none;
        }

        .sidebar ~ .main,
        .sidebar ~ main {
            margin-left: 64px !important;
            padding: 20px 16px;
            min-width: 0;
        }

        .sidebar-header .brand-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
        }

        /* Tombol download aplikasi di sidebar mobile */
        .app-download-link {
            width: 44px;
            box-sizing: border-box;
            justify-content: center;
            padding: 12px;
            gap: 0;
            margin-left: auto;
            margin-right: auto;
        }

        .app-download-link > span:not(.menu-icon) {
            display: none;
        }
    }

    /* =====================================================
       ANIMASI MASUK HALAMAN 
    ===================================================== */
    @keyframes pageFadeIn {
        0% {
            opacity: 0;
            transform: translateY(10px);
        }
        100% {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes rowFadeIn {
        0% {
            opacity: 0;
        }
        100% {
            opacity: 1;
        }
    }

    .main,
    main {
        animation: pageFadeIn 0.4s ease-out forwards;
    }

    .main tbody tr,
    main tbody tr {
        animation: rowFadeIn 0.35s ease-out backwards;
    }

    @media (prefers-reduced-motion: reduce) {
        .main,
        main,
        .main tbody tr,
        main tbody tr,
        .theme-wave-overlay {
            animation: none !important;
        }
    }


    /* =====================================================
    PERBAIKAN MODE TERANG - RIWAYAT TRANSAKSI & LAPORAN
    ===================================================== */

    /* Background dan teks halaman */
    html:not(.dark-mode) body {
        background: #f4f7fb !important;
        color: #1f2937 !important;
    }

    /* Judul halaman */
    html:not(.dark-mode) .page-header-left h1,
    html:not(.dark-mode) .laporan-header h1 {
        color: #153b38 !important;
    }

    /* Deskripsi halaman */
    html:not(.dark-mode) .page-header-left p,
    html:not(.dark-mode) .laporan-header p {
        color: #6b7f7b !important;
    }

    /* Card utama */
    html:not(.dark-mode) .main .card,
    html:not(.dark-mode) .laporan-table-card {
        background: #ffffff !important;
        border: 1px solid #e5ece9 !important;
        color: #1f2937 !important;
        box-shadow: 0 4px 15px rgba(15, 60, 53, 0.06) !important;
    }

    /* Judul dan deskripsi card */
    html:not(.dark-mode) .card-title,
    html:not(.dark-mode) .laporan-table-title {
        color: #172b2b !important;
    }

    html:not(.dark-mode) .card-description,
    html:not(.dark-mode) .laporan-table-subtitle {
        color: #71807d !important;
    }

    /* Filter transaksi */
    html:not(.dark-mode) .filter-form {
        background: #ffffff !important;
        border-color: #e5e7eb !important;
    }

    html:not(.dark-mode) .filter-group label {
        color: #374151 !important;
    }

    html:not(.dark-mode) .filter-group input,
    html:not(.dark-mode) .filter-group select {
        background: #ffffff !important;
        color: #374151 !important;
        border-color: #d1d5db !important;
    }

    /* Tabel */
    html:not(.dark-mode) .setoran-table th,
    html:not(.dark-mode) .laporan-table th {
        background: #f5f8f7 !important;
        color: #4f625e !important;
    }

    html:not(.dark-mode) .setoran-table td,
    html:not(.dark-mode) .laporan-table td {
        color: #344541 !important;
        border-bottom-color: #edf1f0 !important;
    }

    /* Hover baris tabel */
    html:not(.dark-mode) .setoran-table tbody tr:hover,
    html:not(.dark-mode) .laporan-table tbody tr:hover {
        background: #f9fbfa !important;
    }

    /* Ringkasan laporan */
    html:not(.dark-mode) .laporan-summary .summary-card {
        background: #ffffff !important;
        color: #172b27 !important;
    }

    html:not(.dark-mode) .laporan-summary .summary-label {
        color: #7b8b88 !important;
    }

    html:not(.dark-mode) .laporan-summary .summary-value {
        color: #153b38 !important;
    }

    /* State kosong */
    html:not(.dark-mode) .laporan-empty-title {
        color: #536560 !important;
    }

    html:not(.dark-mode) .laporan-empty-text {
        color: #899693 !important;
    }

/* =====================================================
   PAKSA MODE TERANG UNTUK .attention
===================================================== */
html:not(.dark-mode) .attention {
    background: #fffaf0 !important;
    border: 1px solid #b46a12 !important;
    color: #374151 !important;
}

html:not(.dark-mode) .attention strong,
html:not(.dark-mode) .attention h4,
html:not(.dark-mode) .attention .attention-title {
    color: #1f2937 !important;
}

html:not(.dark-mode) .attention p,
html:not(.dark-mode) .attention span,
html:not(.dark-mode) .attention small {
    color: #4b5563 !important;
}

</style>


<aside class="sidebar">

    {{-- HEADER --}}
    <div class="sidebar-header">

        <div class="brand-icon">
            <img
                src="{{ asset('assets/images/logo-griya-ayu-sidebar.png') }}"
                alt="Logo Bank Sampah Griya Ayu"
            >
        </div>

        <div>
            <h2>Bank Sampah</h2>
            <p>Griya Ayu</p>
        </div>

    </div>


    {{-- MENU --}}
    <div class="sidebar-menu">

        <p class="menu-title">
            MENU ADMIN
        </p>

        {{-- DASHBOARD --}}
        <a
            href="{{ route('dashboard.admin') }}"
            class="menu-item {{ request()->routeIs('dashboard.admin') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-house"></i>
            </span>
            <span>Dashboard</span>
        </a>

        {{-- KELOLA SAMPAH --}}
        <a
            href="{{ route('kelola.sampah') }}"
            class="menu-item {{ request()->routeIs('kelola.sampah') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-recycle"></i>
            </span>
            <span>Kelola Sampah</span>
        </a>

        {{-- MANAJEMEN PENGGUNA --}}
        <a
            href="{{ route('admin.users.index') }}"
            class="menu-item {{ request()->routeIs('admin.users.index') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-users"></i>
            </span>
            <span>Manajemen Pengguna</span>
        </a>

        {{-- MANAJEMEN KEUANGAN --}}
        <a
            href="{{ route('admin.keuangan.index') }}"
            class="menu-item {{ request()->routeIs('admin.keuangan.*') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-wallet"></i>
            </span>
            <span>Manajemen Keuangan</span>
        </a>

        {{-- RIWAYAT TRANSAKSI --}}
        <a
            href="{{ route('admin.transaksi.history') }}"
            class="menu-item {{ request()->routeIs('admin.transaksi.history') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </span>
            <span>Riwayat Transaksi</span>
        </a>

        {{-- LAPORAN --}}
        <a
            href="{{ route('admin.laporan') }}"
            class="menu-item {{ request()->routeIs('admin.laporan') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-file-lines"></i>
            </span>
            <span>Laporan</span>
        </a>

        {{-- PENGATURAN AKUN SUPER ADMIN --}}
        @if(Auth::user()?->isProtected())
            <a
                href="{{ route('admin.pengaturan-akun') }}"
                class="menu-item {{ request()->routeIs('admin.pengaturan-akun*') ? 'active' : '' }}"
            >
                <span class="menu-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </span>
                <span>Pengaturan Akun</span>
            </a>
        @endif

    </div>


    {{-- DARK MODE + USER + LOGOUT --}}
    <div class="sidebar-bottom">

        {{-- DOWNLOAD APLIKASI --}}
        <a
            href="{{ route('aplikasi.download') }}"
            class="menu-item app-download-link"
            title="Download Aplikasi SIRAYA"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-mobile-screen-button"></i>
            </span>
            <span>Download Aplikasi</span>
        </a>

        {{-- TOMBOL TOGGLE MODE GELAP --}}
        <button
            type="button"
            id="themeToggleBtn"
            class="theme-toggle-btn"
            onclick="toggleDarkMode(event)"
            title="Ganti Tema Tampilan"
        >
            <span class="theme-icon-wrap">
                <i class="fa-solid fa-moon" id="themeIcon"></i>
            </span>
            <span class="theme-text" id="themeLabel">Mode Gelap</span>
        </button>

        <div class="user-info">

            <div class="user-avatar">
                {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
            </div>

            <div>
                <strong>{{ Auth::user()->name ?? 'Ibu Dina' }}</strong>
                <small>Admin</small>
            </div>

        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button
                type="submit"
                class="logout-admin"
                style="
                    background: none;
                    border: none;
                    padding: 0;
                    cursor: pointer;
                    font-family: inherit;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                "
            >
                <i class="fa-solid fa-right-from-bracket"></i>
                <span class="logout">Keluar</span>
            </button>
        </form>

    </div>

</aside>

{{-- OVERLAY ANIMASI GELOMBANG SAAT GANTI TEMA --}}
<div id="themeWaveOverlay" class="theme-wave-overlay"></div>

<script>
    
    let themeTimeout = null;

    function syncThemeButtonUI() {
        const isDark = document.documentElement.classList.contains('dark-mode');
        const icon = document.getElementById('themeIcon');
        const label = document.getElementById('themeLabel');

        if (icon && label) {
            icon.className = isDark
                ? 'fa-solid fa-sun'
                : 'fa-solid fa-moon';

            label.textContent = isDark
                ? 'Mode Terang'
                : 'Mode Gelap';
        }
    }
  
    function toggleDarkMode(event) {
        const html = document.documentElement;
        const body = document.body;
        const btn = document.getElementById('themeToggleBtn');
        const wave = document.getElementById('themeWaveOverlay');

        const willBeDark = !html.classList.contains('dark-mode');

        if (themeTimeout) {
            clearTimeout(themeTimeout);
        }

        // Tentukan warna swipe transparan
        if (wave) {
            wave.style.setProperty(
                '--swipe-color',
                willBeDark
                    ? 'rgba(13, 23, 21, 0.10)'
                    : 'rgba(255, 255, 255, 0.18)'
            );

            // Tentukan arah gerakan swipe
            wave.style.animationDirection = willBeDark
                ? 'normal'   // Kiri ke kanan
                : 'reverse'; // Kanan ke kiri

            // Gelap: swipe kiri ke kanan
            // Terang: swipe kanan ke kiri
            wave.style.transformOrigin = willBeDark
                ? 'left center'
                : 'right center';

            wave.classList.remove('active');
            void wave.offsetWidth;
            wave.classList.add('active');
        }

        // Aktifkan transisi warna
        body.classList.add('theme-animating');

        // Animasi ikon
        if (btn) {
            btn.classList.remove('spinning');
            void btn.offsetWidth;
            btn.classList.add('spinning');
        }

        // Ganti tema tepat saat swipe mencapai layar penuh
        setTimeout(() => {
            html.classList.toggle('dark-mode', willBeDark);

            localStorage.setItem(
                'griya_ayu_theme',
                willBeDark ? 'dark' : 'light'
            );

            syncThemeButtonUI();
        }, 337);

        // Bersihkan animasi
        themeTimeout = setTimeout(() => {
            body.classList.remove('theme-animating');

            if (wave) {
                wave.classList.remove('active');
            }

            if (btn) {
                btn.classList.remove('spinning');
            }
        }, 800);
    }

    document.addEventListener('DOMContentLoaded', () => {
        syncThemeButtonUI();

        const targets = [
            '.page-header',
            '.filter-area',
            '.attention',
            '.summary-card',
            '.stat-card',
            '.secondary-stat',
            '.chart-card',
            '.transaction-card',
            '.section-header',
            '.card',
            '.panel',
            '.table-card',
            '.harga-panel'
        ].join(', ');

        const elements = document.querySelectorAll(targets);

        elements.forEach((el, index) => {
            const delay = Math.min(index * 0.04, 0.32);

            el.style.opacity = '0';
            el.style.transform = 'translateY(10px)';

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    el.style.transition =
                        `opacity 0.4s ease-out ${delay}s, transform 0.4s ease-out ${delay}s`;

                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';

                    setTimeout(() => {
                        el.style.removeProperty('transition');
                        el.style.removeProperty('transform');
                        el.style.removeProperty('opacity');
                    }, (0.4 + delay) * 1000 + 50);
                });
            });
        });
    });

</script>