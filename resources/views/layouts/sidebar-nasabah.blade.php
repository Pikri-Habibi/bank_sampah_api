{{-- Anti-flash: terapkan class dark-mode sebelum halaman dirender --}}
<link rel="icon" type="image/png" href="{{ asset('assets/logo-griya-ayu-sidebar.png') }}">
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

        <p class="menu-title">MENU NASABAH</p>

        {{-- DASHBOARD --}}
        <a
            href="{{ route('nasabah.dashboard') }}"
            class="menu-item {{ request()->routeIs('nasabah.dashboard') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-house"></i>
            </span>
            <span>Dashboard</span>
        </a>

        {{-- PENARIKAN SALDO --}}
        <a
            href="{{ route('nasabah.penarikan.create') }}"
            class="menu-item {{ request()->routeIs('nasabah.penarikan.*') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-money-bill-transfer"></i>
            </span>
            <span>Penarikan Saldo</span>
        </a>

        {{-- RIWAYAT TRANSAKSI --}}
        <a
            href="{{ route('nasabah.riwayat') }}"
            class="menu-item {{ request()->routeIs('nasabah.riwayat') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-clock-rotate-left"></i>
            </span>
            <span>Riwayat Transaksi</span>
        </a>

        {{-- HARGA SAMPAH --}}
        <a
            href="{{ route('nasabah.harga-sampah') }}"
            class="menu-item {{ request()->routeIs('nasabah.harga-sampah') ? 'active' : '' }}"
        >
            <span class="menu-icon">
                <i class="fa-solid fa-coins"></i>
            </span>
            <span>Harga Sampah</span>
        </a>

    </div>


    {{-- PROFIL + DARK MODE + LOGOUT --}}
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

        {{-- PROFIL NASABAH --}}
        <a href="{{ route('nasabah.profil') }}" class="profile-link">
            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name ?? 'N', 0, 1)) }}
                </div>
                <div>
                    <strong>{{ auth()->user()->name ?? 'Nasabah' }}</strong>
                    <small>Nasabah</small>
                </div>
            </div>
        </a>

        {{-- LOGOUT --}}
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button
                type="submit"
                class="logout-nasabah"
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
                <span>Keluar</span>
            </button>
        </form>

    </div>

</aside>

{{-- OVERLAY ANIMASI GELOMBANG SAAT GANTI TEMA --}}
<div id="themeWaveOverlay" class="theme-wave-overlay"></div>

<style>

    /* =====================================================
       SIDEBAR NASABAH
    ===================================================== */

    .sidebar {
        width: 230px;
        min-height: 100vh;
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
        transition: background-color 0.95s ease-in-out;
    }

    /* LOGO */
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

    /* HEADER */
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

    /* MENU */
    .menu-title {
        margin-top: 0;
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

    /* PROFIL */
    .profile-link {
        color: inherit;
        text-decoration: none;
        display: block;
    }

    .profile-link:hover {
        opacity: 0.85;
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

    .user-info small {
        color: #a9c9c1;
        font-size: 11px;
    }

    /* LOGOUT */
    .logout-nasabah {
        color: #d8ebe6;
        font-size: 13px;
        margin-left: 12px;
    }

    .logout-nasabah:hover {
        color: rgb(235, 0, 0);
    }

    /* =====================================================
    ANIMASI TEMA - TRANSPARENT HORIZONTAL SWIPE
    ===================================================== */

    body.theme-animating,
    body.theme-animating .sidebar,
    body.theme-animating .card,
    body.theme-animating .panel,
    body.theme-animating .table-card,
    body.theme-animating .harga-panel,
    body.theme-animating .summary-card,
    body.theme-animating .stat-card,
    body.theme-animating .secondary-stat,
    body.theme-animating .chart-card,
    body.theme-animating .transaction-card,
    body.theme-animating .pengajuan,
    body.theme-animating .data-box,
    body.theme-animating .saldo-box,
    body.theme-animating .info-harga,
    body.theme-animating table,
    body.theme-animating thead,
    body.theme-animating th,
    body.theme-animating td,
    body.theme-animating input,
    body.theme-animating select,
    body.theme-animating textarea,
    body.theme-animating .page-btn,
    body.theme-animating h1,
    body.theme-animating h2,
    body.theme-animating h3,
    body.theme-animating p,
    body.theme-animating span,
    body.theme-animating div {
        transition:
            background-color 0.45s ease,
            color 0.45s ease,
            border-color 0.45s ease,
            box-shadow 0.45s ease !important;
    }

    /* Lapisan swipe transparan */
    .theme-wave-overlay {
        position: fixed;
        inset: 0;
        pointer-events: none;
        z-index: 9998;
        opacity: 0;
        transform: translateX(-100%);
        background: linear-gradient(
            90deg,
            transparent 0%,
            var(--swipe-color, rgba(13, 23, 21, 0.10)) 35%,
            var(--swipe-color, rgba(13, 23, 21, 0.10)) 65%,
            transparent 100%
        );
        will-change: transform, opacity;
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

    /* Animasi ikon tema */
    .theme-icon-wrap {
        transition: transform 0.5s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .theme-toggle-btn.spinning .theme-icon-wrap {
        transform: rotate(180deg);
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
       TEMA MODE GELAP (GLOBAL SELURUH HALAMAN)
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
    html.dark-mode .pengajuan-title,
    html.dark-mode .summary-value,
    html.dark-mode .stat-value,
    html.dark-mode .data-value,
    html.dark-mode .harga-nama,
    html.dark-mode .popup-title,
    html.dark-mode .modal-content h2 {
        color: #eef6f4 !important;
    }

    html.dark-mode .page-header p,
    html.dark-mode .card-description,
    html.dark-mode .panel-description,
    html.dark-mode .summary-label,
    html.dark-mode .summary-description,
    html.dark-mode .harga-keterangan,
    html.dark-mode .harga-satuan,
    html.dark-mode .data-label,
    html.dark-mode .pending-info,
    html.dark-mode .table-info,
    html.dark-mode .form-help,
    html.dark-mode .unit,
    html.dark-mode .berat,
    html.dark-mode .empty {
        color: #93aba4 !important;
    }

    /* Card, Panel, Table Card, Modal */
    html.dark-mode .card,
    html.dark-mode .panel,
    html.dark-mode .table-card,
    html.dark-mode .harga-panel,
    html.dark-mode .summary-card,
    html.dark-mode .stat-card,
    html.dark-mode .secondary-stat,
    html.dark-mode .chart-card,
    html.dark-mode .transaction-card,
    html.dark-mode .modal-content,
    html.dark-mode .popup-box {
        background: #142421 !important;
        border: 1px solid #1f3631 !important;
        box-shadow: 0 4px 16px rgba(0, 0, 0, 0.28) !important;
        color: #e4efec !important;
    }

    /* Sub-kotak di dalam card */
    html.dark-mode .pengajuan {
        border-color: #213934 !important;
        background: #111f1c !important;
    }

    html.dark-mode .data-box {
        background: #182b27 !important;
    }

    html.dark-mode .saldo-box {
        background: #142f29 !important;
        border-color: #234c42 !important;
    }

    html.dark-mode .saldo-value,
    html.dark-mode .harga-nilai,
    html.dark-mode .nominal,
    html.dark-mode .price,
    html.dark-mode .kode {
        color: #4fd1a5 !important;
    }

    html.dark-mode .saldo-note,
    html.dark-mode .saldo-label {
        color: #9eb7b0 !important;
    }

    html.dark-mode .info-harga {
        background: #142d27 !important;
        color: #9dc2b7 !important;
        border: 1px solid #20443b;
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

    html.dark-mode .harga-item,
    html.dark-mode .pengajuan-footer,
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

    html.dark-mode a.page-btn:hover {
        border-color: #4fd1a5 !important;
        color: #4fd1a5 !important;
    }

    html.dark-mode .btn-detail {
        background: #19352f !important;
        border-color: #264d44 !important;
        color: #5cd6ad !important;
    }

    html.dark-mode .btn-secondary,
    html.dark-mode .btn-cancel {
        background: #192c28 !important;
        border-color: #28453e !important;
        color: #d6e6e2 !important;
    }

    html.dark-mode .harga-icon,
    html.dark-mode .icon-setoran {
        background: #183830 !important;
        color: #4fd1a5 !important;
    }

    html.dark-mode .icon-penarikan {
        background: #362918 !important;
        color: #f5b04c !important;
    }

    /* =====================================================
       RESPONSIVE SIDEBAR NASABAH
    ===================================================== */

    @media (max-width: 768px) {

        .sidebar {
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

        .sidebar-header .brand-icon {
            width: 38px;
            height: 38px;
            min-width: 38px;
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

        .sidebar-menu .menu-icon {
            width: 20px;
            min-width: 20px;
            font-size: 14px;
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

        .sidebar-bottom .profile-link .user-info {
            justify-content: center;
            gap: 0;
        }

        .sidebar-bottom .profile-link .user-info > div:last-child {
            display: none;
        }

        .sidebar-bottom .logout-nasabah {
            width: 100%;
            margin-left: 0;
            justify-content: center;
        }

        .sidebar-bottom .logout-nasabah span {
            display: none;
        }

        .sidebar ~ .main,
        .sidebar ~ main {
            margin-left: 64px !important;
            padding: 20px 16px;
            min-width: 0;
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
       ANIMASI MASUK HALAMAN (CEPAT & RESPONSIF - 0.4s)
    ===================================================== */

    @keyframes slowFadeIn {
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

    @keyframes growUp {
        from { transform: scaleY(0); }
        to { transform: scaleY(1); }
    }

    @keyframes growRight {
        from { transform: scaleX(0); }
        to { transform: scaleX(1); }
    }

    .main,
    main {
        animation: slowFadeIn 0.4s ease-out forwards;
    }

    .main tbody tr,
    main tbody tr {
        animation: rowFadeIn 0.35s ease-out backwards;
    }

    .bar {
        transform-origin: bottom;
        animation: growUp 0.6s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }

    .waste-progress-bar {
        transform-origin: left;
        animation: growRight 0.7s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    @media (prefers-reduced-motion: reduce) {
        .main,
        main,
        .main tbody tr,
        main tbody tr,
        .bar,
        .waste-progress-bar,
        .theme-wave-overlay {
            animation: none !important;
        }
    }

</style>

<script>
    let themeTimeout = null;

    // Sinkronkan ikon & label tombol saat halaman dimuat
    function syncThemeButtonUI() {
        const isDark = document.documentElement.classList.contains('dark-mode');
        const icon = document.getElementById('themeIcon');
        const label = document.getElementById('themeLabel');

        if (icon && label) {
            if (isDark) {
                icon.className = 'fa-solid fa-sun';
                label.textContent = 'Mode Terang';
            } else {
                icon.className = 'fa-solid fa-moon';
                label.textContent = 'Mode Gelap';
            }
        }
    }

    // Fungsi ganti mode gelap dengan animasi gelombang & rotasi ikon
    function toggleDarkMode(event) {
        const html = document.documentElement;
        const body = document.body;
        const btn = document.getElementById('themeToggleBtn');
        const wave = document.getElementById('themeWaveOverlay');

        const willBeDark = !html.classList.contains('dark-mode');

        if (themeTimeout) {
            clearTimeout(themeTimeout);
        }

        // Atur warna swipe transparan
        if (wave) {
            wave.style.setProperty(
                '--swipe-color',
                willBeDark
                    ? 'rgba(13, 23, 21, 0.10)'
                    : 'rgba(255, 255, 255, 0.18)'
            );

            // Gelap: kiri ke kanan
            // Terang: kanan ke kiri
            wave.style.animationDirection = willBeDark
                ? 'normal'
                : 'reverse';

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

        // Ganti tema ketika swipe mencapai tengah
        setTimeout(() => {
            html.classList.toggle('dark-mode', willBeDark);

            localStorage.setItem(
                'griya_ayu_theme',
                willBeDark ? 'dark' : 'light'
            );

            syncThemeButtonUI();
        }, 375);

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

    document.addEventListener("DOMContentLoaded", () => {
        syncThemeButtonUI();

        // Animasi masuk halaman (cepat & responsif - 0.4s)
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
            '.harga-panel',
            '.pengajuan'
        ].join(', ');

        const elements = document.querySelectorAll(targets);

        elements.forEach((el, index) => {
            const delay = Math.min(index * 0.04, 0.32);

            el.style.opacity = '0';
            el.style.transform = 'translateY(10px)';

            requestAnimationFrame(() => {
                requestAnimationFrame(() => {
                    el.style.transition = `opacity 0.4s ease-out ${delay}s, transform 0.4s ease-out ${delay}s`;
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';

                    // Bersihkan inline style setelah animasi masuk selesai agar tidak bentrok dengan dark mode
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